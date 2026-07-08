<?php

namespace App\Controllers;

use App\Services\CourtService;

class Home extends BaseController
{
    public function index()
    {
        $courts = new CourtService();

        return view('frontend/home', [
            'title'  => 'PicklePro Courts - Đặt Sân Pickleball Trực Tuyến',
            'courts' => $courts->all(true),
        ]);
    }

    public function about()
    {
        return view('frontend/about', ['title' => 'Giới Thiệu']);
    }

    public function contact()
    {
        return view('frontend/contact', ['title' => 'Liên Hệ']);
    }

    public function submitContact()
    {
        if (! $this->validate([
            'name'    => 'required|max_length[150]',
            'email'   => 'required|valid_email',
            'message' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Contact form storage/notification is a Future Enhancement (email - SRS section 12).
        return redirect()->to('contact')->with('success', 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất có thể.');
    }
}
