<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyInventoryItemIssueRequest;
use App\Http\Requests\StoreInventoryItemIssueRequest;
use App\Http\Requests\UpdateInventoryItemIssueRequest;
use App\Models\InventoryItemIssue;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InventoryItemIssueController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('inventory_item_issue_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemIssues = InventoryItemIssue::with(['issued_by'])->get();

        return view('admin.inventoryItemIssues.index', compact('inventoryItemIssues'));
    }

    public function create()
    {
        abort_if(Gate::denies('inventory_item_issue_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $issued_bies = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.inventoryItemIssues.create', compact('issued_bies'));
    }

    public function store(StoreInventoryItemIssueRequest $request)
    {
        $inventoryItemIssue = InventoryItemIssue::create($request->all());

        return redirect()->route('admin.inventory-item-issues.index');
    }

    public function edit(InventoryItemIssue $inventoryItemIssue)
    {
        abort_if(Gate::denies('inventory_item_issue_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $issued_bies = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inventoryItemIssue->load('issued_by');

        return view('admin.inventoryItemIssues.edit', compact('inventoryItemIssue', 'issued_bies'));
    }

    public function update(UpdateInventoryItemIssueRequest $request, InventoryItemIssue $inventoryItemIssue)
    {
        $inventoryItemIssue->update($request->all());

        return redirect()->route('admin.inventory-item-issues.index');
    }

    public function show(InventoryItemIssue $inventoryItemIssue)
    {
        abort_if(Gate::denies('inventory_item_issue_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemIssue->load('issued_by');

        return view('admin.inventoryItemIssues.show', compact('inventoryItemIssue'));
    }

    public function destroy(InventoryItemIssue $inventoryItemIssue)
    {
        abort_if(Gate::denies('inventory_item_issue_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemIssue->delete();

        return back();
    }

    public function massDestroy(MassDestroyInventoryItemIssueRequest $request)
    {
        $inventoryItemIssues = InventoryItemIssue::find(request('ids'));

        foreach ($inventoryItemIssues as $inventoryItemIssue) {
            $inventoryItemIssue->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
