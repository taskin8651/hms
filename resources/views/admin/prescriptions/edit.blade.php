@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.prescription.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.prescriptions.update", [$prescription->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="visit_id">{{ trans('cruds.prescription.fields.visit') }}</label>
                <select class="form-control select2 {{ $errors->has('visit') ? 'is-invalid' : '' }}" name="visit_id" id="visit_id">
                    @foreach($visits as $id => $entry)
                        <option value="{{ $id }}" {{ (old('visit_id') ? old('visit_id') : $prescription->visit->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('visit'))
                    <div class="invalid-feedback">
                        {{ $errors->first('visit') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.prescription.fields.visit_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="doctor_id">{{ trans('cruds.prescription.fields.doctor') }}</label>
                <select class="form-control select2 {{ $errors->has('doctor') ? 'is-invalid' : '' }}" name="doctor_id" id="doctor_id">
                    @foreach($doctors as $id => $entry)
                        <option value="{{ $id }}" {{ (old('doctor_id') ? old('doctor_id') : $prescription->doctor->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('doctor'))
                    <div class="invalid-feedback">
                        {{ $errors->first('doctor') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.prescription.fields.doctor_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="name">{{ trans('cruds.prescription.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $prescription->name) }}">
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.prescription.fields.name_helper') }}</span>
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