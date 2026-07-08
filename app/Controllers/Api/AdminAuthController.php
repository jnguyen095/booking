<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\AuthService;

/**
 * POST /api/admin/login - session-based login for API/AJAX clients.
 */
class AdminAuthController extends BaseController
{
    public function login()
    {
        $data = $this->input();

        if (empty($data['username']) || empty($data['password'])) {
            return $this->jsonError('Yêu cầu nhập tên đăng nhập và mật khẩu.', 422);
        }

        $auth   = new AuthService();
        $result = $auth->attemptLogin($data['username'], $data['password'], $this->request->getIPAddress());

        return $this->jsonResponse($result['success'], $result['message'], [], $result['success'] ? 200 : 401);
    }
}
