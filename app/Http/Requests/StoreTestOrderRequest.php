<?php

namespace App\Http\Requests;

use App\Models\TestOrder;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreTestOrderRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('test_order_create');
    }

    public function rules()
    {
        return [
            'order_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
