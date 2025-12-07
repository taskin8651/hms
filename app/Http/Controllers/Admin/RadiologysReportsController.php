<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyRadiologysReportRequest;
use App\Http\Requests\StoreRadiologysReportRequest;
use App\Http\Requests\UpdateRadiologysReportRequest;
use App\Models\Doctor;
use App\Models\RadiologyOrder;
use App\Models\RadiologysReport;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologysReportsController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('radiologys_report_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologysReports = RadiologysReport::with(['order_item', 'radiologist'])->get();

        return view('admin.radiologysReports.index', compact('radiologysReports'));
    }

    public function create()
    {
        abort_if(Gate::denies('radiologys_report_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $order_items = RadiologyOrder::pluck('order_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $radiologists = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.radiologysReports.create', compact('order_items', 'radiologists'));
    }

    public function store(StoreRadiologysReportRequest $request)
    {
        $radiologysReport = RadiologysReport::create($request->all());

        return redirect()->route('admin.radiologys-reports.index');
    }

    public function edit(RadiologysReport $radiologysReport)
    {
        abort_if(Gate::denies('radiologys_report_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $order_items = RadiologyOrder::pluck('order_date', 'id')->prepend(trans('global.pleaseSelect'), '');

        $radiologists = Doctor::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $radiologysReport->load('order_item', 'radiologist');

        return view('admin.radiologysReports.edit', compact('order_items', 'radiologists', 'radiologysReport'));
    }

    public function update(UpdateRadiologysReportRequest $request, RadiologysReport $radiologysReport)
    {
        $radiologysReport->update($request->all());

        return redirect()->route('admin.radiologys-reports.index');
    }

    public function show(RadiologysReport $radiologysReport)
    {
        abort_if(Gate::denies('radiologys_report_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologysReport->load('order_item', 'radiologist');

        return view('admin.radiologysReports.show', compact('radiologysReport'));
    }

    public function destroy(RadiologysReport $radiologysReport)
    {
        abort_if(Gate::denies('radiologys_report_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologysReport->delete();

        return back();
    }

    public function massDestroy(MassDestroyRadiologysReportRequest $request)
    {
        $radiologysReports = RadiologysReport::find(request('ids'));

        foreach ($radiologysReports as $radiologysReport) {
            $radiologysReport->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
