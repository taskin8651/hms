@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.opdVisit.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.opd-visits.update", [$opdVisit->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="appointment_id">{{ trans('cruds.opdVisit.fields.appointment') }}</label>
                <select class="form-control select2 {{ $errors->has('appointment') ? 'is-invalid' : '' }}" name="appointment_id" id="appointment_id">
                    @foreach($appointments as $id => $entry)
                        <option value="{{ $id }}" {{ (old('appointment_id') ? old('appointment_id') : $opdVisit->appointment->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('appointment'))
                    <div class="invalid-feedback">
                        {{ $errors->first('appointment') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdVisit.fields.appointment_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="patient_id">{{ trans('cruds.opdVisit.fields.patient') }}</label>
                <select class="form-control select2 {{ $errors->has('patient') ? 'is-invalid' : '' }}" name="patient_id" id="patient_id">
                    @foreach($patients as $id => $entry)
                        <option value="{{ $id }}" {{ (old('patient_id') ? old('patient_id') : $opdVisit->patient->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('patient'))
                    <div class="invalid-feedback">
                        {{ $errors->first('patient') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdVisit.fields.patient_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="doctor_id">{{ trans('cruds.opdVisit.fields.doctor') }}</label>
                <select class="form-control select2 {{ $errors->has('doctor') ? 'is-invalid' : '' }}" name="doctor_id" id="doctor_id">
                    @foreach($doctors as $id => $entry)
                        <option value="{{ $id }}" {{ (old('doctor_id') ? old('doctor_id') : $opdVisit->doctor->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('doctor'))
                    <div class="invalid-feedback">
                        {{ $errors->first('doctor') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdVisit.fields.doctor_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="visit_date">{{ trans('cruds.opdVisit.fields.visit_date') }}</label>
                <input class="form-control datetime {{ $errors->has('visit_date') ? 'is-invalid' : '' }}" type="text" name="visit_date" id="visit_date" value="{{ old('visit_date', $opdVisit->visit_date) }}">
                @if($errors->has('visit_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('visit_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdVisit.fields.visit_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="symptoms">{{ trans('cruds.opdVisit.fields.symptoms') }}</label>
                <textarea class="form-control {{ $errors->has('symptoms') ? 'is-invalid' : '' }}" name="symptoms" id="symptoms">{{ old('symptoms', $opdVisit->symptoms) }}</textarea>
                @if($errors->has('symptoms'))
                    <div class="invalid-feedback">
                        {{ $errors->first('symptoms') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdVisit.fields.symptoms_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="diagnosis">{{ trans('cruds.opdVisit.fields.diagnosis') }}</label>
                <textarea class="form-control {{ $errors->has('diagnosis') ? 'is-invalid' : '' }}" name="diagnosis" id="diagnosis">{{ old('diagnosis', $opdVisit->diagnosis) }}</textarea>
                @if($errors->has('diagnosis'))
                    <div class="invalid-feedback">
                        {{ $errors->first('diagnosis') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdVisit.fields.diagnosis_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="vitals">{{ trans('cruds.opdVisit.fields.vitals') }}</label>
                <input class="form-control {{ $errors->has('vitals') ? 'is-invalid' : '' }}" type="text" name="vitals" id="vitals" value="{{ old('vitals', $opdVisit->vitals) }}">
                @if($errors->has('vitals'))
                    <div class="invalid-feedback">
                        {{ $errors->first('vitals') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdVisit.fields.vitals_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="notes">{{ trans('cruds.opdVisit.fields.notes') }}</label>
                <textarea class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}" name="notes" id="notes">{{ old('notes', $opdVisit->notes) }}</textarea>
                @if($errors->has('notes'))
                    <div class="invalid-feedback">
                        {{ $errors->first('notes') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdVisit.fields.notes_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="followup_date">{{ trans('cruds.opdVisit.fields.followup_date') }}</label>
                <input class="form-control date {{ $errors->has('followup_date') ? 'is-invalid' : '' }}" type="text" name="followup_date" id="followup_date" value="{{ old('followup_date', $opdVisit->followup_date) }}">
                @if($errors->has('followup_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('followup_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.opdVisit.fields.followup_date_helper') }}</span>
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