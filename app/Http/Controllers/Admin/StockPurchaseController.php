<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyStockPurchaseRequest;
use App\Http\Requests\StoreStockPurchaseRequest;
use App\Http\Requests\UpdateStockPurchaseRequest;
use App\Models\StockPurchase;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StockPurchaseController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('stock_purchase_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockPurchases = StockPurchase::all();

        return view('admin.stockPurchases.index', compact('stockPurchases'));
    }

    public function create()
    {
        abort_if(Gate::denies('stock_purchase_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.stockPurchases.create');
    }

    public function store(StoreStockPurchaseRequest $request)
    {
        $stockPurchase = StockPurchase::create($request->all());

        return redirect()->route('admin.stock-purchases.index');
    }

    public function edit(StockPurchase $stockPurchase)
    {
        abort_if(Gate::denies('stock_purchase_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.stockPurchases.edit', compact('stockPurchase'));
    }

    public function update(UpdateStockPurchaseRequest $request, StockPurchase $stockPurchase)
    {
        $stockPurchase->update($request->all());

        return redirect()->route('admin.stock-purchases.index');
    }

    public function show(StockPurchase $stockPurchase)
    {
        abort_if(Gate::denies('stock_purchase_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.stockPurchases.show', compact('stockPurchase'));
    }

    public function destroy(StockPurchase $stockPurchase)
    {
        abort_if(Gate::denies('stock_purchase_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockPurchase->delete();

        return back();
    }

    public function massDestroy(MassDestroyStockPurchaseRequest $request)
    {
        $stockPurchases = StockPurchase::find(request('ids'));

        foreach ($stockPurchases as $stockPurchase) {
            $stockPurchase->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
