<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemMasterInventory extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'item_master_inventories';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const UNIT_SELECT = [
        'pcs'   => 'pcs',
        'box'   => 'box',
        'ml'    => 'ml',
        'strip' => 'strip',
        'etc'   => 'etc',
    ];

    protected $fillable = [
        'category_id',
        'name',
        'code',
        'unit',
        'reorder_level',
        'description',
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
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }
}
