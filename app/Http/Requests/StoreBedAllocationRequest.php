<?php

namespace App\Http\Requests;

use App\Models\BedAllocation;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreBedAllocationRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('bed_allocation_create');
    }

    public function rules()
    {
        return [
            'allocated_at' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
            'released_at' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
