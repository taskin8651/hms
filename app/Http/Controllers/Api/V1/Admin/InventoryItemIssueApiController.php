<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryItemIssueRequest;
use App\Http\Requests\UpdateInventoryItemIssueRequest;
use App\Http\Resources\Admin\InventoryItemIssueResource;
use App\Models\InventoryItemIssue;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InventoryItemIssueApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('inventory_item_issue_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new InventoryItemIssueResource(InventoryItemIssue::with(['issued_by'])->get());
    }

    public function store(StoreInventoryItemIssueRequest $request)
    {
        $inventoryItemIssue = InventoryItemIssue::create($request->all());

        return (new InventoryItemIssueResource($inventoryItemIssue))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(InventoryItemIssue $inventoryItemIssue)
    {
        abort_if(Gate::denies('inventory_item_issue_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new InventoryItemIssueResource($inventoryItemIssue->load(['issued_by']));
    }

    public function update(UpdateInventoryItemIssueRequest $request, InventoryItemIssue $inventoryItemIssue)
    {
        $inventoryItemIssue->update($request->all());

        return (new InventoryItemIssueResource($inventoryItemIssue))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(InventoryItemIssue $inventoryItemIssue)
    {
        abort_if(Gate::denies('inventory_item_issue_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemIssue->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
