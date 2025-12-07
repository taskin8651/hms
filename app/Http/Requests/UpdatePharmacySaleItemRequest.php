<?php

namespace App\Http\Requests;

use App\Models\PharmacySaleItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdatePharmacySaleItemRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('pharmacy_sale_item_edit');
    }

    public function rules()
    {
        return [
            'batch_no' => [
                'string',
                'nullable',
            ],
            'quantity' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
        ];
    }
}
