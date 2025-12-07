<?php

namespace App\Http\Requests;

use App\Models\InventoryItemIssueDetail;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateInventoryItemIssueDetailRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('inventory_item_issue_detail_edit');
    }

    public function rules()
    {
        return [
            'issued_qty' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
        ];
    }
}
