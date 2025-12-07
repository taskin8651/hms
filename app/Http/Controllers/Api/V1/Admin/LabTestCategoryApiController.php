<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLabTestCategoryRequest;
use App\Http\Requests\UpdateLabTestCategoryRequest;
use App\Http\Resources\Admin\LabTestCategoryResource;
use App\Models\LabTestCategory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LabTestCategoryApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('lab_test_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new LabTestCategoryResource(LabTestCategory::all());
    }

    public function store(StoreLabTestCategoryRequest $request)
    {
        $labTestCategory = LabTestCategory::create($request->all());

        return (new LabTestCategoryResource($labTestCategory))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(LabTestCategory $labTestCategory)
    {
        abort_if(Gate::denies('lab_test_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new LabTestCategoryResource($labTestCategory);
    }

    public function update(UpdateLabTestCategoryRequest $request, LabTestCategory $labTestCategory)
    {
        $labTestCategory->update($request->all());

        return (new LabTestCategoryResource($labTestCategory))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(LabTestCategory $labTestCategory)
    {
        abort_if(Gate::denies('lab_test_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labTestCategory->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
