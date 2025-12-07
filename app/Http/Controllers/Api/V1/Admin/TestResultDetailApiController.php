<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestResultDetailRequest;
use App\Http\Requests\UpdateTestResultDetailRequest;
use App\Http\Resources\Admin\TestResultDetailResource;
use App\Models\TestResultDetail;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestResultDetailApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('test_result_detail_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestResultDetailResource(TestResultDetail::with(['test_result', 'parameter'])->get());
    }

    public function store(StoreTestResultDetailRequest $request)
    {
        $testResultDetail = TestResultDetail::create($request->all());

        return (new TestResultDetailResource($testResultDetail))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(TestResultDetail $testResultDetail)
    {
        abort_if(Gate::denies('test_result_detail_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestResultDetailResource($testResultDetail->load(['test_result', 'parameter']));
    }

    public function update(UpdateTestResultDetailRequest $request, TestResultDetail $testResultDetail)
    {
        $testResultDetail->update($request->all());

        return (new TestResultDetailResource($testResultDetail))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(TestResultDetail $testResultDetail)
    {
        abort_if(Gate::denies('test_result_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testResultDetail->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
