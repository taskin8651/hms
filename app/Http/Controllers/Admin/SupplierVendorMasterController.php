<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroySupplierVendorMasterRequest;
use App\Http\Requests\StoreSupplierVendorMasterRequest;
use App\Http\Requests\UpdateSupplierVendorMasterRequest;
use App\Models\SupplierVendorMaster;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SupplierVendorMasterController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('supplier_vendor_master_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $supplierVendorMasters = SupplierVendorMaster::all();

        return view('admin.supplierVendorMasters.index', compact('supplierVendorMasters'));
    }

    public function create()
    {
        abort_if(Gate::denies('supplier_vendor_master_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.supplierVendorMasters.create');
    }

    public function store(StoreSupplierVendorMasterRequest $request)
    {
        $supplierVendorMaster = SupplierVendorMaster::create($request->all());

        return redirect()->route('admin.supplier-vendor-masters.index');
    }

    public function edit(SupplierVendorMaster $supplierVendorMaster)
    {
        abort_if(Gate::denies('supplier_vendor_master_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.supplierVendorMasters.edit', compact('supplierVendorMaster'));
    }

    public function update(UpdateSupplierVendorMasterRequest $request, SupplierVendorMaster $supplierVendorMaster)
    {
        $supplierVendorMaster->update($request->all());

        return redirect()->route('admin.supplier-vendor-masters.index');
    }

    public function show(SupplierVendorMaster $supplierVendorMaster)
    {
        abort_if(Gate::denies('supplier_vendor_master_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.supplierVendorMasters.show', compact('supplierVendorMaster'));
    }

    public function destroy(SupplierVendorMaster $supplierVendorMaster)
    {
        abort_if(Gate::denies('supplier_vendor_master_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $supplierVendorMaster->delete();

        return back();
    }

    public function massDestroy(MassDestroySupplierVendorMasterRequest $request)
    {
        $supplierVendorMasters = SupplierVendorMaster::find(request('ids'));

        foreach ($supplierVendorMasters as $supplierVendorMaster) {
            $supplierVendorMaster->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
