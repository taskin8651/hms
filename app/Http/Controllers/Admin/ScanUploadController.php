<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Requests\MassDestroyScanUploadRequest;
use App\Http\Requests\StoreScanUploadRequest;
use App\Http\Requests\UpdateScanUploadRequest;
use App\Models\RadiologyOrder;
use App\Models\ScanUpload;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\Response;

class ScanUploadController extends Controller
{
    use MediaUploadingTrait, CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('scan_upload_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $scanUploads = ScanUpload::with(['order_item', 'uploaded_by', 'media'])->get();

        return view('admin.scanUploads.index', compact('scanUploads'));
    }

    public function create()
    {
        abort_if(Gate::denies('scan_upload_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $order_items = RadiologyOrder::pluck('order_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $uploaded_bies = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.scanUploads.create', compact('order_items', 'uploaded_bies'));
    }

    public function store(StoreScanUploadRequest $request)
    {
        $scanUpload = ScanUpload::create($request->all());

        foreach ($request->input('scan_image', []) as $file) {
            $scanUpload->addMedia(storage_path('tmp/uploads/' . basename($file)))->toMediaCollection('scan_image');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $scanUpload->id]);
        }

        return redirect()->route('admin.scan-uploads.index');
    }

    public function edit(ScanUpload $scanUpload)
    {
        abort_if(Gate::denies('scan_upload_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $order_items = RadiologyOrder::pluck('order_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $uploaded_bies = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $scanUpload->load('order_item', 'uploaded_by');

        return view('admin.scanUploads.edit', compact('order_items', 'scanUpload', 'uploaded_bies'));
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

        return redirect()->route('admin.scan-uploads.index');
    }

    public function show(ScanUpload $scanUpload)
    {
        abort_if(Gate::denies('scan_upload_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $scanUpload->load('order_item', 'uploaded_by');

        return view('admin.scanUploads.show', compact('scanUpload'));
    }

    public function destroy(ScanUpload $scanUpload)
    {
        abort_if(Gate::denies('scan_upload_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $scanUpload->delete();

        return back();
    }

    public function massDestroy(MassDestroyScanUploadRequest $request)
    {
        $scanUploads = ScanUpload::find(request('ids'));

        foreach ($scanUploads as $scanUpload) {
            $scanUpload->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        abort_if(Gate::denies('scan_upload_create') && Gate::denies('scan_upload_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $model         = new ScanUpload();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
