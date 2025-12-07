<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryStockAdjustment extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'inventory_stock_adjustments';

    protected $dates = [
        'adjusted_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const ADJUSTMENT_TYPE_SELECT = [
        'Increase' => 'Increase',
        'Decrease' => 'Decrease',
    ];

    protected $fillable = [
        'item_id',
        'adjustment_type',
        'qty',
        'reason',
        'adjusted_by_id',
        'adjusted_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function item()
    {
        return $this->belongsTo(ItemMasterInventory::class, 'item_id');
    }

    public function adjusted_by()
    {
        return $this->belongsTo(User::class, 'adjusted_by_id');
    }

    public function getAdjustedAtAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('panel.date_format') . ' ' . config('panel.time_format')) : null;
    }

    public function setAdjustedAtAttribute($value)
    {
        $this->attributes['adjusted_at'] = $value ? Carbon::createFromFormat(config('panel.date_format') . ' ' . config('panel.time_format'), $value)->format('Y-m-d H:i:s') : null;
    }
}
