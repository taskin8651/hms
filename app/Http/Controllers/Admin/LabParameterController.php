<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyLabParameterRequest;
use App\Http\Requests\StoreLabParameterRequest;
use App\Http\Requests\UpdateLabParameterRequest;
use App\Models\LabParameter;
use App\Models\LabTest;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LabParameterController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('lab_parameter_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labParameters = LabParameter::with(['test'])->get();

        return view('admin.labParameters.index', compact('labParameters'));
    }

    public function create()
    {
        abort_if(Gate::denies('lab_parameter_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $tests = LabTest::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.labParameters.create', compact('tests'));
    }

    public function store(StoreLabParameterRequest $request)
    {
        $labParameter = LabParameter::create($request->all());

        return redirect()->route('admin.lab-parameters.index');
    }

    public function edit(LabParameter $labParameter)
    {
        abort_if(Gate::denies('lab_parameter_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $tests = LabTest::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $labParameter->load('test');

        return view('admin.labParameters.edit', compact('labParameter', 'tests'));
    }

    public function update(UpdateLabParameterRequest $request, LabParameter $labParameter)
    {
        $labParameter->update($request->all());

        return redirect()->route('admin.lab-parameters.index');
    }

    public function show(LabParameter $labParameter)
    {
        abort_if(Gate::denies('lab_parameter_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labParameter->load('test');

        return view('admin.labParameters.show', compact('labParameter'));
    }

    public function destroy(LabParameter $labParameter)
    {
        abort_if(Gate::denies('lab_parameter_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labParameter->delete();

        return back();
    }

    public function massDestroy(MassDestroyLabParameterRequest $request)
    {
        $labParameters = LabParameter::find(request('ids'));

        foreach ($labParameters as $labParameter) {
            $labParameter->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
