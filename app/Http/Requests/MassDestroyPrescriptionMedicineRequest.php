<?php

namespace App\Http\Requests;

use App\Models\PrescriptionMedicine;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyPrescriptionMedicineRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('prescription_medicine_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:prescription_medicines,id',
        ];
    }
}
