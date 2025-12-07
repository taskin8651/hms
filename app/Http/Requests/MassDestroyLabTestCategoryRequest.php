<?php

namespace App\Http\Requests;

use App\Models\LabTestCategory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyLabTestCategoryRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('lab_test_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:lab_test_categories,id',
        ];
    }
}
