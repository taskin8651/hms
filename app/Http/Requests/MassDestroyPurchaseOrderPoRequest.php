<?php

namespace App\Http\Requests;

use App\Models\PurchaseOrderPo;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyPurchaseOrderPoRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('purchase_order_po_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:purchase_order_pos,id',
        ];
    }
}
