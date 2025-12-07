<?php

namespace App\Http\Requests;

use App\Models\RadiologyOrder;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreRadiologyOrderRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('radiology_order_create');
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
