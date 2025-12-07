<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNursingNoteRequest;
use App\Http\Requests\UpdateNursingNoteRequest;
use App\Http\Resources\Admin\NursingNoteResource;
use App\Models\NursingNote;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NursingNotesApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('nursing_note_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new NursingNoteResource(NursingNote::with(['admission'])->get());
    }

    public function store(StoreNursingNoteRequest $request)
    {
        $nursingNote = NursingNote::create($request->all());

        return (new NursingNoteResource($nursingNote))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(NursingNote $nursingNote)
    {
        abort_if(Gate::denies('nursing_note_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new NursingNoteResource($nursingNote->load(['admission']));
    }

    public function update(UpdateNursingNoteRequest $request, NursingNote $nursingNote)
    {
        $nursingNote->update($request->all());

        return (new NursingNoteResource($nursingNote))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(NursingNote $nursingNote)
    {
        abort_if(Gate::denies('nursing_note_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $nursingNote->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
