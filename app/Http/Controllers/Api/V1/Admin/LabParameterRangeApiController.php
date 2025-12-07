<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLabParameterRangeRequest;
use App\Http\Requests\UpdateLabParameterRangeRequest;
use App\Http\Resources\Admin\LabParameterRangeResource;
use App\Models\LabParameterRange;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LabParameterRangeApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('lab_parameter_range_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new LabParameterRangeResource(LabParameterRange::with(['parameter'])->get());
    }

    public function store(StoreLabParameterRangeRequest $request)
    {
        $labParameterRange = LabParameterRange::create($request->all());

        return (new LabParameterRangeResource($labParameterRange))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(LabParameterRange $labParameterRange)
    {
        abort_if(Gate::denies('lab_parameter_range_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new LabParameterRangeResource($labParameterRange->load(['parameter']));
    }

    public function update(UpdateLabParameterRangeRequest $request, LabParameterRange $labParameterRange)
    {
        $labParameterRange->update($request->all());

        return (new LabParameterRangeResource($labParameterRange))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(LabParameterRange $labParameterRange)
    {
        abort_if(Gate::denies('lab_parameter_range_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labParameterRange->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
