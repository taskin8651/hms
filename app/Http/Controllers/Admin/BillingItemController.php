<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyBillingItemRequest;
use App\Http\Requests\StoreBillingItemRequest;
use App\Http\Requests\UpdateBillingItemRequest;
use App\Models\BillingItem;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BillingItemController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('billing_item_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $billingItems = BillingItem::all();

        return view('admin.billingItems.index', compact('billingItems'));
    }

    public function create()
    {
        abort_if(Gate::denies('billing_item_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.billingItems.create');
    }

    public function store(StoreBillingItemRequest $request)
    {
        $billingItem = BillingItem::create($request->all());

        return redirect()->route('admin.billing-items.index');
    }

    public function edit(BillingItem $billingItem)
    {
        abort_if(Gate::denies('billing_item_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.billingItems.edit', compact('billingItem'));
    }

    public function update(UpdateBillingItemRequest $request, BillingItem $billingItem)
    {
        $billingItem->update($request->all());

        return redirect()->route('admin.billing-items.index');
    }

    public function show(BillingItem $billingItem)
    {
        abort_if(Gate::denies('billing_item_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.billingItems.show', compact('billingItem'));
    }

    public function destroy(BillingItem $billingItem)
    {
        abort_if(Gate::denies('billing_item_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $billingItem->delete();

        return back();
    }

    public function massDestroy(MassDestroyBillingItemRequest $request)
    {
        $billingItems = BillingItem::find(request('ids'));

        foreach ($billingItems as $billingItem) {
            $billingItem->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
