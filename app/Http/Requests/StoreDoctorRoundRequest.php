<?php

namespace App\Http\Requests;

use App\Models\DoctorRound;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreDoctorRoundRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('doctor_round_create');
    }

    public function rules()
    {
        return [
            'round_time' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
