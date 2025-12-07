<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItemIssue extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'inventory_item_issues';

    protected $dates = [
        'issue_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'issue_date',
        'issued_to',
        'issued_by_id',
        'remarks',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const ISSUED_TO_SELECT = [
        'Department' => 'Department',
        'IPD'        => 'IPD',
        'OT'         => 'OT',
        'Pharmacy'   => 'Pharmacy',
        'etc'        => 'etc',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getIssueDateAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('panel.date_format') . ' ' . config('panel.time_format')) : null;
    }

    public function setIssueDateAttribute($value)
    {
        $this->attributes['issue_date'] = $value ? Carbon::createFromFormat(config('panel.date_format') . ' ' . config('panel.time_format'), $value)->format('Y-m-d H:i:s') : null;
    }

    public function issued_by()
    {
        return $this->belongsTo(User::class, 'issued_by_id');
    }
}
