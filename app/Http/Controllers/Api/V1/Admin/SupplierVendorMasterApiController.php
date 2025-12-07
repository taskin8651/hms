<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSupplierVendorMasterRequest;
use App\Http\Requests\UpdateSupplierVendorMasterRequest;
use App\Http\Resources\Admin\SupplierVendorMasterResource;
use App\Models\SupplierVendorMaster;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SupplierVendorMasterApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('supplier_vendor_master_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new SupplierVendorMasterResource(SupplierVendorMaster::all());
    }

    public function store(StoreSupplierVendorMasterRequest $request)
    {
        $supplierVendorMaster = SupplierVendorMaster::create($request->all());

        return (new SupplierVendorMasterResource($supplierVendorMaster))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(SupplierVendorMaster $supplierVendorMaster)
    {
        abort_if(Gate::denies('supplier_vendor_master_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new SupplierVendorMasterResource($supplierVendorMaster);
    }

    public function update(UpdateSupplierVendorMasterRequest $request, SupplierVendorMaster $supplierVendorMaster)
    {
        $supplierVendorMaster->update($request->all());

        return (new SupplierVendorMasterResource($supplierVendorMaster))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(SupplierVendorMaster $supplierVendorMaster)
    {
        abort_if(Gate::denies('supplier_vendor_master_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $supplierVendorMaster->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
