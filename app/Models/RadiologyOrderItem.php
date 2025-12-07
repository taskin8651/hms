<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RadiologyOrderItem extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'radiology_order_items';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const STATUS_SELECT = [
        'pending'   => 'Pending',
        'completed' => 'Completed',
    ];

    protected $fillable = [
        'radiology_order_id',
        'test_id',
        'price',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function radiology_order()
    {
        return $this->belongsTo(RadiologyOrder::class, 'radiology_order_id');
    }

    public function test()
    {
        return $this->belongsTo(RadiologyTest::class, 'test_id');
    }
}
