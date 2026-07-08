<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Admin/manager accounts for the Admin Portal.
 */
class AdminModel extends Model
{
    protected $table            = 'admins';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields = [
        'username', 'password', 'name', 'email', 'role', 'status',
        'can_override_conflict', 'last_login_at', 'last_login_ip',
        'reset_token', 'reset_token_expires_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[100]|alpha_numeric',
        'password' => 'required|min_length[8]',
        'name'     => 'required|max_length[150]',
        'email'    => 'permit_empty|valid_email|max_length[150]',
        'role'     => 'required|in_list[super_admin,manager,staff]',
        'status'   => 'permit_empty|in_list[active,inactive]',
    ];

    protected $validationMessages = [
        'username' => [
            'is_unique' => 'This username is already taken.',
        ],
    ];
}
