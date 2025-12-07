<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRadiologysReportRequest;
use App\Http\Requests\UpdateRadiologysReportRequest;
use App\Http\Resources\Admin\RadiologysReportResource;
use App\Models\RadiologysReport;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RadiologysReportsApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('radiologys_report_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologysReportResource(RadiologysReport::with(['order_item', 'radiologist'])->get());
    }

    public function store(StoreRadiologysReportRequest $request)
    {
        $radiologysReport = RadiologysReport::create($request->all());

        return (new RadiologysReportResource($radiologysReport))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(RadiologysReport $radiologysReport)
    {
        abort_if(Gate::denies('radiologys_report_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RadiologysReportResource($radiologysReport->load(['order_item', 'radiologist']));
    }

    public function update(UpdateRadiologysReportRequest $request, RadiologysReport $radiologysReport)
    {
        $radiologysReport->update($request->all());

        return (new RadiologysReportResource($radiologysReport))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(RadiologysReport $radiologysReport)
    {
        abort_if(Gate::denies('radiologys_report_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $radiologysReport->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
