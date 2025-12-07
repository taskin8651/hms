<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IpdBillItem extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'ipd_bill_items';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'ipd_bill_id',
        'billing_item_id',
        'quantity',
        'price',
        'total',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function ipd_bill()
    {
        return $this->belongsTo(IpdBill::class, 'ipd_bill_id');
    }

    public function billing_item()
    {
        return $this->belongsTo(BillingItem::class, 'billing_item_id');
    }
}
