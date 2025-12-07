<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockPurchaseItemRequest;
use App\Http\Requests\UpdateStockPurchaseItemRequest;
use App\Http\Resources\Admin\StockPurchaseItemResource;
use App\Models\StockPurchaseItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StockPurchaseItemApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('stock_purchase_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new StockPurchaseItemResource(StockPurchaseItem::with(['stock_purchase', 'medicine'])->get());
    }

    public function store(StoreStockPurchaseItemRequest $request)
    {
        $stockPurchaseItem = StockPurchaseItem::create($request->all());

        return (new StockPurchaseItemResource($stockPurchaseItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(StockPurchaseItem $stockPurchaseItem)
    {
        abort_if(Gate::denies('stock_purchase_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new StockPurchaseItemResource($stockPurchaseItem->load(['stock_purchase', 'medicine']));
    }

    public function update(UpdateStockPurchaseItemRequest $request, StockPurchaseItem $stockPurchaseItem)
    {
        $stockPurchaseItem->update($request->all());

        return (new StockPurchaseItemResource($stockPurchaseItem))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(StockPurchaseItem $stockPurchaseItem)
    {
        abort_if(Gate::denies('stock_purchase_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockPurchaseItem->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
