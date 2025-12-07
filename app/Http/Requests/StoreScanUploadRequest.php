<?php

namespace App\Http\Requests;

use App\Models\ScanUpload;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreScanUploadRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('scan_upload_create');
    }

    public function rules()
    {
        return [
            'scan_image' => [
                'array',
            ],
            'uploaded_at' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
