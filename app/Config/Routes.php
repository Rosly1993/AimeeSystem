<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

   $routes->group('document-requests', ['filter' => 'role:admin,registrar,accounting,teacher'], static function ($routes) {
     $routes->get('/', 'DocumentRequestController::clearanceIndex');
     $routes->post('teacher/(:num)', 'DocumentRequestController::approveTeacher/$1', ['filter' => 'role:admin,teacher']);
     $routes->post('accounting/(:num)', 'DocumentRequestController::approveAccounting/$1', ['filter' => 'role:admin,accounting']);
     $routes->post('status/(:num)', 'DocumentRequestController::updateStatus/$1', ['filter' => 'role:admin,registrar']);
 });
    $routes->group('students', ['filter' => 'role:admin,registrar'], static function ($routes) {
        $routes->get('/', 'StudentController::index');
        $routes->get('create', 'StudentController::create');
        $routes->post('store', 'StudentController::store');
        $routes->get('edit/(:num)', 'StudentController::edit/$1');
        $routes->post('update/(:num)', 'StudentController::update/$1');
    });

    $routes->group('enrollments', ['filter' => 'role:admin,registrar'], static function ($routes) {
        $routes->get('/', 'EnrollmentController::index');
        $routes->get('create', 'EnrollmentController::create');
        $routes->post('store', 'EnrollmentController::store');
        $routes->post('status/(:num)', 'EnrollmentController::updateStatus/$1');
    });

    $routes->group('teacher-loads', ['filter' => 'role:admin,registrar,teacher'], static function ($routes) {
        $routes->get('/', 'TeacherLoadController::index');
        $routes->post('store', 'TeacherLoadController::store');
        $routes->post('subject/store', 'TeacherLoadController::storeSubject');
        $routes->post('delete/(:num)', 'TeacherLoadController::delete/$1');
    });

    $routes->group('subject-tagging', ['filter' => 'role:admin,registrar'], static function ($routes) {
        $routes->get('/', 'SubjectTaggingController::index');
        $routes->post('tag', 'SubjectTaggingController::tag');
        $routes->post('auto-block', 'SubjectTaggingController::autoTagBlock');
        $routes->post('untag/(:num)', 'SubjectTaggingController::untag/$1');
    });

    $routes->group('accounting', ['filter' => 'role:admin,accounting'], static function ($routes) {
        $routes->get('/', 'AccountingController::index');
        $routes->get('ledger/(:num)', 'AccountingController::show/$1');
        $routes->post('assess/(:num)', 'AccountingController::saveAssessment/$1');
        $routes->post('pay/(:num)', 'AccountingController::recordPayment/$1');
        $routes->get('fees', 'AccountingController::feeSchedules');
        $routes->post('fees/store', 'AccountingController::storeFeeSchedule');
    });

  $routes->group('academic-setup', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('/', 'AcademicSetupController::index');
        $routes->post('term', 'AcademicSetupController::storeTerm');
        $routes->post('term/activate/(:num)', 'AcademicSetupController::activateTerm/$1');
        $routes->post('program', 'AcademicSetupController::storeProgram');
        $routes->post('program/toggle/(:num)', 'AcademicSetupController::toggleProgram/$1');
        $routes->post('section', 'AcademicSetupController::storeSection');
        $routes->post('room', 'AcademicSetupController::storeRoom');
        $routes->post('room/toggle/(:num)', 'AcademicSetupController::toggleRoom/$1');
    });

    $routes->group('users', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('/', 'UserController::index');
        $routes->post('store', 'UserController::store');
        $routes->post('toggle/(:num)', 'UserController::toggleStatus/$1');
        $routes->post('reset-password/(:num)', 'UserController::resetPassword/$1');
    });

    $routes->group('', ['filter' => 'role:student'], static function ($routes) {
        $routes->get('my-enrollment', 'StudentPortalController::myEnrollment');
        $routes->get('my-balance', 'StudentPortalController::myBalance');
        $routes->get('my-documents', 'DocumentRequestController::studentIndex');
        $routes->post('my-documents/store', 'DocumentRequestController::storeRequest');
    });

    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/photo', 'ProfileController::updatePhoto');
    $routes->post('profile/info', 'ProfileController::updateInfo');
    $routes->post('profile/password', 'ProfileController::changePassword');

    $routes->group('export', ['filter' => 'role:admin,registrar,accounting'], static function ($routes) {
        $routes->get('students', 'ExportController::students');
        $routes->get('enrollments', 'ExportController::enrollments');
        $routes->get('balances', 'ExportController::balances');
    });

    $routes->group('grades', ['filter' => 'role:admin,registrar,teacher'], static function ($routes) {
     $routes->get('/', 'GradeController::index');
     $routes->get('class/(:num)', 'GradeController::show/$1');
     $routes->post('save/(:num)', 'GradeController::save/$1');
 });
 $routes->group('print', static function ($routes) {
     $routes->get('cor/(:num)', 'PrintController::cor/$1');
     $routes->get('receipt/(:num)', 'PrintController::receipt/$1');
     $routes->get('clearance/(:num)', 'PrintController::clearance/$1');
 });
});