<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockAdjustment extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'stock_adjustments';

    public const TYPE_SELECT = [
        'increase' => 'Increase',
        'decrease' => 'Decrease',
    ];

    protected $dates = [
        'adjusted_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'medicine_id',
        'type',
        'quantity',
        'reason',
        'adjusted_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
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
