<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyPharmacySaleRequest;
use App\Http\Requests\StorePharmacySaleRequest;
use App\Http\Requests\UpdatePharmacySaleRequest;
use App\Models\IpdBill;
use App\Models\Patient;
use App\Models\PharmacySale;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PharmacySaleController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('pharmacy_sale_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $pharmacySales = PharmacySale::with(['patient', 'ipd'])->get();

        return view('admin.pharmacySales.index', compact('pharmacySales'));
    }

    public function create()
    {
        abort_if(Gate::denies('pharmacy_sale_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $ipds = IpdBill::pluck('bill_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.pharmacySales.create', compact('ipds', 'patients'));
    }

    public function store(StorePharmacySaleRequest $request)
    {
        $pharmacySale = PharmacySale::create($request->all());

        return redirect()->route('admin.pharmacy-sales.index');
    }

    public function edit(PharmacySale $pharmacySale)
    {
        abort_if(Gate::denies('pharmacy_sale_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $ipds = IpdBill::pluck('bill_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $pharmacySale->load('patient', 'ipd');

        return view('admin.pharmacySales.edit', compact('ipds', 'patients', 'pharmacySale'));
    }

    public function update(UpdatePharmacySaleRequest $request, PharmacySale $pharmacySale)
    {
        $pharmacySale->update($request->all());

        return redirect()->route('admin.pharmacy-sales.index');
    }

    public function show(PharmacySale $pharmacySale)
    {
        abort_if(Gate::denies('pharmacy_sale_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $pharmacySale->load('patient', 'ipd');

        return view('admin.pharmacySales.show', compact('pharmacySale'));
    }

    public function destroy(PharmacySale $pharmacySale)
    {
        abort_if(Gate::denies('pharmacy_sale_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $pharmacySale->delete();

        return back();
    }

    public function massDestroy(MassDestroyPharmacySaleRequest $request)
    {
        $pharmacySales = PharmacySale::find(request('ids'));

        foreach ($pharmacySales as $pharmacySale) {
            $pharmacySale->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
