<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabTest extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'lab_tests';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const SAMPLE_TYPE_SELECT = [
        'blood' => 'Blood',
        'urine' => 'Urine',
        'stool' => 'Stool',
        'etc'   => 'Etc',
    ];

    protected $fillable = [
        'category_id',
        'name',
        'code',
        'price',
        'sample_type',
        'instructions',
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
        return $this->belongsTo(LabTestCategory::class, 'category_id');
    }
}
