<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyInventoryStockAdjustmentRequest;
use App\Http\Requests\StoreInventoryStockAdjustmentRequest;
use App\Http\Requests\UpdateInventoryStockAdjustmentRequest;
use App\Models\InventoryStockAdjustment;
use App\Models\ItemMasterInventory;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InventoryStockAdjustmentController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('inventory_stock_adjustment_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryStockAdjustments = InventoryStockAdjustment::with(['item', 'adjusted_by'])->get();

        return view('admin.inventoryStockAdjustments.index', compact('inventoryStockAdjustments'));
    }

    public function create()
    {
        abort_if(Gate::denies('inventory_stock_adjustment_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $items = ItemMasterInventory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $adjusted_bies = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.inventoryStockAdjustments.create', compact('adjusted_bies', 'items'));
    }

    public function store(StoreInventoryStockAdjustmentRequest $request)
    {
        $inventoryStockAdjustment = InventoryStockAdjustment::create($request->all());

        return redirect()->route('admin.inventory-stock-adjustments.index');
    }

    public function edit(InventoryStockAdjustment $inventoryStockAdjustment)
    {
        abort_if(Gate::denies('inventory_stock_adjustment_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $items = ItemMasterInventory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $adjusted_bies = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inventoryStockAdjustment->load('item', 'adjusted_by');

        return view('admin.inventoryStockAdjustments.edit', compact('adjusted_bies', 'inventoryStockAdjustment', 'items'));
    }

    public function update(UpdateInventoryStockAdjustmentRequest $request, InventoryStockAdjustment $inventoryStockAdjustment)
    {
        $inventoryStockAdjustment->update($request->all());

        return redirect()->route('admin.inventory-stock-adjustments.index');
    }

    public function show(InventoryStockAdjustment $inventoryStockAdjustment)
    {
        abort_if(Gate::denies('inventory_stock_adjustment_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryStockAdjustment->load('item', 'adjusted_by');

        return view('admin.inventoryStockAdjustments.show', compact('inventoryStockAdjustment'));
    }

    public function destroy(InventoryStockAdjustment $inventoryStockAdjustment)
    {
        abort_if(Gate::denies('inventory_stock_adjustment_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryStockAdjustment->delete();

        return back();
    }

    public function massDestroy(MassDestroyInventoryStockAdjustmentRequest $request)
    {
        $inventoryStockAdjustments = InventoryStockAdjustment::find(request('ids'));

        foreach ($inventoryStockAdjustments as $inventoryStockAdjustment) {
            $inventoryStockAdjustment->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
