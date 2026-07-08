<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

/**
 * Rate limits admin login attempts per IP address to mitigate brute-force attacks.
 * Uses the CodeIgniter Throttler, capacity/refill configured from env
 * `auth.maxLoginAttempts` per `auth.loginLockoutMinutes` window.
 */
class LoginThrottleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (strtoupper($request->getMethod()) !== 'POST') {
            return null;
        }

        $throttler = Services::throttler();

        $capacity = (int) (env('auth.maxLoginAttempts') ?? 5);
        $lockoutMinutes = (int) (env('auth.loginLockoutMinutes') ?? 15);
        $seconds = $lockoutMinutes * 60;

        $key = 'admin-login-' . $request->getIPAddress();

        if ($throttler->check($key, $capacity, $seconds) === false) {
            $response = service('response');

            if ($request->isAJAX()) {
                return $response->setStatusCode(429)->setJSON([
                    'success' => false,
                    'message' => "Quá nhiều lần đăng nhập thất bại. Vui lòng thử lại sau {$lockoutMinutes} phút.",
                ]);
            }

            return redirect()->to('/admin/login')
                ->with('error', "Quá nhiều lần đăng nhập thất bại. Vui lòng thử lại sau {$lockoutMinutes} phút.");
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }
}
