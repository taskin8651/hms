<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBedAllocationRequest;
use App\Http\Requests\UpdateBedAllocationRequest;
use App\Http\Resources\Admin\BedAllocationResource;
use App\Models\BedAllocation;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BedAllocationApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('bed_allocation_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new BedAllocationResource(BedAllocation::with(['admission', 'bed'])->get());
    }

    public function store(StoreBedAllocationRequest $request)
    {
        $bedAllocation = BedAllocation::create($request->all());

        return (new BedAllocationResource($bedAllocation))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(BedAllocation $bedAllocation)
    {
        abort_if(Gate::denies('bed_allocation_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new BedAllocationResource($bedAllocation->load(['admission', 'bed']));
    }

    public function update(UpdateBedAllocationRequest $request, BedAllocation $bedAllocation)
    {
        $bedAllocation->update($request->all());

        return (new BedAllocationResource($bedAllocation))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(BedAllocation $bedAllocation)
    {
        abort_if(Gate::denies('bed_allocation_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $bedAllocation->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
