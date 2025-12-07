<?php

namespace App\Http\Requests;

use App\Models\PharmacySaleItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyPharmacySaleItemRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('pharmacy_sale_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:pharmacy_sale_items,id',
        ];
    }
}
