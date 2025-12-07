<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'medicines';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const STATUS_SELECT = [
        'enable'  => 'Enable',
        'disable' => 'Disable',
    ];

    public const MEDICINE_TYPE_SELECT = [
        'tablet'    => 'Tablet',
        'syrup'     => 'Syrup',
        'injection' => 'Injection',
        'others'    => 'Others',
    ];

    protected $fillable = [
        'category_id',
        'name',
        'medicine_type',
        'strength',
        'price',
        'stock',
        'reorder_level',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function category()
    {
        return $this->belongsTo(MedicineCategory::class, 'category_id');
    }
}
