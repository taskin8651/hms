<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyLabTestCategoryRequest;
use App\Http\Requests\StoreLabTestCategoryRequest;
use App\Http\Requests\UpdateLabTestCategoryRequest;
use App\Models\LabTestCategory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LabTestCategoryController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('lab_test_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labTestCategories = LabTestCategory::all();

        return view('admin.labTestCategories.index', compact('labTestCategories'));
    }

    public function create()
    {
        abort_if(Gate::denies('lab_test_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.labTestCategories.create');
    }

    public function store(StoreLabTestCategoryRequest $request)
    {
        $labTestCategory = LabTestCategory::create($request->all());

        return redirect()->route('admin.lab-test-categories.index');
    }

    public function edit(LabTestCategory $labTestCategory)
    {
        abort_if(Gate::denies('lab_test_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.labTestCategories.edit', compact('labTestCategory'));
    }

    public function update(UpdateLabTestCategoryRequest $request, LabTestCategory $labTestCategory)
    {
        $labTestCategory->update($request->all());

        return redirect()->route('admin.lab-test-categories.index');
    }

    public function show(LabTestCategory $labTestCategory)
    {
        abort_if(Gate::denies('lab_test_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.labTestCategories.show', compact('labTestCategory'));
    }

    public function destroy(LabTestCategory $labTestCategory)
    {
        abort_if(Gate::denies('lab_test_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labTestCategory->delete();

        return back();
    }

    public function massDestroy(MassDestroyLabTestCategoryRequest $request)
    {
        $labTestCategories = LabTestCategory::find(request('ids'));

        foreach ($labTestCategories as $labTestCategory) {
            $labTestCategory->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
