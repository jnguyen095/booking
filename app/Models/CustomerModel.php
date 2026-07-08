<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Guest customers. No login is required - a customer record is created or
 * reused automatically based on the unique phone number (Business Rule #3).
 */
class CustomerModel extends Model
{
    protected $table            = 'customers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields = [
        'name', 'phone', 'email', 'notes', 'is_blacklisted', 'blacklist_reason',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name'  => 'required|max_length[150]',
        'phone' => 'required|max_length[20]|regex_match[/^[0-9+\-\s()]{6,20}$/]',
        'email' => 'permit_empty|valid_email|max_length[150]',
    ];

    /**
     * Finds a customer by phone number, ignoring soft-deleted records.
     */
    public function findByPhone(string $phone): ?array
    {
        return $this->where('phone', $phone)->first();
    }
}
