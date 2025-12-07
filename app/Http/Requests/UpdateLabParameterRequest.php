<?php

namespace App\Http\Requests;

use App\Models\LabParameter;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateLabParameterRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('lab_parameter_edit');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'nullable',
            ],
        ];
    }
}
