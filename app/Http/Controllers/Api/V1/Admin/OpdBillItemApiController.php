<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOpdBillItemRequest;
use App\Http\Requests\UpdateOpdBillItemRequest;
use App\Http\Resources\Admin\OpdBillItemResource;
use App\Models\OpdBillItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OpdBillItemApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('opd_bill_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new OpdBillItemResource(OpdBillItem::with(['opd_bill', 'billing_item'])->get());
    }

    public function store(StoreOpdBillItemRequest $request)
    {
        $opdBillItem = OpdBillItem::create($request->all());

        return (new OpdBillItemResource($opdBillItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(OpdBillItem $opdBillItem)
    {
        abort_if(Gate::denies('opd_bill_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new OpdBillItemResource($opdBillItem->load(['opd_bill', 'billing_item']));
    }

    public function update(UpdateOpdBillItemRequest $request, OpdBillItem $opdBillItem)
    {
        $opdBillItem->update($request->all());

        return (new OpdBillItemResource($opdBillItem))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(OpdBillItem $opdBillItem)
    {
        abort_if(Gate::denies('opd_bill_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdBillItem->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
