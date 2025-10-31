<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\doctor_profile_data;
use App\Models\appointments;
use App\Models\authmodel;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentMail;

class AppointmentController extends Controller
{
  //this function books the time slot 
    function checkoutProceed(Request $request , $id){

          if(appointments::where('date',$request->input('date'))->where('time',$request->input('time'))->where('doctor_id', $id)->first()){
return back()->with('warning','Oops! That time slot has already been booked. Please select a different one.');
          }
else{
     session()->put('doctor_id_appointment',$id);
   session()->put('date',$request->input('date'));
 session()->put('time',$request->input('time'));
$doctorData=doctor_profile_data::where('doctor_id',$id)->first();
 session()->put('consultingFee',$doctorData->price);
 session()->put('doctor_name_appointment',$doctorData->user_name);
 session()->put('doctor_city',$doctorData->city);
 session()->put('doctor_country',$doctorData->country);
 session()->put('patient_id',session()->get('userid'));
 if(session()->has('date') && session()->has('time')){
 return redirect('checkout');
 }
 else{
      return back()->with('danger','Please Choose a slot to continue');

 }
}

    }
 //this function applies for appointment 
    function appointmentProceed(Request $request){
            $valid_data=$request->validate([
'first_name'=>'required|regex:/^[a-zA-Z ]+$/',
'last_name'=>'required|regex:/^[a-zA-Z ]+$/',
'email'=>'required|email',
'number'=>'required|max:12|min:11',
'address'=>'required|string',
'purpose'=>'required|string',


    ]);
  
$appointment=new appointments;
$appointment->first_name=$request->input('first_name');
$appointment->last_name=$request->input('last_name');
$appointment->email=$request->input('email');
$appointment->number=$request->input('number');
$appointment->address=$request->input('address');
$appointment->purpose=$request->input('purpose');
$appointment->patient_id=session()->get('userid'); 

 $patientName=authmodel::find($appointment->patient_id);

$appointment->patient_name=$patientName->user_name;
$appointment->doctor_id=session()->get('doctor_id_appointment');
$appointment->doctor_name=session()->get('doctor_name_appointment');

$appointment->date=session()->get('date');
$appointment->time=session()->get('time');
$appointment->Consulting_fee=session()->get('consultingFee');
$appointment->booking_fee	=100;
$appointment->status	='pending';
$appointment->total	=$appointment->Consulting_fee + 100;
if($appointment->save()){
   $this->appointmentrequest($appointment);
    return redirect('bookingsuccess');
}
else{
    return back()->with('danger','An Error Occurred. Please Try Again');
}


    }
 //this function approves applied appointment and send email to patient
    function acceptAppointment($id){
        $appointment=appointments::find($id);
      $appointment->status='approved';
      if($appointment->save()){
         $patient=authmodel::find(session()->get('patient_id'));

         $details=[
        'title'=>'Your Appointment with Dr. ' . session()->get('doctor_name_appointment') . ' Has Been Confirmed',
        'message'=>"Dear " . $patient->user_name . ", 

Good news! Your appointment with Dr. "  . session()->get('doctor_name_appointment') .  " on " . session()->get('date') . " at " . session()->get('time') . " has been confirmed.

Please make sure to arrive at least 10 minutes early and bring any relevant documents or previous reports if necessary.

If you have any questions or need to reschedule, feel free to contact us.

Thank you for choosing our clinic.

Regards,  
CARE Team"
,

];
Mail::to($patient->user_email)->send(new AppointmentMail($details));
        return back()->with('success','Appointment Accepted Successfully');
      }
      else{
                return back()->with('danger','Failed to Accept Appointment. Please Try Again');

      }
    }
     //this function rejects applied appointment and send email to patient
    function rejectAppointment($id){
          $appointment=appointments::find($id);
      $appointment->status='cancelled';
      if($appointment->save()){
          $patient=authmodel::find(session()->get('patient_id'));

         $details=[
        'title'=>'Your Appointment with Dr. ' . session()->get('doctor_name_appointment') . ' Could Not Be Confirmed',
        'message'=>"Dear " . $patient->user_name . ", 

We regret to inform you that your appointment request with Dr. "  . session()->get('doctor_name_appointment') .  " on " . session()->get('date') . " at " . session()->get('time') . " could not be confirmed..

This may be due to schedule conflicts or other availability issues.

You may try booking another slot or select a different doctor from our platform.

We apologize for any inconvenience and appreciate your understanding.

Regards,  
CARE Team"
,

];
Mail::to($patient->user_email)->send(new AppointmentMail($details));
        return back()->with('success','Appointment cancelled Successfully');
      }
      else{
                return back()->with('danger','Failed to cancel Appointment. Please Try Again');

      }
    }
    //this function sends doctor an email when a patient applies for an appointment
    function appointmentrequest($appointment){
      $appointment->patient_id=session()->get('userid'); 

 $patientName=authmodel::find($appointment->patient_id);

      $details=[
        'title'=>'Appointment Request with Dr. ' . session()->get('doctor_name_appointment'),
        'message'=>"Dear Dr." .session()->get('doctor_name_appointment') . "

A new appointment has been booked via the Care platform. Please find the details below:

📅 Appointment Details:
  Patient Name:  " . $patientName->user_name .
 "  Date & Time:  " . session()->get('date') . ' on ' .session()->get('time').
 "  Contact Number:  " .  $patientName->user_number .
 "  Contact Email:  " .  $patientName->user_email .

"  You can view , accept , reject or  manage this appointment in your dashboard
Please feel free to reach out to the patient if any follow-up is needed before the appointment.

 Best regards,
 CARE Team",

];
 $doctorEmail=authmodel::find(session()->get('doctor_id_appointment'));
Mail::to($doctorEmail->user_email)->send(new AppointmentMail($details));
    }
}
