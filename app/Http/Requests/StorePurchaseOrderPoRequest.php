<?php

namespace App\Http\Requests;

use App\Models\PurchaseOrderPo;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StorePurchaseOrderPoRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('purchase_order_po_create');
    }

    public function rules()
    {
        return [
            'order_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
            'expected_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
