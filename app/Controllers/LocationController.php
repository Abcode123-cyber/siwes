<?php namespace App\Controllers;

use App\Services\OrganizationService;

class LocationController extends BaseController {
    public function __construct() { helper('siwes'); }

    // Public page — no auth required
    public function pickup(string $token) {
        $db  = \Config\Database::connect();
        $row = $db->table('organization_location_tokens')->where('token', $token)->get()->getRowArray();

        if (!$row)
            return view('location/invalid', ['message' => 'This location link is invalid.']);
        if ($row['is_used'])
            return view('location/invalid', ['message' => 'This location link has already been used. The location was successfully submitted.']);
        if (strtotime($row['expires_at']) < time())
            return view('location/invalid', ['message' => 'This location link has expired. Please request a new one.']);

        return view('location/pickup', [
            'token'    => $token,
            'org_name' => $row['organization_name'],
            'expires'  => $row['expires_at'],
        ]);
    }

    // AJAX — receive coordinates from public page (no CSRF — public)
    public function submit() {
        $token = $this->request->getPost('token');
        $lat   = (float)$this->request->getPost('lat');
        $lng   = (float)$this->request->getPost('lng');

        if (!$token || !$lat || !$lng)
            return $this->response->setJSON(responseError('Missing required fields.'));

        return $this->response->setJSON((new OrganizationService())->submitLocationFromToken($token, $lat, $lng));
    }

    // Auth — generate token (called from admin/coordinator)
    public function generate() {
        $orgName = $this->request->getPost('organization_name');
        $orgId   = $this->request->getPost('organization_id') ?: null;

        if (!$orgName) return $this->response->setJSON(responseError('Organization name is required.'));

        $result = (new OrganizationService())->generateLocationToken(
            $orgName,
            $orgId ? (int)$orgId : null,
            currentUser()['reference_id']
        );
        return $this->response->setJSON($result);
    }

    // Auth — check token status (polling)
    public function status(string $token) {
        return $this->response->setJSON((new OrganizationService())->getTokenStatus($token));
    }
}