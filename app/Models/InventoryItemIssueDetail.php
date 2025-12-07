<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItemIssueDetail extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'inventory_item_issue_details';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'item_issue_id',
        'item_id',
        'issued_qty',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function item_issue()
    {
        return $this->belongsTo(InventoryItemIssue::class, 'item_issue_id');
    }

    public function item()
    {
        return $this->belongsTo(ItemMasterInventory::class, 'item_id');
    }
}
