<?php

namespace App\Http\Requests;

use App\Models\OpdBill;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyOpdBillRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('opd_bill_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:opd_bills,id',
        ];
    }
}
