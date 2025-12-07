<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyNursingNoteDetailRequest;
use App\Http\Requests\StoreNursingNoteDetailRequest;
use App\Http\Requests\UpdateNursingNoteDetailRequest;
use App\Models\Admission;
use App\Models\NursingNoteDetail;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NursingNoteDetailController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('nursing_note_detail_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $nursingNoteDetails = NursingNoteDetail::with(['admission'])->get();

        return view('admin.nursingNoteDetails.index', compact('nursingNoteDetails'));
    }

    public function create()
    {
        abort_if(Gate::denies('nursing_note_detail_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admissions = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.nursingNoteDetails.create', compact('admissions'));
    }

    public function store(StoreNursingNoteDetailRequest $request)
    {
        $nursingNoteDetail = NursingNoteDetail::create($request->all());

        return redirect()->route('admin.nursing-note-details.index');
    }

    public function edit(NursingNoteDetail $nursingNoteDetail)
    {
        abort_if(Gate::denies('nursing_note_detail_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admissions = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $nursingNoteDetail->load('admission');

        return view('admin.nursingNoteDetails.edit', compact('admissions', 'nursingNoteDetail'));
    }

    public function update(UpdateNursingNoteDetailRequest $request, NursingNoteDetail $nursingNoteDetail)
    {
        $nursingNoteDetail->update($request->all());

        return redirect()->route('admin.nursing-note-details.index');
    }

    public function show(NursingNoteDetail $nursingNoteDetail)
    {
        abort_if(Gate::denies('nursing_note_detail_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $nursingNoteDetail->load('admission');

        return view('admin.nursingNoteDetails.show', compact('nursingNoteDetail'));
    }

    public function destroy(NursingNoteDetail $nursingNoteDetail)
    {
        abort_if(Gate::denies('nursing_note_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $nursingNoteDetail->delete();

        return back();
    }

    public function massDestroy(MassDestroyNursingNoteDetailRequest $request)
    {
        $nursingNoteDetails = NursingNoteDetail::find(request('ids'));

        foreach ($nursingNoteDetails as $nursingNoteDetail) {
            $nursingNoteDetail->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
