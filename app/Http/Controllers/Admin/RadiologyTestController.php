<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyRadiologyTestRequest;
use App\Http\Requests\StoreRadiologyTestRequest;
use App\Http\Requests\UpdateRadiologyTestRequest;
use App\Models\RadiologyTest;
use App\Models\RadiologyTestCategory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologyTestController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('radiology_test_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyTests = RadiologyTest::with(['category'])->get();

        return view('admin.radiologyTests.index', compact('radiologyTests'));
    }

    public function create()
    {
        abort_if(Gate::denies('radiology_test_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = RadiologyTestCategory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.radiologyTests.create', compact('categories'));
    }

    public function store(StoreRadiologyTestRequest $request)
    {
        $radiologyTest = RadiologyTest::create($request->all());

        return redirect()->route('admin.radiology-tests.index');
    }

    public function edit(RadiologyTest $radiologyTest)
    {
        abort_if(Gate::denies('radiology_test_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = RadiologyTestCategory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $radiologyTest->load('category');

        return view('admin.radiologyTests.edit', compact('categories', 'radiologyTest'));
    }

    public function update(UpdateRadiologyTestRequest $request, RadiologyTest $radiologyTest)
    {
        $radiologyTest->update($request->all());

        return redirect()->route('admin.radiology-tests.index');
    }

    public function show(RadiologyTest $radiologyTest)
    {
        abort_if(Gate::denies('radiology_test_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyTest->load('category');

        return view('admin.radiologyTests.show', compact('radiologyTest'));
    }

    public function destroy(RadiologyTest $radiologyTest)
    {
        abort_if(Gate::denies('radiology_test_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyTest->delete();

        return back();
    }

    public function massDestroy(MassDestroyRadiologyTestRequest $request)
    {
        $radiologyTests = RadiologyTest::find(request('ids'));

        foreach ($radiologyTests as $radiologyTest) {
            $radiologyTest->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
