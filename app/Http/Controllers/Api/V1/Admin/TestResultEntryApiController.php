<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestResultEntryRequest;
use App\Http\Requests\UpdateTestResultEntryRequest;
use App\Http\Resources\Admin\TestResultEntryResource;
use App\Models\TestResultEntry;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestResultEntryApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('test_result_entry_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestResultEntryResource(TestResultEntry::with(['test_order_item'])->get());
    }

    public function store(StoreTestResultEntryRequest $request)
    {
        $testResultEntry = TestResultEntry::create($request->all());

        return (new TestResultEntryResource($testResultEntry))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(TestResultEntry $testResultEntry)
    {
        abort_if(Gate::denies('test_result_entry_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestResultEntryResource($testResultEntry->load(['test_order_item']));
    }

    public function update(UpdateTestResultEntryRequest $request, TestResultEntry $testResultEntry)
    {
        $testResultEntry->update($request->all());

        return (new TestResultEntryResource($testResultEntry))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(TestResultEntry $testResultEntry)
    {
        abort_if(Gate::denies('test_result_entry_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testResultEntry->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
