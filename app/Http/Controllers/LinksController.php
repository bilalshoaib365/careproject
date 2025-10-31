<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\authmodel;
use App\Models\specialities;
use App\Models\websiteSettings;
use App\Models\adminProfileData;
use App\Models\DoctorsTimeSlots;
use App\Models\doctor_profile_data;
use App\Models\doctor_education_data;
use App\Models\doctor_experience_data;
use App\Models\doctor_award_data;
use App\Models\patient_reviews;
use App\Models\patient_favourites;
use App\Models\appointments;
use App\Models\patient_profile_data;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class LinksController extends Controller
{

//these functions contains the views links and also compact web, doctor and patient data with them

    function index(){
        

        $allDoctors=doctor_Profile_Data::all();
$doctorAvailability=DoctorsTimeSlots::all();
        $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();
$patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

        $specialities=specialities::all();
            $websiteSettings=websiteSettings::find(1); 
            return view('index',compact('specialities','websiteSettings','doctorData','allDoctors','doctorAvailability','patientData'));
}
function login(){
                          $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

        $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('login',compact('websiteSettings','doctorData','patientData'));
}
function register(){
                              $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

            $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('register',compact('websiteSettings','doctorData','patientData'));
}
function forgotpassword(){
                              $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

            $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('forgotpassword',compact('websiteSettings','doctorData','patientData'));

}

function entercode(){
$patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

$doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('entercode',compact('websiteSettings','doctorData','patientData'));
}
function resetpasswordpage(){
$patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

$doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('resetpasswordpage',compact('websiteSettings','doctorData','patientData'));
}

function emailverificationpage(){
    $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

$doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); 
            return view('emailverificationpage',compact('websiteSettings','doctorData','patientData'));

}
function doctorregister(){
            $websiteSettings=websiteSettings::find(1); return view('doctorregister',compact('websiteSettings'));

}

function doctorlogin(){
            $websiteSettings=websiteSettings::find(1); return view('doctorlogin',compact('websiteSettings'));

}
function booking($id){
     $weekDates = [];

    $startDate = Carbon::tomorrow(); 

    for ($i = 0; $i < 7; $i++) {
        $date = $startDate->copy()->addDays($i);
        $weekDates[] = [
          'day' => strtolower($date->format('D')),        
          'dayHalf' => strtolower($date->format('l')),        
            'date' => $date->format('d M'),     
        
            'year' => $date->format('Y'),     
            
        ];
    }
$doctorTiming=DoctorsTimeSlots::where('doctor_id', $id)->first();
$timeSlotsByDay = [];

foreach ($weekDates as $day) {
    $dayKey = $day['dayHalf']; 

    if (!empty($doctorTiming->$dayKey)) {
       
        [$start, $end] = explode(' - ', $doctorTiming->$dayKey);

     
        $startTime = Carbon::parse($start);
         $endTime = Carbon::parse($end)->subMinutes(30);

        $period = CarbonPeriod::create($startTime, '30 minutes', $endTime);
        $slots = [];

        foreach ($period as $time) {
            $slots[] = $time->format('g:i A'); 
        }

        $timeSlotsByDay[$dayKey] = $slots;
    } else {
        $timeSlotsByDay[$dayKey] = []; 
    }
}
                          $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

    $doctorData=doctor_profile_data::where('doctor_id', $id)->first();
            $websiteSettings=websiteSettings::find(1); return view('booking',compact('websiteSettings','doctorData','weekDates','doctorTiming','timeSlotsByDay','patientData'));

}
function checkout(){
                              $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();
$doctorData=doctor_profile_data::where('doctor_id',session()->get('doctor_id_appointment'))->first();
            $websiteSettings=websiteSettings::find(1); return view('checkout',compact('websiteSettings','patientData','doctorData'));

}
function bookingsuccess(){
                              $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('bookingsuccess',compact('websiteSettings','patientData'));

}
function doctorprofile($id){
                          $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

$rating=patient_reviews::where('doctor_id',$id)->avg('rating');
$avergeRating=round($rating);
$reviewCount=patient_reviews::where('doctor_id',$id)->count();
    $doctorEducation=doctor_education_data::where('doctor_id', $id)->get();
    $doctorExperience=doctor_experience_data::where('doctor_id', $id)->get();
    $doctorAward=doctor_award_data::where('doctor_id', $id)->get();
         $doctorData=doctor_Profile_Data::where('doctor_id', $id)->first();
$doctorTiming=DoctorsTimeSlots::where('doctor_id', $id)->first();
            $websiteSettings=websiteSettings::find(1);
            $reviews=patient_reviews::where('doctor_id',$id)->get();
             return view('doctorprofile',compact('websiteSettings','doctorData','doctorEducation','doctorExperience','doctorAward','doctorTiming','patientData','reviews','avergeRating','reviewCount'));

}
function patientdashboard(){
                $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

$appointments=appointments::where('patient_id',session()->get('userid'))->get();

            $websiteSettings=websiteSettings::find(1); return view('patient.patientdashboard',compact('websiteSettings','appointments','patientData'));

}
function favorities(){

   $favourites=patient_favourites::where('patient_id',session()->get('userid'))->get();
  

                    $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('patient.favorities',compact('websiteSettings','patientData','favourites'));

}
function profilesettings(){
  $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();
            $websiteSettings=websiteSettings::find(1); return view('patient.profilesettings',compact('websiteSettings','patientData'));

}
function changepassword(){
                    $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('patient.changepassword',compact('websiteSettings','patientData'));


}
function doctordashboard(){
$today=Carbon::now()->format('d M Y');
$today_appointments=appointments::where('doctor_id',session()->get('doctorid'))->where('date',$today)->get();
 $upcoming_appointments=appointments::where('doctor_id',session()->get('doctorid'))->where('date','>',$today)->get();
    $total_patient=appointments::where('doctor_id',session()->get('doctorid'))->where('status','approved')->count();
 $today_patient=appointments::where('date',$today)->where('status','approved')->count();
        $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('doctor.doctordashboard',compact('websiteSettings','doctorData','total_patient','today','today_patient','today_appointments','upcoming_appointments'));

}

