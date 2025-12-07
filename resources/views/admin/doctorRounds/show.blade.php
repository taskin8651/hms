@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.doctorRound.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.doctor-rounds.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.doctorRound.fields.id') }}
                        </th>
                        <td>
                            {{ $doctorRound->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.doctorRound.fields.admission') }}
                        </th>
                        <td>
                            {{ $doctorRound->admission->admission_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.doctorRound.fields.doctor') }}
                        </th>
                        <td>
                            {{ $doctorRound->doctor->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.doctorRound.fields.round_time') }}
                        </th>
                        <td>
                            {{ $doctorRound->round_time }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.doctorRound.fields.notes') }}
                        </th>
                        <td>
                            {{ $doctorRound->notes }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.doctor-rounds.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection