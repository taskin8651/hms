<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLabParameterRequest;
use App\Http\Requests\UpdateLabParameterRequest;
use App\Http\Resources\Admin\LabParameterResource;
use App\Models\LabParameter;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LabParameterApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('lab_parameter_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new LabParameterResource(LabParameter::with(['test'])->get());
    }

    public function store(StoreLabParameterRequest $request)
    {
        $labParameter = LabParameter::create($request->all());

        return (new LabParameterResource($labParameter))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(LabParameter $labParameter)
    {
        abort_if(Gate::denies('lab_parameter_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new LabParameterResource($labParameter->load(['test']));
    }

    public function update(UpdateLabParameterRequest $request, LabParameter $labParameter)
    {
        $labParameter->update($request->all());

        return (new LabParameterResource($labParameter))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(LabParameter $labParameter)
    {
        abort_if(Gate::denies('lab_parameter_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labParameter->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
