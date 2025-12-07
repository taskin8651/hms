<?php

namespace App\Http\Requests;

use App\Models\LabParameterRange;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyLabParameterRangeRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('lab_parameter_range_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:lab_parameter_ranges,id',
        ];
    }
}
