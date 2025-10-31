<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Laravel\Socialite\Facades\socialite;
use App\Models\authmodel;
use App\Models\adminProfileData;
use App\Models\doctor_profile_data;
use App\Models\patient_profile_data;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentMail;
use GuzzleHttp\Client;
class AuthController extends Controller
{
  //This function takes inputs and send verification email
 function patientregister(Request $request){
    $valid_data=$request->validate([
'name'=>'required|regex:/^[a-zA-Z ]+$/',
'email'=>'required|email|unique:authmodels,user_email',
'number'=>'required|max:12|min:11',
'password'=>'required|max:15|min:6',

    ]);
 $email_verify_code=rand(10000,50000);
  session()->put('email_verify_code',$email_verify_code);
  $details=[
        'title'=>'Your verification code for CARE',
        'message'=> "Hi "  . $request->input('name') .", 

Thank you for signing up for CARE !
To verify your email address, please use the verification code below:

 Your code: " .  $email_verify_code . " 

 If you didn’t request this, please ignore this email.

Regards,  
CARE Team"
,

];
Mail::to( $request->input('email'))->send(new AppointmentMail($details));
session()->put('verify_name',$request->input('name'));
session()->put('verify_number',$request->input('number'));
session()->put('verify_email',$request->input('email'));
session()->put('verify_password',$request->input('password'));
session()->put('verify_role','patient');
return redirect('emailverificationpage')->with('success','We have  successfully sent a verification code to your email address. Please check your inbox to proceed.',);

}
  //This function verify email and regsiter doctors and patients

function emailverify(Request $request){
  $userCode= $request->input('code');
  if($userCode==session()->get('email_verify_code')){

$user=new authmodel;
$user->user_name=session()->get('verify_name');
$user->user_email=session()->get('verify_email');
$user->user_number=session()->get('verify_number');
$user->user_password=Hash::make(session()->get('verify_password'));

if(session()->get('verify_role')=="patient")
{
  $user->role='patient';
$user->status='approved';

if($user->save())
  {
    session()->put('userid',$user->id);
    session()->put('useremail',$user->user_email);
    session()->put('username',$user->user_name);
    session()->put('userrole',$user->role);
session()->forget('verify_name');
session()->forget('email_verify_code');
        return redirect('login')->with('success','Congratulations, Your Account Has Been Created. Login to accesss your account.');
}
}
else if(session()->get('verify_role')=="doctor"){
$user->role='doctor';
$user->status='pending';
if($user->save()){

        return redirect('doctorregister')->with('pending','Your registration has been submitted. An admin will review and approve your account before you can log in.');

}
  
}
  } 
  
  else{
       return back()->with('danger',"You Have Entered An Invalid Code");

  }

}
  //This function logins the patient to his/her dashboard

function patientlogin(Request $request){
$valid_data=$request->validate([
'email'=>'required|email',
'password'=>'required'

    ]);
$user=authmodel::where('user_email',$request->input('email'))->first();
if($user){
    $user_password= $user->user_password;

if(Hash::check($request->input('password'),$user_password)){
   if($user->role=="patient")
{
    session()->put('userid',$user->id);
    session()->put('useremail',$user->user_email);
    session()->put('username',$user->user_name);
    session()->put('userrole',$user->role);
$patient=patient_profile_data::where('patient_id',$user->id)->first();
if($patient){
   $patient->user_name=$user->user_name;
   $patient->email=$user->user_email;
   $patient->number=$user->user_number;
   $patient->patient_id=$user->id;
     if($patient->save()){
 return redirect('patientdashboard');
   }
   else{
     return redirect('login')->with('danger' , 'An Error Occurred, please login again');
   }
}
else{
   $patient=new patient_profile_data;
     $patient->user_name=$user->user_name;
   $patient->email=$user->user_email;
   $patient->number=$user->user_number;

   $patient->patient_id=$user->id;
      if($patient->save()){
 return redirect('patientdashboard');
   }
   else{
     return redirect('login')->with('danger' , 'An Error Occurred, please login again');
   }
}
        
}

elseif($user->role=="doctor" || $user->role=="admin"){
    return back()->with('danger',"We couldn't find a patient account with that email");
}


}
else{
    return back()->with('danger','You have entered an invalid password');
}



}
else{
      return back()->with('danger',"We couldn't find an account with that email");

}
}
  //This function logouts the users from his role
function logout(){
      session()->forget('userid');
        session()->forget('doctorid');
         session()->forget('adminid');
    session()->forget('useremail');
    session()->forget('username');
    session()->forget('userrole');

    return redirect('/');
}


