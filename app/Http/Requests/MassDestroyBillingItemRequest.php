<?php

namespace App\Http\Requests;

use App\Models\BillingItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyBillingItemRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('billing_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:billing_items,id',
        ];
    }
}
