<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyPharmacySaleItemRequest;
use App\Http\Requests\StorePharmacySaleItemRequest;
use App\Http\Requests\UpdatePharmacySaleItemRequest;
use App\Models\Medicine;
use App\Models\PharmacySale;
use App\Models\PharmacySaleItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PharmacySaleItemsController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('pharmacy_sale_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $pharmacySaleItems = PharmacySaleItem::with(['pharmacy_sale', 'medicine'])->get();

        return view('admin.pharmacySaleItems.index', compact('pharmacySaleItems'));
    }

    public function create()
    {
        abort_if(Gate::denies('pharmacy_sale_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $pharmacy_sales = PharmacySale::pluck('sale_no', 'id')->prepend(trans('global.pleaseSelect'), '');

        $medicines = Medicine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.pharmacySaleItems.create', compact('medicines', 'pharmacy_sales'));
    }

    public function store(StorePharmacySaleItemRequest $request)
    {
        $pharmacySaleItem = PharmacySaleItem::create($request->all());

        return redirect()->route('admin.pharmacy-sale-items.index');
    }

    public function edit(PharmacySaleItem $pharmacySaleItem)
    {
        abort_if(Gate::denies('pharmacy_sale_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $pharmacy_sales = PharmacySale::pluck('sale_no', 'id')->prepend(trans('global.pleaseSelect'), '');

        $medicines = Medicine::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $pharmacySaleItem->load('pharmacy_sale', 'medicine');

        return view('admin.pharmacySaleItems.edit', compact('medicines', 'pharmacySaleItem', 'pharmacy_sales'));
    }

    public function update(UpdatePharmacySaleItemRequest $request, PharmacySaleItem $pharmacySaleItem)
    {
        $pharmacySaleItem->update($request->all());

        return redirect()->route('admin.pharmacy-sale-items.index');
    }

    public function show(PharmacySaleItem $pharmacySaleItem)
    {
        abort_if(Gate::denies('pharmacy_sale_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $pharmacySaleItem->load('pharmacy_sale', 'medicine');

        return view('admin.pharmacySaleItems.show', compact('pharmacySaleItem'));
    }

    public function destroy(PharmacySaleItem $pharmacySaleItem)
    {
        abort_if(Gate::denies('pharmacy_sale_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $pharmacySaleItem->delete();

        return back();
    }

    public function massDestroy(MassDestroyPharmacySaleItemRequest $request)
    {
        $pharmacySaleItems = PharmacySaleItem::find(request('ids'));

        foreach ($pharmacySaleItems as $pharmacySaleItem) {
            $pharmacySaleItem->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
