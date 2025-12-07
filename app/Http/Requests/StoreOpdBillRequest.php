<?php

namespace App\Http\Requests;

use App\Models\OpdBill;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreOpdBillRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('opd_bill_create');
    }

    public function rules()
    {
        return [
            'bill_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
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
