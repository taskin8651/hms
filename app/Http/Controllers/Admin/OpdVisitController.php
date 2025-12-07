<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyOpdVisitRequest;
use App\Http\Requests\StoreOpdVisitRequest;
use App\Http\Requests\UpdateOpdVisitRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\OpdVisit;
use App\Models\Patient;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OpdVisitController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('opd_visit_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdVisits = OpdVisit::with(['appointment', 'patient', 'doctor'])->get();

        return view('admin.opdVisits.index', compact('opdVisits'));
    }

    public function create()
    {
        abort_if(Gate::denies('opd_visit_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $appointments = Appointment::pluck('appointment_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.opdVisits.create', compact('appointments', 'doctors', 'patients'));
    }

    public function store(StoreOpdVisitRequest $request)
    {
        $opdVisit = OpdVisit::create($request->all());

        return redirect()->route('admin.opd-visits.index');
    }

    public function edit(OpdVisit $opdVisit)
    {
        abort_if(Gate::denies('opd_visit_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $appointments = Appointment::pluck('appointment_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $opdVisit->load('appointment', 'patient', 'doctor');

        return view('admin.opdVisits.edit', compact('appointments', 'doctors', 'opdVisit', 'patients'));
    }

    public function update(UpdateOpdVisitRequest $request, OpdVisit $opdVisit)
    {
        $opdVisit->update($request->all());

        return redirect()->route('admin.opd-visits.index');
    }

    public function show(OpdVisit $opdVisit)
    {
        abort_if(Gate::denies('opd_visit_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdVisit->load('appointment', 'patient', 'doctor');

        return view('admin.opdVisits.show', compact('opdVisit'));
    }

    public function destroy(OpdVisit $opdVisit)
    {
        abort_if(Gate::denies('opd_visit_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdVisit->delete();

        return back();
    }

    public function massDestroy(MassDestroyOpdVisitRequest $request)
    {
        $opdVisits = OpdVisit::find(request('ids'));

        foreach ($opdVisits as $opdVisit) {
            $opdVisit->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