  //This function takes inputs and send verification email to doctors
function doctorregister(Request $request){
 $valid_data=$request->validate([
'name'=>'required|regex:/^[a-zA-Z ]+$/',
'email'=>'required|email|unique:authmodels,user_email',
'number'=>'required|max:12|min:11',
'password'=>'required|max:15|min:6',

    ]);
     $email_verify_code=rand(10000,50000);
  session()->put('email_verify_code',$email_verify_code);
  $details=[
        'title'=>'Your verification code for CARE',
        'message'=> "Hi "  . $request->input('name') .", 

Thank you for signing up for CARE !
To verify your email address, please use the verification code below:

 Your code: " .  $email_verify_code . " 

 If you didn’t request this, please ignore this email.

Regards,  
CARE Team"
,

];
Mail::to( $request->input('email'))->send(new AppointmentMail($details));
session()->put('verify_name',$request->input('name'));
session()->put('verify_number',$request->input('number'));
session()->put('verify_email',$request->input('email'));
session()->put('verify_password',$request->input('password'));
session()->put('verify_role','doctor');
return redirect('emailverificationpage')->with('success','We have successfully sent a verification code to your email address. Please check your inbox to proceed.',);

}











  //This function logins the doctor to his/her dashboard
function doctorauthlogin(Request $request){
$valid_data=$request->validate([
'email'=>'required|email',
'password'=>'required'

    ]);
$user=authmodel::where('user_email',$request->input('email'))->first();


if($user){
      $user_password= $user->user_password;
    if(Hash::check($request->input('password'),$user_password)){
   if($user->role=="doctor" && $user->status=="approved")
{
    session()->put('doctorid',$user->id);
    session()->put('useremail',$user->user_email);
    session()->put('username',$user->user_name);
    session()->put('userrole',$user->role);
$doctor=doctor_profile_data::where('doctor_id',$user->id)->first();
if($doctor){
   $doctor->user_name=$user->user_name;
   $doctor->email=$user->user_email;
   $doctor->number=$user->user_number;

   $doctor->doctor_id=$user->id;
     if($doctor->save()){
 return redirect('doctordashboard');
   }
   else{
     return redirect('doctorlogin')->with('danger' , 'An Error Occurred, please login again');
   }
}
else{
   $doctor=new doctor_profile_data;
     $doctor->user_name=$user->user_name;
   $doctor->email=$user->user_email;
   $doctor->number=$user->user_number;

   $doctor->doctor_id=$user->id;
      if($doctor->save()){
 return redirect('doctordashboard');
   }
   else{
     return redirect('doctorlogin')->with('danger' , 'An Error Occurred, please login again');
   }
}

}
else if($user->role=="doctor" &&  $user->status=="pending"){
    return back()->with('warning',"Your account is still pending approval. You’ll be able to log in once an admin approves your registration.");

}
else if($user->role=="doctor" && $user->status=="cancelled"){

    return back()->with('danger','Your registration has been declined. Please contact support for more information or to appeal the decision.
');

}
elseif($user->role=="patient" || $user->role=="admin"){
    return back()->with('danger',"We couldn't find a doctor account with that email");
}
    }
    else{
            return back()->with('danger',"You have entered an invalid password");

    }
}
else{
    return back()->with('danger',"We couldn't find an account with that email");
}
}
  //This function logins the admin to his/her dashboard
function adminlogin(Request $request){
$valid_data=$request->validate([
'email'=>'required|email',
'password'=>'required'

    ]);
    $user=authmodel::where('user_email',$request->input('email'))->first();
if($user){
    $user_password= $user->user_password;

if(Hash::check($request->input('password'),$user_password)){
   if($user->role=="admin")
{
    session()->put('adminid',$user->id);
    session()->put('adminemail',$user->user_email);
    session()->put('adminname',$user->user_name);
    session()->put('adminrole',$user->role);
$admin=adminProfileData::where('admin_id',$user->id)->first();
if($admin){
   $admin->full_name=$user->user_name;
   $admin->email=$user->user_email;
   $admin->number=$user->user_number;

   $admin->admin_id=$user->id;
     if($admin->save()){
 return redirect('admindashboard');
   }
   else{
     return redirect('authlogin')->with('danger' , 'An Error Occurred, please login again');
   }
}
else{
   $admin=new adminProfileData;
      $admin->full_name=$user->user_name;
   $admin->email=$user->user_email;
   $admin->number=$user->user_number;
    $admin->admin_id=$user->id;
      if($admin->save()){
 return redirect('admindashboard');
   }
   else{
     return redirect('authlogin')->with('danger' , 'An Error Occurred, please login again');
   }
}
 
     
}

elseif($user->role=="doctor" || $user->role=="patient"){
    return back()->with('danger',"We couldn't find an admin account with that email");
}


}
else{
    return back()->with('danger','You have entered an invalid password');
}



}
else{
      return back()->with('danger',"We couldn't find an account with that email");

}
}

  //This function sends the password reset code to the user if he/she forgot his/her password
function sendcode(Request $request){
 $valid_data=$request->validate([

'email'=>'required|email',

    ]);
    $user=authmodel::where('user_email',$request->input('email'))->first();

if($user){
  $code=rand(10000,50000);
  session()->put('code',$code);
  session()->put('code_email',$user->user_email);
  $details=[
        'title'=>'Your Password Reset Code',
        'message'=> "Hi " .$user->user_name . ", 

We received a request to reset your password. Use the code below to proceed:

Your verification code: " . $code . " 

If you didn't request a password reset, you can safely ignore this email.

Regards,  
CARE Team"
,

];
Mail::to($user->user_email)->send(new AppointmentMail($details));
return redirect('entercode')->with('success','Verification Code Has Been Sent Successfully');
}
else{
 return back()->with('danger',"We couldn't find an account with that email");

}









  //This function verifies the password reset code when he/she forgot his/her password
}
function verifycode(Request $request){
  $valid_data=$request->validate([

'code'=>'required|numeric',

    ]);
$user_code=session()->get('code');
    if($request->input('code')==$user_code){
    return redirect('resetpasswordpage')->with('You can now reset your password');

    }
    else{
     return back()->with('danger',"You Have Entered An Invalid Code");

    }
}
  //This function resets the password after code verification
function resetPassword(Request $request){
  $valid_data=$request->validate([

'password'=>'required|max:15|min:6',

    ]);

    $user=authmodel::where('user_email',session()->get('code_email'))->first();
    $user->user_password=Hash::make($request->input('password'));
    if($user->save()){
      if($user->role=="doctor"){
          return redirect('doctorlogin')->with('success','Your password has been reset successfully. You can now log in using your new password.');

      }
     else if($user->role=="admin"){
          return redirect('authlogin')->with('success','Your password has been reset successfully. You can now log in using your new password.');

      }
      else{
          return redirect('login')->with('success','Your password has been reset successfully. You can now log in using your new password.');

      }

    }
    else{
           return back()->with('danger',"Failed to reset password. Please Try Again");

    }

}
  //This function allows the patient to register, login with Continue with google API while doctors and admin can only login through it
function continueWithGoogle(){
  return socialite::driver('google')->redirect();
}
  //This callback function allows the patient to register, login with Continue with google API while doctors and admin can only login through it
function handleGoogleCallback()
{
  //if no error
    try {
        $googleUser = Socialite::driver('google')
            ->setHttpClient(new Client(['verify' => false]))
            ->user();

      

        $existingUser = authmodel::where('user_email', $googleUser->getEmail())->first();

        if ($existingUser) {
            session()->put('userid', $existingUser->id);
            session()->put('useremail', $existingUser->user_email);
            session()->put('username', $existingUser->user_name);
            session()->put('userrole', $existingUser->role);

          if ($existingUser->role == 'patient') {

    $patient = patient_profile_data::firstOrNew(['patient_id' => $existingUser->id]);
    $patient->user_name = $existingUser->user_name;
    
    $patient->email = $existingUser->user_email;
    $patient->save();

    return redirect('patientdashboard');
} 
elseif ($existingUser->role == 'doctor') {
                if ($existingUser->status == 'approved') {
                    session()->put('doctorid', $existingUser->id);

                   
                    $doctor = doctor_profile_data::firstOrNew(['doctor_id' => $existingUser->id]);
                    $doctor->user_name = $existingUser->user_name;
                    $doctor->email = $existingUser->user_email;
                    $doctor->number = $existingUser->user_number ?? '';
                    $doctor->save();

                    return redirect('doctordashboard');
                } elseif ($existingUser->status == 'pending') {
                    return redirect('doctorlogin')->with('warning', 'Your account is still pending approval.');
                } elseif ($existingUser->status == 'cancelled') {
                    return redirect('doctorlogin')->with('danger', 'Your registration has been declined. Please contact support for more information or to appeal the decision.');
                }
            } elseif ($existingUser->role == 'admin') {
                session()->put('adminid', $existingUser->id);
                session()->put('adminemail', $existingUser->user_email);
                session()->put('adminname', $existingUser->user_name);
                session()->put('adminrole', $existingUser->role);

               
                $admin = adminProfileData::firstOrNew(['admin_id' => $existingUser->id]);
                $admin->full_name = $existingUser->user_name;
                $admin->email = $existingUser->user_email;
              
                $admin->save();

                return redirect('admindashboard');
            }

            return redirect('/');
        } else {
           
            $newUser = new authmodel();
            $newUser->user_name = $googleUser->getName();
            $newUser->user_email = $googleUser->getEmail();
            $newUser->user_number = '';
            $newUser->user_password = '';
            $newUser->role = 'patient';
            $newUser->status = 'approved';

            if ($newUser->save()) {
                $profile = new patient_profile_data();
                $profile->user_name = $newUser->user_name;
                $profile->email = $newUser->user_email;
                $profile->number = '';
                $profile->patient_id = $newUser->id;
                $profile->save();

                session()->put('userid', $newUser->id);
                session()->put('useremail', $newUser->user_email);
                session()->put('username', $newUser->user_name);
                session()->put('userrole', $newUser->role);

                return redirect('patientdashboard');
            } else {
                return redirect('login')->with('danger', 'Something went wrong while creating your account.');
            }
        }

    }
    
    //when error
    
    
    catch (\Exception $e) {
    return redirect('login')->with('danger', 'Google login failed: ');
}
}

}