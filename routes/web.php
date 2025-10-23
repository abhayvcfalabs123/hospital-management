<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SpecializationController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\SubspecialistController;
use App\Http\Controllers\Admin\DoctorServiceController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\CustomerDetailController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\ExamTypesController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\MedicalController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\Admin\TsListController;
use App\Http\Controllers\Admin\PaymentbyservController;
use App\Http\Controllers\Admin\VisitController;
use App\Http\Controllers\DoctordataController;
use App\Http\Controllers\reports\ReportController;

Route::get('/testdsdfsdfs', function () {
    echo "Test route is working!";
});
Route::get('/check-report-pdf',[ExamController::class,'checkReportPdf'])->name('check-report-pdf');
Route::get('/', function () {
    // dd(Session::get('email'));
    if (Session::get('email')) {

        return redirect('/admin/dashboard');
    } else {
        // dd('heer');
        return view('Auth.login');
    }
});
Route::post('custom_login', [AuthController::class, 'postLogin'])->name('login.custom');
Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');
Route::get('pdf-footer/{id}', [DocumentController::class, 'pdfFooter'])->name('pdfFooter');

Route::group(["middleware" => ["authCheck"]], function () {
    Route::group(
        ['prefix' => 'admin'],
        function () {
            Route::get('/export-doctors', [DoctordataController::class, 'DoctorListExportCSV'])->name('doctorExport');
            Route::get('/doctor-import', [DoctordataController::class, 'index'])->name('DoctorImportPage');
            Route::post('/doctor-import', [DoctordataController::class, 'ImportCsv'])->name('DoctorImport');

            //custom route

            Route::post('customer_search', [CustomerDetailController::class, 'customerSearch'])->name('customer-search');
            Route::delete('delete-customer/{id}', [CustomerDetailController::class, 'deleteCustomer'])->name('delete-customer');

            Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
            Route::get('lang/change', [LangController::class, 'change'])->name('changeLang');
            Route::get('logout', [AuthController::class, 'logout'])->name('logout');
            Route::resource('visit', VisitController::class);
            Route::put('visit/{visit}/status', [VisitController::class, 'updateAppointmentStatus'])->name('visit.update-status');
            Route::get('/get-types-by-category', [ExamTypesController::class, 'getTypesByCategory'])->name('exams.type-by-category');
            Route::get('download-appointment', [VisitController::class, 'printPDF'])->name('download-appointment');

            Route::get('visit-filter', [VisitController::class, 'filterSearch'])->name('visit-filter');
            Route::resource('exams', ExamController::class);
            Route::get('/get-exam-materials/{id}',[ExamTypesController::class,'getExamTypeMaterials'])->name('get-exam-materials');

            Route::resource('reports', ReportController::class);
            Route::get('exam-filters', [ExamController::class, 'examFilterSearch'])->name('exam.filters');
            Route::get('patient_search', [CustomerDetailController::class, 'customerSearchByTexts'])->name('patient-search');
            Route::get('medical-calendar', [MedicalController::class, 'index'])->name('medical_calendar.index');

            Route::post('doctor-appointments', [MedicalController::class, 'doctorAppointments'])->name('doctor.appointments');
            Route::get('/doctor-by-category', [InvoiceController::class, 'doctorByCategory'])->name('doctor.by.category');
            Route::resource('invoices',InvoiceController::class);
            Route::get('invoice-filters',[InvoiceController::class, 'invoiceFilterSearch'])->name('invoices.filters');
            Route::get('export-invoice', [InvoiceController::class, 'exportInvoicesToXLS'])->name('export-invoice');

            // ..................... Specialization  Module ..........................//
            Route::get('specialist_index', [SpecializationController::class, 'index'])->name('specialist_index');
            Route::get('specialist_Search', [SpecializationController::class, 'specialistSearch'])->name('specialist_Search');
            Route::post('specialist_store', [SpecializationController::class, 'store'])->name('specialist_store');
            Route::post('specialist_edit', [SpecializationController::class, 'edit'])->name('specialist_edit');
            Route::post('specialist_update', [SpecializationController::class, 'update'])->name('specialist_update');
            Route::post('specialist_delete', [SpecializationController::class, 'delete'])->name('specialist_delete');
            Route::get('patient-index',[CustomerDetailController::class,'customerList'])->name('patient.index');
            Route::get('patient-filters',[CustomerDetailController::class,'filterCustomers'])->name('patient.filters');

            //........................... Doctor Module ...........................//
            Route::get('doctor', [DoctorController::class, 'index'])->name('doctor');
            Route::get('doctor_search', [DoctorController::class, 'doctorSearch'])->name('doctor-search');
            Route::post('doctor_store', [DoctorController::class, 'store'])->name('add-doctor');
            Route::post('doctor_edit', [DoctorController::class, 'edit'])->name('edit-doctor');
            Route::post('doctors_delete', [DoctorController::class, 'delete_new'])->name('delete_doctors');
            Route::get('specialization_doctors', [DoctorController::class, 'getSpecializationDoctors'])->name('specialization-doctors');
            Route::get('medical_calendar', [MedicalController::class, 'index'])->name('medical_calendar.index');


            // ................. Patient information  module ..........................//
            Route::get('patient_index', [PatientController::class, 'index'])->name('patient');
            Route::get('patient_Search', [PatientController::class, 'patientSearch'])->name('patient_Search');
            Route::post('patient_store', [PatientController::class, 'store'])->name('patient_store');
            Route::post('patient_edit', [PatientController::class, 'edit'])->name('patient_edit');
            Route::post('patient_update', [PatientController::class, 'update'])->name('patient_update');
            Route::post('patient_delete', [PatientController::class, 'delete'])->name('patient_delete');

            Route::get('download-report/{id}', [ReportController::class, 'printPDF']);

            // patient payment module
            // Route::get('patient_payment', [PatientController::class, 'patientPayment'])->name('patient-payment');
            Route::get('patient_payment/{docId}/{patient_id}/{month}/{year}', [PatientController::class, 'patientPayment'])->name('patient_payment');
            Route::post('patient_payment_doctor_search', [PatientController::class, 'patientPaymentDoctorSearch'])->name('patient-payment-doctor-search');

            // ................. Sub Specialization module ..........................//
            Route::get('sub_specialist_index', [SubspecialistController::class, 'index'])->name('sub-specialist');
            Route::get('sub_specialist_Search', [SubspecialistController::class, 'subspecialistSearch'])->name('subspecialist_Search');
            Route::post('sub_specialist_store', [SubspecialistController::class, 'store'])->name('subspecialist_store');
            Route::post('sub_specialist_edit', [SubspecialistController::class, 'edit'])->name('subspecialist_edit');
            Route::post('sub_specialist_update', [SubspecialistController::class, 'update'])->name('subspecialist_update');
            Route::post('sub_specialist_delete', [SubspecialistController::class, 'delete'])->name('subspecialist_delete');

            // ..................... Doctor Service ..........................//
            Route::get('doctor_service', [DoctorServiceController::class, 'index'])->name('doctor-service');

            Route::post('select-doctor_service', [DoctorServiceController::class, 'selectDoctorService'])->name('select-doctor-services');
            Route::post('add-doctor-service', [DoctorServiceController::class, 'addDoctorService'])->name('add-doctor-service');
            Route::post('doctor_delete', [DoctorServiceController::class, 'delete'])->name('doctor_delete');
            Route::post('doctor_service_edit', [DoctorServiceController::class, 'edit'])->name('doctor_service_edit');

            // ................. Sub Specialization module ..........................//
            Route::get('locales/{lang}', 'Locale@index');
            // Route::get('document', [DocumentController::class, 'index'])->name('document');
            Route::get('document/{docId}/{month}/{year}/{page}', [DocumentController::class, 'index'])->name('document');
            Route::get('change-document', [DocumentController::class, 'changeDocument'])->name('change-document');
            Route::get('document-create/{docId}', [DocumentController::class, 'documentCreate'])->name('document-create');
            Route::post('document-save/', [DocumentController::class, 'documentSave'])->name('document-save');

            Route::post('document-update-save/', [DocumentController::class, 'documentUpdate'])->name('document-update-save');


            Route::get('document_detail/{id}', [DocumentController::class, 'getDocumentDetail'])->name('document_detail');
            Route::post('document_delete', [DocumentController::class, 'Documentdelete'])->name('document_delete');

            Route::post('document_doctor_service', [DocumentController::class, 'getDocumentDoctorService'])->name('document_doctor_service');

            Route::get('document_edit/{id}', [DocumentController::class, 'document_edit'])->name('document_edit');

            Route::get('generate/{docId}/{documentType}', [DocumentController::class, 'document_generate'])->name('document_generate');

            Route::get('document_invoice/{id}', [DocumentController::class, 'document_invoice'])->name('document_invoice');

            Route::get('/Document/pdf/{id}', [DocumentController::class, 'createPDF'])->name('pdf');
            Route::get('/document/print/{id}', [InvoiceController::class, 'printPDF'])->name('print');

            Route::get('/document/dec-print', [DocumentController::class, 'printDecPDF'])->name('dec-print');

            Route::get('/document/privacy-print', [DocumentController::class, 'printPrivacyPDF'])->name('privacy-print');

            Route::get('/document/print-download', [DocumentController::class, 'downloadPrivacyPDF'])->name('print-download');

            Route::post('document_add_customer', [DocumentController::class, 'documentAddCustomer'])->name('document_add_customer');
            Route::get('payment/{docId}/{month}/{year}/{date}', [PaymentController::class, 'index'])->name('payment');
            Route::post('document_search', [PaymentController::class, 'documentsearch'])->name('document-search');


            // ADD BY FREDDONE
            Route::get('paymentbyserv/{docId}/{month}/{year}/{date}', [PaymentbyservController::class, 'index'])->name('paymentbyserv');



            // ................. Customer by Details  module ..........................//

            Route::get('customer_detail/{docId}', [CustomerDetailController::class, 'index'])->name('customer_detail');
            Route::post('document_search', [CustomerDetailController::class, 'documentsearch'])->name('document-search');
           Route::post('customer_store', [CustomerDetailController::class, 'store'])->name('customer_store');
           Route::put('customer_update/{customer}', [CustomerDetailController::class, 'update'])->name('customer_update');

           Route::get('customer_show/{customer}', [CustomerDetailController::class, 'show'])->name('customer_show');
            Route::get('patient_export', [PatientController::class, 'exportPaitent'])->name('patient_export');

            Route::get('payment-export/{docId}/{month}/{year}/{date}', [PaymentController::class, 'exportXLSData'])->name('exportXLSData');

            Route::get('exportXLSDataService/{docId}/{month}/{year}/{date}', [PaymentbyservController::class, 'exportXLSDataService'])->name('exportXLSDataService');


            // TS list management:::::
            Route::get('ts-list/{month}/{year}/{date}', [TsListController::class, 'index'])->name('ts-list');

            Route::get('ts-send', [TsListController::class, 'sendToTs'])->name('ts-send');

            Route::get('/download-xml/{document_id}/{xml_file}/{document_date}', [TsListController::class, 'downloadXml'])->name('download-xml');

            Route::get('/download-outcome/{document_id}/{xml_file}/{document_date}', [TsListController::class, 'downloadNotification'])->name('download-xml');
            Route::get('/download-csv/{document_id}/{xml_file}/{document_date}', [TsListController::class, 'downloadCSVNotification'])->name('download-xml');

            Route::get('/manage-files-temp', [TsListController::class, 'manageFileTemp']);
        }


    );
});
