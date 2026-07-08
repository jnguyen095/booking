<?php

namespace App\Models;

use CodeIgniter\Model;

class CourtImageModel extends Model
{
    protected $table            = 'court_images';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'court_id', 'image_path', 'is_primary', 'sort_order',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'court_id'   => 'required|integer',
        'image_path' => 'required|max_length[255]',
    ];
}
