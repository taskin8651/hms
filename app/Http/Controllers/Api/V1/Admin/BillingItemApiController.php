<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBillingItemRequest;
use App\Http\Requests\UpdateBillingItemRequest;
use App\Http\Resources\Admin\BillingItemResource;
use App\Models\BillingItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BillingItemApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('billing_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new BillingItemResource(BillingItem::all());
    }

    public function store(StoreBillingItemRequest $request)
    {
        $billingItem = BillingItem::create($request->all());

        return (new BillingItemResource($billingItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(BillingItem $billingItem)
    {
        abort_if(Gate::denies('billing_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new BillingItemResource($billingItem);
    }

    public function update(UpdateBillingItemRequest $request, BillingItem $billingItem)
    {
        $billingItem->update($request->all());

        return (new BillingItemResource($billingItem))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(BillingItem $billingItem)
    {
        abort_if(Gate::denies('billing_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $billingItem->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
