<?php

namespace App\Http\Requests;

use App\Models\InventoryItemReturn;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyInventoryItemReturnRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('inventory_item_return_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:inventory_item_returns,id',
        ];
    }
}
