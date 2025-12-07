<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyInventoryItemReturnRequest;
use App\Http\Requests\StoreInventoryItemReturnRequest;
use App\Http\Requests\UpdateInventoryItemReturnRequest;
use App\Models\InventoryItemIssue;
use App\Models\InventoryItemReturn;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InventoryItemReturnController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('inventory_item_return_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemReturns = InventoryItemReturn::with(['item_issue', 'returned_by'])->get();

        return view('admin.inventoryItemReturns.index', compact('inventoryItemReturns'));
    }

    public function create()
    {
        abort_if(Gate::denies('inventory_item_return_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $item_issues = InventoryItemIssue::pluck('issue_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $returned_bies = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.inventoryItemReturns.create', compact('item_issues', 'returned_bies'));
    }

    public function store(StoreInventoryItemReturnRequest $request)
    {
        $inventoryItemReturn = InventoryItemReturn::create($request->all());

        return redirect()->route('admin.inventory-item-returns.index');
    }

    public function edit(InventoryItemReturn $inventoryItemReturn)
    {
        abort_if(Gate::denies('inventory_item_return_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $item_issues = InventoryItemIssue::pluck('issue_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $returned_bies = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inventoryItemReturn->load('item_issue', 'returned_by');

        return view('admin.inventoryItemReturns.edit', compact('inventoryItemReturn', 'item_issues', 'returned_bies'));
    }

    public function update(UpdateInventoryItemReturnRequest $request, InventoryItemReturn $inventoryItemReturn)
    {
        $inventoryItemReturn->update($request->all());

        return redirect()->route('admin.inventory-item-returns.index');
    }

    public function show(InventoryItemReturn $inventoryItemReturn)
    {
        abort_if(Gate::denies('inventory_item_return_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemReturn->load('item_issue', 'returned_by');

        return view('admin.inventoryItemReturns.show', compact('inventoryItemReturn'));
    }

    public function destroy(InventoryItemReturn $inventoryItemReturn)
    {
        abort_if(Gate::denies('inventory_item_return_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemReturn->delete();

        return back();
    }

    public function massDestroy(MassDestroyInventoryItemReturnRequest $request)
    {
        $inventoryItemReturns = InventoryItemReturn::find(request('ids'));

        foreach ($inventoryItemReturns as $inventoryItemReturn) {
            $inventoryItemReturn->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
