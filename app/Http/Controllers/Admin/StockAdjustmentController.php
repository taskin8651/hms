<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyStockAdjustmentRequest;
use App\Http\Requests\StoreStockAdjustmentRequest;
use App\Http\Requests\UpdateStockAdjustmentRequest;
use App\Models\Medicine;
use App\Models\StockAdjustment;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StockAdjustmentController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('stock_adjustment_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockAdjustments = StockAdjustment::with(['medicine'])->get();

        return view('admin.stockAdjustments.index', compact('stockAdjustments'));
    }

    public function create()
    {
        abort_if(Gate::denies('stock_adjustment_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $medicines = Medicine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.stockAdjustments.create', compact('medicines'));
    }

    public function store(StoreStockAdjustmentRequest $request)
    {
        $stockAdjustment = StockAdjustment::create($request->all());

        return redirect()->route('admin.stock-adjustments.index');
    }

    public function edit(StockAdjustment $stockAdjustment)
    {
        abort_if(Gate::denies('stock_adjustment_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $medicines = Medicine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $stockAdjustment->load('medicine');

        return view('admin.stockAdjustments.edit', compact('medicines', 'stockAdjustment'));
    }

    public function update(UpdateStockAdjustmentRequest $request, StockAdjustment $stockAdjustment)
    {
        $stockAdjustment->update($request->all());

        return redirect()->route('admin.stock-adjustments.index');
    }

    public function show(StockAdjustment $stockAdjustment)
    {
        abort_if(Gate::denies('stock_adjustment_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockAdjustment->load('medicine');

        return view('admin.stockAdjustments.show', compact('stockAdjustment'));
    }

    public function destroy(StockAdjustment $stockAdjustment)
    {
        abort_if(Gate::denies('stock_adjustment_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $stockAdjustment->delete();

        return back();
    }

    public function massDestroy(MassDestroyStockAdjustmentRequest $request)
    {
        $stockAdjustments = StockAdjustment::find(request('ids'));

        foreach ($stockAdjustments as $stockAdjustment) {
            $stockAdjustment->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
