<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockLedgerRequest;
use App\Http\Requests\UpdateStockLedgerRequest;
use App\Http\Resources\Admin\StockLedgerResource;
use App\Models\StockLedger;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StockLedgerApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('stock_ledger_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new StockLedgerResource(StockLedger::with(['item'])->get());
    }

    public function store(StoreStockLedgerRequest $request)
    {
        $stockLedger = StockLedger::create($request->all());

        return (new StockLedgerResource($stockLedger))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(StockLedger $stockLedger)
    {
        abort_if(Gate::denies('stock_ledger_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new StockLedgerResource($stockLedger->load(['item']));
    }

    public function update(UpdateStockLedgerRequest $request, StockLedger $stockLedger)
    {
        $stockLedger->update($request->all());

        return (new StockLedgerResource($stockLedger))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(StockLedger $stockLedger)
    {
        abort_if(Gate::denies('stock_ledger_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockLedger->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
