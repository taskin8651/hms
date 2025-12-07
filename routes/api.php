<?php

Route::group(['prefix' => 'v1', 'as' => 'api.', 'namespace' => 'Api\V1\Admin', 'middleware' => ['auth:sanctum']], function () {
    // Permissions
    Route::apiResource('permissions', 'PermissionsApiController');

    // Users
    Route::post('users/media', 'UsersApiController@storeMedia')->name('users.storeMedia');
    Route::apiResource('users', 'UsersApiController');

    // User Alerts
    Route::apiResource('user-alerts', 'UserAlertsApiController');

    // Department
    Route::apiResource('departments', 'DepartmentApiController');

    // Doctor
    Route::apiResource('doctors', 'DoctorApiController');

    // Service
    Route::apiResource('services', 'ServiceApiController');

    // Patient
    Route::post('patients/media', 'PatientApiController@storeMedia')->name('patients.storeMedia');
    Route::apiResource('patients', 'PatientApiController');

    // Appointment
    Route::apiResource('appointments', 'AppointmentApiController');

    // Opd Visit
    Route::apiResource('opd-visits', 'OpdVisitApiController');

    // Prescription
    Route::apiResource('prescriptions', 'PrescriptionApiController');

    // Prescription Medicine
    Route::apiResource('prescription-medicines', 'PrescriptionMedicineApiController');

    // Ward
    Route::apiResource('wards', 'WardApiController');

    // Room
    Route::apiResource('rooms', 'RoomApiController');

    // Bed
    Route::apiResource('beds', 'BedApiController');

    // Admission
    Route::apiResource('admissions', 'AdmissionApiController');

    // Bed Allocation
    Route::apiResource('bed-allocations', 'BedAllocationApiController');

    // Nursing Notes
    Route::apiResource('nursing-notes', 'NursingNotesApiController');

    // Nursing Note Detail
    Route::apiResource('nursing-note-details', 'NursingNoteDetailApiController');

    // Doctor Rounds
    Route::apiResource('doctor-rounds', 'DoctorRoundsApiController');

    // Billing Item
    Route::apiResource('billing-items', 'BillingItemApiController');

    // Opd Bill
    Route::apiResource('opd-bills', 'OpdBillApiController');

    // Opd Bill Item
    Route::apiResource('opd-bill-items', 'OpdBillItemApiController');

    // Ipd Bill
    Route::apiResource('ipd-bills', 'IpdBillApiController');

    // Ipd Bill Item
    Route::apiResource('ipd-bill-items', 'IpdBillItemApiController');

    // Advance Payment
    Route::apiResource('advance-payments', 'AdvancePaymentApiController');

    // Medicine Category
    Route::apiResource('medicine-categories', 'MedicineCategoryApiController');

    // Medicines
    Route::apiResource('medicines', 'MedicinesApiController');

    // Stock Purchase
    Route::apiResource('stock-purchases', 'StockPurchaseApiController');

    // Stock Purchase Item
    Route::apiResource('stock-purchase-items', 'StockPurchaseItemApiController');

    // Stock Adjustment
    Route::apiResource('stock-adjustments', 'StockAdjustmentApiController');

    // Pharmacy Sale
    Route::apiResource('pharmacy-sales', 'PharmacySaleApiController');

    // Pharmacy Sale Items
    Route::apiResource('pharmacy-sale-items', 'PharmacySaleItemsApiController');

    // Lab Test Category
    Route::apiResource('lab-test-categories', 'LabTestCategoryApiController');

    // Lab Test
    Route::apiResource('lab-tests', 'LabTestApiController');

    // Lab Parameter
    Route::apiResource('lab-parameters', 'LabParameterApiController');

    // Lab Parameter Range
    Route::apiResource('lab-parameter-ranges', 'LabParameterRangeApiController');

    // Test Order
    Route::apiResource('test-orders', 'TestOrderApiController');

    // Test Order Item
    Route::apiResource('test-order-items', 'TestOrderItemApiController');

    // Sample Collection
    Route::apiResource('sample-collections', 'SampleCollectionApiController');

    // Test Result Entry
    Route::apiResource('test-result-entries', 'TestResultEntryApiController');

    // Test Result Detail
    Route::apiResource('test-result-details', 'TestResultDetailApiController');

    // Radiology Test Category
    Route::apiResource('radiology-test-categories', 'RadiologyTestCategoryApiController');

    // Radiology Test
    Route::apiResource('radiology-tests', 'RadiologyTestApiController');

    // Radiology Order
    Route::apiResource('radiology-orders', 'RadiologyOrderApiController');

    // Radiology Order Item
    Route::apiResource('radiology-order-items', 'RadiologyOrderItemApiController');

    // Scan Upload
    Route::post('scan-uploads/media', 'ScanUploadApiController@storeMedia')->name('scan-uploads.storeMedia');
    Route::apiResource('scan-uploads', 'ScanUploadApiController');

    // Radiologys Reports
    Route::apiResource('radiologys-reports', 'RadiologysReportsApiController');

    // Radiology Report Detail
    Route::apiResource('radiology-report-details', 'RadiologyReportDetailApiController');

    // Item Category
    Route::apiResource('item-categories', 'ItemCategoryApiController');

    // Item Master Inventory
    Route::apiResource('item-master-inventories', 'ItemMasterInventoryApiController');

    // Supplier Vendor Master
    Route::apiResource('supplier-vendor-masters', 'SupplierVendorMasterApiController');

    // Purchase Order Po
    Route::apiResource('purchase-order-pos', 'PurchaseOrderPoApiController');

    // Purchase Order Item
    Route::apiResource('purchase-order-items', 'PurchaseOrderItemApiController');

    // Purchase Receive
    Route::apiResource('purchase-receives', 'PurchaseReceiveApiController');

    // Purchase Receive Items
    Route::apiResource('purchase-receive-items', 'PurchaseReceiveItemsApiController');

    // Stock Ledger
    Route::apiResource('stock-ledgers', 'StockLedgerApiController');

    // Inventory Stock Adjustment
    Route::apiResource('inventory-stock-adjustments', 'InventoryStockAdjustmentApiController');

    // Inventory Item Issue
    Route::apiResource('inventory-item-issues', 'InventoryItemIssueApiController');

    // Inventory Item Issue Detail
    Route::apiResource('inventory-item-issue-details', 'InventoryItemIssueDetailApiController');

    // Inventory Item Return
    Route::apiResource('inventory-item-returns', 'InventoryItemReturnApiController');
});
