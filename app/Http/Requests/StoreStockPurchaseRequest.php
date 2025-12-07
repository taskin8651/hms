<?php

namespace App\Http\Requests;

use App\Models\StockPurchase;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreStockPurchaseRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('stock_purchase_create');
    }

    public function rules()
    {
        return [
            'invoice_no' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'supplier_name' => [
                'string',
                'nullable',
            ],
            'purchase_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
            'total_amount' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
        ];
    }
}
