<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyAdvancePaymentRequest;
use App\Http\Requests\StoreAdvancePaymentRequest;
use App\Http\Requests\UpdateAdvancePaymentRequest;
use App\Models\Admission;
use App\Models\AdvancePayment;
use App\Models\Patient;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdvancePaymentController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('advance_payment_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $advancePayments = AdvancePayment::with(['patient', 'ipd'])->get();

        return view('admin.advancePayments.index', compact('advancePayments'));
    }

    public function create()
    {
        abort_if(Gate::denies('advance_payment_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $ipds = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.advancePayments.create', compact('ipds', 'patients'));
    }

    public function store(StoreAdvancePaymentRequest $request)
    {
        $advancePayment = AdvancePayment::create($request->all());

        return redirect()->route('admin.advance-payments.index');
    }

    public function edit(AdvancePayment $advancePayment)
    {
        abort_if(Gate::denies('advance_payment_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $ipds = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $advancePayment->load('patient', 'ipd');

        return view('admin.advancePayments.edit', compact('advancePayment', 'ipds', 'patients'));
    }

    public function update(UpdateAdvancePaymentRequest $request, AdvancePayment $advancePayment)
    {
        $advancePayment->update($request->all());

        return redirect()->route('admin.advance-payments.index');
    }

    public function show(AdvancePayment $advancePayment)
    {
        abort_if(Gate::denies('advance_payment_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $advancePayment->load('patient', 'ipd');

        return view('admin.advancePayments.show', compact('advancePayment'));
    }

    public function destroy(AdvancePayment $advancePayment)
    {
        abort_if(Gate::denies('advance_payment_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $advancePayment->delete();

        return back();
    }

    public function massDestroy(MassDestroyAdvancePaymentRequest $request)
    {
        $advancePayments = AdvancePayment::find(request('ids'));

        foreach ($advancePayments as $advancePayment) {
            $advancePayment->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
