<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryItemReturnRequest;
use App\Http\Requests\UpdateInventoryItemReturnRequest;
use App\Http\Resources\Admin\InventoryItemReturnResource;
use App\Models\InventoryItemReturn;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InventoryItemReturnApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('inventory_item_return_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new InventoryItemReturnResource(InventoryItemReturn::with(['item_issue', 'returned_by'])->get());
    }

    public function store(StoreInventoryItemReturnRequest $request)
    {
        $inventoryItemReturn = InventoryItemReturn::create($request->all());

        return (new InventoryItemReturnResource($inventoryItemReturn))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(InventoryItemReturn $inventoryItemReturn)
    {
        abort_if(Gate::denies('inventory_item_return_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new InventoryItemReturnResource($inventoryItemReturn->load(['item_issue', 'returned_by']));
    }

    public function update(UpdateInventoryItemReturnRequest $request, InventoryItemReturn $inventoryItemReturn)
    {
        $inventoryItemReturn->update($request->all());

        return (new InventoryItemReturnResource($inventoryItemReturn))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(InventoryItemReturn $inventoryItemReturn)
    {
        abort_if(Gate::denies('inventory_item_return_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemReturn->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
