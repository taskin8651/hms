<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyTestOrderRequest;
use App\Http\Requests\StoreTestOrderRequest;
use App\Http\Requests\UpdateTestOrderRequest;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\TestOrder;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestOrderController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('test_order_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testOrders = TestOrder::with(['patient', 'doctor'])->get();

        return view('admin.testOrders.index', compact('testOrders'));
    }

    public function create()
    {
        abort_if(Gate::denies('test_order_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.testOrders.create', compact('doctors', 'patients'));
    }

    public function store(StoreTestOrderRequest $request)
    {
        $testOrder = TestOrder::create($request->all());

        return redirect()->route('admin.test-orders.index');
    }

    public function edit(TestOrder $testOrder)
    {
        abort_if(Gate::denies('test_order_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $testOrder->load('patient', 'doctor');

        return view('admin.testOrders.edit', compact('doctors', 'patients', 'testOrder'));
    }

    public function update(UpdateTestOrderRequest $request, TestOrder $testOrder)
    {
        $testOrder->update($request->all());

        return redirect()->route('admin.test-orders.index');
    }

    public function show(TestOrder $testOrder)
    {
        abort_if(Gate::denies('test_order_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testOrder->load('patient', 'doctor');

        return view('admin.testOrders.show', compact('testOrder'));
    }

    public function destroy(TestOrder $testOrder)
    {
        abort_if(Gate::denies('test_order_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testOrder->delete();

        return back();
    }

    public function massDestroy(MassDestroyTestOrderRequest $request)
    {
        $testOrders = TestOrder::find(request('ids'));

        foreach ($testOrders as $testOrder) {
            $testOrder->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
