@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.scanUpload.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.scan-uploads.update", [$scanUpload->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="order_item_id">{{ trans('cruds.scanUpload.fields.order_item') }}</label>
                <select class="form-control select2 {{ $errors->has('order_item') ? 'is-invalid' : '' }}" name="order_item_id" id="order_item_id">
                    @foreach($order_items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('order_item_id') ? old('order_item_id') : $scanUpload->order_item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('order_item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('order_item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.scanUpload.fields.order_item_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="scan_image">{{ trans('cruds.scanUpload.fields.scan_image') }}</label>
                <div class="needsclick dropzone {{ $errors->has('scan_image') ? 'is-invalid' : '' }}" id="scan_image-dropzone">
                </div>
                @if($errors->has('scan_image'))
                    <div class="invalid-feedback">
                        {{ $errors->first('scan_image') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.scanUpload.fields.scan_image_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="uploaded_by_id">{{ trans('cruds.scanUpload.fields.uploaded_by') }}</label>
                <select class="form-control select2 {{ $errors->has('uploaded_by') ? 'is-invalid' : '' }}" name="uploaded_by_id" id="uploaded_by_id">
                    @foreach($uploaded_bies as $id => $entry)
                        <option value="{{ $id }}" {{ (old('uploaded_by_id') ? old('uploaded_by_id') : $scanUpload->uploaded_by->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('uploaded_by'))
                    <div class="invalid-feedback">
                        {{ $errors->first('uploaded_by') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.scanUpload.fields.uploaded_by_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="uploaded_at">{{ trans('cruds.scanUpload.fields.uploaded_at') }}</label>
                <input class="form-control datetime {{ $errors->has('uploaded_at') ? 'is-invalid' : '' }}" type="text" name="uploaded_at" id="uploaded_at" value="{{ old('uploaded_at', $scanUpload->uploaded_at) }}">
                @if($errors->has('uploaded_at'))
                    <div class="invalid-feedback">
                        {{ $errors->first('uploaded_at') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.scanUpload.fields.uploaded_at_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection

@section('scripts')
<script>
    var uploadedScanImageMap = {}
Dropzone.options.scanImageDropzone = {
    url: '{{ route('admin.scan-uploads.storeMedia') }}',
    maxFilesize: 200, // MB
    addRemoveLinks: true,
    headers: {
      'X-CSRF-TOKEN': "{{ csrf_token() }}"
    },
    params: {
      size: 200
    },
    success: function (file, response) {
      $('form').append('<input type="hidden" name="scan_image[]" value="' + response.name + '">')
      uploadedScanImageMap[file.name] = response.name
    },
    removedfile: function (file) {
      file.previewElement.remove()
      var name = ''
      if (typeof file.file_name !== 'undefined') {
        name = file.file_name
      } else {
        name = uploadedScanImageMap[file.name]
      }
      $('form').find('input[name="scan_image[]"][value="' + name + '"]').remove()
    },
    init: function () {
@if(isset($scanUpload) && $scanUpload->scan_image)
          var files =
            {!! json_encode($scanUpload->scan_image) !!}
              for (var i in files) {
              var file = files[i]
              this.options.addedfile.call(this, file)
              file.previewElement.classList.add('dz-complete')
              $('form').append('<input type="hidden" name="scan_image[]" value="' + file.file_name + '">')
            }
@endif
    },
     error: function (file, response) {
         if ($.type(response) === 'string') {
             var message = response //dropzone sends it's own error messages in string
         } else {
             var message = response.errors.file
         }
         file.previewElement.classList.add('dz-error')
         _ref = file.previewElement.querySelectorAll('[data-dz-errormessage]')
         _results = []
         for (_i = 0, _len = _ref.length; _i < _len; _i++) {
             node = _ref[_i]
             _results.push(node.textContent = message)
         }

         return _results
     }
}
</script>
@endsection