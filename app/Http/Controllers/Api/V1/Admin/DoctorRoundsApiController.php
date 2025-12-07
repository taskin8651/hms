<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorRoundRequest;
use App\Http\Requests\UpdateDoctorRoundRequest;
use App\Http\Resources\Admin\DoctorRoundResource;
use App\Models\DoctorRound;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DoctorRoundsApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('doctor_round_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new DoctorRoundResource(DoctorRound::with(['admission', 'doctor'])->get());
    }

    public function store(StoreDoctorRoundRequest $request)
    {
        $doctorRound = DoctorRound::create($request->all());

        return (new DoctorRoundResource($doctorRound))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(DoctorRound $doctorRound)
    {
        abort_if(Gate::denies('doctor_round_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new DoctorRoundResource($doctorRound->load(['admission', 'doctor']));
    }

    public function update(UpdateDoctorRoundRequest $request, DoctorRound $doctorRound)
    {
        $doctorRound->update($request->all());

        return (new DoctorRoundResource($doctorRound))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(DoctorRound $doctorRound)
    {
        abort_if(Gate::denies('doctor_round_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $doctorRound->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
