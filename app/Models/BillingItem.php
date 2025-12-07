<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillingItem extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'billing_items';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const STATUS_SELECT = [
        'enable'  => 'Enable',
        'disable' => 'Disable',
    ];

    protected $fillable = [
        'name',
        'description',
        'charge_type',
        'price',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const CHARGE_TYPE_SELECT = [
        'Service'      => 'Service',
        'Procedure'    => 'Procedure',
        'Consultation' => 'Consultation',
        'Room'         => 'Room',
        'Pharmacy'     => 'Pharmacy',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
