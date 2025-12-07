@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.nursingNoteDetail.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.nursing-note-details.update", [$nursingNoteDetail->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="admission_id">{{ trans('cruds.nursingNoteDetail.fields.admission') }}</label>
                <select class="form-control select2 {{ $errors->has('admission') ? 'is-invalid' : '' }}" name="admission_id" id="admission_id">
                    @foreach($admissions as $id => $entry)
                        <option value="{{ $id }}" {{ (old('admission_id') ? old('admission_id') : $nursingNoteDetail->admission->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('admission'))
                    <div class="invalid-feedback">
                        {{ $errors->first('admission') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.nursingNoteDetail.fields.admission_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="notes">{{ trans('cruds.nursingNoteDetail.fields.notes') }}</label>
                <textarea class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}" name="notes" id="notes">{{ old('notes', $nursingNoteDetail->notes) }}</textarea>
                @if($errors->has('notes'))
                    <div class="invalid-feedback">
                        {{ $errors->first('notes') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.nursingNoteDetail.fields.notes_helper') }}</span>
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