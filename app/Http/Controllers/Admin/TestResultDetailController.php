<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyTestResultDetailRequest;
use App\Http\Requests\StoreTestResultDetailRequest;
use App\Http\Requests\UpdateTestResultDetailRequest;
use App\Models\LabParameter;
use App\Models\TestResultDetail;
use App\Models\TestResultEntry;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestResultDetailController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('test_result_detail_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testResultDetails = TestResultDetail::with(['test_result', 'parameter'])->get();

        return view('admin.testResultDetails.index', compact('testResultDetails'));
    }

    public function create()
    {
        abort_if(Gate::denies('test_result_detail_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_results = TestResultEntry::pluck('result_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parameters = LabParameter::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.testResultDetails.create', compact('parameters', 'test_results'));
    }

    public function store(StoreTestResultDetailRequest $request)
    {
        $testResultDetail = TestResultDetail::create($request->all());

        return redirect()->route('admin.test-result-details.index');
    }

    public function edit(TestResultDetail $testResultDetail)
    {
        abort_if(Gate::denies('test_result_detail_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_results = TestResultEntry::pluck('result_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parameters = LabParameter::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $testResultDetail->load('test_result', 'parameter');

        return view('admin.testResultDetails.edit', compact('parameters', 'testResultDetail', 'test_results'));
    }

    public function update(UpdateTestResultDetailRequest $request, TestResultDetail $testResultDetail)
    {
        $testResultDetail->update($request->all());

        return redirect()->route('admin.test-result-details.index');
    }

    public function show(TestResultDetail $testResultDetail)
    {
        abort_if(Gate::denies('test_result_detail_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testResultDetail->load('test_result', 'parameter');

        return view('admin.testResultDetails.show', compact('testResultDetail'));
    }

    public function destroy(TestResultDetail $testResultDetail)
    {
        abort_if(Gate::denies('test_result_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testResultDetail->delete();

        return back();
    }

    public function massDestroy(MassDestroyTestResultDetailRequest $request)
    {
        $testResultDetails = TestResultDetail::find(request('ids'));

        foreach ($testResultDetails as $testResultDetail) {
            $testResultDetail->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
