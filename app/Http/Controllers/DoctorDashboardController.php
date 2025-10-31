<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorsTimeSlots;
use App\Models\doctor_profile_data;
use App\Models\websiteSettings;
use App\Models\authmodel;
use App\Models\doctor_education_data;
use App\Models\doctor_experience_data;
use App\Models\doctor_award_data;
use App\Models\patient_favourites;
use Illuminate\Support\Str;
use Illuminate\Support\facades\Hash;
use DB;
class DoctorDashboardController extends Controller
{
   // for adding new time slot and editing existing time slot 
   function addTimeSlot(Request $request,$id){
     $valid_data=$request->validate([
  'start_time'=>'required',
'end_time'=>'required|different:start_time',
    ]);
   $day= $request->input('day');
   $slot=DoctorsTimeSlots::where('doctor_id',$id)->first();
   if($slot){
      if(empty($slot->$day)){
         $message='Time Slot Added Successfully';
      }
      else{
$message='Time Slot updated Successfully';
      }
$slot->$day=$request->input('start_time') . ' - ' . $request->input('end_time');
   }
   else{
$slot=new DoctorsTimeSlots;
$slot->doctor_name=session()->get('username');
$slot->doctor_email=session()->get('useremail');
$slot->$day=$request->input('start_time') . ' - ' . $request->input('end_time');
$slot->doctor_id=session()->get('doctorid');
        $message = 'Time Slot Added Successfully';
   }


if($slot->save()){
   return back()->with('success',$message);
}
else{
        return back()->with('danger','Failed to add/update Time Slot. Please try again.');
}
   }

//for deleting a time slot
function deleteTimeSlot(Request $request , $id){
 $day = $request->query('day');
$delete_slot= DB::table('doctors_time_slots')
         ->where('doctor_id',$id)
           ->update([$day => null]);
           if($delete_slot){
              return back()->with('success','Time Slot Deleted Successfully');
           }
           else{
        return back()->with('danger','Failed to delete Time Slot. Please try again.');
           }
}

//for updating doctor profile
function updateDoctorProfile(Request $request,$id){
$valid_data=$request->validate([
'user_name'=>'regex:/^[a-zA-Z ]+$/',
'email'=>'email',
'number'=>'max:12|min:11',
'gender'=>'nullable',
'date_of_birth'=>'nullable|date',
'profile_img'=>'nullable|image',
'about_doctor'=>'nullable|max:191',
'clinic_name'=>'nullable|string',
'clinic_address'=>'nullable|string',
'clinic_img'=>'nullable|image',
'address_line1'=>'nullable|string',
'address_line2'=>'nullable|string',
'city'=>'nullable|string',
'state'=>'nullable|string',
'postal_code'=>'nullable|numeric',
'country'=>'nullable|string',
'price'=>'nullable|numeric',
'	services'=>'nullable|string',
'specialization'=>'nullable|string',
'degree' => 'nullable|string',
'college_institute_university' => 'nullable|string',
'year_of_completion' => 'nullable|numeric',
'hospital_name' => 'nullable|string',
'designation' => 'nullable|string',
'from' => 'nullable|numeric',
'to' => 'nullable|numeric',
'awards' => 'nullable|string',
'year' => 'nullable|numeric',
    ]);

    if($valid_data){
    $favourite_update=patient_favourites::where('doctor_id',$id)->first();
    if($favourite_update){
$favourite_update->user_name=$request->input('user_name');
$favourite_update->specialization=$request->input('specialization');
$favourite_update->city=$request->input('city');
$favourite_update->country=$request->input('country');
$favourite_update->price=$request->input('rating_option');
    }




    $doctorData=doctor_profile_data::where('doctor_id',$id)->first();
    $doctorData->user_name=$request->input('user_name');

    $doctorData->number=$request->input('number');
    $doctorData->gender=$request->input('gender');

    $doctorData->date_of_birth=$request->input('date_of_birth');
    if($request->hasfile('profile_img')){
$img_name =$request->file('profile_img')->getClientOriginalName();
$code_img=Str::random(5);
$doctorData->profile_img= $code_img . $img_name;
 if($favourite_update){
$favourite_update->profile_img=$code_img . $img_name;
}
$request->file('profile_img')->move('assets/doctor_profile_images', $doctorData->profile_img);
    }
    $doctorData->about_doctor=$request->input('about_doctor');

    $doctorData->clinic_name=$request->input('clinic_name');
    $doctorData->clinic_address=$request->input('clinic_address');
        if($request->hasfile('clinic_img')){
$img_name =$request->file('clinic_img')->getClientOriginalName();
$doctorData->clinic_img=Str::random(5) . $img_name;
$request->file('clinic_img')->move('assets/doctor_clinic_images', $doctorData->clinic_img);
    }

    $doctorData->address_line1=$request->input('address_line1');
    $doctorData->address_line2=$request->input('address_line2');


  
    $doctorData->city=$request->input('city');
    $doctorData->state=$request->input('state');
    $doctorData->postal_code=$request->input('postal_code');
    $doctorData->country=$request->input('country');

    $doctorData->price= $request->input('rating_option');
    $doctorData->services=$request->input('services');
    $doctorData->specialization=$request->input('specialization');



if ($request->filled(['degree', 'college_institute_university', 'year_of_completion'])) {
    $doctorId = session()->get('doctorid');

   
    $existingEdu = doctor_education_data::where('doctor_id', $doctorId)
        ->where(function ($query) use ($request) {
            $query->where('degree', $request->input('degree'))
                  ->orWhere('college_institute_university', $request->input('college_institute_university'));
        })
        ->first();

    if ($existingEdu) {
       
        $existingEdu->degree = $request->input('degree');
        $existingEdu->college_institute_university = $request->input('college_institute_university');
        $existingEdu->year_of_completion = $request->input('year_of_completion');

        if (!$existingEdu->save()) {
            return back()->with('danger', 'Failed to update education. Please try again.');
        }
    } else {
      
        $doctorEducation = new doctor_education_data;
        $doctorEducation->doctor_id = $doctorId;
        $doctorEducation->degree = $request->input('degree');
        $doctorEducation->college_institute_university = $request->input('college_institute_university');
        $doctorEducation->year_of_completion = $request->input('year_of_completion');

        if (!$doctorEducation->save()) {
            return back()->with('danger', 'Failed to add education. Please try again.');
        }
    }
} elseif (
    $request->filled(['degree', 'college_institute_university']) || 
    $request->filled('year_of_completion')
) {
    return back()->with('danger', 'Degree, institution, and year of completion are all required to add education.');
}


if ($request->filled(['hospital_name', 'from', 'to', 'designation'])) {
    $doctorId = session()->get('doctorid');

    $existingExp = doctor_experience_data::where('doctor_id', $doctorId)
        ->where('hospital_name', $request->input('hospital_name'))
        ->where('designation', $request->input('designation'))
        ->first();

    if ($existingExp) {
        
        if (
            $existingExp->from == $request->input('from') &&
            $existingExp->to == $request->input('to')
        ) {
            
        } else {
          
            $existingExp->from = $request->input('from');
            $existingExp->to = $request->input('to');

            if (!$existingExp->save()) {
                return back()->with('danger', 'Failed to update experience. Please try again.');
            }
        }
    } else {
        $doctorExp = new doctor_experience_data;
        $doctorExp->doctor_id = $doctorId;
        $doctorExp->hospital_name = $request->input('hospital_name');
        $doctorExp->from = $request->input('from');
        $doctorExp->to = $request->input('to');
        $doctorExp->designation = $request->input('designation');

        if (!$doctorExp->save()) {
            return back()->with('danger', 'Failed to add experience. Please try again.');
        }
    }
} elseif (
    $request->filled(['hospital_name', 'from', 'to']) || 
    $request->filled('designation')
) {
    return back()->with('danger', 'Hospital name, from, to, and designation are all required to add experience.');
}




if ($request->filled(['awards', 'year'])) {
    $doctorId = session()->get('doctorid');

    $existingAward = doctor_award_data::where('doctor_id', $doctorId)
        ->where(function ($query) use ($request) {
            $query->where('awards', $request->input('awards'))
                  ->orWhere('year', $request->input('year'));
        })
        ->first();

    if ($existingAward) {
       
        $existingAward->awards = $request->input('awards');
        $existingAward->year = $request->input('year');

        if (!$existingAward->save()) {
            return back()->with('danger', 'Failed to update award. Please try again.');
        }
    } else {
       
        $doctorAward = new doctor_award_data;
        $doctorAward->doctor_id = $doctorId;
        $doctorAward->awards = $request->input('awards');
        $doctorAward->year = $request->input('year');

        if (!$doctorAward->save()) {
            return back()->with('danger', 'Failed to add award. Please try again.');
        }
    }
} elseif (
    $request->filled('awards') || 
    $request->filled('year')
) {
    return back()->with('danger', 'Award name and year are both required to add an award.');
}

   







   
if( $doctorData->save() ){
    if($favourite_update){
   $favourite_update->save();

    }
    return back()->with('success','Profile Updated Successfully');
}
else{
        return back()->with('danger','Failed to update Profile. Please try again.');

}
    }
}
 // for changing doctor's password
function doctorchangepassword(Request $request,$id){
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




}

