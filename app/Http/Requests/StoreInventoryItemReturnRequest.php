<?php

namespace App\Http\Requests;

use App\Models\InventoryItemReturn;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreInventoryItemReturnRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('inventory_item_return_create');
    }

    public function rules()
    {
        return [
            'returned_qty' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'return_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
