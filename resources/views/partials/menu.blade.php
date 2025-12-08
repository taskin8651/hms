<div id="sidebar" class="c-sidebar c-sidebar-fixed c-sidebar-lg-show">

    <div class="c-sidebar-brand d-md-down-none">
        <a class="c-sidebar-brand-full h4" href="#">
            {{ trans('panel.site_title') }}
        </a>
    </div>

    <ul class="c-sidebar-nav">
        <li class="c-sidebar-nav-item">
            <a href="{{ route("admin.home") }}" class="c-sidebar-nav-link">
                <i class="c-sidebar-nav-icon fas fa-fw fa-tachometer-alt">

                </i>
                {{ trans('global.dashboard') }}
            </a>
        </li>
        @can('user_management_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/permissions*") ? "c-show" : "" }} {{ request()->is("admin/roles*") ? "c-show" : "" }} {{ request()->is("admin/users*") ? "c-show" : "" }} {{ request()->is("admin/audit-logs*") ? "c-show" : "" }} {{ request()->is("admin/user-alerts*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.userManagement.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('permission_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.permissions.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/permissions") || request()->is("admin/permissions/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-unlock-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.permission.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('role_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.roles.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/roles") || request()->is("admin/roles/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.role.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('user_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.users.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/users") || request()->is("admin/users/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-user c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.user.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('audit_log_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.audit-logs.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/audit-logs") || request()->is("admin/audit-logs/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-file-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.auditLog.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('user_alert_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.user-alerts.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/user-alerts") || request()->is("admin/user-alerts/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-bell c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.userAlert.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('master_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/departments*") ? "c-show" : "" }} {{ request()->is("admin/doctors*") ? "c-show" : "" }} {{ request()->is("admin/services*") ? "c-show" : "" }} {{ request()->is("admin/patients*") ? "c-show" : "" }} {{ request()->is("admin/appointments*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.master.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('department_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.departments.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/departments") || request()->is("admin/departments/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.department.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('doctor_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.doctors.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/doctors") || request()->is("admin/doctors/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.doctor.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('service_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.services.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/services") || request()->is("admin/services/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.service.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('patient_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.patients.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/patients") || request()->is("admin/patients/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.patient.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('appointment_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.appointments.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/appointments") || request()->is("admin/appointments/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.appointment.title') }}
                            </a>
                        </li>
                    @endcan

                     @can('opd_visit_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.opd-visits.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/opd-visits") || request()->is("admin/opd-visits/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.opdVisit.title') }}
                </a>
            </li>
        @endcan
                </ul>
            </li>
        @endcan
       
        @can('prescription_module_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/prescriptions*") ? "c-show" : "" }} {{ request()->is("admin/prescription-medicines*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.prescriptionModule.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('prescription_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.prescriptions.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/prescriptions") || request()->is("admin/prescriptions/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.prescription.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('prescription_medicine_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.prescription-medicines.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/prescription-medicines") || request()->is("admin/prescription-medicines/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.prescriptionMedicine.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('ipd_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/wards*") ? "c-show" : "" }} {{ request()->is("admin/rooms*") ? "c-show" : "" }} {{ request()->is("admin/beds*") ? "c-show" : "" }} {{ request()->is("admin/admissions*") ? "c-show" : "" }} {{ request()->is("admin/bed-allocations*") ? "c-show" : "" }} {{ request()->is("admin/nursing-notes*") ? "c-show" : "" }} {{ request()->is("admin/nursing-note-details*") ? "c-show" : "" }} {{ request()->is("admin/doctor-rounds*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.ipd.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('ward_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.wards.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/wards") || request()->is("admin/wards/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.ward.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('room_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.rooms.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/rooms") || request()->is("admin/rooms/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.room.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('bed_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.beds.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/beds") || request()->is("admin/beds/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.bed.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('admission_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.admissions.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/admissions") || request()->is("admin/admissions/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.admission.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('bed_allocation_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.bed-allocations.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/bed-allocations") || request()->is("admin/bed-allocations/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.bedAllocation.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('nursing_note_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.nursing-notes.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/nursing-notes") || request()->is("admin/nursing-notes/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.nursingNote.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('nursing_note_detail_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.nursing-note-details.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/nursing-note-details") || request()->is("admin/nursing-note-details/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.nursingNoteDetail.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('doctor_round_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.doctor-rounds.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/doctor-rounds") || request()->is("admin/doctor-rounds/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.doctorRound.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('billing_payment_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/billing-items*") ? "c-show" : "" }} {{ request()->is("admin/opd-bills*") ? "c-show" : "" }} {{ request()->is("admin/opd-bill-items*") ? "c-show" : "" }} {{ request()->is("admin/ipd-bills*") ? "c-show" : "" }} {{ request()->is("admin/ipd-bill-items*") ? "c-show" : "" }} {{ request()->is("admin/advance-payments*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.billingPayment.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('billing_item_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.billing-items.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/billing-items") || request()->is("admin/billing-items/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.billingItem.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('opd_bill_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.opd-bills.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/opd-bills") || request()->is("admin/opd-bills/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.opdBill.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('opd_bill_item_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.opd-bill-items.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/opd-bill-items") || request()->is("admin/opd-bill-items/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.opdBillItem.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('ipd_bill_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.ipd-bills.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/ipd-bills") || request()->is("admin/ipd-bills/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.ipdBill.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('ipd_bill_item_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.ipd-bill-items.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/ipd-bill-items") || request()->is("admin/ipd-bill-items/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.ipdBillItem.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('advance_payment_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.advance-payments.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/advance-payments") || request()->is("admin/advance-payments/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.advancePayment.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('pharmacy_module_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/medicine-categories*") ? "c-show" : "" }} {{ request()->is("admin/medicines*") ? "c-show" : "" }} {{ request()->is("admin/stock-purchases*") ? "c-show" : "" }} {{ request()->is("admin/stock-purchase-items*") ? "c-show" : "" }} {{ request()->is("admin/stock-adjustments*") ? "c-show" : "" }} {{ request()->is("admin/pharmacy-sales*") ? "c-show" : "" }} {{ request()->is("admin/pharmacy-sale-items*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.pharmacyModule.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('medicine_category_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.medicine-categories.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/medicine-categories") || request()->is("admin/medicine-categories/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.medicineCategory.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('medicine_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.medicines.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/medicines") || request()->is("admin/medicines/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.medicine.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('stock_purchase_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.stock-purchases.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/stock-purchases") || request()->is("admin/stock-purchases/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.stockPurchase.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('stock_purchase_item_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.stock-purchase-items.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/stock-purchase-items") || request()->is("admin/stock-purchase-items/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.stockPurchaseItem.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('stock_adjustment_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.stock-adjustments.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/stock-adjustments") || request()->is("admin/stock-adjustments/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.stockAdjustment.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('pharmacy_sale_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.pharmacy-sales.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/pharmacy-sales") || request()->is("admin/pharmacy-sales/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.pharmacySale.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('pharmacy_sale_item_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.pharmacy-sale-items.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/pharmacy-sale-items") || request()->is("admin/pharmacy-sale-items/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.pharmacySaleItem.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('laboratory_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/lab-test-categories*") ? "c-show" : "" }} {{ request()->is("admin/lab-tests*") ? "c-show" : "" }} {{ request()->is("admin/lab-parameters*") ? "c-show" : "" }} {{ request()->is("admin/lab-parameter-ranges*") ? "c-show" : "" }} {{ request()->is("admin/test-orders*") ? "c-show" : "" }} {{ request()->is("admin/test-order-items*") ? "c-show" : "" }} {{ request()->is("admin/sample-collections*") ? "c-show" : "" }} {{ request()->is("admin/test-result-entries*") ? "c-show" : "" }} {{ request()->is("admin/test-result-details*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.laboratory.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('lab_test_category_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.lab-test-categories.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/lab-test-categories") || request()->is("admin/lab-test-categories/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.labTestCategory.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('lab_test_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.lab-tests.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/lab-tests") || request()->is("admin/lab-tests/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.labTest.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('lab_parameter_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.lab-parameters.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/lab-parameters") || request()->is("admin/lab-parameters/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.labParameter.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('lab_parameter_range_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.lab-parameter-ranges.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/lab-parameter-ranges") || request()->is("admin/lab-parameter-ranges/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.labParameterRange.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('test_order_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.test-orders.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/test-orders") || request()->is("admin/test-orders/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.testOrder.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('test_order_item_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.test-order-items.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/test-order-items") || request()->is("admin/test-order-items/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.testOrderItem.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('sample_collection_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.sample-collections.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/sample-collections") || request()->is("admin/sample-collections/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.sampleCollection.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('test_result_entry_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.test-result-entries.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/test-result-entries") || request()->is("admin/test-result-entries/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.testResultEntry.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('test_result_detail_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.test-result-details.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/test-result-details") || request()->is("admin/test-result-details/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.testResultDetail.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('radiology_report_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/radiology-test-categories*") ? "c-show" : "" }} {{ request()->is("admin/radiology-tests*") ? "c-show" : "" }} {{ request()->is("admin/radiology-orders*") ? "c-show" : "" }} {{ request()->is("admin/radiology-order-items*") ? "c-show" : "" }} {{ request()->is("admin/scan-uploads*") ? "c-show" : "" }} {{ request()->is("admin/radiologys-reports*") ? "c-show" : "" }} {{ request()->is("admin/radiology-report-details*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.radiologyReport.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('radiology_test_category_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.radiology-test-categories.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/radiology-test-categories") || request()->is("admin/radiology-test-categories/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.radiologyTestCategory.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('radiology_test_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.radiology-tests.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/radiology-tests") || request()->is("admin/radiology-tests/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.radiologyTest.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('radiology_order_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.radiology-orders.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/radiology-orders") || request()->is("admin/radiology-orders/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.radiologyOrder.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('radiology_order_item_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.radiology-order-items.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/radiology-order-items") || request()->is("admin/radiology-order-items/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.radiologyOrderItem.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('scan_upload_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.scan-uploads.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/scan-uploads") || request()->is("admin/scan-uploads/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.scanUpload.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('radiologys_report_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.radiologys-reports.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/radiologys-reports") || request()->is("admin/radiologys-reports/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.radiologysReport.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('radiology_report_detail_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.radiology-report-details.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/radiology-report-details") || request()->is("admin/radiology-report-details/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.radiologyReportDetail.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('inventory_procurement_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/item-categories*") ? "c-show" : "" }} {{ request()->is("admin/item-master-inventories*") ? "c-show" : "" }} {{ request()->is("admin/supplier-vendor-masters*") ? "c-show" : "" }} {{ request()->is("admin/purchase-order-pos*") ? "c-show" : "" }} {{ request()->is("admin/purchase-order-items*") ? "c-show" : "" }} {{ request()->is("admin/purchase-receives*") ? "c-show" : "" }} {{ request()->is("admin/purchase-receive-items*") ? "c-show" : "" }} {{ request()->is("admin/stock-ledgers*") ? "c-show" : "" }} {{ request()->is("admin/inventory-stock-adjustments*") ? "c-show" : "" }} {{ request()->is("admin/inventory-item-issues*") ? "c-show" : "" }} {{ request()->is("admin/inventory-item-issue-details*") ? "c-show" : "" }} {{ request()->is("admin/inventory-item-returns*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.inventoryProcurement.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('item_category_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.item-categories.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/item-categories") || request()->is("admin/item-categories/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.itemCategory.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('item_master_inventory_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.item-master-inventories.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/item-master-inventories") || request()->is("admin/item-master-inventories/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.itemMasterInventory.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('supplier_vendor_master_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.supplier-vendor-masters.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/supplier-vendor-masters") || request()->is("admin/supplier-vendor-masters/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.supplierVendorMaster.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('purchase_order_po_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.purchase-order-pos.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/purchase-order-pos") || request()->is("admin/purchase-order-pos/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.purchaseOrderPo.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('purchase_order_item_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.purchase-order-items.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/purchase-order-items") || request()->is("admin/purchase-order-items/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.purchaseOrderItem.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('purchase_receife_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.purchase-receives.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/purchase-receives") || request()->is("admin/purchase-receives/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.purchaseReceife.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('purchase_receive_item_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.purchase-receive-items.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/purchase-receive-items") || request()->is("admin/purchase-receive-items/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.purchaseReceiveItem.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('stock_ledger_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.stock-ledgers.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/stock-ledgers") || request()->is("admin/stock-ledgers/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.stockLedger.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('inventory_stock_adjustment_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.inventory-stock-adjustments.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/inventory-stock-adjustments") || request()->is("admin/inventory-stock-adjustments/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.inventoryStockAdjustment.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('inventory_item_issue_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.inventory-item-issues.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/inventory-item-issues") || request()->is("admin/inventory-item-issues/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.inventoryItemIssue.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('inventory_item_issue_detail_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.inventory-item-issue-details.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/inventory-item-issue-details") || request()->is("admin/inventory-item-issue-details/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.inventoryItemIssueDetail.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('inventory_item_return_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.inventory-item-returns.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/inventory-item-returns") || request()->is("admin/inventory-item-returns/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.inventoryItemReturn.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @php($unread = \App\Models\QaTopic::unreadCount())
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.messenger.index") }}" class="{{ request()->is("admin/messenger") || request()->is("admin/messenger/*") ? "c-active" : "" }} c-sidebar-nav-link">
                    <i class="c-sidebar-nav-icon fa-fw fa fa-envelope">

                    </i>
                    <span>{{ trans('global.messages') }}</span>
                    @if($unread > 0)
                        <strong>( {{ $unread }} )</strong>
                    @endif

                </a>
            </li>
            @if(file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php')))
                @can('profile_password_edit')
                    <li class="c-sidebar-nav-item">
                        <a class="c-sidebar-nav-link {{ request()->is('profile/password') || request()->is('profile/password/*') ? 'c-active' : '' }}" href="{{ route('profile.password.edit') }}">
                            <i class="fa-fw fas fa-key c-sidebar-nav-icon">
                            </i>
                            {{ trans('global.change_password') }}
                        </a>
                    </li>
                @endcan
            @endif
            <li class="c-sidebar-nav-item">
                <a href="#" class="c-sidebar-nav-link" onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
                    <i class="c-sidebar-nav-icon fas fa-fw fa-sign-out-alt">

                    </i>
                    {{ trans('global.logout') }}
                </a>
            </li>
    </ul>

</div>