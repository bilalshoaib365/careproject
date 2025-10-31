<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\patient_profile_data;
use App\Models\doctor_profile_data;
use App\Models\patient_reviews;
use App\Models\patient_favourites;
use App\Models\DoctorsTimeSlots;
use App\Models\authmodel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class PatientDashboardController extends Controller
{

    //this function allows the patient to update his/her profile
    function updatePatientProfile($id, Request $request){
        $valid_data=$request->validate([
            'user_name'=>'nullable|string',
'full_name'=>'nullable|regex:/^[a-zA-Z ]+$/',
'last_name'=>'nullable|regex:/^[a-zA-Z ]+$/',
'email'=>'email',
'number'=>'max:12|min:11',
'date_of_birth'=>'nullable|date',
'gender'=>'nullable',
'blood_group'=>'nullable',
'profile_img'=>'nullable|image',
'address'=>'nullable|string',
'city'=>'nullable|string',
'state'=>'nullable|string',
'zip_code'=>'nullable|numeric',
'country'=>'nullable|string'
    ]);
    if($valid_data){
    $patientData=patient_profile_data::where('patient_id', $id)->first();
    $patientData->user_name=$request->input('user_name');
    $patientData->first_name=$request->input('first_name');
    $patientData->last_name=$request->input('last_name');
  
    $patientData->number=$request->input('number');
     $patientData->gender=$request->input('gender');

      $patientData->blood_group=$request->input('blood_group');

    $patientData->date_of_birth=$request->input('date_of_birth');
    if($request->hasfile('profile_img')){
$img_name =$request->file('profile_img')->getClientOriginalName();
$patientData->profile_img=Str::random(5) . $img_name;
$request->file('profile_img')->move('assets/patient_profile_images', $patientData->profile_img);
    }
    $patientData->address=$request->input('address');
    $patientData->city=$request->input('city');
    $patientData->state=$request->input('state');
    $patientData->zip_code=$request->input('zip_code');
    $patientData->country=$request->input('country');
if( $patientData->save()){
    return back()->with('success','Profile Updated Successfully');
}
else{
        return back()->with('danger','Failed to update Profile. Please try again.');

}
    }
    }


  //this function allows the patient to change his/her password
    function patientchangepassword(Request $request,$id){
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
  //this function allows the patient to add reviews about doctors
function addReview($id, Request $request){
   $valid_data=$request->validate([
  'rating'=>'required',
'review_title'=>'required|regex:/^[a-zA-Z ]+$/',
    'review_desc' => 'required|max:100',
    'terms_accept' => 'required',

    ]);


$review=new patient_reviews;
$review->patient_id=session()->get('userid');
$review->doctor_id=$id;
$review->rating=$request->input('rating');
$review->review_title=$request->input('review_title');
$review->review_desc=$request->input('review_desc');
$doctor=doctor_profile_data::where('doctor_id',$id)->first();
$review->doctor_name=$doctor->user_name;
$patient=patient_profile_data::where('patient_id',session()->get('userid'))->first();
$review->patient_name=$patient->user_name;

if($review->save()){

 return back()->with('success','Review Added Successfully');
}
else{
                return back()->with('danger','Failed to add review. Please try again.');

}
}
  //this function allows the ADMIN to delete reviews about doctors
function deleteReview($id){
    $review=patient_reviews::find($id);
    if($review->delete()){
    return back()->with('success','Review Deleted Successfully');
}
else{
                return back()->with('danger','Failed to delete review. Please try again.');

}
}
  //this function allows the patient to add doctors in his/her favourities bucket
function addfavorite($id){
 $doctor=doctor_profile_data::where('doctor_id',$id)->first();
 $rating=patient_reviews::where('doctor_id',$id)->avg('rating');
$avergeRating=round($rating);
$reviewCount=patient_reviews::where('doctor_id',$id)->count();  

$existing=patient_favourites::where('doctor_id',$id)->where('patient_id',session()->get('userid'))->first();
if($existing){
    return redirect('favorities')->with('success','Already in Favourites');

}
else{
$favourite=new patient_favourites;
if(isset($doctor->profile_img)){
$favourite->profile_img=$doctor->profile_img;
}

$favourite->user_name=$doctor->user_name;
$favourite->specialization=$doctor->specialization;
$favourite->city=$doctor->city;
$favourite->country=$doctor->country;
$favourite->price=$doctor->price;
$favourite->rating=$avergeRating;
$favourite->no_of_feedback=$reviewCount;
$favourite->doctor_id=$id;
$favourite->patient_id=session()->get('userid');
if($favourite->save()){
 return redirect('favorities')->with('success','Favourite Added Successfully');
}
else{
                return redirect('favorities')->with('danger','Failed to add Favourite. Please try again.');

}
}





}
  //this function allows the patient to delete doctors from  his/her favourities bucket
function deletefavorite($id){
   $fav=patient_favourites::where('doctor_id',$id)->where('patient_id',session()->get('userid'))->first();
if($fav->delete()){
     return back()->with('success','Favourite Removed Successfully');

}
else{
                return back()->with('danger','Failed to remove Favourite. Please try again.');

}
}
}