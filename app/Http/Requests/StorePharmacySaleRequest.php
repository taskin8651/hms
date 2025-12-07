<?php

namespace App\Http\Requests;

use App\Models\PharmacySale;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StorePharmacySaleRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('pharmacy_sale_create');
    }

    public function rules()
    {
        return [
            'sale_no' => [
                'string',
                'nullable',
            ],
            'sale_date' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
