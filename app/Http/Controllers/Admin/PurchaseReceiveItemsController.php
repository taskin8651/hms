<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyPurchaseReceiveItemRequest;
use App\Http\Requests\StorePurchaseReceiveItemRequest;
use App\Http\Requests\UpdatePurchaseReceiveItemRequest;
use App\Models\ItemMasterInventory;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseReceife;
use App\Models\PurchaseReceiveItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PurchaseReceiveItemsController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('purchase_receive_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseReceiveItems = PurchaseReceiveItem::with(['purchase_receive', 'purchase_order_item', 'item'])->get();

        return view('admin.purchaseReceiveItems.index', compact('purchaseReceiveItems'));
    }

    public function create()
    {
        abort_if(Gate::denies('purchase_receive_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchase_receives = PurchaseReceife::pluck('receive_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $purchase_order_items = PurchaseOrderItem::pluck('quantity', 'id')->prepend(trans('global.pleaseSelect'), '');

        $items = ItemMasterInventory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.purchaseReceiveItems.create', compact('items', 'purchase_order_items', 'purchase_receives'));
    }

    public function store(StorePurchaseReceiveItemRequest $request)
    {
        $purchaseReceiveItem = PurchaseReceiveItem::create($request->all());

        return redirect()->route('admin.purchase-receive-items.index');
    }

    public function edit(PurchaseReceiveItem $purchaseReceiveItem)
    {
        abort_if(Gate::denies('purchase_receive_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchase_receives = PurchaseReceife::pluck('receive_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $purchase_order_items = PurchaseOrderItem::pluck('quantity', 'id')->prepend(trans('global.pleaseSelect'), '');

        $items = ItemMasterInventory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $purchaseReceiveItem->load('purchase_receive', 'purchase_order_item', 'item');

        return view('admin.purchaseReceiveItems.edit', compact('items', 'purchaseReceiveItem', 'purchase_order_items', 'purchase_receives'));
    }

    public function update(UpdatePurchaseReceiveItemRequest $request, PurchaseReceiveItem $purchaseReceiveItem)
    {
        $purchaseReceiveItem->update($request->all());

        return redirect()->route('admin.purchase-receive-items.index');
    }

    public function show(PurchaseReceiveItem $purchaseReceiveItem)
    {
        abort_if(Gate::denies('purchase_receive_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseReceiveItem->load('purchase_receive', 'purchase_order_item', 'item');

        return view('admin.purchaseReceiveItems.show', compact('purchaseReceiveItem'));
    }

    public function destroy(PurchaseReceiveItem $purchaseReceiveItem)
    {
        abort_if(Gate::denies('purchase_receive_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseReceiveItem->delete();

        return back();
    }

    public function massDestroy(MassDestroyPurchaseReceiveItemRequest $request)
    {
        $purchaseReceiveItems = PurchaseReceiveItem::find(request('ids'));

        foreach ($purchaseReceiveItems as $purchaseReceiveItem) {
            $purchaseReceiveItem->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
