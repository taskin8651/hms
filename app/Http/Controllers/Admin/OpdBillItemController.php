<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyOpdBillItemRequest;
use App\Http\Requests\StoreOpdBillItemRequest;
use App\Http\Requests\UpdateOpdBillItemRequest;
use App\Models\BillingItem;
use App\Models\OpdBill;
use App\Models\OpdBillItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OpdBillItemController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('opd_bill_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdBillItems = OpdBillItem::with(['opd_bill', 'billing_item'])->get();

        return view('admin.opdBillItems.index', compact('opdBillItems'));
    }

    public function create()
    {
        abort_if(Gate::denies('opd_bill_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opd_bills = OpdBill::pluck('bill_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $billing_items = BillingItem::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.opdBillItems.create', compact('billing_items', 'opd_bills'));
    }

    public function store(StoreOpdBillItemRequest $request)
    {
        $opdBillItem = OpdBillItem::create($request->all());

        return redirect()->route('admin.opd-bill-items.index');
    }

    public function edit(OpdBillItem $opdBillItem)
    {
        abort_if(Gate::denies('opd_bill_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opd_bills = OpdBill::pluck('bill_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $billing_items = BillingItem::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $opdBillItem->load('opd_bill', 'billing_item');

        return view('admin.opdBillItems.edit', compact('billing_items', 'opdBillItem', 'opd_bills'));
    }

    public function update(UpdateOpdBillItemRequest $request, OpdBillItem $opdBillItem)
    {
        $opdBillItem->update($request->all());

        return redirect()->route('admin.opd-bill-items.index');
    }

    public function show(OpdBillItem $opdBillItem)
    {
        abort_if(Gate::denies('opd_bill_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdBillItem->load('opd_bill', 'billing_item');

        return view('admin.opdBillItems.show', compact('opdBillItem'));
    }

    public function destroy(OpdBillItem $opdBillItem)
    {
        abort_if(Gate::denies('opd_bill_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $opdBillItem->delete();

        return back();
    }

    public function massDestroy(MassDestroyOpdBillItemRequest $request)
    {
        $opdBillItems = OpdBillItem::find(request('ids'));

        foreach ($opdBillItems as $opdBillItem) {
            $opdBillItem->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
