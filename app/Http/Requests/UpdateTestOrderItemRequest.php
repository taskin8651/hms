<?php

namespace App\Http\Requests;

use App\Models\TestOrderItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateTestOrderItemRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('test_order_item_edit');
    }

    public function rules()
    {
        return [];
    }
}
