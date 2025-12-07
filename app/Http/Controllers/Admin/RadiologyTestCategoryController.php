<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyRadiologyTestCategoryRequest;
use App\Http\Requests\StoreRadiologyTestCategoryRequest;
use App\Http\Requests\UpdateRadiologyTestCategoryRequest;
use App\Models\RadiologyTestCategory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologyTestCategoryController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('radiology_test_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyTestCategories = RadiologyTestCategory::all();

        return view('admin.radiologyTestCategories.index', compact('radiologyTestCategories'));
    }

    public function create()
    {
        abort_if(Gate::denies('radiology_test_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.radiologyTestCategories.create');
    }

    public function store(StoreRadiologyTestCategoryRequest $request)
    {
        $radiologyTestCategory = RadiologyTestCategory::create($request->all());

        return redirect()->route('admin.radiology-test-categories.index');
    }

    public function edit(RadiologyTestCategory $radiologyTestCategory)
    {
        abort_if(Gate::denies('radiology_test_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.radiologyTestCategories.edit', compact('radiologyTestCategory'));
    }

    public function update(UpdateRadiologyTestCategoryRequest $request, RadiologyTestCategory $radiologyTestCategory)
    {
        $radiologyTestCategory->update($request->all());

        return redirect()->route('admin.radiology-test-categories.index');
    }

    public function show(RadiologyTestCategory $radiologyTestCategory)
    {
        abort_if(Gate::denies('radiology_test_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.radiologyTestCategories.show', compact('radiologyTestCategory'));
    }

    public function destroy(RadiologyTestCategory $radiologyTestCategory)
    {
        abort_if(Gate::denies('radiology_test_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyTestCategory->delete();

        return back();
    }

    public function massDestroy(MassDestroyRadiologyTestCategoryRequest $request)
    {
        $radiologyTestCategories = RadiologyTestCategory::find(request('ids'));

        foreach ($radiologyTestCategories as $radiologyTestCategory) {
            $radiologyTestCategory->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
