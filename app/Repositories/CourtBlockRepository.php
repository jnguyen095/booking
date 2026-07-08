<?php

namespace App\Repositories;

use App\Models\CourtBlockModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\ConnectionInterface;

class CourtBlockRepository
{
    protected CourtBlockModel $model;
    protected ConnectionInterface|BaseConnection $db;

    public function __construct()
    {
        $this->model = new CourtBlockModel();
        $this->db    = db_connect();
    }

    public function find(int $id): ?array
    {
        return $this->model->find($id) ?: null;
    }

    public function findOverlapping(int $courtId, string $date, string $startTime, string $endTime): array
    {
        return $this->model->findOverlapping($courtId, $date, $startTime, $endTime);
    }

    /**
     * Locks and returns overlapping court blocks. MUST be called inside a transaction.
     */
    public function findOverlappingForUpdate(int $courtId, string $date, string $startTime, string $endTime): array
    {
        $sql = 'SELECT * FROM court_blocks
                WHERE court_id = ? AND booking_date = ? AND start_time < ? AND end_time > ?
                FOR UPDATE';

        return $this->db->query($sql, [$courtId, $date, $endTime, $startTime])->getResultArray();
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        $builder = $this->model
            ->select('court_blocks.*, courts.name as court_name')
            ->join('courts', 'courts.id = court_blocks.court_id')
            ->orderBy('court_blocks.booking_date', 'DESC');

        if (! empty($filters['court_id'])) {
            $builder->where('court_blocks.court_id', $filters['court_id']);
        }

        $data = $builder->paginate($perPage);

        return ['data' => $data, 'pager' => $this->model->pager];
    }

    public function forCourtAndDateRange(int $courtId, string $start, string $end): array
    {
        return $this->model->where('court_id', $courtId)
            ->where('booking_date >=', $start)
            ->where('booking_date <=', $end)
            ->findAll();
    }

    public function create(array $data): int|false
    {
        return $this->model->insert($data, true);
    }

    public function delete(int $id): bool
    {
        return $this->model->delete($id);
    }

    public function errors(): array
    {
        return $this->model->errors();
    }
}
