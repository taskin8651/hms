<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyRadiologyOrderRequest;
use App\Http\Requests\StoreRadiologyOrderRequest;
use App\Http\Requests\UpdateRadiologyOrderRequest;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\RadiologyOrder;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologyOrderController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('radiology_order_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyOrders = RadiologyOrder::with(['patient', 'doctor'])->get();

        return view('admin.radiologyOrders.index', compact('radiologyOrders'));
    }

    public function create()
    {
        abort_if(Gate::denies('radiology_order_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.radiologyOrders.create', compact('doctors', 'patients'));
    }

    public function store(StoreRadiologyOrderRequest $request)
    {
        $radiologyOrder = RadiologyOrder::create($request->all());

        return redirect()->route('admin.radiology-orders.index');
    }

    public function edit(RadiologyOrder $radiologyOrder)
    {
        abort_if(Gate::denies('radiology_order_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $radiologyOrder->load('patient', 'doctor');

        return view('admin.radiologyOrders.edit', compact('doctors', 'patients', 'radiologyOrder'));
    }

    public function update(UpdateRadiologyOrderRequest $request, RadiologyOrder $radiologyOrder)
    {
        $radiologyOrder->update($request->all());

        return redirect()->route('admin.radiology-orders.index');
    }

    public function show(RadiologyOrder $radiologyOrder)
    {
        abort_if(Gate::denies('radiology_order_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyOrder->load('patient', 'doctor');

        return view('admin.radiologyOrders.show', compact('radiologyOrder'));
    }

    public function destroy(RadiologyOrder $radiologyOrder)
    {
        abort_if(Gate::denies('radiology_order_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyOrder->delete();

        return back();
    }

    public function massDestroy(MassDestroyRadiologyOrderRequest $request)
    {
        $radiologyOrders = RadiologyOrder::find(request('ids'));

        foreach ($radiologyOrders as $radiologyOrder) {
            $radiologyOrder->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
