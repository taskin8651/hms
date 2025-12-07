<?php

namespace App\Http\Requests;

use App\Models\PurchaseReceiveItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StorePurchaseReceiveItemRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('purchase_receive_item_create');
    }

    public function rules()
    {
        return [
            'received_qty' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'batch_number' => [
                'string',
                'nullable',
            ],
            'expiry_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
