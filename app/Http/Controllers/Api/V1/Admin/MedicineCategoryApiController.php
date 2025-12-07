<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicineCategoryRequest;
use App\Http\Requests\UpdateMedicineCategoryRequest;
use App\Http\Resources\Admin\MedicineCategoryResource;
use App\Models\MedicineCategory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MedicineCategoryApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('medicine_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new MedicineCategoryResource(MedicineCategory::all());
    }

    public function store(StoreMedicineCategoryRequest $request)
    {
        $medicineCategory = MedicineCategory::create($request->all());

        return (new MedicineCategoryResource($medicineCategory))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(MedicineCategory $medicineCategory)
    {
        abort_if(Gate::denies('medicine_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new MedicineCategoryResource($medicineCategory);
    }

    public function update(UpdateMedicineCategoryRequest $request, MedicineCategory $medicineCategory)
    {
        $medicineCategory->update($request->all());

        return (new MedicineCategoryResource($medicineCategory))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(MedicineCategory $medicineCategory)
    {
        abort_if(Gate::denies('medicine_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $medicineCategory->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
