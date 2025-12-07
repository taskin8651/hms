<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBedRequest;
use App\Http\Requests\UpdateBedRequest;
use App\Http\Resources\Admin\BedResource;
use App\Models\Bed;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BedApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('bed_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new BedResource(Bed::with(['room'])->get());
    }

    public function store(StoreBedRequest $request)
    {
        $bed = Bed::create($request->all());

        return (new BedResource($bed))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Bed $bed)
    {
        abort_if(Gate::denies('bed_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new BedResource($bed->load(['room']));
    }

    public function update(UpdateBedRequest $request, Bed $bed)
    {
        $bed->update($request->all());

        return (new BedResource($bed))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(Bed $bed)
    {
        abort_if(Gate::denies('bed_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $bed->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
