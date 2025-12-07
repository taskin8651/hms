<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyPurchaseOrderPoRequest;
use App\Http\Requests\StorePurchaseOrderPoRequest;
use App\Http\Requests\UpdatePurchaseOrderPoRequest;
use App\Models\PurchaseOrderPo;
use App\Models\SupplierVendorMaster;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PurchaseOrderPoController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('purchase_order_po_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseOrderPos = PurchaseOrderPo::with(['supplier'])->get();

        return view('admin.purchaseOrderPos.index', compact('purchaseOrderPos'));
    }

    public function create()
    {
        abort_if(Gate::denies('purchase_order_po_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $suppliers = SupplierVendorMaster::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.purchaseOrderPos.create', compact('suppliers'));
    }

    public function store(StorePurchaseOrderPoRequest $request)
    {
        $purchaseOrderPo = PurchaseOrderPo::create($request->all());

        return redirect()->route('admin.purchase-order-pos.index');
    }

    public function edit(PurchaseOrderPo $purchaseOrderPo)
    {
        abort_if(Gate::denies('purchase_order_po_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $suppliers = SupplierVendorMaster::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $purchaseOrderPo->load('supplier');

        return view('admin.purchaseOrderPos.edit', compact('purchaseOrderPo', 'suppliers'));
    }

    public function update(UpdatePurchaseOrderPoRequest $request, PurchaseOrderPo $purchaseOrderPo)
    {
        $purchaseOrderPo->update($request->all());

        return redirect()->route('admin.purchase-order-pos.index');
    }

    public function show(PurchaseOrderPo $purchaseOrderPo)
    {
        abort_if(Gate::denies('purchase_order_po_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseOrderPo->load('supplier');

        return view('admin.purchaseOrderPos.show', compact('purchaseOrderPo'));
    }

    public function destroy(PurchaseOrderPo $purchaseOrderPo)
    {
        abort_if(Gate::denies('purchase_order_po_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseOrderPo->delete();

        return back();
    }

    public function massDestroy(MassDestroyPurchaseOrderPoRequest $request)
    {
        $purchaseOrderPos = PurchaseOrderPo::find(request('ids'));

        foreach ($purchaseOrderPos as $purchaseOrderPo) {
            $purchaseOrderPo->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
