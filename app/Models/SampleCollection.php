<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SampleCollection extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'sample_collections';

    protected $dates = [
        'collected_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'test_order_item_id',
        'collected_by_id',
        'collected_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function test_order_item()
    {
        return $this->belongsTo(TestOrderItem::class, 'test_order_item_id');
    }

    public function collected_by()
    {
        return $this->belongsTo(User::class, 'collected_by_id');
    }

    public function getCollectedAtAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('panel.date_format') . ' ' . config('panel.time_format')) : null;
    }

    public function setCollectedAtAttribute($value)
    {
        $this->attributes['collected_at'] = $value ? Carbon::createFromFormat(config('panel.date_format') . ' ' . config('panel.time_format'), $value)->format('Y-m-d H:i:s') : null;
    }
}
