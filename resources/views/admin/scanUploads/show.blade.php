@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.scanUpload.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.scan-uploads.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.scanUpload.fields.id') }}
                        </th>
                        <td>
                            {{ $scanUpload->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.scanUpload.fields.order_item') }}
                        </th>
                        <td>
                            {{ $scanUpload->order_item->order_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.scanUpload.fields.scan_image') }}
                        </th>
                        <td>
                            @foreach($scanUpload->scan_image as $key => $media)
                                <a href="{{ $media->getUrl() }}" target="_blank">
                                    {{ trans('global.view_file') }}
                                </a>
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.scanUpload.fields.uploaded_by') }}
                        </th>
                        <td>
                            {{ $scanUpload->uploaded_by->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.scanUpload.fields.uploaded_at') }}
                        </th>
                        <td>
                            {{ $scanUpload->uploaded_at }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.scan-uploads.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection