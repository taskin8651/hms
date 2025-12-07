<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIpdBillItemRequest;
use App\Http\Requests\UpdateIpdBillItemRequest;
use App\Http\Resources\Admin\IpdBillItemResource;
use App\Models\IpdBillItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IpdBillItemApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('ipd_bill_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new IpdBillItemResource(IpdBillItem::with(['ipd_bill', 'billing_item'])->get());
    }

    public function store(StoreIpdBillItemRequest $request)
    {
        $ipdBillItem = IpdBillItem::create($request->all());

        return (new IpdBillItemResource($ipdBillItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(IpdBillItem $ipdBillItem)
    {
        abort_if(Gate::denies('ipd_bill_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new IpdBillItemResource($ipdBillItem->load(['ipd_bill', 'billing_item']));
    }

    public function update(UpdateIpdBillItemRequest $request, IpdBillItem $ipdBillItem)
    {
        $ipdBillItem->update($request->all());

        return (new IpdBillItemResource($ipdBillItem))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(IpdBillItem $ipdBillItem)
    {
        abort_if(Gate::denies('ipd_bill_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipdBillItem->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
