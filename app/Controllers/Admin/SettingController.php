<?php

namespace App\Controllers\Admin;

use App\Services\SettingService;

/**
 * Module 16 - System Settings.
 */
class SettingController extends AdminBaseController
{
    protected SettingService $settings;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->settings = new SettingService();
    }

    public function index()
    {
        return view('admin/settings/index', [
            'title'    => 'Cài Đặt Hệ Thống',
            'settings' => $this->settings->all(),
        ]);
    }

    public function update()
    {
        $rules = [
            'opening_time'                    => 'required',
            'closing_time'                     => 'required',
            'booking_interval_minutes'         => 'required|in_list[15,30,60]',
            'min_booking_duration_minutes'     => 'required|integer|greater_than[0]',
            'max_booking_duration_minutes'     => 'required|integer|greater_than[0]',
            'advance_booking_days'             => 'required|integer|greater_than[0]',
            'cancellation_cutoff_hours'        => 'required|integer|greater_than_equal_to[0]',
            'currency'                          => 'required|max_length[10]',
            'currency_symbol'                   => 'required|max_length[10]',
            'company_name'                       => 'required|max_length[150]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $keys = [
            'opening_time', 'closing_time', 'booking_interval_minutes',
            'min_booking_duration_minutes', 'max_booking_duration_minutes',
            'advance_booking_days', 'cancellation_cutoff_hours', 'currency', 'currency_symbol',
            'company_name', 'company_phone', 'company_email', 'company_address',
            'default_price_per_hour', 'pending_booking_expiry_minutes',
        ];

        foreach ($keys as $key) {
            $value = $this->request->getPost($key);
            if ($value !== null) {
                $this->settings->set($key, $value, 'general');
            }
        }

        $this->settings->set('guest_recurring_booking_enabled', $this->request->getPost('guest_recurring_booking_enabled') ? '1' : '0', 'general');

        $this->log('update_settings', 'settings', 'Updated system settings');

        return redirect()->to('admin/settings')->with('success', 'Cập nhật cài đặt thành công.');
    }
}
