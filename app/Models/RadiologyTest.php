<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RadiologyTest extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'radiology_tests';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const MODALITY_SELECT = [
        'x-ray' => 'X-Ray',
        'CT'    => 'CT',
        'MRI'   => 'MRI',
        'USG'   => 'USG',
        'ECG'   => 'ECG',
        'Echo'  => 'Echo',
    ];

    protected $fillable = [
        'category_id',
        'name',
        'code',
        'price',
        'modality',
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
        return $this->belongsTo(RadiologyTestCategory::class, 'category_id');
    }
}
