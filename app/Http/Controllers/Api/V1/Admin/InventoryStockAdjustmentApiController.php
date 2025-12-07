<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryStockAdjustmentRequest;
use App\Http\Requests\UpdateInventoryStockAdjustmentRequest;
use App\Http\Resources\Admin\InventoryStockAdjustmentResource;
use App\Models\InventoryStockAdjustment;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InventoryStockAdjustmentApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('inventory_stock_adjustment_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new InventoryStockAdjustmentResource(InventoryStockAdjustment::with(['item', 'adjusted_by'])->get());
    }

    public function store(StoreInventoryStockAdjustmentRequest $request)
    {
        $inventoryStockAdjustment = InventoryStockAdjustment::create($request->all());

        return (new InventoryStockAdjustmentResource($inventoryStockAdjustment))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(InventoryStockAdjustment $inventoryStockAdjustment)
    {
        abort_if(Gate::denies('inventory_stock_adjustment_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new InventoryStockAdjustmentResource($inventoryStockAdjustment->load(['item', 'adjusted_by']));
    }

    public function update(UpdateInventoryStockAdjustmentRequest $request, InventoryStockAdjustment $inventoryStockAdjustment)
    {
        $inventoryStockAdjustment->update($request->all());

        return (new InventoryStockAdjustmentResource($inventoryStockAdjustment))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(InventoryStockAdjustment $inventoryStockAdjustment)
    {
        abort_if(Gate::denies('inventory_stock_adjustment_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryStockAdjustment->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
