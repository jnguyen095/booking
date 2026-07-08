<?php

namespace App\Services;

use App\Repositories\AdminRepository;

/**
 * Module 1 - Admin Authentication: login, logout, change password, forgot password.
 */
class AuthService
{
    protected AdminRepository $admins;
    protected AuditLogService $auditLog;

    public function __construct()
    {
        $this->admins   = new AdminRepository();
        $this->auditLog = new AuditLogService();
    }

    /**
     * @return array{success: bool, message: string, admin?: array}
     */
    public function attemptLogin(string $username, string $password, string $ip): array
    {
        $admin = $this->admins->findByUsername($username);

        if (! $admin || ! password_verify($password, $admin['password'])) {
            $this->auditLog->log('login_failed', 'auth', "Failed login attempt for username '{$username}' from {$ip}");

            return ['success' => false, 'message' => 'Tên đăng nhập hoặc mật khẩu không đúng.'];
        }

        if ($admin['status'] !== 'active') {
            $this->auditLog->log('login_blocked', 'auth', "Login blocked for inactive account '{$username}'");

            return ['success' => false, 'message' => 'Tài khoản này đã bị vô hiệu hóa. Vui lòng liên hệ quản trị viên hệ thống.'];
        }

        $this->admins->recordLogin((int) $admin['id'], $ip);
        $this->startSession($admin);

        $this->auditLog->log('login_success', 'auth', "Admin '{$username}' logged in");

        return ['success' => true, 'message' => 'Đăng nhập thành công.', 'admin' => $admin];
    }

    protected function startSession(array $admin): void
    {
        session()->regenerate(true);
        session()->set([
            'admin_id'         => $admin['id'],
            'admin_username'   => $admin['username'],
            'admin_name'       => $admin['name'],
            'admin_role'       => $admin['role'],
            'admin_can_override' => (bool) $admin['can_override_conflict'],
            'isAdminLoggedIn'  => true,
        ]);
    }

    public function logout(): void
    {
        $username = session()->get('admin_username');
        $this->auditLog->log('logout', 'auth', "Admin '{$username}' logged out");
        session()->destroy();
    }

    public function changePassword(int $adminId, string $currentPassword, string $newPassword): array
    {
        $admin = $this->admins->find($adminId);

        if (! $admin || ! password_verify($currentPassword, $admin['password'])) {
            return ['success' => false, 'message' => 'Mật khẩu hiện tại không đúng.'];
        }

        if (strlen($newPassword) < 8) {
            return ['success' => false, 'message' => 'Mật khẩu mới phải có ít nhất 8 ký tự.'];
        }

        $this->admins->update($adminId, ['password' => password_hash($newPassword, PASSWORD_DEFAULT)]);
        $this->auditLog->log('change_password', 'auth', "Admin '{$admin['username']}' changed their password");

        return ['success' => true, 'message' => 'Đổi mật khẩu thành công.'];
    }

    /**
     * Generates a password reset token. Since outbound email is a Future
     * Enhancement (SRS section 12), the reset link is returned directly so
     * the calling controller can display/log it instead of emailing it.
     */
    public function requestPasswordReset(string $usernameOrEmail): array
    {
        $admin = $this->admins->findByUsername($usernameOrEmail) ?? $this->admins->findByEmail($usernameOrEmail);

        // Always return a generic success message to avoid user enumeration.
        $generic = ['success' => true, 'message' => 'Nếu có tài khoản khớp, hướng dẫn đặt lại mật khẩu đã được tạo.'];

        if (! $admin) {
            return $generic;
        }

        $token = bin2hex(random_bytes(32));
        $this->admins->update((int) $admin['id'], [
            'reset_token'             => $token,
            'reset_token_expires_at'  => date('Y-m-d H:i:s', strtotime('+1 hour')),
        ]);

        $this->auditLog->log('password_reset_requested', 'auth', "Password reset requested for '{$admin['username']}'");

        $generic['reset_url'] = site_url('admin/reset-password/' . $token);

        return $generic;
    }

    public function resetPassword(string $token, string $newPassword): array
    {
        $admin = $this->admins->findByValidResetToken($token);

        if (! $admin) {
            return ['success' => false, 'message' => 'Liên kết đặt lại mật khẩu này không hợp lệ hoặc đã hết hạn.'];
        }

        if (strlen($newPassword) < 8) {
            return ['success' => false, 'message' => 'Mật khẩu mới phải có ít nhất 8 ký tự.'];
        }

        $this->admins->update((int) $admin['id'], [
            'password'                => password_hash($newPassword, PASSWORD_DEFAULT),
            'reset_token'              => null,
            'reset_token_expires_at'   => null,
        ]);

        $this->auditLog->log('password_reset_completed', 'auth', "Password reset completed for '{$admin['username']}'");

        return ['success' => true, 'message' => 'Mật khẩu của bạn đã được đặt lại. Bạn có thể đăng nhập ngay bây giờ.'];
    }
}
