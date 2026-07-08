<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Protects the admin portal. Requires a valid, non-expired admin session.
 * Optional argument restricts access to specific roles, e.g. `adminauth:super_admin`.
 */
class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('admin_id')) {
            $session->setFlashdata('error', 'Vui lòng đăng nhập để tiếp tục.');

            if ($request->isAJAX() || strpos((string) $request->getHeaderLine('Accept'), 'application/json') !== false) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON(['success' => false, 'message' => 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.']);
            }

            return redirect()->to('/admin/login')->withInput();
        }

        if (! empty($arguments)) {
            $role = $session->get('admin_role');

            if (! in_array($role, $arguments, true)) {
                if ($request->isAJAX()) {
                    return service('response')
                        ->setStatusCode(403)
                        ->setJSON(['success' => false, 'message' => 'Bạn không có quyền thực hiện thao tác này.']);
                }

                return redirect()->to('/admin/dashboard')->with('error', 'Bạn không có quyền truy cập trang này.');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }
}
