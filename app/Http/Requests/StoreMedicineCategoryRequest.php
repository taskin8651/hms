<?php

namespace App\Http\Requests;

use App\Models\MedicineCategory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreMedicineCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('medicine_category_create');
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
