<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyPurchaseReceifeRequest;
use App\Http\Requests\StorePurchaseReceifeRequest;
use App\Http\Requests\UpdatePurchaseReceifeRequest;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseReceife;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PurchaseReceiveController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('purchase_receife_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseReceives = PurchaseReceife::with(['purchase_order'])->get();

        return view('admin.purchaseReceives.index', compact('purchaseReceives'));
    }

    public function create()
    {
        abort_if(Gate::denies('purchase_receife_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchase_orders = PurchaseOrderItem::pluck('quantity', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.purchaseReceives.create', compact('purchase_orders'));
    }

    public function store(StorePurchaseReceifeRequest $request)
    {
        $purchaseReceife = PurchaseReceife::create($request->all());

        return redirect()->route('admin.purchase-receives.index');
    }

    public function edit(PurchaseReceife $purchaseReceife)
    {
        abort_if(Gate::denies('purchase_receife_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchase_orders = PurchaseOrderItem::pluck('quantity', 'id')->prepend(trans('global.pleaseSelect'), '');

        $purchaseReceife->load('purchase_order');

        return view('admin.purchaseReceives.edit', compact('purchaseReceife', 'purchase_orders'));
    }

    public function update(UpdatePurchaseReceifeRequest $request, PurchaseReceife $purchaseReceife)
    {
        $purchaseReceife->update($request->all());

        return redirect()->route('admin.purchase-receives.index');
    }

    public function show(PurchaseReceife $purchaseReceife)
    {
        abort_if(Gate::denies('purchase_receife_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseReceife->load('purchase_order');

        return view('admin.purchaseReceives.show', compact('purchaseReceife'));
    }

    public function destroy(PurchaseReceife $purchaseReceife)
    {
        abort_if(Gate::denies('purchase_receife_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseReceife->delete();

        return back();
    }

    public function massDestroy(MassDestroyPurchaseReceifeRequest $request)
    {
        $purchaseReceives = PurchaseReceife::find(request('ids'));

        foreach ($purchaseReceives as $purchaseReceife) {
            $purchaseReceife->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
