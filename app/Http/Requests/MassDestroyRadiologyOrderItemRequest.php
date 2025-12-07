<?php

namespace App\Http\Requests;

use App\Models\RadiologyOrderItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyRadiologyOrderItemRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('radiology_order_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:radiology_order_items,id',
        ];
    }
}
