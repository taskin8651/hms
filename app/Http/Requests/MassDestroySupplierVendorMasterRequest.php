<?php

namespace App\Http\Requests;

use App\Models\SupplierVendorMaster;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroySupplierVendorMasterRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('supplier_vendor_master_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:supplier_vendor_masters,id',
        ];
    }
}
