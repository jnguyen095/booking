<?php

namespace App\Controllers\Admin;

use App\Services\CourtService;

/**
 * Module 3 - Court Management.
 */
class CourtController extends AdminBaseController
{
    protected CourtService $courts;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->courts = new CourtService();
    }

    public function index()
    {
        return view('admin/courts/index', [
            'title'      => 'Sân',
            'courts'     => $this->courts->all(),
            'amenities'  => $this->courts->availableAmenities(),
        ]);
    }

    public function create()
    {
        return redirect()->to('admin/courts');
    }

    public function store()
    {
        $rules = [
            'name'         => 'required|max_length[150]',
            'court_number' => 'required|max_length[20]|is_unique[courts.court_number]',
            'type'         => 'permit_empty|in_list[indoor,outdoor]',
            'status'       => 'permit_empty|in_list[active,maintenance,disabled]',
            'capacity'     => 'permit_empty|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $this->validator->getErrors()]);
        }

        $result = $this->courts->create([
            'name'          => $this->request->getPost('name'),
            'court_number'  => $this->request->getPost('court_number'),
            'description'   => $this->request->getPost('description'),
            'type'          => $this->request->getPost('type') ?? 'outdoor',
            'status'        => $this->request->getPost('status') ?? 'active',
            'capacity'      => $this->request->getPost('capacity') ?? 4,
            'amenities'     => $this->request->getPost('amenities') ?? [],
            'display_order' => $this->request->getPost('display_order') ?? 0,
        ]);

        if (! $result['success']) {
            return $this->jsonError('Không thể tạo sân.', 422, ['errors' => $result['errors']]);
        }

        $this->log('create_court', 'courts', "Created court #{$result['id']}");

        return $this->jsonSuccess('Tạo sân thành công.', ['id' => $result['id']]);
    }

    public function edit(int $id)
    {
        $court = $this->courts->find($id);
        if (! $court) {
            return $this->jsonError('Không tìm thấy sân.', 404);
        }

        return $this->jsonSuccess('', ['court' => $court]);
    }

    public function update(int $id)
    {
        $rules = [
            'name'         => 'required|max_length[150]',
            'court_number' => "required|max_length[20]|is_unique[courts.court_number,id,{$id}]",
            'type'         => 'permit_empty|in_list[indoor,outdoor]',
            'status'       => 'permit_empty|in_list[active,maintenance,disabled]',
            'capacity'     => 'permit_empty|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $this->validator->getErrors()]);
        }

        $result = $this->courts->update($id, [
            'name'          => $this->request->getPost('name'),
            'court_number'  => $this->request->getPost('court_number'),
            'description'   => $this->request->getPost('description'),
            'type'          => $this->request->getPost('type') ?? 'outdoor',
            'status'        => $this->request->getPost('status') ?? 'active',
            'capacity'      => $this->request->getPost('capacity') ?? 4,
            'amenities'     => $this->request->getPost('amenities') ?? [],
            'display_order' => $this->request->getPost('display_order') ?? 0,
        ]);

        if (! $result['success']) {
            return $this->jsonError('Không thể cập nhật sân.', 422, ['errors' => $result['errors']]);
        }

        $this->log('update_court', 'courts', "Updated court #{$id}");

        return $this->jsonSuccess('Cập nhật sân thành công.');
    }

    public function delete(int $id)
    {
        $this->courts->delete($id);
        $this->log('delete_court', 'courts', "Deleted court #{$id}");

        return $this->jsonSuccess('Xóa sân thành công.');
    }

    public function images(int $id)
    {
        $court = $this->courts->find($id);
        if (! $court) {
            return redirect()->to('admin/courts')->with('error', 'Không tìm thấy sân.');
        }

        return view('admin/courts/images', ['title' => 'Ảnh Sân: ' . $court['name'], 'court' => $court]);
    }

    public function uploadImages(int $id)
    {
        $files = $this->request->getFileMultiple('images');
        if (! $files) {
            return $this->jsonError('Chưa có ảnh nào được tải lên.');
        }

        $uploaded = $this->courts->addImages($id, $files);
        $this->log('upload_court_images', 'courts', 'Uploaded ' . count($uploaded) . " image(s) for court #{$id}");

        return $this->jsonSuccess(count($uploaded) . ' ảnh đã được tải lên thành công.', ['court' => $this->courts->find($id)]);
    }

    public function deleteImage(int $imageId)
    {
        $this->courts->deleteImage($imageId);

        return $this->jsonSuccess('Đã xóa ảnh.');
    }

    public function setPrimaryImage(int $imageId)
    {
        $courtId = (int) $this->request->getPost('court_id');
        $this->courts->setPrimaryImage($courtId, $imageId);

        return $this->jsonSuccess('Đã cập nhật ảnh chính.');
    }
}
