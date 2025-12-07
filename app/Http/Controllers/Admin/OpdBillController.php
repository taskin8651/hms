<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyOpdBillRequest;
use App\Http\Requests\StoreOpdBillRequest;
use App\Http\Requests\UpdateOpdBillRequest;
use App\Models\OpdBill;
use App\Models\OpdVisit;
use App\Models\Patient;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OpdBillController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('opd_bill_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdBills = OpdBill::with(['opd', 'patient'])->get();

        return view('admin.opdBills.index', compact('opdBills'));
    }

    public function create()
    {
        abort_if(Gate::denies('opd_bill_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opds = OpdVisit::pluck('visit_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.opdBills.create', compact('opds', 'patients'));
    }

    public function store(StoreOpdBillRequest $request)
    {
        $opdBill = OpdBill::create($request->all());

        return redirect()->route('admin.opd-bills.index');
    }

    public function edit(OpdBill $opdBill)
    {
        abort_if(Gate::denies('opd_bill_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opds = OpdVisit::pluck('visit_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $opdBill->load('opd', 'patient');

        return view('admin.opdBills.edit', compact('opdBill', 'opds', 'patients'));
    }

    public function update(UpdateOpdBillRequest $request, OpdBill $opdBill)
    {
        $opdBill->update($request->all());

        return redirect()->route('admin.opd-bills.index');
    }

    public function show(OpdBill $opdBill)
    {
        abort_if(Gate::denies('opd_bill_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdBill->load('opd', 'patient');

        return view('admin.opdBills.show', compact('opdBill'));
    }

    public function destroy(OpdBill $opdBill)
    {
        abort_if(Gate::denies('opd_bill_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdBill->delete();

        return back();
    }

    public function massDestroy(MassDestroyOpdBillRequest $request)
    {
        $opdBills = OpdBill::find(request('ids'));

        foreach ($opdBills as $opdBill) {
            $opdBill->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
