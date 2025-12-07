@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.nursingNote.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.nursing-notes.update", [$nursingNote->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="admission_id">{{ trans('cruds.nursingNote.fields.admission') }}</label>
                <select class="form-control select2 {{ $errors->has('admission') ? 'is-invalid' : '' }}" name="admission_id" id="admission_id">
                    @foreach($admissions as $id => $entry)
                        <option value="{{ $id }}" {{ (old('admission_id') ? old('admission_id') : $nursingNote->admission->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('admission'))
                    <div class="invalid-feedback">
                        {{ $errors->first('admission') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.nursingNote.fields.admission_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="recorded_at">{{ trans('cruds.nursingNote.fields.recorded_at') }}</label>
                <input class="form-control datetime {{ $errors->has('recorded_at') ? 'is-invalid' : '' }}" type="text" name="recorded_at" id="recorded_at" value="{{ old('recorded_at', $nursingNote->recorded_at) }}">
                @if($errors->has('recorded_at'))
                    <div class="invalid-feedback">
                        {{ $errors->first('recorded_at') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.nursingNote.fields.recorded_at_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="bp">{{ trans('cruds.nursingNote.fields.bp') }}</label>
                <input class="form-control {{ $errors->has('bp') ? 'is-invalid' : '' }}" type="text" name="bp" id="bp" value="{{ old('bp', $nursingNote->bp) }}">
                @if($errors->has('bp'))
                    <div class="invalid-feedback">
                        {{ $errors->first('bp') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.nursingNote.fields.bp_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="pulse">{{ trans('cruds.nursingNote.fields.pulse') }}</label>
                <input class="form-control {{ $errors->has('pulse') ? 'is-invalid' : '' }}" type="number" name="pulse" id="pulse" value="{{ old('pulse', $nursingNote->pulse) }}" step="1">
                @if($errors->has('pulse'))
                    <div class="invalid-feedback">
                        {{ $errors->first('pulse') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.nursingNote.fields.pulse_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="temperature">{{ trans('cruds.nursingNote.fields.temperature') }}</label>
                <input class="form-control {{ $errors->has('temperature') ? 'is-invalid' : '' }}" type="number" name="temperature" id="temperature" value="{{ old('temperature', $nursingNote->temperature) }}" step="1">
                @if($errors->has('temperature'))
                    <div class="invalid-feedback">
                        {{ $errors->first('temperature') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.nursingNote.fields.temperature_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="spo_2">{{ trans('cruds.nursingNote.fields.spo_2') }}</label>
                <input class="form-control {{ $errors->has('spo_2') ? 'is-invalid' : '' }}" type="number" name="spo_2" id="spo_2" value="{{ old('spo_2', $nursingNote->spo_2) }}" step="1">
                @if($errors->has('spo_2'))
                    <div class="invalid-feedback">
                        {{ $errors->first('spo_2') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.nursingNote.fields.spo_2_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="respiration_rate">{{ trans('cruds.nursingNote.fields.respiration_rate') }}</label>
                <input class="form-control {{ $errors->has('respiration_rate') ? 'is-invalid' : '' }}" type="number" name="respiration_rate" id="respiration_rate" value="{{ old('respiration_rate', $nursingNote->respiration_rate) }}" step="1">
                @if($errors->has('respiration_rate'))
                    <div class="invalid-feedback">
                        {{ $errors->first('respiration_rate') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.nursingNote.fields.respiration_rate_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="notes">{{ trans('cruds.nursingNote.fields.notes') }}</label>
                <textarea class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}" name="notes" id="notes">{{ old('notes', $nursingNote->notes) }}</textarea>
                @if($errors->has('notes'))
                    <div class="invalid-feedback">
                        {{ $errors->first('notes') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.nursingNote.fields.notes_helper') }}</span>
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