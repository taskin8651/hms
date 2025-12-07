<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyStockLedgerRequest;
use App\Http\Requests\StoreStockLedgerRequest;
use App\Http\Requests\UpdateStockLedgerRequest;
use App\Models\ItemMasterInventory;
use App\Models\StockLedger;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StockLedgerController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('stock_ledger_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockLedgers = StockLedger::with(['item'])->get();

        return view('admin.stockLedgers.index', compact('stockLedgers'));
    }

    public function create()
    {
        abort_if(Gate::denies('stock_ledger_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $items = ItemMasterInventory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.stockLedgers.create', compact('items'));
    }

    public function store(StoreStockLedgerRequest $request)
    {
        $stockLedger = StockLedger::create($request->all());

        return redirect()->route('admin.stock-ledgers.index');
    }

    public function edit(StockLedger $stockLedger)
    {
        abort_if(Gate::denies('stock_ledger_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $items = ItemMasterInventory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $stockLedger->load('item');

        return view('admin.stockLedgers.edit', compact('items', 'stockLedger'));
    }

    public function update(UpdateStockLedgerRequest $request, StockLedger $stockLedger)
    {
        $stockLedger->update($request->all());

        return redirect()->route('admin.stock-ledgers.index');
    }

    public function show(StockLedger $stockLedger)
    {
        abort_if(Gate::denies('stock_ledger_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockLedger->load('item');

        return view('admin.stockLedgers.show', compact('stockLedger'));
    }

    public function destroy(StockLedger $stockLedger)
    {
        abort_if(Gate::denies('stock_ledger_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockLedger->delete();

        return back();
    }

    public function massDestroy(MassDestroyStockLedgerRequest $request)
    {
        $stockLedgers = StockLedger::find(request('ids'));

        foreach ($stockLedgers as $stockLedger) {
            $stockLedger->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
