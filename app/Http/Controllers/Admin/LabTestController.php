<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyLabTestRequest;
use App\Http\Requests\StoreLabTestRequest;
use App\Http\Requests\UpdateLabTestRequest;
use App\Models\LabTest;
use App\Models\LabTestCategory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LabTestController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('lab_test_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labTests = LabTest::with(['category'])->get();

        return view('admin.labTests.index', compact('labTests'));
    }

    public function create()
    {
        abort_if(Gate::denies('lab_test_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = LabTestCategory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.labTests.create', compact('categories'));
    }

    public function store(StoreLabTestRequest $request)
    {
        $labTest = LabTest::create($request->all());

        return redirect()->route('admin.lab-tests.index');
    }

    public function edit(LabTest $labTest)
    {
        abort_if(Gate::denies('lab_test_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = LabTestCategory::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $labTest->load('category');

        return view('admin.labTests.edit', compact('categories', 'labTest'));
    }

    public function update(UpdateLabTestRequest $request, LabTest $labTest)
    {
        $labTest->update($request->all());

        return redirect()->route('admin.lab-tests.index');
    }

    public function show(LabTest $labTest)
    {
        abort_if(Gate::denies('lab_test_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labTest->load('category');

        return view('admin.labTests.show', compact('labTest'));
    }

    public function destroy(LabTest $labTest)
    {
        abort_if(Gate::denies('lab_test_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labTest->delete();

        return back();
    }

    public function massDestroy(MassDestroyLabTestRequest $request)
    {
        $labTests = LabTest::find(request('ids'));

        foreach ($labTests as $labTest) {
            $labTest->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
