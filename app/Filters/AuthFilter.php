<?php namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface {
    public function before(RequestInterface $request, $arguments = null) {
        if (!session()->has('user_id')) {
            return redirect()->to('/auth/login')->with('error','Please login to continue.');
        }
        if ($arguments) {
            $userType = session()->get('user_type');
            if (!in_array($userType, $arguments)) {
                return redirect()->to('/auth/login')->with('error','Access denied.');
            }
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
