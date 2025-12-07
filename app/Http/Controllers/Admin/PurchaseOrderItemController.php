<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyPurchaseOrderItemRequest;
use App\Http\Requests\StorePurchaseOrderItemRequest;
use App\Http\Requests\UpdatePurchaseOrderItemRequest;
use App\Models\ItemMasterInventory;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseOrderPo;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PurchaseOrderItemController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('purchase_order_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseOrderItems = PurchaseOrderItem::with(['purchase_order', 'item'])->get();

        return view('admin.purchaseOrderItems.index', compact('purchaseOrderItems'));
    }

    public function create()
    {
        abort_if(Gate::denies('purchase_order_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchase_orders = PurchaseOrderPo::pluck('order_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $items = ItemMasterInventory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.purchaseOrderItems.create', compact('items', 'purchase_orders'));
    }

    public function store(StorePurchaseOrderItemRequest $request)
    {
        $purchaseOrderItem = PurchaseOrderItem::create($request->all());

        return redirect()->route('admin.purchase-order-items.index');
    }

    public function edit(PurchaseOrderItem $purchaseOrderItem)
    {
        abort_if(Gate::denies('purchase_order_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchase_orders = PurchaseOrderPo::pluck('order_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $items = ItemMasterInventory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $purchaseOrderItem->load('purchase_order', 'item');

        return view('admin.purchaseOrderItems.edit', compact('items', 'purchaseOrderItem', 'purchase_orders'));
    }

    public function update(UpdatePurchaseOrderItemRequest $request, PurchaseOrderItem $purchaseOrderItem)
    {
        $purchaseOrderItem->update($request->all());

        return redirect()->route('admin.purchase-order-items.index');
    }

    public function show(PurchaseOrderItem $purchaseOrderItem)
    {
        abort_if(Gate::denies('purchase_order_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseOrderItem->load('purchase_order', 'item');

        return view('admin.purchaseOrderItems.show', compact('purchaseOrderItem'));
    }

    public function destroy(PurchaseOrderItem $purchaseOrderItem)
    {
        abort_if(Gate::denies('purchase_order_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseOrderItem->delete();

        return back();
    }

    public function massDestroy(MassDestroyPurchaseOrderItemRequest $request)
    {
        $purchaseOrderItems = PurchaseOrderItem::find(request('ids'));

        foreach ($purchaseOrderItems as $purchaseOrderItem) {
            $purchaseOrderItem->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
