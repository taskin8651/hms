@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.doctor.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.doctors.update", [$doctor->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="department_id">{{ trans('cruds.doctor.fields.department') }}</label>
                <select class="form-control select2 {{ $errors->has('department') ? 'is-invalid' : '' }}" name="department_id" id="department_id">
                    @foreach($departments as $id => $entry)
                        <option value="{{ $id }}" {{ (old('department_id') ? old('department_id') : $doctor->department->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('department'))
                    <div class="invalid-feedback">
                        {{ $errors->first('department') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.department_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="name">{{ trans('cruds.doctor.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $doctor->name) }}">
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="qualification">{{ trans('cruds.doctor.fields.qualification') }}</label>
                <input class="form-control {{ $errors->has('qualification') ? 'is-invalid' : '' }}" type="text" name="qualification" id="qualification" value="{{ old('qualification', $doctor->qualification) }}">
                @if($errors->has('qualification'))
                    <div class="invalid-feedback">
                        {{ $errors->first('qualification') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.qualification_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="specialty">{{ trans('cruds.doctor.fields.specialty') }}</label>
                <input class="form-control {{ $errors->has('specialty') ? 'is-invalid' : '' }}" type="text" name="specialty" id="specialty" value="{{ old('specialty', $doctor->specialty) }}">
                @if($errors->has('specialty'))
                    <div class="invalid-feedback">
                        {{ $errors->first('specialty') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.specialty_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="phone">{{ trans('cruds.doctor.fields.phone') }}</label>
                <input class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" type="text" name="phone" id="phone" value="{{ old('phone', $doctor->phone) }}">
                @if($errors->has('phone'))
                    <div class="invalid-feedback">
                        {{ $errors->first('phone') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.phone_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="email">{{ trans('cruds.doctor.fields.email') }}</label>
                <input class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" type="text" name="email" id="email" value="{{ old('email', $doctor->email) }}">
                @if($errors->has('email'))
                    <div class="invalid-feedback">
                        {{ $errors->first('email') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.email_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="consultation_fee">{{ trans('cruds.doctor.fields.consultation_fee') }}</label>
                <input class="form-control {{ $errors->has('consultation_fee') ? 'is-invalid' : '' }}" type="number" name="consultation_fee" id="consultation_fee" value="{{ old('consultation_fee', $doctor->consultation_fee) }}" step="0.01">
                @if($errors->has('consultation_fee'))
                    <div class="invalid-feedback">
                        {{ $errors->first('consultation_fee') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.consultation_fee_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="opd_start_time">{{ trans('cruds.doctor.fields.opd_start_time') }}</label>
                <input class="form-control timepicker {{ $errors->has('opd_start_time') ? 'is-invalid' : '' }}" type="text" name="opd_start_time" id="opd_start_time" value="{{ old('opd_start_time', $doctor->opd_start_time) }}">
                @if($errors->has('opd_start_time'))
                    <div class="invalid-feedback">
                        {{ $errors->first('opd_start_time') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.opd_start_time_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="opd_end_time">{{ trans('cruds.doctor.fields.opd_end_time') }}</label>
                <input class="form-control timepicker {{ $errors->has('opd_end_time') ? 'is-invalid' : '' }}" type="text" name="opd_end_time" id="opd_end_time" value="{{ old('opd_end_time', $doctor->opd_end_time) }}">
                @if($errors->has('opd_end_time'))
                    <div class="invalid-feedback">
                        {{ $errors->first('opd_end_time') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.opd_end_time_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="slot_duration">{{ trans('cruds.doctor.fields.slot_duration') }}</label>
                <input class="form-control {{ $errors->has('slot_duration') ? 'is-invalid' : '' }}" type="number" name="slot_duration" id="slot_duration" value="{{ old('slot_duration', $doctor->slot_duration) }}" step="1">
                @if($errors->has('slot_duration'))
                    <div class="invalid-feedback">
                        {{ $errors->first('slot_duration') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.slot_duration_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.doctor.fields.status') }}</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\Doctor::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $doctor->status) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.doctor.fields.status_helper') }}</span>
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