function patientprofile($id){
    $patientData=patient_profile_data::where('patient_id',$id)->first();
    $appointmentData=appointments::where('patient_id',$id)->get();
            $websiteSettings=websiteSettings::find(1); 
            return view('patientprofile',compact('websiteSettings','patientData','appointmentData'));

}
function appointments(){
   
            $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();
$appointments=appointments::where('doctor_id',session()->get('doctorid'))->get();
            $websiteSettings=websiteSettings::find(1); return view('doctor.appointments',compact('websiteSettings','doctorData','appointments'));

}
function mypatients(){
     $patients=appointments::where('doctor_id',session()->get('doctorid'))->where('status','approved')->get();
           $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('doctor.mypatients',compact('websiteSettings','doctorData','patients'));

}
function scheduletimings(){
            $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

    $slot=DoctorsTimeSlots::where('doctor_id',session()->get('doctorid'))->first();
    
 $websiteSettings=websiteSettings::find(1); return view('doctor.scheduletimings',compact('websiteSettings','slot','doctorData'));

}
function reviews(){
    $reviews=patient_reviews::where('doctor_id',session()->get('doctorid'))->get();
            $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('doctor.reviews',compact('websiteSettings','doctorData','reviews'));

}
function doctorprofilesettings($id){

    $doctorAwards=doctor_award_data::where('doctor_id',$id)->get();
  $doctorExperiences=doctor_experience_data::where('doctor_id',$id)->get();
        $doctorData=doctor_profile_data::where('doctor_id',$id)->first();
 $doctorEducations=doctor_education_data::where('doctor_id',$id)->get();
            $websiteSettings=websiteSettings::find(1); return view('doctor.doctorprofilesettings',compact('websiteSettings','doctorData','doctorEducations','doctorExperiences','doctorAwards'));

}
function doctorchangepassword(){
            $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('doctor.doctorchangepassword',compact('websiteSettings','doctorData'));

}
function authlogin(){
            $websiteSettings=websiteSettings::find(1); return view('admin.authlogin',compact('websiteSettings'));

}
function adminforgotpassword(){
            $websiteSettings=websiteSettings::find(1); return view('admin.adminforgotpassword',compact('websiteSettings'));

}
function admindashboard(){
    $today=Carbon::now()->format('d M Y');
 $countOfAppoinments=appointments::where('status','approved')->count();
    $revenue=appointments::where('status','approved')->where('date', '<=',$today)->get();
    $count=0;
    foreach($revenue as $revenue){
 $count += $revenue->total ;

    }
    $appointments=appointments::all();
    $patients=patient_profile_data::all();
$doctors=doctor_profile_data::all();
    $adminData=adminProfileData::where('admin_id',session()->get('adminid'))->first();
 $countOfDoctors=authmodel::where('role','doctor')->where('status','approved')->count();
$countOfPatients=authmodel::where('role','patient')->count();
             $websiteSettings=websiteSettings::find(1); 
 return view('admin.admindashboard',compact('countOfDoctors','countOfPatients','websiteSettings','adminData','countOfAppoinments','count','doctors','patients','appointments'));

}
function appointmentlist(){
        $appointments=appointments::all();
    $adminData=adminProfileData::where('admin_id',session()->get('adminid'))->first();
            $websiteSettings=websiteSettings::find(1); return view('admin.appointmentlist',compact('websiteSettings' ,'adminData','appointments'));

}
function specialities(){
    $adminData=adminProfileData::where('admin_id',session()->get('adminid'))->first();
    $data=specialities::all();
    $i=1;
            $websiteSettings=websiteSettings::find(1); return view('admin.specialities',compact('data','i','websiteSettings','adminData'));

}


