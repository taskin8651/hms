@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.supplierVendorMaster.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.supplier-vendor-masters.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.supplierVendorMaster.fields.id') }}
                        </th>
                        <td>
                            {{ $supplierVendorMaster->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.supplierVendorMaster.fields.name') }}
                        </th>
                        <td>
                            {{ $supplierVendorMaster->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.supplierVendorMaster.fields.contact_person') }}
                        </th>
                        <td>
                            {{ $supplierVendorMaster->contact_person }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.supplierVendorMaster.fields.phone') }}
                        </th>
                        <td>
                            {{ $supplierVendorMaster->phone }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.supplierVendorMaster.fields.email') }}
                        </th>
                        <td>
                            {{ $supplierVendorMaster->email }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.supplierVendorMaster.fields.address') }}
                        </th>
                        <td>
                            {{ $supplierVendorMaster->address }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.supplierVendorMaster.fields.gst_number') }}
                        </th>
                        <td>
                            {{ $supplierVendorMaster->gst_number }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.supplier-vendor-masters.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection