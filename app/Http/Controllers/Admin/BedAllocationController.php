<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyBedAllocationRequest;
use App\Http\Requests\StoreBedAllocationRequest;
use App\Http\Requests\UpdateBedAllocationRequest;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\BedAllocation;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BedAllocationController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('bed_allocation_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $bedAllocations = BedAllocation::with(['admission', 'bed'])->get();

        return view('admin.bedAllocations.index', compact('bedAllocations'));
    }

    public function create()
    {
        abort_if(Gate::denies('bed_allocation_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admissions = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $beds = Bed::pluck('bed_number', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.bedAllocations.create', compact('admissions', 'beds'));
    }

    public function store(StoreBedAllocationRequest $request)
    {
        $bedAllocation = BedAllocation::create($request->all());

        return redirect()->route('admin.bed-allocations.index');
    }

    public function edit(BedAllocation $bedAllocation)
    {
        abort_if(Gate::denies('bed_allocation_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admissions = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $beds = Bed::pluck('bed_number', 'id')->prepend(trans('global.pleaseSelect'), '');

        $bedAllocation->load('admission', 'bed');

        return view('admin.bedAllocations.edit', compact('admissions', 'bedAllocation', 'beds'));
    }

    public function update(UpdateBedAllocationRequest $request, BedAllocation $bedAllocation)
    {
        $bedAllocation->update($request->all());

        return redirect()->route('admin.bed-allocations.index');
    }

    public function show(BedAllocation $bedAllocation)
    {
        abort_if(Gate::denies('bed_allocation_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $bedAllocation->load('admission', 'bed');

        return view('admin.bedAllocations.show', compact('bedAllocation'));
    }

    public function destroy(BedAllocation $bedAllocation)
    {
        abort_if(Gate::denies('bed_allocation_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $bedAllocation->delete();

        return back();
    }

    public function massDestroy(MassDestroyBedAllocationRequest $request)
    {
        $bedAllocations = BedAllocation::find(request('ids'));

        foreach ($bedAllocations as $bedAllocation) {
            $bedAllocation->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
