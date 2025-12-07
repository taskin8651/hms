<?php

namespace App\Http\Requests;

use App\Models\LabParameterRange;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreLabParameterRangeRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('lab_parameter_range_create');
    }

    public function rules()
    {
        return [
            'min_value' => [
                'numeric',
            ],
            'max_value' => [
                'numeric',
            ],
        ];
    }
}
