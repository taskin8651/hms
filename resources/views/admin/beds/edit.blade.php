@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.bed.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.beds.update", [$bed->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="room_id">{{ trans('cruds.bed.fields.room') }}</label>
                <select class="form-control select2 {{ $errors->has('room') ? 'is-invalid' : '' }}" name="room_id" id="room_id">
                    @foreach($rooms as $id => $entry)
                        <option value="{{ $id }}" {{ (old('room_id') ? old('room_id') : $bed->room->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('room'))
                    <div class="invalid-feedback">
                        {{ $errors->first('room') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.bed.fields.room_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="bed_number">{{ trans('cruds.bed.fields.bed_number') }}</label>
                <input class="form-control {{ $errors->has('bed_number') ? 'is-invalid' : '' }}" type="text" name="bed_number" id="bed_number" value="{{ old('bed_number', $bed->bed_number) }}">
                @if($errors->has('bed_number'))
                    <div class="invalid-feedback">
                        {{ $errors->first('bed_number') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.bed.fields.bed_number_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.bed.fields.status') }}</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\Bed::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $bed->status) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.bed.fields.status_helper') }}</span>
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