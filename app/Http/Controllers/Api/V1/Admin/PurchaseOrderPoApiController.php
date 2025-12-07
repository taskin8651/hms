<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseOrderPoRequest;
use App\Http\Requests\UpdatePurchaseOrderPoRequest;
use App\Http\Resources\Admin\PurchaseOrderPoResource;
use App\Models\PurchaseOrderPo;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PurchaseOrderPoApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('purchase_order_po_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PurchaseOrderPoResource(PurchaseOrderPo::with(['supplier'])->get());
    }

    public function store(StorePurchaseOrderPoRequest $request)
    {
        $purchaseOrderPo = PurchaseOrderPo::create($request->all());

        return (new PurchaseOrderPoResource($purchaseOrderPo))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(PurchaseOrderPo $purchaseOrderPo)
    {
        abort_if(Gate::denies('purchase_order_po_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PurchaseOrderPoResource($purchaseOrderPo->load(['supplier']));
    }

    public function update(UpdatePurchaseOrderPoRequest $request, PurchaseOrderPo $purchaseOrderPo)
    {
        $purchaseOrderPo->update($request->all());

        return (new PurchaseOrderPoResource($purchaseOrderPo))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(PurchaseOrderPo $purchaseOrderPo)
    {
        abort_if(Gate::denies('purchase_order_po_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseOrderPo->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
