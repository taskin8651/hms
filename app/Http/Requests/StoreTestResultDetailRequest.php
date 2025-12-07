<?php

namespace App\Http\Requests;

use App\Models\TestResultDetail;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreTestResultDetailRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('test_result_detail_create');
    }

    public function rules()
    {
        return [
            'result_value' => [
                'numeric',
            ],
        ];
    }
}
