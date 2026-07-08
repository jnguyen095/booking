<?php

namespace App\Controllers\Admin;

use App\Repositories\AdminRepository;

/**
 * Super-admin-only management of Admin Portal accounts (Module 1: Role Validation).
 */
class AdminUserController extends AdminBaseController
{
    protected AdminRepository $admins;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->admins = new AdminRepository();
    }

    public function index()
    {
        $result = $this->admins->paginate(15);

        return view('admin/admins/index', ['title' => 'Tài Khoản Quản Trị', 'admins' => $result['data'], 'pager' => $result['pager']]);
    }

    public function store()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]|alpha_numeric|is_unique[admins.username]',
            'name'     => 'required|max_length[150]',
            'email'    => 'permit_empty|valid_email',
            'password' => 'required|min_length[8]',
            'role'     => 'required|in_list[super_admin,manager,staff]',
        ];

        if (! $this->validate($rules)) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $this->validator->getErrors()]);
        }

        $id = $this->admins->create([
            'username' => $this->request->getPost('username'),
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
            'status'   => 'active',
            'can_override_conflict' => $this->request->getPost('can_override_conflict') ? 1 : 0,
        ]);

        if (! $id) {
            return $this->jsonError('Không thể tạo tài khoản quản trị.', 422, ['errors' => $this->admins->errors()]);
        }

        $this->log('create_admin', 'admins', "Created admin account '{$this->request->getPost('username')}'");

        return $this->jsonSuccess('Tạo tài khoản quản trị thành công.');
    }

    public function update(int $id)
    {
        $data = array_filter([
            'name'                    => $this->request->getPost('name'),
            'email'                   => $this->request->getPost('email'),
            'role'                    => $this->request->getPost('role'),
            'status'                  => $this->request->getPost('status'),
            'can_override_conflict'   => $this->request->getPost('can_override_conflict') !== null ? (int) (bool) $this->request->getPost('can_override_conflict') : null,
        ], static fn ($v) => $v !== null);

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->admins->update($id, $data);
        $this->log('update_admin', 'admins', "Updated admin account #{$id}");

        return $this->jsonSuccess('Cập nhật tài khoản quản trị thành công.');
    }
}
