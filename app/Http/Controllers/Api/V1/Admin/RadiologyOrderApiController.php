<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRadiologyOrderRequest;
use App\Http\Requests\UpdateRadiologyOrderRequest;
use App\Http\Resources\Admin\RadiologyOrderResource;
use App\Models\RadiologyOrder;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologyOrderApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('radiology_order_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologyOrderResource(RadiologyOrder::with(['patient', 'doctor'])->get());
    }

    public function store(StoreRadiologyOrderRequest $request)
    {
        $radiologyOrder = RadiologyOrder::create($request->all());

        return (new RadiologyOrderResource($radiologyOrder))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(RadiologyOrder $radiologyOrder)
    {
        abort_if(Gate::denies('radiology_order_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologyOrderResource($radiologyOrder->load(['patient', 'doctor']));
    }

    public function update(UpdateRadiologyOrderRequest $request, RadiologyOrder $radiologyOrder)
    {
        $radiologyOrder->update($request->all());

        return (new RadiologyOrderResource($radiologyOrder))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(RadiologyOrder $radiologyOrder)
    {
        abort_if(Gate::denies('radiology_order_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyOrder->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
