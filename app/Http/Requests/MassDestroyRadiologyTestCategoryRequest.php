<?php

namespace App\Http\Requests;

use App\Models\RadiologyTestCategory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyRadiologyTestCategoryRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('radiology_test_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:radiology_test_categories,id',
        ];
    }
}
