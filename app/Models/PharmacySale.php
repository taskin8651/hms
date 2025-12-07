<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PharmacySale extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'pharmacy_sales';

    protected $dates = [
        'sale_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const PAYMENT_METHOD_SELECT = [
        'cash' => 'Cash',
        'card' => 'Card',
        'upi'  => 'UPI',
    ];

    protected $fillable = [
        'sale_no',
        'sale_date',
        'patient_id',
        'ipd_id',
        'total_amount',
        'discount',
        'paid_amount',
        'payment_method',
        'notes',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getSaleDateAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('panel.date_format') . ' ' . config('panel.time_format')) : null;
    }

    public function setSaleDateAttribute($value)
    {
        $this->attributes['sale_date'] = $value ? Carbon::createFromFormat(config('panel.date_format') . ' ' . config('panel.time_format'), $value)->format('Y-m-d H:i:s') : null;
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function ipd()
    {
        return $this->belongsTo(IpdBill::class, 'ipd_id');
    }
}