function doctorlist(){
 $doctorData=authmodel::where('role', 'doctor')->get();
$doctorSpeciality= doctor_Profile_Data::all();

    $adminData=adminProfileData::where('admin_id',session()->get('adminid'))->first();
            $websiteSettings=websiteSettings::find(1);
             return view('admin.doctorlist',compact('websiteSettings','adminData','doctorData','doctorSpeciality'));

}
function patientlist(){
        $patients=patient_profile_data::all();

    $adminData=adminProfileData::where('admin_id',session()->get('adminid'))->first();
            $websiteSettings=websiteSettings::find(1); return view('admin.patientlist',compact('websiteSettings','adminData','patients'));

}
function reviewslist(){
        $reviews=patient_reviews::all();

    $adminData=adminProfileData::where('admin_id',session()->get('adminid'))->first();
            $websiteSettings=websiteSettings::find(1); return view('admin.reviewslist',compact('websiteSettings','adminData','reviews'));

}
function adminprofilesettings(){
    $adminData=adminProfileData::where('admin_id',session()->get('adminid'))->first();
    $data=websiteSettings::find(session()->get('settingsid'));
            $websiteSettings=websiteSettings::find(1); return view('admin.adminprofilesettings',compact('data','websiteSettings','adminData'));

}
function adminprofile(){
    $adminData=adminProfileData::where('admin_id',session()->get('adminid'))->first();

            $websiteSettings=websiteSettings::find(1); 
            return view('admin.adminprofile',compact('adminData','websiteSettings' ,'adminData'));

}
function termsandconditions(){
                        $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

            $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('termsandconditions',compact('websiteSettings','doctorData','patientData'));

}
function privacypolicy(){
                        $patientData=patient_profile_data::where('patient_id',session()->get('userid'))->first();

            $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

            $websiteSettings=websiteSettings::find(1); return view('privacypolicy',compact('websiteSettings','doctorData','patientData'));

}
// user page search function
function searchDoctor(Request $request){
    

        $doctorData=doctor_profile_data::where('doctor_id',session()->get('doctorid'))->first();

  
            $websiteSettings=websiteSettings::find(1); 
if($request->input('location') == '' && $request->input('doctor_clinic_services')!=''){




$doctor_clinic_services=$request->input('doctor_clinic_services');
 $allDoctors=doctor_profile_data::where('user_name', 'like', '%' .$request->input("doctor_clinic_services").'%')
 ->orwhere('clinic_name', 'like', '%' .$request->input("doctor_clinic_services").'%')
 ->orwhere('services', 'like', '%' .$request->input("doctor_clinic_services").'%')
 ->orwhere('specialization', 'like', '%' .$request->input("doctor_clinic_services").'%')
 ->orwhere('about_doctor', 'like', '%' .$request->input("doctor_clinic_services").'%')
 ->get();
$doctorIds = $allDoctors->pluck('doctor_id')->toArray();
$allTimeSlots = DoctorsTimeSlots::whereIn('doctor_id', $doctorIds)->get()->groupBy('doctor_id');
foreach ($allDoctors as $doctor) {
  
    $doctor->timeSlots = $allTimeSlots->get($doctor->doctor_id, collect());
}
 if(!$allDoctors->isEmpty() ){
    
return view('searchresult', compact('allDoctors', 'websiteSettings', 'doctorData','doctor_clinic_services',))->with('searchPerformed', true); 
 }
 else{
    $warning="We couldn't find any results matching your search.";
    return view('searchresult',compact('warning','doctor_clinic_services'))->with('searchPerformed', true);
 }














    
}



































else if($request->input('location') != '' && $request->input('doctor_clinic_services')==''){
   $location=$request->input('location') ;
 $allDoctors=doctor_profile_data::where('clinic_address', 'like', '%' .$request->input("location").'%')->get();
$doctorIds = $allDoctors->pluck('doctor_id')->toArray();
$allTimeSlots = DoctorsTimeSlots::whereIn('doctor_id', $doctorIds)->get()->groupBy('doctor_id');
foreach ($allDoctors as $doctor) {
  
    $doctor->timeSlots = $allTimeSlots->get($doctor->doctor_id, collect());
}
 if(!$allDoctors->isEmpty() ){
    
return view('searchresult', compact('allDoctors', 'websiteSettings', 'doctorData','location'))->with('searchPerformed', true); 
 }
 else{
    $warning="We couldn't find any results matching your search.";
    return view('searchresult',compact('warning','location'))->with('searchPerformed', true);
 }
}



else if($request->input('location') != '' && $request->input('doctor_clinic_services') != '') {
   $location=$request->input('location') ;
$doctor_clinic_services=$request->input('doctor_clinic_services');

    $doctorLocation = doctor_profile_data::where('clinic_address', 'like', '%' . $request->input("location") . '%')->get();

    $allDoctorsByService = doctor_profile_data::where('user_name', 'like', '%' . $request->input("doctor_clinic_services") . '%')
        ->orWhere('clinic_name', 'like', '%' . $request->input("doctor_clinic_services") . '%')
        ->orWhere('services', 'like', '%' . $request->input("doctor_clinic_services") . '%')
        ->orWhere('specialization', 'like', '%' . $request->input("doctor_clinic_services") . '%')
        ->orWhere('about_doctor', 'like', '%' . $request->input("doctor_clinic_services") . '%')
        ->get();

   
    $locationDoctorIds = $doctorLocation->pluck('doctor_id');
    $serviceDoctorIds = $allDoctorsByService->pluck('doctor_id');

    $matchingDoctorIds = $locationDoctorIds->intersect($serviceDoctorIds);

    $allDoctors = doctor_profile_data::whereIn('doctor_id', $matchingDoctorIds)->get();

    $allTimeSlots = DoctorsTimeSlots::whereIn('doctor_id', $matchingDoctorIds)->get()->groupBy('doctor_id');

    foreach ($allDoctors as $doctor) {
        $doctor->timeSlots = $allTimeSlots->get($doctor->doctor_id, collect());
    }

    if (!$allDoctors->isEmpty()) {
        return view('searchresult', compact('allDoctors', 'websiteSettings', 'doctorData','location','doctor_clinic_services'))->with('searchPerformed', true);
    } else {
        $warning = "We couldn't find any results matching your search.";
        return view('searchresult', compact('warning','location','doctor_clinic_services'))->with('searchPerformed', true);
    }
}

else if($request->input('location') == '' && $request->input('doctor_clinic_services') == '') {

          $warning = "Please enter a keyword or location to begin your search.";
        return view('searchresult', compact('warning'))->with('searchPerformed', true);


}
else{
          $warning = "We couldn't find any results matching your search.";
        return view('searchresult', compact('warning'))->with('searchPerformed', true);

}
   }

}