<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyInventoryItemIssueDetailRequest;
use App\Http\Requests\StoreInventoryItemIssueDetailRequest;
use App\Http\Requests\UpdateInventoryItemIssueDetailRequest;
use App\Models\InventoryItemIssue;
use App\Models\InventoryItemIssueDetail;
use App\Models\ItemMasterInventory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InventoryItemIssueDetailController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('inventory_item_issue_detail_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemIssueDetails = InventoryItemIssueDetail::with(['item_issue', 'item'])->get();

        return view('admin.inventoryItemIssueDetails.index', compact('inventoryItemIssueDetails'));
    }

    public function create()
    {
        abort_if(Gate::denies('inventory_item_issue_detail_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $item_issues = InventoryItemIssue::pluck('issue_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $items = ItemMasterInventory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.inventoryItemIssueDetails.create', compact('item_issues', 'items'));
    }

    public function store(StoreInventoryItemIssueDetailRequest $request)
    {
        $inventoryItemIssueDetail = InventoryItemIssueDetail::create($request->all());

        return redirect()->route('admin.inventory-item-issue-details.index');
    }

    public function edit(InventoryItemIssueDetail $inventoryItemIssueDetail)
    {
        abort_if(Gate::denies('inventory_item_issue_detail_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $item_issues = InventoryItemIssue::pluck('issue_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $items = ItemMasterInventory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inventoryItemIssueDetail->load('item_issue', 'item');

        return view('admin.inventoryItemIssueDetails.edit', compact('inventoryItemIssueDetail', 'item_issues', 'items'));
    }

    public function update(UpdateInventoryItemIssueDetailRequest $request, InventoryItemIssueDetail $inventoryItemIssueDetail)
    {
        $inventoryItemIssueDetail->update($request->all());

        return redirect()->route('admin.inventory-item-issue-details.index');
    }

    public function show(InventoryItemIssueDetail $inventoryItemIssueDetail)
    {
        abort_if(Gate::denies('inventory_item_issue_detail_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemIssueDetail->load('item_issue', 'item');

        return view('admin.inventoryItemIssueDetails.show', compact('inventoryItemIssueDetail'));
    }

    public function destroy(InventoryItemIssueDetail $inventoryItemIssueDetail)
    {
        abort_if(Gate::denies('inventory_item_issue_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemIssueDetail->delete();

        return back();
    }

    public function massDestroy(MassDestroyInventoryItemIssueDetailRequest $request)
    {
        $inventoryItemIssueDetails = InventoryItemIssueDetail::find(request('ids'));

        foreach ($inventoryItemIssueDetails as $inventoryItemIssueDetail) {
            $inventoryItemIssueDetail->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
