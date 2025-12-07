<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOpdVisitRequest;
use App\Http\Requests\UpdateOpdVisitRequest;
use App\Http\Resources\Admin\OpdVisitResource;
use App\Models\OpdVisit;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OpdVisitApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('opd_visit_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new OpdVisitResource(OpdVisit::with(['appointment', 'patient', 'doctor'])->get());
    }

    public function store(StoreOpdVisitRequest $request)
    {
        $opdVisit = OpdVisit::create($request->all());

        return (new OpdVisitResource($opdVisit))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(OpdVisit $opdVisit)
    {
        abort_if(Gate::denies('opd_visit_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new OpdVisitResource($opdVisit->load(['appointment', 'patient', 'doctor']));
    }

    public function update(UpdateOpdVisitRequest $request, OpdVisit $opdVisit)
    {
        $opdVisit->update($request->all());

        return (new OpdVisitResource($opdVisit))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(OpdVisit $opdVisit)
    {
        abort_if(Gate::denies('opd_visit_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdVisit->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
