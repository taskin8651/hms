<?php

namespace App\Http\Requests;

use App\Models\SupplierVendorMaster;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreSupplierVendorMasterRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('supplier_vendor_master_create');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'nullable',
            ],
            'contact_person' => [
                'string',
                'nullable',
            ],
            'phone' => [
                'string',
                'nullable',
            ],
            'email' => [
                'string',
                'nullable',
            ],
            'gst_number' => [
                'string',
                'nullable',
            ],
        ];
    }
}
