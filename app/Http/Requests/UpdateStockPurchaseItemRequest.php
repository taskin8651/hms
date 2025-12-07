<?php

namespace App\Http\Requests;

use App\Models\StockPurchaseItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateStockPurchaseItemRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('stock_purchase_item_edit');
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
            'expiry_date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'batch_no' => [
                'string',
                'nullable',
            ],
        ];
    }
}
