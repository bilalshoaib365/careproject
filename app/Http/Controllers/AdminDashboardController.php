<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\authmodel;
use App\Models\specialities;
use App\Models\websiteSettings;
use App\Models\adminProfileData;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentMail;
use DB;
class AdminDashboardController extends Controller

//this function allows the admin to add specialities which will also showcase on the website

{
 function addSpeciality(Request $request){
$valid_data=$request->validate([
'speciality_name'=>'required',
'speciality_img'=>'required|image'

    ]);
    if($valid_data){
        $speciality= new specialities;
        $speciality->speciality_name=$request->input('speciality_name');
  
       $image_name=$request->file('speciality_img')->getClientOriginalName();

   $speciality->speciality_img=Str::random(5) . $image_name;
$request->file('speciality_img')->move('assets/speciality_images',$speciality->speciality_img);
   if( $speciality->save()){
    return back()->with('success','Speciality added successfully.');

   }
else{
        return back()->with('danger','Failed to add speciality. Please try again.');

}
    }

 }
//this function allows the admin to delete specialities which will not showcase on the website

function deleteSpeciality($id){
    if($id){
 $data=specialities::destroy($id);
 return back()->with('success','Speciality deleted successfully.');
    }
    else{
        return back()->with('danger','Failed to delete speciality. Please try again.');

}

}
//this function allows the admin to update specialities which will not showcase on the website
function editspeciality($id,Request $request){
  $valid_data=$request->validate([
  'speciality_name'=>'regex:/^[a-zA-Z ]+$/',
'speciality_img'=>'image'

    ]);
    if($valid_data){
        $speciality= specialities::find($id);
  
     $speciality->speciality_name=$request->input('speciality_name');
  
if($request->file('speciality_img')){
       $image_name=$request->file('speciality_img')->getClientOriginalName();
   $speciality->speciality_img=Str::random(5) . $image_name;
$request->file('speciality_img')->move('assets/speciality_images',$speciality->speciality_img);
  
}

 if( $speciality->save()){
    return back()->with('success','Speciality updated successfully.');

   }
else{
        return back()->with('danger','Failed to update speciality. Please try again.');

}
    }
}
//this function allows the admin to update web settings ( name, contact number etc) which will not showcase on the website
function editwebsettings(Request $request,$id){
  $valid_data=$request->validate([
  'website_name'=>'required|regex:/^[a-zA-Z ]+$/',
'website_link'=>'required|url',
'Hospital_contact_number'=>'required|numeric'

    ]);
    if($valid_data){
     $data = websiteSettings::find($id);
     if(!$data){
        $data = new websiteSettings;
        $data->id=$id;
     }
$data->website_name = $request->website_name;
$data->website_link = $request->website_link;
$data->Hospital_contact_number = $request->Hospital_contact_number;



        
    if(  $data->save()){
        session()->put('settingsid',  $data->id);
        return back()->with('success','Settings updated successfully.');
        
    }
    else{
            return back()->with('danger','Failed to update Settings. Please try again.');
    }

    }
}
//this function allows the admin to change his/her password
function adminchangepassword(Request $request,$id){
     $valid_data=$request->validate([
  'old_password'=>'required',
'new_password'=>'required|max:15|min:6',
    'confirm_password' => 'required|same:new_password',

    ]);
    $oldPasswordDb=authmodel::find($id);
$check=Hash::Check($request->input('old_password'),$oldPasswordDb->user_password);

if($check){
$oldPasswordDb->user_password=Hash::make($request->input('new_password'));
if($oldPasswordDb->save()){
    return back()->with('success','Password Updated Successfully');
}
else{
                return back()->with('danger','Failed to update Password. Please try again.');

}
 
}
else if(!$check){
return back()->with('danger','The provided current password does not match our records.');


}
}
//this function allows the admin to update his/her profile
function updateAdminProfile(Request $request,$id){
    $valid_data=$request->validate([
'full_name'=>'regex:/^[a-zA-Z ]+$/',
'email'=>'email',
'number'=>'max:12|min:11',
'date_of_birth'=>'nullable|date',
'profile_img'=>'nullable|image',
'about_admin'=>'nullable|max:191',
'address'=>'nullable|string',
'city'=>'nullable|string',
'state'=>'nullable|string',
'zip_code'=>'nullable|numeric',
'country'=>'nullable|string'

    ]);
    if($valid_data){
    $adminData=adminProfileData::find($id);
    $adminData->full_name=$request->input('full_name');
    $adminData->email=$request->input('email');
    $adminData->number=$request->input('number');
    $adminData->date_of_birth=$request->input('date_of_birth');
    if($request->hasfile('profile_img')){
$img_name =$request->file('profile_img')->getClientOriginalName();
$adminData->profile_img=Str::random(5) . $img_name;
$request->file('profile_img')->move('adminassets/assets/admin_profile_images', $adminData->profile_img);
    }
    $adminData->about_admin=$request->input('about_admin');
    $adminData->address=$request->input('address');
    $adminData->city=$request->input('city');
    $adminData->state=$request->input('state');
    $adminData->zip_code=$request->input('zip_code');
    $adminData->country=$request->input('country');
if( $adminData->save()){
    return back()->with('success2','Profile Updated Successfully');
}
else{
        return back()->with('danger2','Failed to update Profile. Please try again.');

}
    }
}
//this function allows the admin to update doctor's registration(e.g, approved or cancelled) and and will also send email to that doctor
function updateDoctorStatus(Request $request,$id){
 $status=authmodel::find($id);
$status->status= $request->input('status');


if($status->save()){
  //approves the doctor registration and send email    
if($status->status=='approved'){
   $details=[
        'title'=>'Your Registration Has Been Approved – Welcome to CARE',
        'message'=>"We are pleased to inform you that your registration with CARE has been approved.

You can now log in to your account, manage your profile, schedule appointments, and connect with patients on our platform.

If you have any questions or need assistance getting started, feel free to contact our support team.

Welcome aboard, and thank you for joining us!

Best regards,  
CARE Team"
,

];}
  //rejects the doctor registration and send email    

else if($status->status=='cancelled'){
   $details=[
        'title'=>'Your Registration with CARE Was Not Approved',
        'message'=>"We regret to inform you that your registration request with CARE has not been approved at this time.

This decision may be due to incomplete information, verification issues, or criteria not being met.

We appreciate your interest and thank you for your understanding.

Best regards,  
CARE Team"
,

];}

Mail::to($status->user_email)->send(new AppointmentMail($details));
    return back()->with('success', 'Your changes have been saved successfully');
}
else{
      return back()->with('danger', 'Unable to save changes, Please try again');
  
}
}









}
