<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestResultDetail extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'test_result_details';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'test_result_id',
        'parameter_id',
        'result_value',
        'remarks',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function test_result()
    {
        return $this->belongsTo(TestResultEntry::class, 'test_result_id');
    }

    public function parameter()
    {
        return $this->belongsTo(LabParameter::class, 'parameter_id');
    }
}
