<?php

namespace App\Http\Requests;

use App\Models\NursingNoteDetail;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreNursingNoteDetailRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('nursing_note_detail_create');
    }

    public function rules()
    {
        return [];
    }
}
