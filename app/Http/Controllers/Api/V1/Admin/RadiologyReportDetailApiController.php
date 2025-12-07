<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRadiologyReportDetailRequest;
use App\Http\Requests\UpdateRadiologyReportDetailRequest;
use App\Http\Resources\Admin\RadiologyReportDetailResource;
use App\Models\RadiologyReportDetail;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologyReportDetailApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('radiology_report_detail_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologyReportDetailResource(RadiologyReportDetail::with(['radiology_report'])->get());
    }

    public function store(StoreRadiologyReportDetailRequest $request)
    {
        $radiologyReportDetail = RadiologyReportDetail::create($request->all());

        return (new RadiologyReportDetailResource($radiologyReportDetail))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(RadiologyReportDetail $radiologyReportDetail)
    {
        abort_if(Gate::denies('radiology_report_detail_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologyReportDetailResource($radiologyReportDetail->load(['radiology_report']));
    }

    public function update(UpdateRadiologyReportDetailRequest $request, RadiologyReportDetail $radiologyReportDetail)
    {
        $radiologyReportDetail->update($request->all());

        return (new RadiologyReportDetailResource($radiologyReportDetail))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(RadiologyReportDetail $radiologyReportDetail)
    {
        abort_if(Gate::denies('radiology_report_detail_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologyReportDetail->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
