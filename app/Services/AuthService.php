<?php namespace App\Services;
use App\Models\UserModel;
use App\Models\AdministratorModel;
use App\Models\CoordinatorModel;
use App\Models\SupervisorModel;
use App\Models\StudentModel;

class AuthService {

    public function login(string $login, string $password): array {
        $userModel = new UserModel();

        // Step 1: Try existing findByUsernameOrEmail (handles admin/coordinator/supervisor)
        $user = $userModel->findByUsernameOrEmail($login);

        // Step 2: If not found, try matric number lookup for students
        if (!$user) {
            $student = (new StudentModel())->where('matric_no', $login)->first();
            if ($student) {
                $user = $userModel
                    ->where('reference_id', $student['id'])
                    ->where('user_type', 'student')
                    ->first();
            }
        }

        if (!$user) return responseError('Invalid credentials. Please try again.');
        if (!$user['is_active']) return responseError('Your account has been deactivated. Contact administrator.');

        // Step 3: Password verification
        $passwordValid = false;
        $passwordChanged = $user['password_changed'] ?? 0;

        if (!$passwordChanged) {
            // Default password — surname check (case-insensitive)
            $surname = $this->getUserSurname($user);
            if ($surname && strtolower($password) === strtolower($surname)) {
                $passwordValid = true;
            } else {
                // Fallback to hash check in case password was manually set
                $passwordValid = password_verify($password, $user['password']);
            }
        } else {
            // Password has been changed — strict hash check only
            $passwordValid = password_verify($password, $user['password']);
        }

        if (!$passwordValid) return responseError('Invalid credentials. Please try again.');

        // Step 4: Set session
        $profileName = $this->getProfileName($user['user_type'], $user['reference_id']);
        session()->set([
            'user_id'      => $user['id'],
            'user_type'    => $user['user_type'],
            'reference_id' => $user['reference_id'],
            'full_name'    => $profileName,
            'email'        => $user['email'],
            'username'     => $user['username'],
        ]);

        $userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
        logAudit('LOGIN', "User {$user['username']} logged in");
        return responseSuccess('Login successful', ['user_type' => $user['user_type']]);
    }

    private function getUserSurname(array $user): ?string {
        if ($user['user_type'] === 'student') {
            $s = (new StudentModel())->find($user['reference_id']);
            return $s['surname'] ?? null;
        }
        // For other roles, first word of full_name is treated as surname
        if (in_array($user['user_type'], ['coordinator','supervisor'])) {
            $profile = $this->getProfile($user['user_type'], $user['reference_id']);
            if ($profile && isset($profile['full_name'])) {
                return explode(' ', trim($profile['full_name']))[0];
            }
        }
        return null;
    }

    private function getProfile(string $type, int $refId): ?array {
        return match($type) {
            'coordinator' => (new CoordinatorModel())->find($refId),
            'supervisor'  => (new SupervisorModel())->find($refId),
            default       => null,
        };
    }

    private function getProfileName(string $type, int $refId): string {
        switch ($type) {
            case 'admin':       return (new AdministratorModel())->find($refId)['full_name'] ?? 'Administrator';
            case 'coordinator': return (new CoordinatorModel())->find($refId)['full_name']   ?? 'Coordinator';
            case 'supervisor':  return (new SupervisorModel())->find($refId)['full_name']    ?? 'Supervisor';
            case 'student':
                $s = (new StudentModel())->find($refId);
                return $s ? trim($s['surname'].' '.$s['first_name']) : 'Student';
            default: return 'User';
        }
    }

    public function logout(): void {
        logAudit('LOGOUT', 'User logged out');
        session()->destroy();
    }

    public function changePassword(int $userId, string $current, string $newPass): array {
        $um   = new UserModel();
        $user = $um->find($userId);

        if (!$user) return responseError('User not found.');

        // Verify current password using same logic as login
        $validCurrent = false;
        $passwordChanged = $user['password_changed'] ?? 0;

        if (!$passwordChanged) {
            $surname = $this->getUserSurname($user);
            if ($surname && strtolower($current) === strtolower($surname)) {
                $validCurrent = true;
            } else {
                $validCurrent = password_verify($current, $user['password']);
            }
        } else {
            $validCurrent = password_verify($current, $user['password']);
        }

        if (!$validCurrent) return responseError('Current password is incorrect.');

        // Validate new password
        if (strlen($newPass) < 8 ||
            !preg_match('/[A-Z]/', $newPass) ||
            !preg_match('/[a-z]/', $newPass) ||
            !preg_match('/[0-9]/', $newPass))
            return responseError('Password must be 8+ characters with uppercase, lowercase, and a number.');

        // Save new password and mark as changed
        $um->update($userId, [
            'password'         => password_hash($newPass, PASSWORD_DEFAULT),
            'password_changed' => 1,
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        logAudit('CHANGE_PASSWORD', 'Password changed');
        return responseSuccess('Password changed successfully.');
    }
}