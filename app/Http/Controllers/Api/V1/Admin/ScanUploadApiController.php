<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Requests\StoreScanUploadRequest;
use App\Http\Requests\UpdateScanUploadRequest;
use App\Http\Resources\Admin\ScanUploadResource;
use App\Models\ScanUpload;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ScanUploadApiController extends Controller
{
    use MediaUploadingTrait;

    public function index()
    {
        abort_if(Gate::denies('scan_upload_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ScanUploadResource(ScanUpload::with(['order_item', 'uploaded_by'])->get());
    }

    public function store(StoreScanUploadRequest $request)
    {
        $scanUpload = ScanUpload::create($request->all());

        foreach ($request->input('scan_image', []) as $file) {
            $scanUpload->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('scan_image');
        }

        return (new ScanUploadResource($scanUpload))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(ScanUpload $scanUpload)
    {
        abort_if(Gate::denies('scan_upload_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ScanUploadResource($scanUpload->load(['order_item', 'uploaded_by']));
    }

    public function update(UpdateScanUploadRequest $request, ScanUpload $scanUpload)
    {
        $scanUpload->update($request->all());

        if (count($scanUpload->scan_image) > 0) {
            foreach ($scanUpload->scan_image as $media) {
                if (! in_array($media->file_name, $request->input('scan_image', []))) {
                    $media->delete();
                }
            }
        }
        $media = $scanUpload->scan_image->pluck('file_name')->toArray();
        foreach ($request->input('scan_image', []) as $file) {
            if (count($media) === 0 || ! in_array($file, $media)) {
                $scanUpload->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('scan_image');
            }
        }

        return (new ScanUploadResource($scanUpload))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(ScanUpload $scanUpload)
    {
        abort_if(Gate::denies('scan_upload_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $scanUpload->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
