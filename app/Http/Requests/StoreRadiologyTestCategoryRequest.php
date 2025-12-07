<?php

namespace App\Http\Requests;

use App\Models\RadiologyTestCategory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreRadiologyTestCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('radiology_test_category_create');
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
