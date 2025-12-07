<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyAdmissionRequest;
use App\Http\Requests\StoreAdmissionRequest;
use App\Http\Requests\UpdateAdmissionRequest;
use App\Models\Admission;
use App\Models\Doctor;
use App\Models\Patient;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdmissionController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('admission_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admissions = Admission::with(['patient', 'doctor'])->get();

        return view('admin.admissions.index', compact('admissions'));
    }

    public function create()
    {
        abort_if(Gate::denies('admission_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.admissions.create', compact('doctors', 'patients'));
    }

    public function store(StoreAdmissionRequest $request)
    {
        $admission = Admission::create($request->all());

        return redirect()->route('admin.admissions.index');
    }

    public function edit(Admission $admission)
    {
        abort_if(Gate::denies('admission_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $patients = Patient::pluck('patient_uid', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $admission->load('patient', 'doctor');

        return view('admin.admissions.edit', compact('admission', 'doctors', 'patients'));
    }

    public function update(UpdateAdmissionRequest $request, Admission $admission)
    {
        $admission->update($request->all());

        return redirect()->route('admin.admissions.index');
    }

    public function show(Admission $admission)
    {
        abort_if(Gate::denies('admission_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admission->load('patient', 'doctor');

        return view('admin.admissions.show', compact('admission'));
    }

    public function destroy(Admission $admission)
    {
        abort_if(Gate::denies('admission_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admission->delete();

        return back();
    }

    public function massDestroy(MassDestroyAdmissionRequest $request)
    {
        $admissions = Admission::find(request('ids'));

        foreach ($admissions as $admission) {
            $admission->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
