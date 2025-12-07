@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.doctorRound.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.doctor-rounds.update", [$doctorRound->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="admission_id">{{ trans('cruds.doctorRound.fields.admission') }}</label>
                <select class="form-control select2 {{ $errors->has('admission') ? 'is-invalid' : '' }}" name="admission_id" id="admission_id">
                    @foreach($admissions as $id => $entry)
                        <option value="{{ $id }}" {{ (old('admission_id') ? old('admission_id') : $doctorRound->admission->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('admission'))
                    <div class="invalid-feedback">
                        {{ $errors->first('admission') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctorRound.fields.admission_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="doctor_id">{{ trans('cruds.doctorRound.fields.doctor') }}</label>
                <select class="form-control select2 {{ $errors->has('doctor') ? 'is-invalid' : '' }}" name="doctor_id" id="doctor_id">
                    @foreach($doctors as $id => $entry)
                        <option value="{{ $id }}" {{ (old('doctor_id') ? old('doctor_id') : $doctorRound->doctor->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('doctor'))
                    <div class="invalid-feedback">
                        {{ $errors->first('doctor') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctorRound.fields.doctor_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="round_time">{{ trans('cruds.doctorRound.fields.round_time') }}</label>
                <input class="form-control datetime {{ $errors->has('round_time') ? 'is-invalid' : '' }}" type="text" name="round_time" id="round_time" value="{{ old('round_time', $doctorRound->round_time) }}">
                @if($errors->has('round_time'))
                    <div class="invalid-feedback">
                        {{ $errors->first('round_time') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctorRound.fields.round_time_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="notes">{{ trans('cruds.doctorRound.fields.notes') }}</label>
                <textarea class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}" name="notes" id="notes">{{ old('notes', $doctorRound->notes) }}</textarea>
                @if($errors->has('notes'))
                    <div class="invalid-feedback">
                        {{ $errors->first('notes') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctorRound.fields.notes_helper') }}</span>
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