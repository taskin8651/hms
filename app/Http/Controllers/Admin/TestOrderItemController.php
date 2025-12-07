<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyTestOrderItemRequest;
use App\Http\Requests\StoreTestOrderItemRequest;
use App\Http\Requests\UpdateTestOrderItemRequest;
use App\Models\LabTest;
use App\Models\TestOrder;
use App\Models\TestOrderItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestOrderItemController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('test_order_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testOrderItems = TestOrderItem::with(['test_order', 'test'])->get();

        return view('admin.testOrderItems.index', compact('testOrderItems'));
    }

    public function create()
    {
        abort_if(Gate::denies('test_order_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_orders = TestOrder::pluck('order_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $tests = LabTest::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.testOrderItems.create', compact('test_orders', 'tests'));
    }

    public function store(StoreTestOrderItemRequest $request)
    {
        $testOrderItem = TestOrderItem::create($request->all());

        return redirect()->route('admin.test-order-items.index');
    }

    public function edit(TestOrderItem $testOrderItem)
    {
        abort_if(Gate::denies('test_order_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_orders = TestOrder::pluck('order_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $tests = LabTest::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $testOrderItem->load('test_order', 'test');

        return view('admin.testOrderItems.edit', compact('testOrderItem', 'test_orders', 'tests'));
    }

    public function update(UpdateTestOrderItemRequest $request, TestOrderItem $testOrderItem)
    {
        $testOrderItem->update($request->all());

        return redirect()->route('admin.test-order-items.index');
    }

    public function show(TestOrderItem $testOrderItem)
    {
        abort_if(Gate::denies('test_order_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testOrderItem->load('test_order', 'test');

        return view('admin.testOrderItems.show', compact('testOrderItem'));
    }

    public function destroy(TestOrderItem $testOrderItem)
    {
        abort_if(Gate::denies('test_order_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testOrderItem->delete();

        return back();
    }

    public function massDestroy(MassDestroyTestOrderItemRequest $request)
    {
        $testOrderItems = TestOrderItem::find(request('ids'));

        foreach ($testOrderItems as $testOrderItem) {
            $testOrderItem->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
