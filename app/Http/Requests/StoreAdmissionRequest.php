<?php

namespace App\Http\Requests;

use App\Models\Admission;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreAdmissionRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('admission_create');
    }

    public function rules()
    {
        return [
            'admission_date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'discharge_date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
        ];
    }
}
