<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyIpdBillItemRequest;
use App\Http\Requests\StoreIpdBillItemRequest;
use App\Http\Requests\UpdateIpdBillItemRequest;
use App\Models\BillingItem;
use App\Models\IpdBill;
use App\Models\IpdBillItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IpdBillItemController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('ipd_bill_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipdBillItems = IpdBillItem::with(['ipd_bill', 'billing_item'])->get();

        return view('admin.ipdBillItems.index', compact('ipdBillItems'));
    }

    public function create()
    {
        abort_if(Gate::denies('ipd_bill_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipd_bills = IpdBill::pluck('bill_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $billing_items = BillingItem::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.ipdBillItems.create', compact('billing_items', 'ipd_bills'));
    }

    public function store(StoreIpdBillItemRequest $request)
    {
        $ipdBillItem = IpdBillItem::create($request->all());

        return redirect()->route('admin.ipd-bill-items.index');
    }

    public function edit(IpdBillItem $ipdBillItem)
    {
        abort_if(Gate::denies('ipd_bill_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipd_bills = IpdBill::pluck('bill_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $billing_items = BillingItem::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $ipdBillItem->load('ipd_bill', 'billing_item');

        return view('admin.ipdBillItems.edit', compact('billing_items', 'ipdBillItem', 'ipd_bills'));
    }

    public function update(UpdateIpdBillItemRequest $request, IpdBillItem $ipdBillItem)
    {
        $ipdBillItem->update($request->all());

        return redirect()->route('admin.ipd-bill-items.index');
    }

    public function show(IpdBillItem $ipdBillItem)
    {
        abort_if(Gate::denies('ipd_bill_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipdBillItem->load('ipd_bill', 'billing_item');

        return view('admin.ipdBillItems.show', compact('ipdBillItem'));
    }

    public function destroy(IpdBillItem $ipdBillItem)
    {
        abort_if(Gate::denies('ipd_bill_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $ipdBillItem->delete();

        return back();
    }

    public function massDestroy(MassDestroyIpdBillItemRequest $request)
    {
        $ipdBillItems = IpdBillItem::find(request('ids'));

        foreach ($ipdBillItems as $ipdBillItem) {
            $ipdBillItem->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
