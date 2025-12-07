<?php

namespace App\Http\Requests;

use App\Models\LabTest;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreLabTestRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('lab_test_create');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'nullable',
            ],
            'code' => [
                'string',
                'nullable',
            ],
        ];
    }
}
