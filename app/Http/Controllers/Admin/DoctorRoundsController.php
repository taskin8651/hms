<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyDoctorRoundRequest;
use App\Http\Requests\StoreDoctorRoundRequest;
use App\Http\Requests\UpdateDoctorRoundRequest;
use App\Models\Admission;
use App\Models\Doctor;
use App\Models\DoctorRound;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DoctorRoundsController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('doctor_round_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $doctorRounds = DoctorRound::with(['admission', 'doctor'])->get();

        return view('admin.doctorRounds.index', compact('doctorRounds'));
    }

    public function create()
    {
        abort_if(Gate::denies('doctor_round_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admissions = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.doctorRounds.create', compact('admissions', 'doctors'));
    }

    public function store(StoreDoctorRoundRequest $request)
    {
        $doctorRound = DoctorRound::create($request->all());

        return redirect()->route('admin.doctor-rounds.index');
    }

    public function edit(DoctorRound $doctorRound)
    {
        abort_if(Gate::denies('doctor_round_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admissions = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctors = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $doctorRound->load('admission', 'doctor');

        return view('admin.doctorRounds.edit', compact('admissions', 'doctorRound', 'doctors'));
    }

    public function update(UpdateDoctorRoundRequest $request, DoctorRound $doctorRound)
    {
        $doctorRound->update($request->all());

        return redirect()->route('admin.doctor-rounds.index');
    }

    public function show(DoctorRound $doctorRound)
    {
        abort_if(Gate::denies('doctor_round_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $doctorRound->load('admission', 'doctor');

        return view('admin.doctorRounds.show', compact('doctorRound'));
    }

    public function destroy(DoctorRound $doctorRound)
    {
        abort_if(Gate::denies('doctor_round_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $doctorRound->delete();

        return back();
    }

    public function massDestroy(MassDestroyDoctorRoundRequest $request)
    {
        $doctorRounds = DoctorRound::find(request('ids'));

        foreach ($doctorRounds as $doctorRound) {
            $doctorRound->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
