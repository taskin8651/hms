<?php

namespace App\Http\Requests;

use App\Models\LabParameter;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyLabParameterRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('lab_parameter_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:lab_parameters,id',
        ];
    }
}
