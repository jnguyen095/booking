<?php

namespace App\Services;

use App\Models\CourtModel;
use App\Repositories\CourtImageRepository;
use App\Repositories\CourtRepository;
use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Module 3 - Court Management.
 */
class CourtService
{
    protected CourtRepository $courts;
    protected CourtImageRepository $images;
    protected ImageUploadService $uploader;

    public function __construct()
    {
        $this->courts   = new CourtRepository();
        $this->images   = new CourtImageRepository();
        $this->uploader = new ImageUploadService();
    }

    public function availableAmenities(): array
    {
        return CourtModel::availableAmenities();
    }

    public function find(int $id): ?array
    {
        $court = $this->courts->find($id);
        if ($court) {
            $court['images'] = $this->images->forCourt($id);
        }

        return $court;
    }

    public function all(bool $activeOnly = false): array
    {
        $courts = $this->courts->all($activeOnly);
        foreach ($courts as &$court) {
            $court['primary_image'] = $this->images->primaryForCourt((int) $court['id']);
        }

        return $courts;
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        return $this->courts->paginate($perPage, $filters);
    }

    public function create(array $data): array
    {
        $id = $this->courts->create($data);

        if (! $id) {
            return ['success' => false, 'errors' => $this->courts->errors()];
        }

        return ['success' => true, 'id' => $id];
    }

    public function update(int $id, array $data): array
    {
        $ok = $this->courts->update($id, $data);

        return $ok ? ['success' => true] : ['success' => false, 'errors' => $this->courts->errors()];
    }

    public function delete(int $id): bool
    {
        return $this->courts->delete($id);
    }

    /**
     * @param list<UploadedFile> $files
     */
    public function addImages(int $courtId, array $files): array
    {
        $uploaded = [];
        $hasPrimary = $this->images->primaryForCourt($courtId) !== null;

        foreach ($files as $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }

            $result = $this->uploader->uploadCourtImage($file);
            if (! $result['success']) {
                continue;
            }

            $imageId = $this->images->create([
                'court_id'   => $courtId,
                'image_path' => $result['path'],
                'is_primary' => $hasPrimary ? 0 : 1,
                'sort_order' => 0,
            ]);

            $hasPrimary = true;
            $uploaded[] = $imageId;
        }

        return $uploaded;
    }

    public function deleteImage(int $imageId): bool
    {
        $image = $this->images->find($imageId);
        if (! $image) {
            return false;
        }

        $this->uploader->delete($image['image_path']);

        return $this->images->delete($imageId);
    }

    public function setPrimaryImage(int $courtId, int $imageId): void
    {
        $this->images->unsetPrimaryForCourt($courtId);
        $this->images->setPrimary($imageId);
    }
}
