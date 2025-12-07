<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrderItem extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'purchase_order_items';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'purchase_order_id',
        'item_id',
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

    public function purchase_order()
    {
        return $this->belongsTo(PurchaseOrderPo::class, 'purchase_order_id');
    }

    public function item()
    {
        return $this->belongsTo(ItemMasterInventory::class, 'item_id');
    }
}
