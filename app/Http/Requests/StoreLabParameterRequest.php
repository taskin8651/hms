<?php

namespace App\Http\Requests;

use App\Models\LabParameter;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreLabParameterRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('lab_parameter_create');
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
