<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyPrescriptionRequest;
use App\Http\Requests\StorePrescriptionRequest;
use App\Http\Requests\UpdatePrescriptionRequest;
use App\Models\Doctor;
use App\Models\OpdVisit;
use App\Models\Prescription;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PrescriptionController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('prescription_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $prescriptions = Prescription::with(['visit', 'doctor'])->get();

        return view('admin.prescriptions.index', compact('prescriptions'));
    }

    public function create()
    {
        abort_if(Gate::denies('prescription_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

$visits = OpdVisit::with('patient')
    ->get()
    ->mapWithKeys(function ($visit) {

        $patient      = $visit->patient;
        $patientName  = $patient->first_name ?? 'No Patient';
        $patientUid   = $patient->patient_uid ?? 'No UID';
        $visitDate    = $visit->visit_date;

        return [
            $visit->id => $patientUid . ' — ' . $patientName . ' — ' . $visitDate
        ];
    })
    ->prepend(trans('global.pleaseSelect'), '');


        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.prescriptions.create', compact('doctors', 'visits'));
    } 

    public function store(StorePrescriptionRequest $request)
    {
        $prescription = Prescription::create($request->all());

        return redirect()->route('admin.prescriptions.index');
    }

    public function edit(Prescription $prescription)
    {
        abort_if(Gate::denies('prescription_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $visits = OpdVisit::pluck('visit_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $prescription->load('visit', 'doctor');

        return view('admin.prescriptions.edit', compact('doctors', 'prescription', 'visits'));
    }

    public function update(UpdatePrescriptionRequest $request, Prescription $prescription)
    {
        $prescription->update($request->all());

        return redirect()->route('admin.prescriptions.index');
    }

    public function show(Prescription $prescription)
    {
        abort_if(Gate::denies('prescription_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $prescription->load('visit', 'doctor');

        return view('admin.prescriptions.show', compact('prescription'));
    }

    public function destroy(Prescription $prescription)
    {
        abort_if(Gate::denies('prescription_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $prescription->delete();

        return back();
    }

    public function massDestroy(MassDestroyPrescriptionRequest $request)
    {
        $prescriptions = Prescription::find(request('ids'));

        foreach ($prescriptions as $prescription) {
            $prescription->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
