<?php

namespace App\Http\Requests;

use App\Models\AdvancePayment;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyAdvancePaymentRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('advance_payment_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:advance_payments,id',
        ];
    }
}
