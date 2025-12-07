<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseReceiveItemRequest;
use App\Http\Requests\UpdatePurchaseReceiveItemRequest;
use App\Http\Resources\Admin\PurchaseReceiveItemResource;
use App\Models\PurchaseReceiveItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PurchaseReceiveItemsApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('purchase_receive_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PurchaseReceiveItemResource(PurchaseReceiveItem::with(['purchase_receive', 'purchase_order_item', 'item'])->get());
    }

    public function store(StorePurchaseReceiveItemRequest $request)
    {
        $purchaseReceiveItem = PurchaseReceiveItem::create($request->all());

        return (new PurchaseReceiveItemResource($purchaseReceiveItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(PurchaseReceiveItem $purchaseReceiveItem)
    {
        abort_if(Gate::denies('purchase_receive_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PurchaseReceiveItemResource($purchaseReceiveItem->load(['purchase_receive', 'purchase_order_item', 'item']));
    }

    public function update(UpdatePurchaseReceiveItemRequest $request, PurchaseReceiveItem $purchaseReceiveItem)
    {
        $purchaseReceiveItem->update($request->all());

        return (new PurchaseReceiveItemResource($purchaseReceiveItem))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(PurchaseReceiveItem $purchaseReceiveItem)
    {
        abort_if(Gate::denies('purchase_receive_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseReceiveItem->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
