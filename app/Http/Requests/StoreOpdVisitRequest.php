<?php

namespace App\Http\Requests;

use App\Models\OpdVisit;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreOpdVisitRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('opd_visit_create');
    }

    public function rules()
    {
        return [
            'visit_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
            'vitals' => [
                'string',
                'nullable',
            ],
            'followup_date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
        ];
    }
}
