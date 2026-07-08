<?php

namespace App\Models;

use CodeIgniter\Model;

class CourtModel extends Model
{
    protected $table            = 'courts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields = [
        'name', 'court_number', 'description', 'type', 'status',
        'capacity', 'amenities', 'display_order',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name'         => 'required|max_length[150]',
        'court_number' => 'required|max_length[20]|is_unique[courts.court_number,id,{id}]',
        'type'         => 'permit_empty|in_list[indoor,outdoor]',
        'status'       => 'permit_empty|in_list[active,maintenance,disabled]',
        'capacity'     => 'permit_empty|integer|greater_than[0]',
    ];

    protected const AMENITY_LIST = [
        'parking', 'toilet', 'shower', 'air_conditioner', 'drinking_water', 'locker',
    ];

    public static function availableAmenities(): array
    {
        return self::AMENITY_LIST;
    }

    protected $beforeInsert = ['encodeAmenities'];
    protected $beforeUpdate = ['encodeAmenities'];
    protected $afterFind    = ['decodeAmenities'];

    protected function encodeAmenities(array $data): array
    {
        if (isset($data['data']['amenities']) && is_array($data['data']['amenities'])) {
            $data['data']['amenities'] = json_encode(array_values($data['data']['amenities']));
        }

        return $data;
    }

    protected function decodeAmenities(array $data): array
    {
        if (isset($data['data']) && is_array($data['data'])) {
            if (array_key_exists('amenities', $data['data'])) {
                $data['data']['amenities'] = json_decode((string) $data['data']['amenities'], true) ?: [];
            } else {
                foreach ($data['data'] as $index => $row) {
                    if (is_array($row) && array_key_exists('amenities', $row)) {
                        $data['data'][$index]['amenities'] = json_decode((string) $row['amenities'], true) ?: [];
                    }
                }
            }
        }

        return $data;
    }
}
