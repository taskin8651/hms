<?php

namespace App\Http\Requests;

use App\Models\PrescriptionMedicine;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdatePrescriptionMedicineRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('prescription_medicine_edit');
    }

    public function rules()
    {
        return [
            'medicine_name' => [
                'string',
                'nullable',
            ],
            'dose' => [
                'string',
                'nullable',
            ],
            'frequency' => [
                'string',
                'nullable',
            ],
            'duration' => [
                'string',
                'nullable',
            ],
        ];
    }
}
