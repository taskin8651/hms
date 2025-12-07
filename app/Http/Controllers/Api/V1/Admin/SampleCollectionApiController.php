<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSampleCollectionRequest;
use App\Http\Requests\UpdateSampleCollectionRequest;
use App\Http\Resources\Admin\SampleCollectionResource;
use App\Models\SampleCollection;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SampleCollectionApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('sample_collection_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new SampleCollectionResource(SampleCollection::with(['test_order_item', 'collected_by'])->get());
    }

    public function store(StoreSampleCollectionRequest $request)
    {
        $sampleCollection = SampleCollection::create($request->all());

        return (new SampleCollectionResource($sampleCollection))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(SampleCollection $sampleCollection)
    {
        abort_if(Gate::denies('sample_collection_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new SampleCollectionResource($sampleCollection->load(['test_order_item', 'collected_by']));
    }

    public function update(UpdateSampleCollectionRequest $request, SampleCollection $sampleCollection)
    {
        $sampleCollection->update($request->all());

        return (new SampleCollectionResource($sampleCollection))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(SampleCollection $sampleCollection)
    {
        abort_if(Gate::denies('sample_collection_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $sampleCollection->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
