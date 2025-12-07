<?php

namespace App\Http\Requests;

use App\Models\RadiologysReport;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreRadiologysReportRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('radiologys_report_create');
    }

    public function rules()
    {
        return [
            'report_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
