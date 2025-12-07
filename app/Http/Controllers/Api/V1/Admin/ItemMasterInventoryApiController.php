<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemMasterInventoryRequest;
use App\Http\Requests\UpdateItemMasterInventoryRequest;
use App\Http\Resources\Admin\ItemMasterInventoryResource;
use App\Models\ItemMasterInventory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ItemMasterInventoryApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('item_master_inventory_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ItemMasterInventoryResource(ItemMasterInventory::with(['category'])->get());
    }

    public function store(StoreItemMasterInventoryRequest $request)
    {
        $itemMasterInventory = ItemMasterInventory::create($request->all());

        return (new ItemMasterInventoryResource($itemMasterInventory))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(ItemMasterInventory $itemMasterInventory)
    {
        abort_if(Gate::denies('item_master_inventory_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ItemMasterInventoryResource($itemMasterInventory->load(['category']));
    }

    public function update(UpdateItemMasterInventoryRequest $request, ItemMasterInventory $itemMasterInventory)
    {
        $itemMasterInventory->update($request->all());

        return (new ItemMasterInventoryResource($itemMasterInventory))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(ItemMasterInventory $itemMasterInventory)
    {
        abort_if(Gate::denies('item_master_inventory_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $itemMasterInventory->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
