<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyRadiologyReportDetailRequest;
use App\Http\Requests\StoreRadiologyReportDetailRequest;
use App\Http\Requests\UpdateRadiologyReportDetailRequest;
use App\Models\RadiologyReportDetail;
use App\Models\RadiologysReport;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologyReportDetailController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('radiology_report_detail_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyReportDetails = RadiologyReportDetail::with(['radiology_report'])->get();

        return view('admin.radiologyReportDetails.index', compact('radiologyReportDetails'));
    }

    public function create()
    {
        abort_if(Gate::denies('radiology_report_detail_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiology_reports = RadiologysReport::pluck('report_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.radiologyReportDetails.create', compact('radiology_reports'));
    }

    public function store(StoreRadiologyReportDetailRequest $request)
    {
        $radiologyReportDetail = RadiologyReportDetail::create($request->all());

        return redirect()->route('admin.radiology-report-details.index');
    }

    public function edit(RadiologyReportDetail $radiologyReportDetail)
    {
        abort_if(Gate::denies('radiology_report_detail_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiology_reports = RadiologysReport::pluck('report_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $radiologyReportDetail->load('radiology_report');

        return view('admin.radiologyReportDetails.edit', compact('radiologyReportDetail', 'radiology_reports'));
    }

    public function update(UpdateRadiologyReportDetailRequest $request, RadiologyReportDetail $radiologyReportDetail)
    {
        $radiologyReportDetail->update($request->all());

        return redirect()->route('admin.radiology-report-details.index');
    }

    public function show(RadiologyReportDetail $radiologyReportDetail)
    {
        abort_if(Gate::denies('radiology_report_detail_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyReportDetail->load('radiology_report');

        return view('admin.radiologyReportDetails.show', compact('radiologyReportDetail'));
    }

    public function destroy(RadiologyReportDetail $radiologyReportDetail)
    {
        abort_if(Gate::denies('radiology_report_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyReportDetail->delete();

        return back();
    }

    public function massDestroy(MassDestroyRadiologyReportDetailRequest $request)
    {
        $radiologyReportDetails = RadiologyReportDetail::find(request('ids'));

        foreach ($radiologyReportDetails as $radiologyReportDetail) {
            $radiologyReportDetail->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
