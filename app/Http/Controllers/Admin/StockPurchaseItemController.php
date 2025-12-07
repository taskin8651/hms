<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyStockPurchaseItemRequest;
use App\Http\Requests\StoreStockPurchaseItemRequest;
use App\Http\Requests\UpdateStockPurchaseItemRequest;
use App\Models\Medicine;
use App\Models\StockPurchase;
use App\Models\StockPurchaseItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StockPurchaseItemController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('stock_purchase_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockPurchaseItems = StockPurchaseItem::with(['stock_purchase', 'medicine'])->get();

        return view('admin.stockPurchaseItems.index', compact('stockPurchaseItems'));
    }

    public function create()
    {
        abort_if(Gate::denies('stock_purchase_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stock_purchases = StockPurchase::pluck('invoice_no', 'id')->prepend(trans('global.pleaseSelect'), '');

        $medicines = Medicine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.stockPurchaseItems.create', compact('medicines', 'stock_purchases'));
    }

    public function store(StoreStockPurchaseItemRequest $request)
    {
        $stockPurchaseItem = StockPurchaseItem::create($request->all());

        return redirect()->route('admin.stock-purchase-items.index');
    }

    public function edit(StockPurchaseItem $stockPurchaseItem)
    {
        abort_if(Gate::denies('stock_purchase_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stock_purchases = StockPurchase::pluck('invoice_no', 'id')->prepend(trans('global.pleaseSelect'), '');

        $medicines = Medicine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $stockPurchaseItem->load('stock_purchase', 'medicine');

        return view('admin.stockPurchaseItems.edit', compact('medicines', 'stockPurchaseItem', 'stock_purchases'));
    }

    public function update(UpdateStockPurchaseItemRequest $request, StockPurchaseItem $stockPurchaseItem)
    {
        $stockPurchaseItem->update($request->all());

        return redirect()->route('admin.stock-purchase-items.index');
    }

    public function show(StockPurchaseItem $stockPurchaseItem)
    {
        abort_if(Gate::denies('stock_purchase_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockPurchaseItem->load('stock_purchase', 'medicine');

        return view('admin.stockPurchaseItems.show', compact('stockPurchaseItem'));
    }

    public function destroy(StockPurchaseItem $stockPurchaseItem)
    {
        abort_if(Gate::denies('stock_purchase_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockPurchaseItem->delete();

        return back();
    }

    public function massDestroy(MassDestroyStockPurchaseItemRequest $request)
    {
        $stockPurchaseItems = StockPurchaseItem::find(request('ids'));

        foreach ($stockPurchaseItems as $stockPurchaseItem) {
            $stockPurchaseItem->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
