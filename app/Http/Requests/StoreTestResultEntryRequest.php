<?php

namespace App\Http\Requests;

use App\Models\TestResultEntry;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreTestResultEntryRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('test_result_entry_create');
    }

    public function rules()
    {
        return [
            'result_date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
        ];
    }
}
