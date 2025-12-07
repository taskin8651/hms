<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseReceifeRequest;
use App\Http\Requests\UpdatePurchaseReceifeRequest;
use App\Http\Resources\Admin\PurchaseReceifeResource;
use App\Models\PurchaseReceife;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PurchaseReceiveApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('purchase_receife_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PurchaseReceifeResource(PurchaseReceife::with(['purchase_order'])->get());
    }

    public function store(StorePurchaseReceifeRequest $request)
    {
        $purchaseReceife = PurchaseReceife::create($request->all());

        return (new PurchaseReceifeResource($purchaseReceife))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(PurchaseReceife $purchaseReceife)
    {
        abort_if(Gate::denies('purchase_receife_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PurchaseReceifeResource($purchaseReceife->load(['purchase_order']));
    }

    public function update(UpdatePurchaseReceifeRequest $request, PurchaseReceife $purchaseReceife)
    {
        $purchaseReceife->update($request->all());

        return (new PurchaseReceifeResource($purchaseReceife))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(PurchaseReceife $purchaseReceife)
    {
        abort_if(Gate::denies('purchase_receife_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purchaseReceife->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
