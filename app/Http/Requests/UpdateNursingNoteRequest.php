<?php

namespace App\Http\Requests;

use App\Models\NursingNote;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateNursingNoteRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('nursing_note_edit');
    }

    public function rules()
    {
        return [
            'recorded_at' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
            'bp' => [
                'string',
                'nullable',
            ],
            'pulse' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'temperature' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'spo_2' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'respiration_rate' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
        ];
    }
}
