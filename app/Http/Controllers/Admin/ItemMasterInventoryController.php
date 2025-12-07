<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyItemMasterInventoryRequest;
use App\Http\Requests\StoreItemMasterInventoryRequest;
use App\Http\Requests\UpdateItemMasterInventoryRequest;
use App\Models\ItemCategory;
use App\Models\ItemMasterInventory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ItemMasterInventoryController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('item_master_inventory_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $itemMasterInventories = ItemMasterInventory::with(['category'])->get();

        return view('admin.itemMasterInventories.index', compact('itemMasterInventories'));
    }

    public function create()
    {
        abort_if(Gate::denies('item_master_inventory_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = ItemCategory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.itemMasterInventories.create', compact('categories'));
    }

    public function store(StoreItemMasterInventoryRequest $request)
    {
        $itemMasterInventory = ItemMasterInventory::create($request->all());

        return redirect()->route('admin.item-master-inventories.index');
    }

    public function edit(ItemMasterInventory $itemMasterInventory)
    {
        abort_if(Gate::denies('item_master_inventory_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = ItemCategory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $itemMasterInventory->load('category');

        return view('admin.itemMasterInventories.edit', compact('categories', 'itemMasterInventory'));
    }

    public function update(UpdateItemMasterInventoryRequest $request, ItemMasterInventory $itemMasterInventory)
    {
        $itemMasterInventory->update($request->all());

        return redirect()->route('admin.item-master-inventories.index');
    }

    public function show(ItemMasterInventory $itemMasterInventory)
    {
        abort_if(Gate::denies('item_master_inventory_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $itemMasterInventory->load('category');

        return view('admin.itemMasterInventories.show', compact('itemMasterInventory'));
    }

    public function destroy(ItemMasterInventory $itemMasterInventory)
    {
        abort_if(Gate::denies('item_master_inventory_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $itemMasterInventory->delete();

        return back();
    }

    public function massDestroy(MassDestroyItemMasterInventoryRequest $request)
    {
        $itemMasterInventories = ItemMasterInventory::find(request('ids'));

        foreach ($itemMasterInventories as $itemMasterInventory) {
            $itemMasterInventory->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
