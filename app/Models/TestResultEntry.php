<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestResultEntry extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'test_result_entries';

    protected $dates = [
        'result_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'test_order_item_id',
        'result_date',
        'notes',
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

    public function getResultDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setResultDateAttribute($value)
    {
        $this->attributes['result_date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }
}
