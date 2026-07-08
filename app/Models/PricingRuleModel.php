<?php

namespace App\Models;

use CodeIgniter\Model;

class PricingRuleModel extends Model
{
    protected $table            = 'pricing_rules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'court_id', 'name', 'day_type', 'custom_date', 'start_time', 'end_time',
        'price', 'priority', 'effective_date', 'expiration_date', 'status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'day_type'   => 'required|in_list[weekday,weekend,holiday,custom_date]',
        'start_time' => 'required',
        'end_time'   => 'required',
        'price'      => 'required|decimal|greater_than[0]',
        'status'     => 'permit_empty|in_list[active,inactive]',
    ];

    /**
     * Returns rules applicable to a court (including "all courts" rules) that
     * are active and within their effective/expiration window for the given date.
     */
    public function getApplicableRules(?int $courtId, string $date): array
    {
        $builder = $this->where('status', 'active')
            ->groupStart()
                ->where('court_id', $courtId)
                ->orGroupStart()
                    ->where('court_id', null)
                ->groupEnd()
            ->groupEnd()
            ->groupStart()
                ->where('effective_date IS NULL')
                ->orWhere('effective_date <=', $date)
            ->groupEnd()
            ->groupStart()
                ->where('expiration_date IS NULL')
                ->orWhere('expiration_date >=', $date)
            ->groupEnd()
            ->orderBy('priority', 'DESC');

        return $builder->findAll();
    }
}
