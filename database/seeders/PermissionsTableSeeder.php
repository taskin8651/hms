<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            [
                'id'    => 1,
                'title' => 'user_management_access',
            ],
            [
                'id'    => 2,
                'title' => 'permission_create',
            ],
            [
                'id'    => 3,
                'title' => 'permission_edit',
            ],
            [
                'id'    => 4,
                'title' => 'permission_show',
            ],
            [
                'id'    => 5,
                'title' => 'permission_delete',
            ],
            [
                'id'    => 6,
                'title' => 'permission_access',
            ],
            [
                'id'    => 7,
                'title' => 'role_create',
            ],
            [
                'id'    => 8,
                'title' => 'role_edit',
            ],
            [
                'id'    => 9,
                'title' => 'role_show',
            ],
            [
                'id'    => 10,
                'title' => 'role_delete',
            ],
            [
                'id'    => 11,
                'title' => 'role_access',
            ],
            [
                'id'    => 12,
                'title' => 'user_create',
            ],
            [
                'id'    => 13,
                'title' => 'user_edit',
            ],
            [
                'id'    => 14,
                'title' => 'user_show',
            ],
            [
                'id'    => 15,
                'title' => 'user_delete',
            ],
            [
                'id'    => 16,
                'title' => 'user_access',
            ],
            [
                'id'    => 17,
                'title' => 'audit_log_show',
            ],
            [
                'id'    => 18,
                'title' => 'audit_log_access',
            ],
            [
                'id'    => 19,
                'title' => 'user_alert_create',
            ],
            [
                'id'    => 20,
                'title' => 'user_alert_edit',
            ],
            [
                'id'    => 21,
                'title' => 'user_alert_show',
            ],
            [
                'id'    => 22,
                'title' => 'user_alert_delete',
            ],
            [
                'id'    => 23,
                'title' => 'user_alert_access',
            ],
            [
                'id'    => 24,
                'title' => 'department_create',
            ],
            [
                'id'    => 25,
                'title' => 'department_edit',
            ],
            [
                'id'    => 26,
                'title' => 'department_show',
            ],
            [
                'id'    => 27,
                'title' => 'department_delete',
            ],
            [
                'id'    => 28,
                'title' => 'department_access',
            ],
            [
                'id'    => 29,
                'title' => 'master_access',
            ],
            [
                'id'    => 30,
                'title' => 'doctor_create',
            ],
            [
                'id'    => 31,
                'title' => 'doctor_edit',
            ],
            [
                'id'    => 32,
                'title' => 'doctor_show',
            ],
            [
                'id'    => 33,
                'title' => 'doctor_delete',
            ],
            [
                'id'    => 34,
                'title' => 'doctor_access',
            ],
            [
                'id'    => 35,
                'title' => 'service_create',
            ],
            [
                'id'    => 36,
                'title' => 'service_edit',
            ],
            [
                'id'    => 37,
                'title' => 'service_show',
            ],
            [
                'id'    => 38,
                'title' => 'service_delete',
            ],
            [
                'id'    => 39,
                'title' => 'service_access',
            ],
            [
                'id'    => 40,
                'title' => 'patient_create',
            ],
            [
                'id'    => 41,
                'title' => 'patient_edit',
            ],
            [
                'id'    => 42,
                'title' => 'patient_show',
            ],
            [
                'id'    => 43,
                'title' => 'patient_delete',
            ],
            [
                'id'    => 44,
                'title' => 'patient_access',
            ],
            [
                'id'    => 45,
                'title' => 'appointment_create',
            ],
            [
                'id'    => 46,
                'title' => 'appointment_edit',
            ],
            [
                'id'    => 47,
                'title' => 'appointment_show',
            ],
            [
                'id'    => 48,
                'title' => 'appointment_delete',
            ],
            [
                'id'    => 49,
                'title' => 'appointment_access',
            ],
            [
                'id'    => 50,
                'title' => 'opd_visit_create',
            ],
            [
                'id'    => 51,
                'title' => 'opd_visit_edit',
            ],
            [
                'id'    => 52,
                'title' => 'opd_visit_show',
            ],
            [
                'id'    => 53,
                'title' => 'opd_visit_delete',
            ],
            [
                'id'    => 54,
                'title' => 'opd_visit_access',
            ],
            [
                'id'    => 55,
                'title' => 'prescription_create',
            ],
            [
                'id'    => 56,
                'title' => 'prescription_edit',
            ],
            [
                'id'    => 57,
                'title' => 'prescription_show',
            ],
            [
                'id'    => 58,
                'title' => 'prescription_delete',
            ],
            [
                'id'    => 59,
                'title' => 'prescription_access',
            ],
            [
                'id'    => 60,
                'title' => 'prescription_module_access',
            ],
            [
                'id'    => 61,
                'title' => 'prescription_medicine_create',
            ],
            [
                'id'    => 62,
                'title' => 'prescription_medicine_edit',
            ],
            [
                'id'    => 63,
                'title' => 'prescription_medicine_show',
            ],
            [
                'id'    => 64,
                'title' => 'prescription_medicine_delete',
            ],
            [
                'id'    => 65,
                'title' => 'prescription_medicine_access',
            ],
            [
                'id'    => 66,
                'title' => 'ipd_access',
            ],
            [
                'id'    => 67,
                'title' => 'ward_create',
            ],
            [
                'id'    => 68,
                'title' => 'ward_edit',
            ],
            [
                'id'    => 69,
                'title' => 'ward_show',
            ],
            [
                'id'    => 70,
                'title' => 'ward_delete',
            ],
            [
                'id'    => 71,
                'title' => 'ward_access',
            ],
            [
                'id'    => 72,
                'title' => 'room_create',
            ],
            [
                'id'    => 73,
                'title' => 'room_edit',
            ],
            [
                'id'    => 74,
                'title' => 'room_show',
            ],
            [
                'id'    => 75,
                'title' => 'room_delete',
            ],
            [
                'id'    => 76,
                'title' => 'room_access',
            ],
            [
                'id'    => 77,
                'title' => 'bed_create',
            ],
            [
                'id'    => 78,
                'title' => 'bed_edit',
            ],
            [
                'id'    => 79,
                'title' => 'bed_show',
            ],
            [
                'id'    => 80,
                'title' => 'bed_delete',
            ],
            [
                'id'    => 81,
                'title' => 'bed_access',
            ],
            [
                'id'    => 82,
                'title' => 'admission_create',
            ],
            [
                'id'    => 83,
                'title' => 'admission_edit',
            ],
            [
                'id'    => 84,
                'title' => 'admission_show',
            ],
            [
                'id'    => 85,
                'title' => 'admission_delete',
            ],
            [
                'id'    => 86,
                'title' => 'admission_access',
            ],
            [
                'id'    => 87,
                'title' => 'bed_allocation_create',
            ],
            [
                'id'    => 88,
                'title' => 'bed_allocation_edit',
            ],
            [
                'id'    => 89,
                'title' => 'bed_allocation_show',
            ],
            [
                'id'    => 90,
                'title' => 'bed_allocation_delete',
            ],
            [
                'id'    => 91,
                'title' => 'bed_allocation_access',
            ],
            [
                'id'    => 92,
                'title' => 'nursing_note_create',
            ],
            [
                'id'    => 93,
                'title' => 'nursing_note_edit',
            ],
            [
                'id'    => 94,
                'title' => 'nursing_note_show',
            ],
            [
                'id'    => 95,
                'title' => 'nursing_note_delete',
            ],
            [
                'id'    => 96,
                'title' => 'nursing_note_access',
            ],
            [
                'id'    => 97,
                'title' => 'nursing_note_detail_create',
            ],
            [
                'id'    => 98,
                'title' => 'nursing_note_detail_edit',
            ],
            [
                'id'    => 99,
                'title' => 'nursing_note_detail_show',
            ],
            [
                'id'    => 100,
                'title' => 'nursing_note_detail_delete',
            ],
            [
                'id'    => 101,
                'title' => 'nursing_note_detail_access',
            ],
            [
                'id'    => 102,
                'title' => 'doctor_round_create',
            ],
            [
                'id'    => 103,
                'title' => 'doctor_round_edit',
            ],
            [
                'id'    => 104,
                'title' => 'doctor_round_show',
            ],
            [
                'id'    => 105,
                'title' => 'doctor_round_delete',
            ],
            [
                'id'    => 106,
                'title' => 'doctor_round_access',
            ],
            [
                'id'    => 107,
                'title' => 'billing_payment_access',
            ],
            [
                'id'    => 108,
                'title' => 'billing_item_create',
            ],
            [
                'id'    => 109,
                'title' => 'billing_item_edit',
            ],
            [
                'id'    => 110,
                'title' => 'billing_item_show',
            ],
            [
                'id'    => 111,
                'title' => 'billing_item_delete',
            ],
            [
                'id'    => 112,
                'title' => 'billing_item_access',
            ],
            [
                'id'    => 113,
                'title' => 'opd_bill_create',
            ],
            [
                'id'    => 114,
                'title' => 'opd_bill_edit',
            ],
            [
                'id'    => 115,
                'title' => 'opd_bill_show',
            ],
            [
                'id'    => 116,
                'title' => 'opd_bill_delete',
            ],
            [
                'id'    => 117,
                'title' => 'opd_bill_access',
            ],
            [
                'id'    => 118,
                'title' => 'opd_bill_item_create',
            ],
            [
                'id'    => 119,
                'title' => 'opd_bill_item_edit',
            ],
            [
                'id'    => 120,
                'title' => 'opd_bill_item_show',
            ],
            [
                'id'    => 121,
                'title' => 'opd_bill_item_delete',
            ],
            [
                'id'    => 122,
                'title' => 'opd_bill_item_access',
            ],
            [
                'id'    => 123,
                'title' => 'ipd_bill_create',
            ],
            [
                'id'    => 124,
                'title' => 'ipd_bill_edit',
            ],
            [
                'id'    => 125,
                'title' => 'ipd_bill_show',
            ],
            [
                'id'    => 126,
                'title' => 'ipd_bill_delete',
            ],
            [
                'id'    => 127,
                'title' => 'ipd_bill_access',
            ],
            [
                'id'    => 128,
                'title' => 'ipd_bill_item_create',
            ],
            [
                'id'    => 129,
                'title' => 'ipd_bill_item_edit',
            ],
            [
                'id'    => 130,
                'title' => 'ipd_bill_item_show',
            ],
            [
                'id'    => 131,
                'title' => 'ipd_bill_item_delete',
            ],
            [
                'id'    => 132,
                'title' => 'ipd_bill_item_access',
            ],
            [
                'id'    => 133,
                'title' => 'advance_payment_create',
            ],
            [
                'id'    => 134,
                'title' => 'advance_payment_edit',
            ],
            [
                'id'    => 135,
                'title' => 'advance_payment_show',
            ],
            [
                'id'    => 136,
                'title' => 'advance_payment_delete',
            ],
            [
                'id'    => 137,
                'title' => 'advance_payment_access',
            ],
            [
                'id'    => 138,
                'title' => 'pharmacy_module_access',
            ],
            [
                'id'    => 139,
                'title' => 'medicine_category_create',
            ],
            [
                'id'    => 140,
                'title' => 'medicine_category_edit',
            ],
            [
                'id'    => 141,
                'title' => 'medicine_category_show',
            ],
            [
                'id'    => 142,
                'title' => 'medicine_category_delete',
            ],
            [
                'id'    => 143,
                'title' => 'medicine_category_access',
            ],
            [
                'id'    => 144,
                'title' => 'medicine_create',
            ],
            [
                'id'    => 145,
                'title' => 'medicine_edit',
            ],
            [
                'id'    => 146,
                'title' => 'medicine_show',
            ],
            [
                'id'    => 147,
                'title' => 'medicine_delete',
            ],
            [
                'id'    => 148,
                'title' => 'medicine_access',
            ],
            [
                'id'    => 149,
                'title' => 'stock_purchase_create',
            ],
            [
                'id'    => 150,
                'title' => 'stock_purchase_edit',
            ],
            [
                'id'    => 151,
                'title' => 'stock_purchase_show',
            ],
            [
                'id'    => 152,
                'title' => 'stock_purchase_delete',
            ],
            [
                'id'    => 153,
                'title' => 'stock_purchase_access',
            ],
            [
                'id'    => 154,
                'title' => 'stock_purchase_item_create',
            ],
            [
                'id'    => 155,
                'title' => 'stock_purchase_item_edit',
            ],
            [
                'id'    => 156,
                'title' => 'stock_purchase_item_show',
            ],
            [
                'id'    => 157,
                'title' => 'stock_purchase_item_delete',
            ],
            [
                'id'    => 158,
                'title' => 'stock_purchase_item_access',
            ],
            [
                'id'    => 159,
                'title' => 'stock_adjustment_create',
            ],
            [
                'id'    => 160,
                'title' => 'stock_adjustment_edit',
            ],
            [
                'id'    => 161,
                'title' => 'stock_adjustment_show',
            ],
            [
                'id'    => 162,
                'title' => 'stock_adjustment_delete',
            ],
            [
                'id'    => 163,
                'title' => 'stock_adjustment_access',
            ],
            [
                'id'    => 164,
                'title' => 'pharmacy_sale_create',
            ],
            [
                'id'    => 165,
                'title' => 'pharmacy_sale_edit',
            ],
            [
                'id'    => 166,
                'title' => 'pharmacy_sale_show',
            ],
            [
                'id'    => 167,
                'title' => 'pharmacy_sale_delete',
            ],
            [
                'id'    => 168,
                'title' => 'pharmacy_sale_access',
            ],
            [
                'id'    => 169,
                'title' => 'pharmacy_sale_item_create',
            ],
            [
                'id'    => 170,
                'title' => 'pharmacy_sale_item_edit',
            ],
            [
                'id'    => 171,
                'title' => 'pharmacy_sale_item_show',
            ],
            [
                'id'    => 172,
                'title' => 'pharmacy_sale_item_delete',
            ],
            [
                'id'    => 173,
                'title' => 'pharmacy_sale_item_access',
            ],
            [
                'id'    => 174,
                'title' => 'laboratory_access',
            ],
            [
                'id'    => 175,
                'title' => 'lab_test_category_create',
            ],
            [
                'id'    => 176,
                'title' => 'lab_test_category_edit',
            ],
            [
                'id'    => 177,
                'title' => 'lab_test_category_show',
            ],
            [
                'id'    => 178,
                'title' => 'lab_test_category_delete',
            ],
            [
                'id'    => 179,
                'title' => 'lab_test_category_access',
            ],
            [
                'id'    => 180,
                'title' => 'lab_test_create',
            ],
            [
                'id'    => 181,
                'title' => 'lab_test_edit',
            ],
            [
                'id'    => 182,
                'title' => 'lab_test_show',
            ],
            [
                'id'    => 183,
                'title' => 'lab_test_delete',
            ],
            [
                'id'    => 184,
                'title' => 'lab_test_access',
            ],
            [
                'id'    => 185,
                'title' => 'lab_parameter_create',
            ],
            [
                'id'    => 186,
                'title' => 'lab_parameter_edit',
            ],
            [
                'id'    => 187,
                'title' => 'lab_parameter_show',
            ],
            [
                'id'    => 188,
                'title' => 'lab_parameter_delete',
            ],
            [
                'id'    => 189,
                'title' => 'lab_parameter_access',
            ],
            [
                'id'    => 190,
                'title' => 'lab_parameter_range_create',
            ],
            [
                'id'    => 191,
                'title' => 'lab_parameter_range_edit',
            ],
            [
                'id'    => 192,
                'title' => 'lab_parameter_range_show',
            ],
            [
                'id'    => 193,
                'title' => 'lab_parameter_range_delete',
            ],
            [
                'id'    => 194,
                'title' => 'lab_parameter_range_access',
            ],
            [
                'id'    => 195,
                'title' => 'test_order_create',
            ],
            [
                'id'    => 196,
                'title' => 'test_order_edit',
            ],
            [
                'id'    => 197,
                'title' => 'test_order_show',
            ],
            [
                'id'    => 198,
                'title' => 'test_order_delete',
            ],
            [
                'id'    => 199,
                'title' => 'test_order_access',
            ],
            [
                'id'    => 200,
                'title' => 'test_order_item_create',
            ],
            [
                'id'    => 201,
                'title' => 'test_order_item_edit',
            ],
            [
                'id'    => 202,
                'title' => 'test_order_item_show',
            ],
            [
                'id'    => 203,
                'title' => 'test_order_item_delete',
            ],
            [
                'id'    => 204,
                'title' => 'test_order_item_access',
            ],
            [
                'id'    => 205,
                'title' => 'sample_collection_create',
            ],
            [
                'id'    => 206,
                'title' => 'sample_collection_edit',
            ],
            [
                'id'    => 207,
                'title' => 'sample_collection_show',
            ],
            [
                'id'    => 208,
                'title' => 'sample_collection_delete',
            ],
            [
                'id'    => 209,
                'title' => 'sample_collection_access',
            ],
            [
                'id'    => 210,
                'title' => 'test_result_entry_create',
            ],
            [
                'id'    => 211,
                'title' => 'test_result_entry_edit',
            ],
            [
                'id'    => 212,
                'title' => 'test_result_entry_show',
            ],
            [
                'id'    => 213,
                'title' => 'test_result_entry_delete',
            ],
            [
                'id'    => 214,
                'title' => 'test_result_entry_access',
            ],
            [
                'id'    => 215,
                'title' => 'test_result_detail_create',
            ],
            [
                'id'    => 216,
                'title' => 'test_result_detail_edit',
            ],
            [
                'id'    => 217,
                'title' => 'test_result_detail_show',
            ],
            [
                'id'    => 218,
                'title' => 'test_result_detail_delete',
            ],
            [
                'id'    => 219,
                'title' => 'test_result_detail_access',
            ],
            [
                'id'    => 220,
                'title' => 'radiology_report_access',
            ],
            [
                'id'    => 221,
                'title' => 'radiology_test_category_create',
            ],
            [
                'id'    => 222,
                'title' => 'radiology_test_category_edit',
            ],
            [
                'id'    => 223,
                'title' => 'radiology_test_category_show',
            ],
            [
                'id'    => 224,
                'title' => 'radiology_test_category_delete',
            ],
            [
                'id'    => 225,
                'title' => 'radiology_test_category_access',
            ],
            [
                'id'    => 226,
                'title' => 'radiology_test_create',
            ],
            [
                'id'    => 227,
                'title' => 'radiology_test_edit',
            ],
            [
                'id'    => 228,
                'title' => 'radiology_test_show',
            ],
            [
                'id'    => 229,
                'title' => 'radiology_test_delete',
            ],
            [
                'id'    => 230,
                'title' => 'radiology_test_access',
            ],
            [
                'id'    => 231,
                'title' => 'radiology_order_create',
            ],
            [
                'id'    => 232,
                'title' => 'radiology_order_edit',
            ],
            [
                'id'    => 233,
                'title' => 'radiology_order_show',
            ],
            [
                'id'    => 234,
                'title' => 'radiology_order_delete',
            ],
            [
                'id'    => 235,
                'title' => 'radiology_order_access',
            ],
            [
                'id'    => 236,
                'title' => 'radiology_order_item_create',
            ],
            [
                'id'    => 237,
                'title' => 'radiology_order_item_edit',
            ],
            [
                'id'    => 238,
                'title' => 'radiology_order_item_show',
            ],
            [
                'id'    => 239,
                'title' => 'radiology_order_item_delete',
            ],
            [
                'id'    => 240,
                'title' => 'radiology_order_item_access',
            ],
            [
                'id'    => 241,
                'title' => 'scan_upload_create',
            ],
            [
                'id'    => 242,
                'title' => 'scan_upload_edit',
            ],
            [
                'id'    => 243,
                'title' => 'scan_upload_show',
            ],
            [
                'id'    => 244,
                'title' => 'scan_upload_delete',
            ],
            [
                'id'    => 245,
                'title' => 'scan_upload_access',
            ],
            [
                'id'    => 246,
                'title' => 'radiologys_report_create',
            ],
            [
                'id'    => 247,
                'title' => 'radiologys_report_edit',
            ],
            [
                'id'    => 248,
                'title' => 'radiologys_report_show',
            ],
            [
                'id'    => 249,
                'title' => 'radiologys_report_delete',
            ],
            [
                'id'    => 250,
                'title' => 'radiologys_report_access',
            ],
            [
                'id'    => 251,
                'title' => 'radiology_report_detail_create',
            ],
            [
                'id'    => 252,
                'title' => 'radiology_report_detail_edit',
            ],
            [
                'id'    => 253,
                'title' => 'radiology_report_detail_show',
            ],
            [
                'id'    => 254,
                'title' => 'radiology_report_detail_delete',
            ],
            [
                'id'    => 255,
                'title' => 'radiology_report_detail_access',
            ],
            [
                'id'    => 256,
                'title' => 'inventory_procurement_access',
            ],
            [
                'id'    => 257,
                'title' => 'item_category_create',
            ],
            [
                'id'    => 258,
                'title' => 'item_category_edit',
            ],
            [
                'id'    => 259,
                'title' => 'item_category_show',
            ],
            [
                'id'    => 260,
                'title' => 'item_category_delete',
            ],
            [
                'id'    => 261,
                'title' => 'item_category_access',
            ],
            [
                'id'    => 262,
                'title' => 'item_master_inventory_create',
            ],
            [
                'id'    => 263,
                'title' => 'item_master_inventory_edit',
            ],
            [
                'id'    => 264,
                'title' => 'item_master_inventory_show',
            ],
            [
                'id'    => 265,
                'title' => 'item_master_inventory_delete',
            ],
            [
                'id'    => 266,
                'title' => 'item_master_inventory_access',
            ],
            [
                'id'    => 267,
                'title' => 'supplier_vendor_master_create',
            ],
            [
                'id'    => 268,
                'title' => 'supplier_vendor_master_edit',
            ],
            [
                'id'    => 269,
                'title' => 'supplier_vendor_master_show',
            ],
            [
                'id'    => 270,
                'title' => 'supplier_vendor_master_delete',
            ],
            [
                'id'    => 271,
                'title' => 'supplier_vendor_master_access',
            ],
            [
                'id'    => 272,
                'title' => 'purchase_order_po_create',
            ],
            [
                'id'    => 273,
                'title' => 'purchase_order_po_edit',
            ],
            [
                'id'    => 274,
                'title' => 'purchase_order_po_show',
            ],
            [
                'id'    => 275,
                'title' => 'purchase_order_po_delete',
            ],
            [
                'id'    => 276,
                'title' => 'purchase_order_po_access',
            ],
            [
                'id'    => 277,
                'title' => 'purchase_order_item_create',
            ],
            [
                'id'    => 278,
                'title' => 'purchase_order_item_edit',
            ],
            [
                'id'    => 279,
                'title' => 'purchase_order_item_show',
            ],
            [
                'id'    => 280,
                'title' => 'purchase_order_item_delete',
            ],
            [
                'id'    => 281,
                'title' => 'purchase_order_item_access',
            ],
            [
                'id'    => 282,
                'title' => 'purchase_receife_create',
            ],
            [
                'id'    => 283,
                'title' => 'purchase_receife_edit',
            ],
            [
                'id'    => 284,
                'title' => 'purchase_receife_show',
            ],
            [
                'id'    => 285,
                'title' => 'purchase_receife_delete',
            ],
            [
                'id'    => 286,
                'title' => 'purchase_receife_access',
            ],
            [
                'id'    => 287,
                'title' => 'purchase_receive_item_create',
            ],
            [
                'id'    => 288,
                'title' => 'purchase_receive_item_edit',
            ],
            [
                'id'    => 289,
                'title' => 'purchase_receive_item_show',
            ],
            [
                'id'    => 290,
                'title' => 'purchase_receive_item_delete',
            ],
            [
                'id'    => 291,
                'title' => 'purchase_receive_item_access',
            ],
            [
                'id'    => 292,
                'title' => 'stock_ledger_create',
            ],
            [
                'id'    => 293,
                'title' => 'stock_ledger_edit',
            ],
            [
                'id'    => 294,
                'title' => 'stock_ledger_show',
            ],
            [
                'id'    => 295,
                'title' => 'stock_ledger_delete',
            ],
            [
                'id'    => 296,
                'title' => 'stock_ledger_access',
            ],
            [
                'id'    => 297,
                'title' => 'inventory_stock_adjustment_create',
            ],
            [
                'id'    => 298,
                'title' => 'inventory_stock_adjustment_edit',
            ],
            [
                'id'    => 299,
                'title' => 'inventory_stock_adjustment_show',
            ],
            [
                'id'    => 300,
                'title' => 'inventory_stock_adjustment_delete',
            ],
            [
                'id'    => 301,
                'title' => 'inventory_stock_adjustment_access',
            ],
            [
                'id'    => 302,
                'title' => 'inventory_item_issue_create',
            ],
            [
                'id'    => 303,
                'title' => 'inventory_item_issue_edit',
            ],
            [
                'id'    => 304,
                'title' => 'inventory_item_issue_show',
            ],
            [
                'id'    => 305,
                'title' => 'inventory_item_issue_delete',
            ],
            [
                'id'    => 306,
                'title' => 'inventory_item_issue_access',
            ],
            [
                'id'    => 307,
                'title' => 'inventory_item_issue_detail_create',
            ],
            [
                'id'    => 308,
                'title' => 'inventory_item_issue_detail_edit',
            ],
            [
                'id'    => 309,
                'title' => 'inventory_item_issue_detail_show',
            ],
            [
                'id'    => 310,
                'title' => 'inventory_item_issue_detail_delete',
            ],
            [
                'id'    => 311,
                'title' => 'inventory_item_issue_detail_access',
            ],
            [
                'id'    => 312,
                'title' => 'inventory_item_return_create',
            ],
            [
                'id'    => 313,
                'title' => 'inventory_item_return_edit',
            ],
            [
                'id'    => 314,
                'title' => 'inventory_item_return_show',
            ],
            [
                'id'    => 315,
                'title' => 'inventory_item_return_delete',
            ],
            [
                'id'    => 316,
                'title' => 'inventory_item_return_access',
            ],
            [
                'id'    => 317,
                'title' => 'profile_password_edit',
            ],
        ];

        Permission::insert($permissions);
    }
}
