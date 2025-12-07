<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyNursingNoteRequest;
use App\Http\Requests\StoreNursingNoteRequest;
use App\Http\Requests\UpdateNursingNoteRequest;
use App\Models\Admission;
use App\Models\NursingNote;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NursingNotesController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('nursing_note_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $nursingNotes = NursingNote::with(['admission'])->get();

        return view('admin.nursingNotes.index', compact('nursingNotes'));
    }

    public function create()
    {
        abort_if(Gate::denies('nursing_note_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admissions = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.nursingNotes.create', compact('admissions'));
    }

    public function store(StoreNursingNoteRequest $request)
    {
        $nursingNote = NursingNote::create($request->all());

        return redirect()->route('admin.nursing-notes.index');
    }

    public function edit(NursingNote $nursingNote)
    {
        abort_if(Gate::denies('nursing_note_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $admissions = Admission::pluck('admission_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $nursingNote->load('admission');

        return view('admin.nursingNotes.edit', compact('admissions', 'nursingNote'));
    }

    public function update(UpdateNursingNoteRequest $request, NursingNote $nursingNote)
    {
        $nursingNote->update($request->all());

        return redirect()->route('admin.nursing-notes.index');
    }

    public function show(NursingNote $nursingNote)
    {
        abort_if(Gate::denies('nursing_note_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $nursingNote->load('admission');

        return view('admin.nursingNotes.show', compact('nursingNote'));
    }

    public function destroy(NursingNote $nursingNote)
    {
        abort_if(Gate::denies('nursing_note_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $nursingNote->delete();

        return back();
    }

    public function massDestroy(MassDestroyNursingNoteRequest $request)
    {
        $nursingNotes = NursingNote::find(request('ids'));

        foreach ($nursingNotes as $nursingNote) {
            $nursingNote->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
