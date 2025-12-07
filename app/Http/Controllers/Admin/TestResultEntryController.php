<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyTestResultEntryRequest;
use App\Http\Requests\StoreTestResultEntryRequest;
use App\Http\Requests\UpdateTestResultEntryRequest;
use App\Models\TestOrderItem;
use App\Models\TestResultEntry;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestResultEntryController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('test_result_entry_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testResultEntries = TestResultEntry::with(['test_order_item'])->get();

        return view('admin.testResultEntries.index', compact('testResultEntries'));
    }

    public function create()
    {
        abort_if(Gate::denies('test_result_entry_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_order_items = TestOrderItem::pluck('price', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.testResultEntries.create', compact('test_order_items'));
    }

    public function store(StoreTestResultEntryRequest $request)
    {
        $testResultEntry = TestResultEntry::create($request->all());

        return redirect()->route('admin.test-result-entries.index');
    }

    public function edit(TestResultEntry $testResultEntry)
    {
        abort_if(Gate::denies('test_result_entry_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_order_items = TestOrderItem::pluck('price', 'id')->prepend(trans('global.pleaseSelect'), '');

        $testResultEntry->load('test_order_item');

        return view('admin.testResultEntries.edit', compact('testResultEntry', 'test_order_items'));
    }

    public function update(UpdateTestResultEntryRequest $request, TestResultEntry $testResultEntry)
    {
        $testResultEntry->update($request->all());

        return redirect()->route('admin.test-result-entries.index');
    }

    public function show(TestResultEntry $testResultEntry)
    {
        abort_if(Gate::denies('test_result_entry_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testResultEntry->load('test_order_item');

        return view('admin.testResultEntries.show', compact('testResultEntry'));
    }

    public function destroy(TestResultEntry $testResultEntry)
    {
        abort_if(Gate::denies('test_result_entry_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $testResultEntry->delete();

        return back();
    }

    public function massDestroy(MassDestroyTestResultEntryRequest $request)
    {
        $testResultEntries = TestResultEntry::find(request('ids'));

        foreach ($testResultEntries as $testResultEntry) {
            $testResultEntry->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
