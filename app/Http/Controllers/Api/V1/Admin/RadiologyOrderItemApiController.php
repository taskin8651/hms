<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRadiologyOrderItemRequest;
use App\Http\Requests\UpdateRadiologyOrderItemRequest;
use App\Http\Resources\Admin\RadiologyOrderItemResource;
use App\Models\RadiologyOrderItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologyOrderItemApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('radiology_order_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologyOrderItemResource(RadiologyOrderItem::with(['radiology_order', 'test'])->get());
    }

    public function store(StoreRadiologyOrderItemRequest $request)
    {
        $radiologyOrderItem = RadiologyOrderItem::create($request->all());

        return (new RadiologyOrderItemResource($radiologyOrderItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(RadiologyOrderItem $radiologyOrderItem)
    {
        abort_if(Gate::denies('radiology_order_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologyOrderItemResource($radiologyOrderItem->load(['radiology_order', 'test']));
    }

    public function update(UpdateRadiologyOrderItemRequest $request, RadiologyOrderItem $radiologyOrderItem)
    {
        $radiologyOrderItem->update($request->all());

        return (new RadiologyOrderItemResource($radiologyOrderItem))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(RadiologyOrderItem $radiologyOrderItem)
    {
        abort_if(Gate::denies('radiology_order_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyOrderItem->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
