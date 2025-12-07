<?php

namespace App\Http\Requests;

use App\Models\InventoryStockAdjustment;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreInventoryStockAdjustmentRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('inventory_stock_adjustment_create');
    }

    public function rules()
    {
        return [
            'qty' => [
                'string',
                'nullable',
            ],
            'adjusted_at' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
