<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryItemIssueDetailRequest;
use App\Http\Requests\UpdateInventoryItemIssueDetailRequest;
use App\Http\Resources\Admin\InventoryItemIssueDetailResource;
use App\Models\InventoryItemIssueDetail;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InventoryItemIssueDetailApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('inventory_item_issue_detail_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new InventoryItemIssueDetailResource(InventoryItemIssueDetail::with(['item_issue', 'item'])->get());
    }

    public function store(StoreInventoryItemIssueDetailRequest $request)
    {
        $inventoryItemIssueDetail = InventoryItemIssueDetail::create($request->all());

        return (new InventoryItemIssueDetailResource($inventoryItemIssueDetail))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(InventoryItemIssueDetail $inventoryItemIssueDetail)
    {
        abort_if(Gate::denies('inventory_item_issue_detail_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new InventoryItemIssueDetailResource($inventoryItemIssueDetail->load(['item_issue', 'item']));
    }

    public function update(UpdateInventoryItemIssueDetailRequest $request, InventoryItemIssueDetail $inventoryItemIssueDetail)
    {
        $inventoryItemIssueDetail->update($request->all());

        return (new InventoryItemIssueDetailResource($inventoryItemIssueDetail))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(InventoryItemIssueDetail $inventoryItemIssueDetail)
    {
        abort_if(Gate::denies('inventory_item_issue_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inventoryItemIssueDetail->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
