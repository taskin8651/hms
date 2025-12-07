<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRadiologyTestCategoryRequest;
use App\Http\Requests\UpdateRadiologyTestCategoryRequest;
use App\Http\Resources\Admin\RadiologyTestCategoryResource;
use App\Models\RadiologyTestCategory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologyTestCategoryApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('radiology_test_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologyTestCategoryResource(RadiologyTestCategory::all());
    }

    public function store(StoreRadiologyTestCategoryRequest $request)
    {
        $radiologyTestCategory = RadiologyTestCategory::create($request->all());

        return (new RadiologyTestCategoryResource($radiologyTestCategory))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(RadiologyTestCategory $radiologyTestCategory)
    {
        abort_if(Gate::denies('radiology_test_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologyTestCategoryResource($radiologyTestCategory);
    }

    public function update(UpdateRadiologyTestCategoryRequest $request, RadiologyTestCategory $radiologyTestCategory)
    {
        $radiologyTestCategory->update($request->all());

        return (new RadiologyTestCategoryResource($radiologyTestCategory))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(RadiologyTestCategory $radiologyTestCategory)
    {
        abort_if(Gate::denies('radiology_test_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyTestCategory->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
