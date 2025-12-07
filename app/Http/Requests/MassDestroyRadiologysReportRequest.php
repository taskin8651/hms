<?php

namespace App\Http\Requests;

use App\Models\RadiologysReport;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyRadiologysReportRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('radiologys_report_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:radiologys_reports,id',
        ];
    }
}
