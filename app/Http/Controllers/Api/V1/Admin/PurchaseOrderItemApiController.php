<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseOrderItemRequest;
use App\Http\Requests\UpdatePurchaseOrderItemRequest;
use App\Http\Resources\Admin\PurchaseOrderItemResource;
use App\Models\PurchaseOrderItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PurchaseOrderItemApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('purchase_order_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PurchaseOrderItemResource(PurchaseOrderItem::with(['purchase_order', 'item'])->get());
    }

    public function store(StorePurchaseOrderItemRequest $request)
    {
        $purchaseOrderItem = PurchaseOrderItem::create($request->all());

        return (new PurchaseOrderItemResource($purchaseOrderItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(PurchaseOrderItem $purchaseOrderItem)
    {
        abort_if(Gate::denies('purchase_order_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PurchaseOrderItemResource($purchaseOrderItem->load(['purchase_order', 'item']));
    }

    public function update(UpdatePurchaseOrderItemRequest $request, PurchaseOrderItem $purchaseOrderItem)
    {
        $purchaseOrderItem->update($request->all());

        return (new PurchaseOrderItemResource($purchaseOrderItem))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(PurchaseOrderItem $purchaseOrderItem)
    {
        abort_if(Gate::denies('purchase_order_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseOrderItem->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
