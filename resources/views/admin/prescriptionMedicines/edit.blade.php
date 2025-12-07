@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.prescriptionMedicine.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.prescription-medicines.update", [$prescriptionMedicine->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="prescription_id">{{ trans('cruds.prescriptionMedicine.fields.prescription') }}</label>
                <select class="form-control select2 {{ $errors->has('prescription') ? 'is-invalid' : '' }}" name="prescription_id" id="prescription_id">
                    @foreach($prescriptions as $id => $entry)
                        <option value="{{ $id }}" {{ (old('prescription_id') ? old('prescription_id') : $prescriptionMedicine->prescription->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('prescription'))
                    <div class="invalid-feedback">
                        {{ $errors->first('prescription') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.prescriptionMedicine.fields.prescription_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="medicine_name">{{ trans('cruds.prescriptionMedicine.fields.medicine_name') }}</label>
                <input class="form-control {{ $errors->has('medicine_name') ? 'is-invalid' : '' }}" type="text" name="medicine_name" id="medicine_name" value="{{ old('medicine_name', $prescriptionMedicine->medicine_name) }}">
                @if($errors->has('medicine_name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('medicine_name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.prescriptionMedicine.fields.medicine_name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="dose">{{ trans('cruds.prescriptionMedicine.fields.dose') }}</label>
                <input class="form-control {{ $errors->has('dose') ? 'is-invalid' : '' }}" type="text" name="dose" id="dose" value="{{ old('dose', $prescriptionMedicine->dose) }}">
                @if($errors->has('dose'))
                    <div class="invalid-feedback">
                        {{ $errors->first('dose') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.prescriptionMedicine.fields.dose_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="frequency">{{ trans('cruds.prescriptionMedicine.fields.frequency') }}</label>
                <input class="form-control {{ $errors->has('frequency') ? 'is-invalid' : '' }}" type="text" name="frequency" id="frequency" value="{{ old('frequency', $prescriptionMedicine->frequency) }}">
                @if($errors->has('frequency'))
                    <div class="invalid-feedback">
                        {{ $errors->first('frequency') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.prescriptionMedicine.fields.frequency_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="duration">{{ trans('cruds.prescriptionMedicine.fields.duration') }}</label>
                <input class="form-control {{ $errors->has('duration') ? 'is-invalid' : '' }}" type="text" name="duration" id="duration" value="{{ old('duration', $prescriptionMedicine->duration) }}">
                @if($errors->has('duration'))
                    <div class="invalid-feedback">
                        {{ $errors->first('duration') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.prescriptionMedicine.fields.duration_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="instructions">{{ trans('cruds.prescriptionMedicine.fields.instructions') }}</label>
                <textarea class="form-control {{ $errors->has('instructions') ? 'is-invalid' : '' }}" name="instructions" id="instructions">{{ old('instructions', $prescriptionMedicine->instructions) }}</textarea>
                @if($errors->has('instructions'))
                    <div class="invalid-feedback">
                        {{ $errors->first('instructions') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.prescriptionMedicine.fields.instructions_helper') }}</span>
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