<?php

namespace App\Http\Requests;

use App\Models\IpdBill;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreIpdBillRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('ipd_bill_create');
    }

    public function rules()
    {
        return [
            'bill_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
            'total_amount' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'discount' => [
                'string',
                'nullable',
            ],
            'paid_amount' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
        ];
    }
}
