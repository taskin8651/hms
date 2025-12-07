<?php

namespace App\Http\Requests;

use App\Models\PurchaseReceife;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StorePurchaseReceifeRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('purchase_receife_create');
    }

    public function rules()
    {
        return [
            'receive_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
            'received_by' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
