<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinksController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DoctorDashboardController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientDashboardController;

Route::get('/',[LinksController::class,'index']);

//patient dashboard links
Route::middleware(['onlyRegisteredPerson'])->group(function(){
Route::get('booking/{id}',[LinksController::class,'booking']);
Route::get('checkout',[LinksController::class,'checkout']);
Route::get('bookingsuccess',[LinksController::class,'bookingsuccess']);

Route::get('patientdashboard',[LinksController::class,'patientdashboard']);
Route::get('favorities',[LinksController::class,'favorities']);
Route::get('profilesettings',[LinksController::class,'profilesettings']);
Route::get('changepassword',[LinksController::class,'changepassword']);
//patient appointment booking dynamic links
Route::post('checkoutProceed/{id}',[AppointmentController::class,'checkoutProceed']);
Route::post('appointmentProceed',[AppointmentController::class,'appointmentProceed']);
//patient dashboard dynamic data links 
Route::post('updatePatientProfile/{id}',[PatientDashboardController::class,'updatePatientProfile']);
Route::post('patientchangepassword/{id}',[PatientDashboardController::class,'patientchangepassword']);
//patient's reviews dynamic links
Route::post('addReview/{id}',[PatientDashboardController::class,'addReview']);
//patient's favorities dynamic links
Route::get('addfavorite/{id}',[PatientDashboardController::class,'addfavorite']);
Route::get('deletefavorite/{id}',[PatientDashboardController::class,'deletefavorite']);


});

//user page links
Route::get('login',[LinksController::class,'login']);

Route::get('register',[LinksController::class,'register']);
Route::get('doctorregister',[LinksController::class,'doctorregister']);
Route::get('doctorlogin',[LinksController::class,'doctorlogin']);
Route::get('authlogin',[LinksController::class,'authlogin']);
Route::get('adminforgotpassword',[LinksController::class,'adminforgotpassword']);
Route::get('termsandconditions',[LinksController::class,'termsandconditions']);
Route::get('privacypolicy',[LinksController::class,'privacypolicy']);
Route::get('doctorprofile/{id}',[LinksController::class,'doctorprofile']);
Route::get('patientprofile/{id}',[LinksController::class,'patientprofile']);
Route::get('emailverificationpage',[LinksController::class,'emailverificationpage']);


//continue with google
Route::get('continueWithGoogle',[AuthController::class,'continueWithGoogle']);
Route::get('continueWithGoogle/callback', [AuthController::class, 'handleGoogleCallback']);



//searching dynamic links
Route::post('searchDoctor',[LinksController::class,'searchDoctor']);
Route::get('searchresult',[LinksController::class,'searchDoctor']);

//forgot password links
Route::get('forgotpassword',[LinksController::class,'forgotpassword']);
Route::post('sendcode',[AuthController::class,'sendcode']);
Route::get('entercode',[LinksController::class,'entercode']);
Route::get('resetpasswordpage',[LinksController::class,'resetpasswordpage']);
Route::post('verifycode',[AuthController::class,'verifycode']);
Route::post('resetPassword',[AuthController::class,'resetPassword']);


//doctor dashboard links
Route::middleware(['onlyDoctors'])->group(function(){
Route::get('doctordashboard',[LinksController::class,'doctordashboard']);
Route::get('appointments',[LinksController::class,'appointments']);
Route::get('mypatients',[LinksController::class,'mypatients']);
Route::get('scheduletimings',[LinksController::class,'scheduletimings']);
Route::get('reviews',[LinksController::class,'reviews']);
Route::get('doctorprofilesettings/{id}',[LinksController::class,'doctorprofilesettings']);
Route::get('doctorchangepassword',[LinksController::class,'doctorchangepassword']);
//doctor dashboard dynamic data links
Route::post('addTimeSlot/{id}',[DoctorDashboardController::class,'addTimeSlot']);
Route::get('deleteTimeSlot/{id}',[DoctorDashboardController::class,'deleteTimeSlot']);
Route::post('updateDoctorProfile/{id}',[DoctorDashboardController::class,'updateDoctorProfile']);
Route::post('doctorchangepassword/{id}',[DoctorDashboardController::class,'doctorchangepassword']);
//doctor appointment preview dynamic links
Route::get('acceptAppointment/{id}',[AppointmentController::class,'acceptAppointment']);
Route::get('rejectAppointment/{id}',[AppointmentController::class,'rejectAppointment']);
//sending appointment request mail to doctor
Route::get('appointmentrequest',[AppointmentController::class,'appointmentrequest']);


});



Route::middleware(['onlyAdmin'])->group(function(){
    //admin dashboard links
Route::get('admindashboard',[LinksController::class,'admindashboard']);
Route::get('appointmentlist',[LinksController::class,'appointmentlist']);
Route::get('specialities',[LinksController::class,'specialities']);
Route::get('doctorlist',[LinksController::class,'doctorlist']);
Route::get('patientlist',[LinksController::class,'patientlist']);
Route::get('reviewslist',[LinksController::class,'reviewslist']);
Route::get('adminprofilesettings',[LinksController::class,'adminprofilesettings']);
Route::get('adminprofile',[LinksController::class,'adminprofile']);
//admin dashboard dynamic data links
Route::post('addSpeciality',[AdminDashboardController::class,'addSpeciality']);
Route::get('deleteSpeciality/{id}',[AdminDashboardController::class,'deleteSpeciality']);
Route::post('editspeciality/{id}',[AdminDashboardController::class,'editspeciality']);
Route::post('editwebsettings/{id}',[AdminDashboardController::class,'editwebsettings']);
Route::post('adminchangepassword/{id}',[AdminDashboardController::class,'adminchangepassword']);
Route::post('updateAdminProfile/{id}',[AdminDashboardController::class,'updateAdminProfile']);
Route::post('updateDoctorStatus/{id}',[AdminDashboardController::class,'updateDoctorStatus']);
//delete review dynamic links
Route::get('deleteReview/{id}',[PatientDashboardController::class,'deleteReview']);
});

//registration routes
Route::post('patientregister',[AuthController::class,'patientregister']);
Route::post('emailverify',[AuthController::class,'emailverify']);
Route::post('patientlogin',[AuthController::class,'patientlogin']);
Route::get('logout',[AuthController::class,'logout']);

Route::post('doctorregister',[AuthController::class,'doctorregister']);
Route::POST('doctorauthlogin',[AuthController::class,'doctorauthlogin']);

Route::post('adminlogin',[AuthController::class,'adminlogin']);



