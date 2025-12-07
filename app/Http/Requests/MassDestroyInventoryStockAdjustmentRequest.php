<?php

namespace App\Http\Requests;

use App\Models\InventoryStockAdjustment;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyInventoryStockAdjustmentRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('inventory_stock_adjustment_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:inventory_stock_adjustments,id',
        ];
    }
}
