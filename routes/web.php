<?php

Route::redirect('/', '/login');
Route::get('/home', function () {
    if (session('status')) {
        return redirect()->route('admin.home')->with('status', session('status'));
    }

    return redirect()->route('admin.home');
});

Auth::routes();

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'Admin', 'middleware' => ['auth']], function () {
    Route::get('/', 'HomeController@index')->name('home');
    // Permissions
    Route::delete('permissions/destroy', 'PermissionsController@massDestroy')->name('permissions.massDestroy');
    Route::post('permissions/parse-csv-import', 'PermissionsController@parseCsvImport')->name('permissions.parseCsvImport');
    Route::post('permissions/process-csv-import', 'PermissionsController@processCsvImport')->name('permissions.processCsvImport');
    Route::resource('permissions', 'PermissionsController');

    // Roles
    Route::delete('roles/destroy', 'RolesController@massDestroy')->name('roles.massDestroy');
    Route::resource('roles', 'RolesController');

    // Users
    Route::delete('users/destroy', 'UsersController@massDestroy')->name('users.massDestroy');
    Route::post('users/media', 'UsersController@storeMedia')->name('users.storeMedia');
    Route::post('users/ckmedia', 'UsersController@storeCKEditorImages')->name('users.storeCKEditorImages');
    Route::post('users/parse-csv-import', 'UsersController@parseCsvImport')->name('users.parseCsvImport');
    Route::post('users/process-csv-import', 'UsersController@processCsvImport')->name('users.processCsvImport');
    Route::resource('users', 'UsersController');

    // Audit Logs
    Route::resource('audit-logs', 'AuditLogsController', ['except' => ['create', 'store', 'edit', 'update', 'destroy']]);

    // User Alerts
    Route::delete('user-alerts/destroy', 'UserAlertsController@massDestroy')->name('user-alerts.massDestroy');
    Route::post('user-alerts/parse-csv-import', 'UserAlertsController@parseCsvImport')->name('user-alerts.parseCsvImport');
    Route::post('user-alerts/process-csv-import', 'UserAlertsController@processCsvImport')->name('user-alerts.processCsvImport');
    Route::get('user-alerts/read', 'UserAlertsController@read');
    Route::resource('user-alerts', 'UserAlertsController');

    // Department
    Route::delete('departments/destroy', 'DepartmentController@massDestroy')->name('departments.massDestroy');
    Route::post('departments/parse-csv-import', 'DepartmentController@parseCsvImport')->name('departments.parseCsvImport');
    Route::post('departments/process-csv-import', 'DepartmentController@processCsvImport')->name('departments.processCsvImport');
    Route::resource('departments', 'DepartmentController');

    // Doctor
    Route::delete('doctors/destroy', 'DoctorController@massDestroy')->name('doctors.massDestroy');
    Route::post('doctors/parse-csv-import', 'DoctorController@parseCsvImport')->name('doctors.parseCsvImport');
    Route::post('doctors/process-csv-import', 'DoctorController@processCsvImport')->name('doctors.processCsvImport');
    Route::resource('doctors', 'DoctorController');

    // Service
    Route::delete('services/destroy', 'ServiceController@massDestroy')->name('services.massDestroy');
    Route::post('services/parse-csv-import', 'ServiceController@parseCsvImport')->name('services.parseCsvImport');
    Route::post('services/process-csv-import', 'ServiceController@processCsvImport')->name('services.processCsvImport');
    Route::resource('services', 'ServiceController');

    // Patient
    Route::delete('patients/destroy', 'PatientController@massDestroy')->name('patients.massDestroy');
    Route::post('patients/media', 'PatientController@storeMedia')->name('patients.storeMedia');
    Route::post('patients/ckmedia', 'PatientController@storeCKEditorImages')->name('patients.storeCKEditorImages');
    Route::post('patients/parse-csv-import', 'PatientController@parseCsvImport')->name('patients.parseCsvImport');
    Route::post('patients/process-csv-import', 'PatientController@processCsvImport')->name('patients.processCsvImport');
    Route::resource('patients', 'PatientController');

    // Appointment
    Route::delete('appointments/destroy', 'AppointmentController@massDestroy')->name('appointments.massDestroy');
    Route::post('appointments/parse-csv-import', 'AppointmentController@parseCsvImport')->name('appointments.parseCsvImport');
    Route::post('appointments/process-csv-import', 'AppointmentController@processCsvImport')->name('appointments.processCsvImport');
    Route::resource('appointments', 'AppointmentController');

    // Opd Visit
    Route::delete('opd-visits/destroy', 'OpdVisitController@massDestroy')->name('opd-visits.massDestroy');
    Route::post('opd-visits/parse-csv-import', 'OpdVisitController@parseCsvImport')->name('opd-visits.parseCsvImport');
    Route::post('opd-visits/process-csv-import', 'OpdVisitController@processCsvImport')->name('opd-visits.processCsvImport');
    Route::resource('opd-visits', 'OpdVisitController');

    // Prescription
    Route::delete('prescriptions/destroy', 'PrescriptionController@massDestroy')->name('prescriptions.massDestroy');
    Route::post('prescriptions/parse-csv-import', 'PrescriptionController@parseCsvImport')->name('prescriptions.parseCsvImport');
    Route::post('prescriptions/process-csv-import', 'PrescriptionController@processCsvImport')->name('prescriptions.processCsvImport');
    Route::resource('prescriptions', 'PrescriptionController');

    // Prescription Medicine
    Route::delete('prescription-medicines/destroy', 'PrescriptionMedicineController@massDestroy')->name('prescription-medicines.massDestroy');
    Route::post('prescription-medicines/parse-csv-import', 'PrescriptionMedicineController@parseCsvImport')->name('prescription-medicines.parseCsvImport');
    Route::post('prescription-medicines/process-csv-import', 'PrescriptionMedicineController@processCsvImport')->name('prescription-medicines.processCsvImport');
    Route::resource('prescription-medicines', 'PrescriptionMedicineController');

    // Ward
    Route::delete('wards/destroy', 'WardController@massDestroy')->name('wards.massDestroy');
    Route::post('wards/parse-csv-import', 'WardController@parseCsvImport')->name('wards.parseCsvImport');
    Route::post('wards/process-csv-import', 'WardController@processCsvImport')->name('wards.processCsvImport');
    Route::resource('wards', 'WardController');

    // Room
    Route::delete('rooms/destroy', 'RoomController@massDestroy')->name('rooms.massDestroy');
    Route::post('rooms/parse-csv-import', 'RoomController@parseCsvImport')->name('rooms.parseCsvImport');
    Route::post('rooms/process-csv-import', 'RoomController@processCsvImport')->name('rooms.processCsvImport');
    Route::resource('rooms', 'RoomController');

    // Bed
    Route::delete('beds/destroy', 'BedController@massDestroy')->name('beds.massDestroy');
    Route::post('beds/parse-csv-import', 'BedController@parseCsvImport')->name('beds.parseCsvImport');
    Route::post('beds/process-csv-import', 'BedController@processCsvImport')->name('beds.processCsvImport');
    Route::resource('beds', 'BedController');

    // Admission
    Route::delete('admissions/destroy', 'AdmissionController@massDestroy')->name('admissions.massDestroy');
    Route::post('admissions/parse-csv-import', 'AdmissionController@parseCsvImport')->name('admissions.parseCsvImport');
    Route::post('admissions/process-csv-import', 'AdmissionController@processCsvImport')->name('admissions.processCsvImport');
    Route::resource('admissions', 'AdmissionController');

    // Bed Allocation
    Route::delete('bed-allocations/destroy', 'BedAllocationController@massDestroy')->name('bed-allocations.massDestroy');
    Route::post('bed-allocations/parse-csv-import', 'BedAllocationController@parseCsvImport')->name('bed-allocations.parseCsvImport');
    Route::post('bed-allocations/process-csv-import', 'BedAllocationController@processCsvImport')->name('bed-allocations.processCsvImport');
    Route::resource('bed-allocations', 'BedAllocationController');

    // Nursing Notes
    Route::delete('nursing-notes/destroy', 'NursingNotesController@massDestroy')->name('nursing-notes.massDestroy');
    Route::post('nursing-notes/parse-csv-import', 'NursingNotesController@parseCsvImport')->name('nursing-notes.parseCsvImport');
    Route::post('nursing-notes/process-csv-import', 'NursingNotesController@processCsvImport')->name('nursing-notes.processCsvImport');
    Route::resource('nursing-notes', 'NursingNotesController');

    // Nursing Note Detail
    Route::delete('nursing-note-details/destroy', 'NursingNoteDetailController@massDestroy')->name('nursing-note-details.massDestroy');
    Route::post('nursing-note-details/parse-csv-import', 'NursingNoteDetailController@parseCsvImport')->name('nursing-note-details.parseCsvImport');
    Route::post('nursing-note-details/process-csv-import', 'NursingNoteDetailController@processCsvImport')->name('nursing-note-details.processCsvImport');
    Route::resource('nursing-note-details', 'NursingNoteDetailController');

    // Doctor Rounds
    Route::delete('doctor-rounds/destroy', 'DoctorRoundsController@massDestroy')->name('doctor-rounds.massDestroy');
    Route::post('doctor-rounds/parse-csv-import', 'DoctorRoundsController@parseCsvImport')->name('doctor-rounds.parseCsvImport');
    Route::post('doctor-rounds/process-csv-import', 'DoctorRoundsController@processCsvImport')->name('doctor-rounds.processCsvImport');
    Route::resource('doctor-rounds', 'DoctorRoundsController');

    // Billing Item
    Route::delete('billing-items/destroy', 'BillingItemController@massDestroy')->name('billing-items.massDestroy');
    Route::post('billing-items/parse-csv-import', 'BillingItemController@parseCsvImport')->name('billing-items.parseCsvImport');
    Route::post('billing-items/process-csv-import', 'BillingItemController@processCsvImport')->name('billing-items.processCsvImport');
    Route::resource('billing-items', 'BillingItemController');

    // Opd Bill
    Route::delete('opd-bills/destroy', 'OpdBillController@massDestroy')->name('opd-bills.massDestroy');
    Route::post('opd-bills/parse-csv-import', 'OpdBillController@parseCsvImport')->name('opd-bills.parseCsvImport');
    Route::post('opd-bills/process-csv-import', 'OpdBillController@processCsvImport')->name('opd-bills.processCsvImport');
    Route::resource('opd-bills', 'OpdBillController');

    // Opd Bill Item
    Route::delete('opd-bill-items/destroy', 'OpdBillItemController@massDestroy')->name('opd-bill-items.massDestroy');
    Route::post('opd-bill-items/parse-csv-import', 'OpdBillItemController@parseCsvImport')->name('opd-bill-items.parseCsvImport');
    Route::post('opd-bill-items/process-csv-import', 'OpdBillItemController@processCsvImport')->name('opd-bill-items.processCsvImport');
    Route::resource('opd-bill-items', 'OpdBillItemController');

    // Ipd Bill
    Route::delete('ipd-bills/destroy', 'IpdBillController@massDestroy')->name('ipd-bills.massDestroy');
    Route::post('ipd-bills/parse-csv-import', 'IpdBillController@parseCsvImport')->name('ipd-bills.parseCsvImport');
    Route::post('ipd-bills/process-csv-import', 'IpdBillController@processCsvImport')->name('ipd-bills.processCsvImport');
    Route::resource('ipd-bills', 'IpdBillController');

    // Ipd Bill Item
    Route::delete('ipd-bill-items/destroy', 'IpdBillItemController@massDestroy')->name('ipd-bill-items.massDestroy');
    Route::post('ipd-bill-items/parse-csv-import', 'IpdBillItemController@parseCsvImport')->name('ipd-bill-items.parseCsvImport');
    Route::post('ipd-bill-items/process-csv-import', 'IpdBillItemController@processCsvImport')->name('ipd-bill-items.processCsvImport');
    Route::resource('ipd-bill-items', 'IpdBillItemController');

    // Advance Payment
    Route::delete('advance-payments/destroy', 'AdvancePaymentController@massDestroy')->name('advance-payments.massDestroy');
    Route::post('advance-payments/parse-csv-import', 'AdvancePaymentController@parseCsvImport')->name('advance-payments.parseCsvImport');
    Route::post('advance-payments/process-csv-import', 'AdvancePaymentController@processCsvImport')->name('advance-payments.processCsvImport');
    Route::resource('advance-payments', 'AdvancePaymentController');

    // Medicine Category
    Route::delete('medicine-categories/destroy', 'MedicineCategoryController@massDestroy')->name('medicine-categories.massDestroy');
    Route::post('medicine-categories/parse-csv-import', 'MedicineCategoryController@parseCsvImport')->name('medicine-categories.parseCsvImport');
    Route::post('medicine-categories/process-csv-import', 'MedicineCategoryController@processCsvImport')->name('medicine-categories.processCsvImport');
    Route::resource('medicine-categories', 'MedicineCategoryController');

    // Medicines
    Route::delete('medicines/destroy', 'MedicinesController@massDestroy')->name('medicines.massDestroy');
    Route::post('medicines/parse-csv-import', 'MedicinesController@parseCsvImport')->name('medicines.parseCsvImport');
    Route::post('medicines/process-csv-import', 'MedicinesController@processCsvImport')->name('medicines.processCsvImport');
    Route::resource('medicines', 'MedicinesController');

    // Stock Purchase
    Route::delete('stock-purchases/destroy', 'StockPurchaseController@massDestroy')->name('stock-purchases.massDestroy');
    Route::post('stock-purchases/parse-csv-import', 'StockPurchaseController@parseCsvImport')->name('stock-purchases.parseCsvImport');
    Route::post('stock-purchases/process-csv-import', 'StockPurchaseController@processCsvImport')->name('stock-purchases.processCsvImport');
    Route::resource('stock-purchases', 'StockPurchaseController');

    // Stock Purchase Item
    Route::delete('stock-purchase-items/destroy', 'StockPurchaseItemController@massDestroy')->name('stock-purchase-items.massDestroy');
    Route::post('stock-purchase-items/parse-csv-import', 'StockPurchaseItemController@parseCsvImport')->name('stock-purchase-items.parseCsvImport');
    Route::post('stock-purchase-items/process-csv-import', 'StockPurchaseItemController@processCsvImport')->name('stock-purchase-items.processCsvImport');
    Route::resource('stock-purchase-items', 'StockPurchaseItemController');

    // Stock Adjustment
    Route::delete('stock-adjustments/destroy', 'StockAdjustmentController@massDestroy')->name('stock-adjustments.massDestroy');
    Route::post('stock-adjustments/parse-csv-import', 'StockAdjustmentController@parseCsvImport')->name('stock-adjustments.parseCsvImport');
    Route::post('stock-adjustments/process-csv-import', 'StockAdjustmentController@processCsvImport')->name('stock-adjustments.processCsvImport');
    Route::resource('stock-adjustments', 'StockAdjustmentController');

    // Pharmacy Sale
    Route::delete('pharmacy-sales/destroy', 'PharmacySaleController@massDestroy')->name('pharmacy-sales.massDestroy');
    Route::post('pharmacy-sales/parse-csv-import', 'PharmacySaleController@parseCsvImport')->name('pharmacy-sales.parseCsvImport');
    Route::post('pharmacy-sales/process-csv-import', 'PharmacySaleController@processCsvImport')->name('pharmacy-sales.processCsvImport');
    Route::resource('pharmacy-sales', 'PharmacySaleController');

    // Pharmacy Sale Items
    Route::delete('pharmacy-sale-items/destroy', 'PharmacySaleItemsController@massDestroy')->name('pharmacy-sale-items.massDestroy');
    Route::post('pharmacy-sale-items/parse-csv-import', 'PharmacySaleItemsController@parseCsvImport')->name('pharmacy-sale-items.parseCsvImport');
    Route::post('pharmacy-sale-items/process-csv-import', 'PharmacySaleItemsController@processCsvImport')->name('pharmacy-sale-items.processCsvImport');
    Route::resource('pharmacy-sale-items', 'PharmacySaleItemsController');

    // Lab Test Category
    Route::delete('lab-test-categories/destroy', 'LabTestCategoryController@massDestroy')->name('lab-test-categories.massDestroy');
    Route::post('lab-test-categories/parse-csv-import', 'LabTestCategoryController@parseCsvImport')->name('lab-test-categories.parseCsvImport');
    Route::post('lab-test-categories/process-csv-import', 'LabTestCategoryController@processCsvImport')->name('lab-test-categories.processCsvImport');
    Route::resource('lab-test-categories', 'LabTestCategoryController');

    // Lab Test
    Route::delete('lab-tests/destroy', 'LabTestController@massDestroy')->name('lab-tests.massDestroy');
    Route::post('lab-tests/parse-csv-import', 'LabTestController@parseCsvImport')->name('lab-tests.parseCsvImport');
    Route::post('lab-tests/process-csv-import', 'LabTestController@processCsvImport')->name('lab-tests.processCsvImport');
    Route::resource('lab-tests', 'LabTestController');

    // Lab Parameter
    Route::delete('lab-parameters/destroy', 'LabParameterController@massDestroy')->name('lab-parameters.massDestroy');
    Route::post('lab-parameters/parse-csv-import', 'LabParameterController@parseCsvImport')->name('lab-parameters.parseCsvImport');
    Route::post('lab-parameters/process-csv-import', 'LabParameterController@processCsvImport')->name('lab-parameters.processCsvImport');
    Route::resource('lab-parameters', 'LabParameterController');

    // Lab Parameter Range
    Route::delete('lab-parameter-ranges/destroy', 'LabParameterRangeController@massDestroy')->name('lab-parameter-ranges.massDestroy');
    Route::post('lab-parameter-ranges/parse-csv-import', 'LabParameterRangeController@parseCsvImport')->name('lab-parameter-ranges.parseCsvImport');
    Route::post('lab-parameter-ranges/process-csv-import', 'LabParameterRangeController@processCsvImport')->name('lab-parameter-ranges.processCsvImport');
    Route::resource('lab-parameter-ranges', 'LabParameterRangeController');

    // Test Order
    Route::delete('test-orders/destroy', 'TestOrderController@massDestroy')->name('test-orders.massDestroy');
    Route::post('test-orders/parse-csv-import', 'TestOrderController@parseCsvImport')->name('test-orders.parseCsvImport');
    Route::post('test-orders/process-csv-import', 'TestOrderController@processCsvImport')->name('test-orders.processCsvImport');
    Route::resource('test-orders', 'TestOrderController');

    // Test Order Item
    Route::delete('test-order-items/destroy', 'TestOrderItemController@massDestroy')->name('test-order-items.massDestroy');
    Route::post('test-order-items/parse-csv-import', 'TestOrderItemController@parseCsvImport')->name('test-order-items.parseCsvImport');
    Route::post('test-order-items/process-csv-import', 'TestOrderItemController@processCsvImport')->name('test-order-items.processCsvImport');
    Route::resource('test-order-items', 'TestOrderItemController');

    // Sample Collection
    Route::delete('sample-collections/destroy', 'SampleCollectionController@massDestroy')->name('sample-collections.massDestroy');
    Route::post('sample-collections/parse-csv-import', 'SampleCollectionController@parseCsvImport')->name('sample-collections.parseCsvImport');
    Route::post('sample-collections/process-csv-import', 'SampleCollectionController@processCsvImport')->name('sample-collections.processCsvImport');
    Route::resource('sample-collections', 'SampleCollectionController');

    // Test Result Entry
    Route::delete('test-result-entries/destroy', 'TestResultEntryController@massDestroy')->name('test-result-entries.massDestroy');
    Route::post('test-result-entries/parse-csv-import', 'TestResultEntryController@parseCsvImport')->name('test-result-entries.parseCsvImport');
    Route::post('test-result-entries/process-csv-import', 'TestResultEntryController@processCsvImport')->name('test-result-entries.processCsvImport');
    Route::resource('test-result-entries', 'TestResultEntryController');

    // Test Result Detail
    Route::delete('test-result-details/destroy', 'TestResultDetailController@massDestroy')->name('test-result-details.massDestroy');
    Route::post('test-result-details/parse-csv-import', 'TestResultDetailController@parseCsvImport')->name('test-result-details.parseCsvImport');
    Route::post('test-result-details/process-csv-import', 'TestResultDetailController@processCsvImport')->name('test-result-details.processCsvImport');
    Route::resource('test-result-details', 'TestResultDetailController');

    // Radiology Test Category
    Route::delete('radiology-test-categories/destroy', 'RadiologyTestCategoryController@massDestroy')->name('radiology-test-categories.massDestroy');
    Route::post('radiology-test-categories/parse-csv-import', 'RadiologyTestCategoryController@parseCsvImport')->name('radiology-test-categories.parseCsvImport');
    Route::post('radiology-test-categories/process-csv-import', 'RadiologyTestCategoryController@processCsvImport')->name('radiology-test-categories.processCsvImport');
    Route::resource('radiology-test-categories', 'RadiologyTestCategoryController');

    // Radiology Test
    Route::delete('radiology-tests/destroy', 'RadiologyTestController@massDestroy')->name('radiology-tests.massDestroy');
    Route::post('radiology-tests/parse-csv-import', 'RadiologyTestController@parseCsvImport')->name('radiology-tests.parseCsvImport');
    Route::post('radiology-tests/process-csv-import', 'RadiologyTestController@processCsvImport')->name('radiology-tests.processCsvImport');
    Route::resource('radiology-tests', 'RadiologyTestController');

    // Radiology Order
    Route::delete('radiology-orders/destroy', 'RadiologyOrderController@massDestroy')->name('radiology-orders.massDestroy');
    Route::post('radiology-orders/parse-csv-import', 'RadiologyOrderController@parseCsvImport')->name('radiology-orders.parseCsvImport');
    Route::post('radiology-orders/process-csv-import', 'RadiologyOrderController@processCsvImport')->name('radiology-orders.processCsvImport');
    Route::resource('radiology-orders', 'RadiologyOrderController');

    // Radiology Order Item
    Route::delete('radiology-order-items/destroy', 'RadiologyOrderItemController@massDestroy')->name('radiology-order-items.massDestroy');
    Route::post('radiology-order-items/parse-csv-import', 'RadiologyOrderItemController@parseCsvImport')->name('radiology-order-items.parseCsvImport');
    Route::post('radiology-order-items/process-csv-import', 'RadiologyOrderItemController@processCsvImport')->name('radiology-order-items.processCsvImport');
    Route::resource('radiology-order-items', 'RadiologyOrderItemController');

    // Scan Upload
    Route::delete('scan-uploads/destroy', 'ScanUploadController@massDestroy')->name('scan-uploads.massDestroy');
    Route::post('scan-uploads/media', 'ScanUploadController@storeMedia')->name('scan-uploads.storeMedia');
    Route::post('scan-uploads/ckmedia', 'ScanUploadController@storeCKEditorImages')->name('scan-uploads.storeCKEditorImages');
    Route::post('scan-uploads/parse-csv-import', 'ScanUploadController@parseCsvImport')->name('scan-uploads.parseCsvImport');
    Route::post('scan-uploads/process-csv-import', 'ScanUploadController@processCsvImport')->name('scan-uploads.processCsvImport');
    Route::resource('scan-uploads', 'ScanUploadController');

    // Radiologys Reports
    Route::delete('radiologys-reports/destroy', 'RadiologysReportsController@massDestroy')->name('radiologys-reports.massDestroy');
    Route::post('radiologys-reports/parse-csv-import', 'RadiologysReportsController@parseCsvImport')->name('radiologys-reports.parseCsvImport');
    Route::post('radiologys-reports/process-csv-import', 'RadiologysReportsController@processCsvImport')->name('radiologys-reports.processCsvImport');
    Route::resource('radiologys-reports', 'RadiologysReportsController');

    // Radiology Report Detail
    Route::delete('radiology-report-details/destroy', 'RadiologyReportDetailController@massDestroy')->name('radiology-report-details.massDestroy');
    Route::post('radiology-report-details/parse-csv-import', 'RadiologyReportDetailController@parseCsvImport')->name('radiology-report-details.parseCsvImport');
    Route::post('radiology-report-details/process-csv-import', 'RadiologyReportDetailController@processCsvImport')->name('radiology-report-details.processCsvImport');
    Route::resource('radiology-report-details', 'RadiologyReportDetailController');

    // Item Category
    Route::delete('item-categories/destroy', 'ItemCategoryController@massDestroy')->name('item-categories.massDestroy');
    Route::post('item-categories/parse-csv-import', 'ItemCategoryController@parseCsvImport')->name('item-categories.parseCsvImport');
    Route::post('item-categories/process-csv-import', 'ItemCategoryController@processCsvImport')->name('item-categories.processCsvImport');
    Route::resource('item-categories', 'ItemCategoryController');

    // Item Master Inventory
    Route::delete('item-master-inventories/destroy', 'ItemMasterInventoryController@massDestroy')->name('item-master-inventories.massDestroy');
    Route::post('item-master-inventories/parse-csv-import', 'ItemMasterInventoryController@parseCsvImport')->name('item-master-inventories.parseCsvImport');
    Route::post('item-master-inventories/process-csv-import', 'ItemMasterInventoryController@processCsvImport')->name('item-master-inventories.processCsvImport');
    Route::resource('item-master-inventories', 'ItemMasterInventoryController');

    // Supplier Vendor Master
    Route::delete('supplier-vendor-masters/destroy', 'SupplierVendorMasterController@massDestroy')->name('supplier-vendor-masters.massDestroy');
    Route::post('supplier-vendor-masters/parse-csv-import', 'SupplierVendorMasterController@parseCsvImport')->name('supplier-vendor-masters.parseCsvImport');
    Route::post('supplier-vendor-masters/process-csv-import', 'SupplierVendorMasterController@processCsvImport')->name('supplier-vendor-masters.processCsvImport');
    Route::resource('supplier-vendor-masters', 'SupplierVendorMasterController');

    // Purchase Order Po
    Route::delete('purchase-order-pos/destroy', 'PurchaseOrderPoController@massDestroy')->name('purchase-order-pos.massDestroy');
    Route::post('purchase-order-pos/parse-csv-import', 'PurchaseOrderPoController@parseCsvImport')->name('purchase-order-pos.parseCsvImport');
    Route::post('purchase-order-pos/process-csv-import', 'PurchaseOrderPoController@processCsvImport')->name('purchase-order-pos.processCsvImport');
    Route::resource('purchase-order-pos', 'PurchaseOrderPoController');

    // Purchase Order Item
    Route::delete('purchase-order-items/destroy', 'PurchaseOrderItemController@massDestroy')->name('purchase-order-items.massDestroy');
    Route::post('purchase-order-items/parse-csv-import', 'PurchaseOrderItemController@parseCsvImport')->name('purchase-order-items.parseCsvImport');
    Route::post('purchase-order-items/process-csv-import', 'PurchaseOrderItemController@processCsvImport')->name('purchase-order-items.processCsvImport');
    Route::resource('purchase-order-items', 'PurchaseOrderItemController');

    // Purchase Receive
    Route::delete('purchase-receives/destroy', 'PurchaseReceiveController@massDestroy')->name('purchase-receives.massDestroy');
    Route::post('purchase-receives/parse-csv-import', 'PurchaseReceiveController@parseCsvImport')->name('purchase-receives.parseCsvImport');
    Route::post('purchase-receives/process-csv-import', 'PurchaseReceiveController@processCsvImport')->name('purchase-receives.processCsvImport');
    Route::resource('purchase-receives', 'PurchaseReceiveController');

    // Purchase Receive Items
    Route::delete('purchase-receive-items/destroy', 'PurchaseReceiveItemsController@massDestroy')->name('purchase-receive-items.massDestroy');
    Route::post('purchase-receive-items/parse-csv-import', 'PurchaseReceiveItemsController@parseCsvImport')->name('purchase-receive-items.parseCsvImport');
    Route::post('purchase-receive-items/process-csv-import', 'PurchaseReceiveItemsController@processCsvImport')->name('purchase-receive-items.processCsvImport');
    Route::resource('purchase-receive-items', 'PurchaseReceiveItemsController');

    // Stock Ledger
    Route::delete('stock-ledgers/destroy', 'StockLedgerController@massDestroy')->name('stock-ledgers.massDestroy');
    Route::post('stock-ledgers/parse-csv-import', 'StockLedgerController@parseCsvImport')->name('stock-ledgers.parseCsvImport');
    Route::post('stock-ledgers/process-csv-import', 'StockLedgerController@processCsvImport')->name('stock-ledgers.processCsvImport');
    Route::resource('stock-ledgers', 'StockLedgerController');

    // Inventory Stock Adjustment
    Route::delete('inventory-stock-adjustments/destroy', 'InventoryStockAdjustmentController@massDestroy')->name('inventory-stock-adjustments.massDestroy');
    Route::post('inventory-stock-adjustments/parse-csv-import', 'InventoryStockAdjustmentController@parseCsvImport')->name('inventory-stock-adjustments.parseCsvImport');
    Route::post('inventory-stock-adjustments/process-csv-import', 'InventoryStockAdjustmentController@processCsvImport')->name('inventory-stock-adjustments.processCsvImport');
    Route::resource('inventory-stock-adjustments', 'InventoryStockAdjustmentController');

    // Inventory Item Issue
    Route::delete('inventory-item-issues/destroy', 'InventoryItemIssueController@massDestroy')->name('inventory-item-issues.massDestroy');
    Route::post('inventory-item-issues/parse-csv-import', 'InventoryItemIssueController@parseCsvImport')->name('inventory-item-issues.parseCsvImport');
    Route::post('inventory-item-issues/process-csv-import', 'InventoryItemIssueController@processCsvImport')->name('inventory-item-issues.processCsvImport');
    Route::resource('inventory-item-issues', 'InventoryItemIssueController');

    // Inventory Item Issue Detail
    Route::delete('inventory-item-issue-details/destroy', 'InventoryItemIssueDetailController@massDestroy')->name('inventory-item-issue-details.massDestroy');
    Route::post('inventory-item-issue-details/parse-csv-import', 'InventoryItemIssueDetailController@parseCsvImport')->name('inventory-item-issue-details.parseCsvImport');
    Route::post('inventory-item-issue-details/process-csv-import', 'InventoryItemIssueDetailController@processCsvImport')->name('inventory-item-issue-details.processCsvImport');
    Route::resource('inventory-item-issue-details', 'InventoryItemIssueDetailController');

    // Inventory Item Return
    Route::delete('inventory-item-returns/destroy', 'InventoryItemReturnController@massDestroy')->name('inventory-item-returns.massDestroy');
    Route::post('inventory-item-returns/parse-csv-import', 'InventoryItemReturnController@parseCsvImport')->name('inventory-item-returns.parseCsvImport');
    Route::post('inventory-item-returns/process-csv-import', 'InventoryItemReturnController@processCsvImport')->name('inventory-item-returns.processCsvImport');
    Route::resource('inventory-item-returns', 'InventoryItemReturnController');

    Route::get('messenger', 'MessengerController@index')->name('messenger.index');
    Route::get('messenger/create', 'MessengerController@createTopic')->name('messenger.createTopic');
    Route::post('messenger', 'MessengerController@storeTopic')->name('messenger.storeTopic');
    Route::get('messenger/inbox', 'MessengerController@showInbox')->name('messenger.showInbox');
    Route::get('messenger/outbox', 'MessengerController@showOutbox')->name('messenger.showOutbox');
    Route::get('messenger/{topic}', 'MessengerController@showMessages')->name('messenger.showMessages');
    Route::delete('messenger/{topic}', 'MessengerController@destroyTopic')->name('messenger.destroyTopic');
    Route::post('messenger/{topic}/reply', 'MessengerController@replyToTopic')->name('messenger.reply');
    Route::get('messenger/{topic}/reply', 'MessengerController@showReply')->name('messenger.showReply');
});
Route::group(['prefix' => 'profile', 'as' => 'profile.', 'namespace' => 'Auth', 'middleware' => ['auth']], function () {
    // Change password
    if (file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php'))) {
        Route::get('password', 'ChangePasswordController@edit')->name('password.edit');
        Route::post('password', 'ChangePasswordController@update')->name('password.update');
        Route::post('profile', 'ChangePasswordController@updateProfile')->name('password.updateProfile');
        Route::post('profile/destroy', 'ChangePasswordController@destroy')->name('password.destroyProfile');
    }
});
