<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNursingNoteDetailRequest;
use App\Http\Requests\UpdateNursingNoteDetailRequest;
use App\Http\Resources\Admin\NursingNoteDetailResource;
use App\Models\NursingNoteDetail;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NursingNoteDetailApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('nursing_note_detail_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new NursingNoteDetailResource(NursingNoteDetail::with(['admission'])->get());
    }

    public function store(StoreNursingNoteDetailRequest $request)
    {
        $nursingNoteDetail = NursingNoteDetail::create($request->all());

        return (new NursingNoteDetailResource($nursingNoteDetail))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(NursingNoteDetail $nursingNoteDetail)
    {
        abort_if(Gate::denies('nursing_note_detail_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new NursingNoteDetailResource($nursingNoteDetail->load(['admission']));
    }

    public function update(UpdateNursingNoteDetailRequest $request, NursingNoteDetail $nursingNoteDetail)
    {
        $nursingNoteDetail->update($request->all());

        return (new NursingNoteDetailResource($nursingNoteDetail))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(NursingNoteDetail $nursingNoteDetail)
    {
        abort_if(Gate::denies('nursing_note_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $nursingNoteDetail->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
