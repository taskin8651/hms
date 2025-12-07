<?php

namespace App\Http\Requests;

use App\Models\RadiologyOrderItem;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateRadiologyOrderItemRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('radiology_order_item_edit');
    }

    public function rules()
    {
        return [];
    }
}
