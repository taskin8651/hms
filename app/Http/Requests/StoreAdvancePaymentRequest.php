<?php

namespace App\Http\Requests;

use App\Models\AdvancePayment;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreAdvancePaymentRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('advance_payment_create');
    }

    public function rules()
    {
        return [
            'amount' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'payment_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
