<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\AuthService;

/**
 * Module 1 - Admin Authentication.
 */
class AuthController extends BaseController
{
    protected AuthService $auth;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->auth = new AuthService();
    }

    public function loginForm()
    {
        return view('admin/auth/login');
    }

    public function login()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $result = $this->auth->attemptLogin(
            $this->request->getPost('username'),
            $this->request->getPost('password'),
            $this->request->getIPAddress()
        );

        if (! $result['success']) {
            return redirect()->to('/admin/login')->withInput()->with('error', $result['message']);
        }

        $redirectTo = session()->getFlashdata('redirect_url') ?? '/admin/dashboard';

        return redirect()->to($redirectTo)->with('success', 'Chào mừng trở lại, ' . $result['admin']['name'] . '!');
    }

    public function logout()
    {
        $this->auth->logout();

        return redirect()->to('/admin/login')->with('success', 'Bạn đã đăng xuất.');
    }

    public function forgotPasswordForm()
    {
        return view('admin/auth/forgot_password');
    }

    public function forgotPassword()
    {
        if (! $this->validate(['username' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $result = $this->auth->requestPasswordReset($this->request->getPost('username'));

        // In this environment, outbound email is a Future Enhancement (SRS section 12),
        // so the reset link is surfaced directly to the admin instead of emailed.
        return redirect()->to('/admin/login')->with('success', $result['message'])
            ->with('reset_url', $result['reset_url'] ?? null);
    }

    public function resetPasswordForm(string $token)
    {
        return view('admin/auth/reset_password', ['token' => $token]);
    }

    public function resetPassword(string $token)
    {
        $rules = [
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $result = $this->auth->resetPassword($token, $this->request->getPost('password'));

        if (! $result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->to('/admin/login')->with('success', $result['message']);
    }

    public function changePasswordForm()
    {
        return view('admin/auth/change_password');
    }

    public function changePassword()
    {
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $result = $this->auth->changePassword(
            (int) session()->get('admin_id'),
            $this->request->getPost('current_password'),
            $this->request->getPost('new_password')
        );

        if (! $result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->to('/admin/dashboard')->with('success', $result['message']);
    }
}
