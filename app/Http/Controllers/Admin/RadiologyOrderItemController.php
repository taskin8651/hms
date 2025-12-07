<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyRadiologyOrderItemRequest;
use App\Http\Requests\StoreRadiologyOrderItemRequest;
use App\Http\Requests\UpdateRadiologyOrderItemRequest;
use App\Models\RadiologyOrder;
use App\Models\RadiologyOrderItem;
use App\Models\RadiologyTest;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologyOrderItemController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('radiology_order_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyOrderItems = RadiologyOrderItem::with(['radiology_order', 'test'])->get();

        return view('admin.radiologyOrderItems.index', compact('radiologyOrderItems'));
    }

    public function create()
    {
        abort_if(Gate::denies('radiology_order_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiology_orders = RadiologyOrder::pluck('order_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $tests = RadiologyTest::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.radiologyOrderItems.create', compact('radiology_orders', 'tests'));
    }

    public function store(StoreRadiologyOrderItemRequest $request)
    {
        $radiologyOrderItem = RadiologyOrderItem::create($request->all());

        return redirect()->route('admin.radiology-order-items.index');
    }

    public function edit(RadiologyOrderItem $radiologyOrderItem)
    {
        abort_if(Gate::denies('radiology_order_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiology_orders = RadiologyOrder::pluck('order_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $tests = RadiologyTest::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $radiologyOrderItem->load('radiology_order', 'test');

        return view('admin.radiologyOrderItems.edit', compact('radiologyOrderItem', 'radiology_orders', 'tests'));
    }

    public function update(UpdateRadiologyOrderItemRequest $request, RadiologyOrderItem $radiologyOrderItem)
    {
        $radiologyOrderItem->update($request->all());

        return redirect()->route('admin.radiology-order-items.index');
    }

    public function show(RadiologyOrderItem $radiologyOrderItem)
    {
        abort_if(Gate::denies('radiology_order_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyOrderItem->load('radiology_order', 'test');

        return view('admin.radiologyOrderItems.show', compact('radiologyOrderItem'));
    }

    public function destroy(RadiologyOrderItem $radiologyOrderItem)
    {
        abort_if(Gate::denies('radiology_order_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyOrderItem->delete();

        return back();
    }

    public function massDestroy(MassDestroyRadiologyOrderItemRequest $request)
    {
        $radiologyOrderItems = RadiologyOrderItem::find(request('ids'));

        foreach ($radiologyOrderItems as $radiologyOrderItem) {
            $radiologyOrderItem->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
