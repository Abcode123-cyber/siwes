<?php namespace App\Controllers\Auth;
use App\Controllers\BaseController;
use App\Services\AuthService;

class AuthController extends BaseController {
    protected AuthService $authService;
    public function __construct() { $this->authService = new AuthService(); helper('siwes'); }
    public function login() {
        if (isLoggedIn()) return $this->redirectByRole();
        return view('auth/login', ['title' => 'Login - SIWES System']);
    }
    public function doLogin() {
        if (!$this->request->isAJAX()) return $this->response->setJSON(responseError('Invalid request.'));
        $result = $this->authService->login($this->request->getPost('login') ?? '', $this->request->getPost('password') ?? '');
        if ($result['status']) {
            $result['redirect'] = match(session()->get('user_type')) {
                'admin' => '/admin/dashboard', 'coordinator' => '/coordinator/dashboard',
                'supervisor' => '/supervisor/dashboard', 'student' => '/student/dashboard',
                default => '/auth/login',
            };
        }
        return $this->response->setJSON($result);
    }
    public function logout() { $this->authService->logout(); return redirect()->to('/auth/login'); }
    public function changePassword() { return view('auth/change_password', ['title' => 'Change Password']); }
    public function doChangePassword() {
        $user = currentUser();
        return $this->response->setJSON($this->authService->changePassword($user['id'], $this->request->getPost('current_password') ?? '', $this->request->getPost('new_password') ?? ''));
    }
    private function redirectByRole() {
        return match(session()->get('user_type')) {
            'admin' => redirect()->to('/admin/dashboard'), 'coordinator' => redirect()->to('/coordinator/dashboard'),
            'supervisor' => redirect()->to('/supervisor/dashboard'), 'student' => redirect()->to('/student/dashboard'),
            default => redirect()->to('/auth/login'),
        };
    }
}
