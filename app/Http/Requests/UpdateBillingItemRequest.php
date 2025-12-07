<?php

namespace App\Http\Requests;

use App\Models\BillingItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateBillingItemRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('billing_item_edit');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'nullable',
            ],
        ];
    }
}
