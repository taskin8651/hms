<?php

namespace App\Http\Requests;

use App\Models\NursingNoteDetail;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyNursingNoteDetailRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('nursing_note_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:nursing_note_details,id',
        ];
    }
}
