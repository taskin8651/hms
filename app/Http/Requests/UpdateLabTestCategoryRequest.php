<?php

namespace App\Http\Requests;

use App\Models\LabTestCategory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateLabTestCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('lab_test_category_edit');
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
