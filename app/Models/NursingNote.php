<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NursingNote extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'nursing_notes';

    protected $dates = [
        'recorded_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'admission_id',
        'recorded_at',
        'bp',
        'pulse',
        'temperature',
        'spo_2',
        'respiration_rate',
        'notes',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class, 'admission_id');
    }

    public function getRecordedAtAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('panel.date_format') . ' ' . config('panel.time_format')) : null;
    }

    public function setRecordedAtAttribute($value)
    {
        $this->attributes['recorded_at'] = $value ? Carbon::createFromFormat(config('panel.date_format') . ' ' . config('panel.time_format'), $value)->format('Y-m-d H:i:s') : null;
    }
}
