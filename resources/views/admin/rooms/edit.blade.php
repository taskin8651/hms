@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.room.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.rooms.update", [$room->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="ward_id">{{ trans('cruds.room.fields.ward') }}</label>
                <select class="form-control select2 {{ $errors->has('ward') ? 'is-invalid' : '' }}" name="ward_id" id="ward_id">
                    @foreach($wards as $id => $entry)
                        <option value="{{ $id }}" {{ (old('ward_id') ? old('ward_id') : $room->ward->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('ward'))
                    <div class="invalid-feedback">
                        {{ $errors->first('ward') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.room.fields.ward_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="room_number">{{ trans('cruds.room.fields.room_number') }}</label>
                <input class="form-control {{ $errors->has('room_number') ? 'is-invalid' : '' }}" type="text" name="room_number" id="room_number" value="{{ old('room_number', $room->room_number) }}">
                @if($errors->has('room_number'))
                    <div class="invalid-feedback">
                        {{ $errors->first('room_number') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.room.fields.room_number_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.room.fields.room_type') }}</label>
                <select class="form-control {{ $errors->has('room_type') ? 'is-invalid' : '' }}" name="room_type" id="room_type">
                    <option value disabled {{ old('room_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\Room::ROOM_TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('room_type', $room->room_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('room_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('room_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.room.fields.room_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="charges_per_day">{{ trans('cruds.room.fields.charges_per_day') }}</label>
                <input class="form-control {{ $errors->has('charges_per_day') ? 'is-invalid' : '' }}" type="number" name="charges_per_day" id="charges_per_day" value="{{ old('charges_per_day', $room->charges_per_day) }}" step="0.01">
                @if($errors->has('charges_per_day'))
                    <div class="invalid-feedback">
                        {{ $errors->first('charges_per_day') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.room.fields.charges_per_day_helper') }}</span>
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