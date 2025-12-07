<?php

namespace App\Http\Requests;

use App\Models\RadiologyReportDetail;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateRadiologyReportDetailRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('radiology_report_detail_edit');
    }

    public function rules()
    {
        return [
            'title' => [
                'string',
                'nullable',
            ],
        ];
    }
}
