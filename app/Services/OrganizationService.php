<?php namespace App\Services;

use App\Models\OrganizationModel;
use App\Models\OrganizationRequestModel;

class OrganizationService {

    // ── SAVE (create or update) ────────────────────────────────────────
    public function save(array $data, ?int $id, int $createdBy): array {
        $m = new OrganizationModel();

        if (!trim($data['organization_name'] ?? ''))
            return responseError('Organization name is required.');

        $record = [
            'organization_name' => trim($data['organization_name']),
            'contact_person'    => trim($data['contact_person']   ?? ''),
            'phone'             => trim($data['phone']            ?? ''),
            'email'             => trim($data['email']            ?? ''),
            'address'           => trim($data['address']          ?? ''),
            'latitude'          => ($data['latitude']  !== '' && $data['latitude']  !== null) ? (float)$data['latitude']  : null,
            'longitude'         => ($data['longitude'] !== '' && $data['longitude'] !== null) ? (float)$data['longitude'] : null,
            'status'            => 1,
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        if (!empty($data['department_id']))
            $record['department_id'] = (int)$data['department_id'];

        if ($id) {
            $m->update($id, $record);
            logAudit('ORGANIZATION_UPDATED', "Organization #{$id} updated");
            return responseSuccess('Organization updated successfully.');
        } else {
            $record['created_by'] = $createdBy;
            $record['created_at'] = date('Y-m-d H:i:s');
            $m->insert($record);
            $newId = $m->getInsertID();
            logAudit('ORGANIZATION_CREATED', "Organization '{$record['organization_name']}' created #{$newId}");
            return responseSuccess('Organization created successfully.', ['id' => $newId]);
        }
    }


    public function approveRequest(int $requestId, int $reviewerId): array {
        $rm  = new OrganizationRequestModel();
        $req = $rm->find($requestId);
        if (!$req)                        return responseError('Request not found.');
        if ($req['status'] !== 'Pending') return responseError('This request has already been processed.');

        $student = model('StudentModel')->find($req['student_id']);

        // Create the organization
        $result = $this->save([
            'department_id'     => $student['department_id'] ?? null,
            'organization_name' => $req['organization_name'],
            'contact_person'    => $req['contact_person'],
            'phone'             => $req['phone'],
            'email'             => $req['email'],
            'address'           => $req['address'],
            'latitude'          => $req['latitude'],
            'longitude'         => $req['longitude'],
        ], null, $reviewerId);

        if (!$result['status']) return $result;

        $orgId = $result['data']['id'];

        // Update request status
        $rm->update($requestId, [
            'status'      => 'Approved',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => date('Y-m-d H:i:s'),
        ]);

        // Auto-create placement for the student
        $exercise = model('SiwesExerciseModel')->getActive();
        if ($exercise) {
            // Check no existing placement for this student in this exercise
            $existingPlacement = model('PlacementModel')
                ->where('student_id', $req['student_id'])
                ->where('siwes_exercise_id', $exercise['id'])
                ->first();

            if (!$existingPlacement) {
                model('PlacementModel')->insert([
                    'student_id'        => $req['student_id'],
                    'organization_id'   => $orgId,
                    'siwes_exercise_id' => $exercise['id'],
                    'status'            => 'Pending',
                    'created_by'        => $reviewerId,
                    'created_from'      => 'org_request',
                    'source_matric'     => $student['matric_no'] ?? null,
                    'created_at'        => date('Y-m-d H:i:s'),
                    'updated_at'        => date('Y-m-d H:i:s'),
                ]);
            }
        }

        $u = model('UserModel')->where('reference_id', $req['student_id'])->where('user_type', 'student')->first();
        if ($u) sendNotification('student', $u['id'], 'Organization Approved',
            "Your organization request for {$req['organization_name']} was approved. A placement has been created for you.");

        logAudit('ORGANIZATION_REQUEST_APPROVED', "Request #{$requestId} approved, org #{$orgId} created, placement auto-created");
        return responseSuccess('Organization approved and placement created for student.');
    }

    // ── REJECT REQUEST ─────────────────────────────────────────────────
    public function rejectRequest(int $requestId, int $reviewerId, string $remarks): array {
        $rm  = new OrganizationRequestModel();
        $req = $rm->find($requestId);
        if (!$req)                        return responseError('Request not found.');
        if ($req['status'] !== 'Pending') return responseError('This request has already been processed.');

        $rm->update($requestId, [
            'status'      => 'Rejected',
            'remarks'     => $remarks,
            'reviewed_by' => $reviewerId,
            'reviewed_at' => date('Y-m-d H:i:s'),
        ]);

        $u = model('UserModel')->where('reference_id',$req['student_id'])->where('user_type','student')->first();
        if ($u) sendNotification('student', $u['id'], 'Organization Request Rejected', "Your request for {$req['organization_name']} was rejected. Reason: {$remarks}");
        logAudit('ORGANIZATION_REQUEST_REJECTED', "Request #{$requestId} rejected");
        return responseSuccess('Request rejected.');
    }

    // ── GENERATE LOCATION TOKEN ────────────────────────────────────────
    public function generateLocationToken(string $orgName, ?int $orgId, int $createdBy): array {
        $token  = bin2hex(random_bytes(24));
        $expiry = date('Y-m-d H:i:s', strtotime('+48 hours'));

        \Config\Database::connect()->table('organization_location_tokens')->insert([
            'token'             => $token,
            'organization_id'   => $orgId,
            'organization_name' => $orgName,
            'is_used'           => 0,
            'expires_at'        => $expiry,
            'created_by'        => $createdBy,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        $link = base_url('locate/' . $token);
        logAudit('LOCATION_TOKEN_GENERATED', "Token generated for org: {$orgName}");
        return responseSuccess('Location link generated.', [
            'token'      => $token,
            'link'       => $link,
            'expires_at' => $expiry,
        ]);
    }

    // ── SUBMIT LOCATION FROM TOKEN ─────────────────────────────────────
    public function submitLocationFromToken(string $token, float $lat, float $lng): array {
        $db  = \Config\Database::connect();
        $row = $db->table('organization_location_tokens')->where('token', $token)->get()->getRowArray();

        if (!$row)           return responseError('Invalid location link.');
        if ($row['is_used']) return responseError('This location link has already been used.');
        if (strtotime($row['expires_at']) < time()) return responseError('This location link has expired.');

        $db->table('organization_location_tokens')->where('token', $token)->update([
            'lat'     => $lat,
            'lng'     => $lng,
            'is_used' => 1,
        ]);

        if ($row['organization_id']) {
            (new OrganizationModel())->update($row['organization_id'], [
                'latitude'   => $lat,
                'longitude'  => $lng,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        logAudit('LOCATION_SUBMITTED', "Location submitted for org: {$row['organization_name']} — {$lat},{$lng}");
        return responseSuccess('Location saved successfully. Thank you!');
    }

    // ── GET TOKEN STATUS ───────────────────────────────────────────────
    public function getTokenStatus(string $token): array {
        $row = \Config\Database::connect()->table('organization_location_tokens')->where('token', $token)->get()->getRowArray();
        if (!$row) return responseError('Token not found.');
        return responseSuccess('OK', $row);
    }
}