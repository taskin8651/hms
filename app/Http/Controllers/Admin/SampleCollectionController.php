<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroySampleCollectionRequest;
use App\Http\Requests\StoreSampleCollectionRequest;
use App\Http\Requests\UpdateSampleCollectionRequest;
use App\Models\SampleCollection;
use App\Models\TestOrderItem;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SampleCollectionController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('sample_collection_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $sampleCollections = SampleCollection::with(['test_order_item', 'collected_by'])->get();

        return view('admin.sampleCollections.index', compact('sampleCollections'));
    }

    public function create()
    {
        abort_if(Gate::denies('sample_collection_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_order_items = TestOrderItem::pluck('price', 'id')->prepend(trans('global.pleaseSelect'), '');

        $collected_bies = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.sampleCollections.create', compact('collected_bies', 'test_order_items'));
    }

    public function store(StoreSampleCollectionRequest $request)
    {
        $sampleCollection = SampleCollection::create($request->all());

        return redirect()->route('admin.sample-collections.index');
    }

    public function edit(SampleCollection $sampleCollection)
    {
        abort_if(Gate::denies('sample_collection_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $test_order_items = TestOrderItem::pluck('price', 'id')->prepend(trans('global.pleaseSelect'), '');

        $collected_bies = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $sampleCollection->load('test_order_item', 'collected_by');

        return view('admin.sampleCollections.edit', compact('collected_bies', 'sampleCollection', 'test_order_items'));
    }

    public function update(UpdateSampleCollectionRequest $request, SampleCollection $sampleCollection)
    {
        $sampleCollection->update($request->all());

        return redirect()->route('admin.sample-collections.index');
    }

    public function show(SampleCollection $sampleCollection)
    {
        abort_if(Gate::denies('sample_collection_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $sampleCollection->load('test_order_item', 'collected_by');

        return view('admin.sampleCollections.show', compact('sampleCollection'));
    }

    public function destroy(SampleCollection $sampleCollection)
    {
        abort_if(Gate::denies('sample_collection_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $sampleCollection->delete();

        return back();
    }

    public function massDestroy(MassDestroySampleCollectionRequest $request)
    {
        $sampleCollections = SampleCollection::find(request('ids'));

        foreach ($sampleCollections as $sampleCollection) {
            $sampleCollection->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
