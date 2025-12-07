<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabParameter extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'lab_parameters';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const UNIT_SELECT = [
        'mg/dL' => 'mg/dL',
        '%'     => '%',
        'etc'   => 'etc',
    ];

    protected $fillable = [
        'test_id',
        'name',
        'unit',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function test()
    {
        return $this->belongsTo(LabTest::class, 'test_id');
    }
}
