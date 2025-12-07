<?php

namespace App\Http\Requests;

use App\Models\PharmacySale;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyPharmacySaleRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('pharmacy_sale_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:pharmacy_sales,id',
        ];
    }
}
