<?php

namespace App\Http\Requests;

use App\Models\InventoryItemIssue;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreInventoryItemIssueRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('inventory_item_issue_create');
    }

    public function rules()
    {
        return [
            'issue_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
