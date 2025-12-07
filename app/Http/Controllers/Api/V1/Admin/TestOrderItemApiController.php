<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestOrderItemRequest;
use App\Http\Requests\UpdateTestOrderItemRequest;
use App\Http\Resources\Admin\TestOrderItemResource;
use App\Models\TestOrderItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestOrderItemApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('test_order_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestOrderItemResource(TestOrderItem::with(['test_order', 'test'])->get());
    }

    public function store(StoreTestOrderItemRequest $request)
    {
        $testOrderItem = TestOrderItem::create($request->all());

        return (new TestOrderItemResource($testOrderItem))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(TestOrderItem $testOrderItem)
    {
        abort_if(Gate::denies('test_order_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new TestOrderItemResource($testOrderItem->load(['test_order', 'test']));
    }

    public function update(UpdateTestOrderItemRequest $request, TestOrderItem $testOrderItem)
    {
        $testOrderItem->update($request->all());

        return (new TestOrderItemResource($testOrderItem))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(TestOrderItem $testOrderItem)
    {
        abort_if(Gate::denies('test_order_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testOrderItem->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
