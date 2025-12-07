<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockPurchaseRequest;
use App\Http\Requests\UpdateStockPurchaseRequest;
use App\Http\Resources\Admin\StockPurchaseResource;
use App\Models\StockPurchase;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StockPurchaseApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('stock_purchase_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new StockPurchaseResource(StockPurchase::all());
    }

    public function store(StoreStockPurchaseRequest $request)
    {
        $stockPurchase = StockPurchase::create($request->all());

        return (new StockPurchaseResource($stockPurchase))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(StockPurchase $stockPurchase)
    {
        abort_if(Gate::denies('stock_purchase_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new StockPurchaseResource($stockPurchase);
    }

    public function update(UpdateStockPurchaseRequest $request, StockPurchase $stockPurchase)
    {
        $stockPurchase->update($request->all());

        return (new StockPurchaseResource($stockPurchase))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(StockPurchase $stockPurchase)
    {
        abort_if(Gate::denies('stock_purchase_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockPurchase->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
