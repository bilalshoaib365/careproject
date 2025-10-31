@extends('layout.doctormaster')

@section('breadcrumb')
	@php

use App\Models\patient_profile_data;
		@endphp
<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Appointments</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Appointments</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content">
				<div class="container-fluid">

					<div class="row">




@endsection











@section('content')
	</div>
			@if($appointments->isNotEmpty())	
						<div class="col-md-7 col-lg-8 col-xl-9">
								@if(session()->has('success'))
<p class="alert alert-success">{{session()->get('success')}}</p>
	@endif
		
								@if(session()->has('danger'))
<p class="alert alert-danger">{{session()->get('danger')}}</p>
	@endif
			
							<div class="appointments">
							
							@foreach($appointments as $appointment)
							@php
																$patient_img=patient_profile_data::where('patient_id',$appointment->patient_id)->first()
																@endphp
						<!-- Appointment List -->
								<div class="appointment-list">
									<div class="profile-info-widget">
										@if($patient_img && isset($patient_img->profile_img))
										<a href="pa{{asset('assets/patient_profile_images/' . $patient_img->profile_img)}}" class="booking-doc-img">
			<img src="{{asset('assets/patient_profile_images/' . $patient_img->profile_img)}}" alt="User Image">

											@else
<a href="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" class="booking-doc-img">
			<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image">

											@endif
										</a>
										<div class="profile-det-info">
											<h3><a href="{{url('patientprofile' , $appointment->patient_id)}}">{{$appointment->first_name . " " . $appointment->last_name}}</a></h3>
											<div class="patient-details">
												<h5><i class="far fa-clock"></i> {{$appointment->date . " , " . $appointment->time}}</h5>
												<h5><i class="fas fa-map-marker-alt"></i> {{$appointment->address}}</h5>
												<h5><i class="fas fa-envelope"></i>{{$appointment->email}}</h5>
												<h5 class="mb-0"><i class="fas fa-phone"></i> {{$appointment->number}}</h5>
											</div>
										</div>
									</div>
									
									<div class="appointment-action">

@if($appointment->status=='approved')
<a href="" class="btn btn-sm bg-success-light">
											<i class="fas fa-check"></i> Accepted
			
										</a>


@elseif($appointment->status=='cancelled')
<a href="" class="btn btn-sm bg-danger-light">
											<i class="fas fa-times"></i> Cancelled
										</a>



@elseif($appointment->status=='pending')
<a href="acceptAppointment/{{ $appointment->id}}" class="btn btn-sm bg-success-light">
											<i class="fas fa-check"></i> Accept
										</a>
										<a href="rejectAppointment/{{ $appointment->id}}" class="btn btn-sm bg-danger-light">
											<i class="fas fa-times"></i> Cancel
										</a>										
@endif
										<a href="javascript:void(0);" 
   class="btn btn-sm bg-info-light view-appointment" 
   data-toggle="modal" 
   data-target="#appt_details"
   data-id="{{ $appointment->id }}"
   data-date="{{ $appointment->date }}"
   data-time="{{ $appointment->time }}"
   data-amount="{{ $appointment->total }}"
   data-status="{{ $appointment->status }}">
   <i class="far fa-eye"></i> View
</a>
										
									</div>
								</div>
								<!-- /Appointment List -->
							
							@endforeach
								
						
								
				
								
					
								
					
								
							
								
							
								
								
							
								
							</div>
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->

            @endsection

            <!-- Appointment Details Modal -->
		<div class="modal fade custom-modal" id="appt_details">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Appointment Details</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<ul class="info-details">
							<li>
								<div class="details-header">
									<div class="row">
										<div class="col-md-6">
										    <span class="title">#APT<span id="modalApptId"></span></span>
                    <span class="text" id="modalApptDatetime"></span>
										</div>
										<div class="col-md-6">
											<div class="text-right">
												<button type="button" class="btn  btn-sm status_class" id="topup_status">Pending</button>
											</div>
										</div>
									</div>
								</div>
							</li>
							<li>
								  <span class="title">Status:</span>
        <span class="text" id="modalApptStatus">Pending</span>
							</li>
						
							<li>
								 <span class="title">Amount:</span>
        <span class="text" id="modalApptAmount">Rs 0</span>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
		<!-- /Appointment Details Modal -->
		 @endif