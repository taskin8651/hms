<?php

namespace App\Http\Requests;

use App\Models\StockPurchaseItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyStockPurchaseItemRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('stock_purchase_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:stock_purchase_items,id',
        ];
    }
}
