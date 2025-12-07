<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRadiologyTestRequest;
use App\Http\Requests\UpdateRadiologyTestRequest;
use App\Http\Resources\Admin\RadiologyTestResource;
use App\Models\RadiologyTest;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologyTestApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('radiology_test_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologyTestResource(RadiologyTest::with(['category'])->get());
    }

    public function store(StoreRadiologyTestRequest $request)
    {
        $radiologyTest = RadiologyTest::create($request->all());

        return (new RadiologyTestResource($radiologyTest))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(RadiologyTest $radiologyTest)
    {
        abort_if(Gate::denies('radiology_test_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologyTestResource($radiologyTest->load(['category']));
    }

    public function update(UpdateRadiologyTestRequest $request, RadiologyTest $radiologyTest)
    {
        $radiologyTest->update($request->all());

        return (new RadiologyTestResource($radiologyTest))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(RadiologyTest $radiologyTest)
    {
        abort_if(Gate::denies('radiology_test_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyTest->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
