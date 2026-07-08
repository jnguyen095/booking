<?php

namespace App\Controllers\Admin;

use App\Services\CustomerService;

/**
 * Module 11 - Customer Management.
 */
class CustomerController extends AdminBaseController
{
    protected CustomerService $customers;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->customers = new CustomerService();
    }

    public function index()
    {
        $filters = [
            'search'      => $this->request->getGet('search'),
            'blacklisted' => $this->request->getGet('blacklisted'),
        ];

        $result = $this->customers->paginate(15, array_filter($filters, fn ($v) => $v !== null && $v !== ''));

        return view('admin/customers/index', [
            'title'     => 'Khách Hàng',
            'customers' => $result['data'],
            'pager'     => $result['pager'],
            'filters'   => $filters,
        ]);
    }

    public function show(int $id)
    {
        $customer = $this->customers->getProfile($id);
        if (! $customer) {
            return redirect()->to('admin/customers')->with('error', 'Không tìm thấy khách hàng.');
        }

        return view('admin/customers/show', ['title' => $customer['name'], 'customer' => $customer]);
    }

    public function updateNotes(int $id)
    {
        $this->customers->updateNotes($id, (string) $this->request->getPost('notes'));
        $this->log('update_customer_notes', 'customers', "Updated notes for customer #{$id}");

        return $this->jsonSuccess('Đã cập nhật ghi chú.');
    }

    public function blacklist(int $id)
    {
        $blacklisted = (bool) $this->request->getPost('blacklisted');
        $this->customers->setBlacklist($id, $blacklisted, $this->request->getPost('reason'));
        $this->log($blacklisted ? 'blacklist_customer' : 'unblacklist_customer', 'customers', "Customer #{$id}");

        return $this->jsonSuccess($blacklisted ? 'Đã đưa khách hàng vào danh sách đen.' : 'Đã gỡ khách hàng khỏi danh sách đen.');
    }
}
