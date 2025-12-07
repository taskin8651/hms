<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockLedger extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'stock_ledgers';

    public const TRANSACTION_TYPE_SELECT = [
        'IN'  => 'IN',
        'OUT' => 'OUT',
    ];

    protected $dates = [
        'date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const REFERENCE_TYPE_SELECT = [
        'GRN'    => 'GRN',
        'Issue'  => 'Issue',
        'Return' => 'Return',
    ];

    protected $fillable = [
        'item_id',
        'transaction_type',
        'reference_type',
        'reference',
        'qty',
        'balance_qty',
        'date',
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

    public function getDateAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('panel.date_format') . ' ' . config('panel.time_format')) : null;
    }

    public function setDateAttribute($value)
    {
        $this->attributes['date'] = $value ? Carbon::createFromFormat(config('panel.date_format') . ' ' . config('panel.time_format'), $value)->format('Y-m-d H:i:s') : null;
    }
}
