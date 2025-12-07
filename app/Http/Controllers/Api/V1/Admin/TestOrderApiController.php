<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestOrderRequest;
use App\Http\Requests\UpdateTestOrderRequest;
use App\Http\Resources\Admin\TestOrderResource;
use App\Models\TestOrder;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestOrderApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('test_order_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestOrderResource(TestOrder::with(['patient', 'doctor'])->get());
    }

    public function store(StoreTestOrderRequest $request)
    {
        $testOrder = TestOrder::create($request->all());

        return (new TestOrderResource($testOrder))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(TestOrder $testOrder)
    {
        abort_if(Gate::denies('test_order_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestOrderResource($testOrder->load(['patient', 'doctor']));
    }

    public function update(UpdateTestOrderRequest $request, TestOrder $testOrder)
    {
        $testOrder->update($request->all());

        return (new TestOrderResource($testOrder))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(TestOrder $testOrder)
    {
        abort_if(Gate::denies('test_order_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testOrder->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
