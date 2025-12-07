<?php

namespace App\Http\Requests;

use App\Models\PurchaseOrderItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StorePurchaseOrderItemRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('purchase_order_item_create');
    }

    public function rules()
    {
        return [
            'quantity' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
        ];
    }
}
