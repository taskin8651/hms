<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyIpdBillRequest;
use App\Http\Requests\StoreIpdBillRequest;
use App\Http\Requests\UpdateIpdBillRequest;
use App\Models\Admission;
use App\Models\IpdBill;
use App\Models\Patient;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IpdBillController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('ipd_bill_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipdBills = IpdBill::with(['ipd', 'patient'])->get();

        return view('admin.ipdBills.index', compact('ipdBills'));
    }

    public function create()
    {
        abort_if(Gate::denies('ipd_bill_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipds = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.ipdBills.create', compact('ipds', 'patients'));
    }

    public function store(StoreIpdBillRequest $request)
    {
        $ipdBill = IpdBill::create($request->all());

        return redirect()->route('admin.ipd-bills.index');
    }

    public function edit(IpdBill $ipdBill)
    {
        abort_if(Gate::denies('ipd_bill_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipds = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $ipdBill->load('ipd', 'patient');

        return view('admin.ipdBills.edit', compact('ipdBill', 'ipds', 'patients'));
    }

    public function update(UpdateIpdBillRequest $request, IpdBill $ipdBill)
    {
        $ipdBill->update($request->all());

        return redirect()->route('admin.ipd-bills.index');
    }

    public function show(IpdBill $ipdBill)
    {
        abort_if(Gate::denies('ipd_bill_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipdBill->load('ipd', 'patient');

        return view('admin.ipdBills.show', compact('ipdBill'));
    }

    public function destroy(IpdBill $ipdBill)
    {
        abort_if(Gate::denies('ipd_bill_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipdBill->delete();

        return back();
    }

    public function massDestroy(MassDestroyIpdBillRequest $request)
    {
        $ipdBills = IpdBill::find(request('ids'));

        foreach ($ipdBills as $ipdBill) {
            $ipdBill->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
