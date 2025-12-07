<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyLabParameterRangeRequest;
use App\Http\Requests\StoreLabParameterRangeRequest;
use App\Http\Requests\UpdateLabParameterRangeRequest;
use App\Models\LabParameter;
use App\Models\LabParameterRange;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LabParameterRangeController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('lab_parameter_range_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labParameterRanges = LabParameterRange::with(['parameter'])->get();

        return view('admin.labParameterRanges.index', compact('labParameterRanges'));
    }

    public function create()
    {
        abort_if(Gate::denies('lab_parameter_range_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $parameters = LabParameter::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.labParameterRanges.create', compact('parameters'));
    }

    public function store(StoreLabParameterRangeRequest $request)
    {
        $labParameterRange = LabParameterRange::create($request->all());

        return redirect()->route('admin.lab-parameter-ranges.index');
    }

    public function edit(LabParameterRange $labParameterRange)
    {
        abort_if(Gate::denies('lab_parameter_range_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $parameters = LabParameter::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $labParameterRange->load('parameter');

        return view('admin.labParameterRanges.edit', compact('labParameterRange', 'parameters'));
    }

    public function update(UpdateLabParameterRangeRequest $request, LabParameterRange $labParameterRange)
    {
        $labParameterRange->update($request->all());

        return redirect()->route('admin.lab-parameter-ranges.index');
    }

    public function show(LabParameterRange $labParameterRange)
    {
        abort_if(Gate::denies('lab_parameter_range_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labParameterRange->load('parameter');

        return view('admin.labParameterRanges.show', compact('labParameterRange'));
    }

    public function destroy(LabParameterRange $labParameterRange)
    {
        abort_if(Gate::denies('lab_parameter_range_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $labParameterRange->delete();

        return back();
    }

    public function massDestroy(MassDestroyLabParameterRangeRequest $request)
    {
        $labParameterRanges = LabParameterRange::find(request('ids'));

        foreach ($labParameterRanges as $labParameterRange) {
            $labParameterRange->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
