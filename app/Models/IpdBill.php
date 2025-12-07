<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IpdBill extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'ipd_bills';

    protected $dates = [
        'bill_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const PAYMENT_METHOD_SELECT = [
        'Cash' => 'Cash',
        'card' => 'Card',
        'upi'  => 'UPI',
    ];

    protected $fillable = [
        'ipd_id',
        'patient_id',
        'bill_date',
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

    public function ipd()
    {
        return $this->belongsTo(Admission::class, 'ipd_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function getBillDateAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('panel.date_format') . ' ' . config('panel.time_format')) : null;
    }

    public function setBillDateAttribute($value)
    {
        $this->attributes['bill_date'] = $value ? Carbon::createFromFormat(config('panel.date_format') . ' ' . config('panel.time_format'), $value)->format('Y-m-d H:i:s') : null;
    }
}
