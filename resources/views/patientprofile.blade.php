

@extends('layout.master')
@section('content')
@php

use Carbon\Carbon;
use App\Models\doctor_profile_data;
@endphp
		<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Profile</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Profile</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content">
				<div class="container-fluid">

					<div class="row">
						<div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar dct-dashbd-lft">
						
							<!-- Profile Widget -->
							<div class="card widget-profile pat-widget-profile">
								<div class="card-body">
									<div class="pro-widget-content">
										<div class="profile-info-widget">
											<a href="#" class="booking-doc-img">
												@if(isset($patientData->profile_img))

<img src="{{asset('assets/patient_profile_images/' . $patientData->profile_img)}}" alt="User Image">

												@else

	<img src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">

												@endif
												
											</a>
											<div class="profile-det-info">
												<h3>{{$patientData->user_name}}</h3>
												
												<div class="patient-details">
													<h5><b>Patient ID :</b>#P00{{$patientData->patient_id}}</h5>
									@if(isset($patientData->city) && isset($patientData->country))				<h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> {{$patientData->city . ',' . $patientData->country}}</h5>@endif
												</div>
											</div>
										</div>
									</div>
									<div class="patient-info">
										<ul>
										@if(isset($patientData->number))	<li>Phone <span>{{$patientData->number}}</span></li>@endif
											@php
											$age=Carbon::parse($patientData->date_of_birth)->age;

											@endphp
										@if(isset($patientData->age))	<li>Age <span>{{$age}} Years</span></li>@endif
										@if(isset($patientData->gender))	<li>Gender <span>{{$patientData->gender}}</span></li>@endif
										@if(isset($patientData->blood_group))	<li>Blood Group <span>{{$patientData->blood_group}}</span></li>@endif
										</ul>
									</div>
								</div>
							</div>
							<!-- /Profile Widget -->
							
							
							
						</div>

						<div class="col-md-7 col-lg-8 col-xl-9 dct-appoinment">
							<div class="card">
								<div class="card-body pt-0">
									<div class="user-tabs">
										<ul class="nav nav-tabs nav-tabs-bottom nav-justified flex-wrap">
											<li class="nav-item">
												<a class="nav-link active" href="#pat_appointments" data-toggle="tab">Appointments</a>
											</li>
											
										</ul>
									</div>
									<div class="tab-content">
										
										<!-- Appointment Tab -->
										<div id="pat_appointments" class="tab-pane fade show active">
											<div class="card card-table mb-0">
												<div class="card-body">
													<div class="table-responsive">
														<table class="table table-hover table-center mb-0">
															<thead>
																<tr>
																	<th>Doctor</th>
																	<th>Appt Date</th>
																	<th>Booking Date</th>
																	<th>Amount</th>
															
																	<th>Status</th>
																	<th></th>
																</tr>
															</thead>
															<tbody>
																@foreach($appointmentData as $appointmentData)
																@php
														$doctorData=doctor_Profile_Data::where('doctor_id',$appointmentData->doctor_id)->first();
																$booking_date=$appointmentData->created_at->format('d M Y');
																		@endphp
																<tr>
																	<td>
																		<h2 class="table-avatar">
																			<a href="{{url('doctorprofile' , $appointmentData->doctor_id)}}" class="avatar avatar-sm mr-2">

																			@if(isset($doctorData->profile_img))
																				<img class="avatar-img rounded-circle" src="{{asset('assets/doctor_profile_images/' . $doctorData->profile_img)}}" alt="User Image">
																			
																			@else
																				<img class="avatar-img rounded-circle" src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">



																			@endif
																			
																			
																			</a>
																			<a href="{{url('doctorprofile' , $appointmentData->doctor_id)}}">Dr. {{$appointmentData->doctor_name}}
																			@if(isset($doctorData->specialization))		 <span>{{$doctorData->specialization}}</span>@endif
																				</a>
																		</h2>
																	</td>
																	<td>{{$appointmentData->date}} <span class="d-block text-info">{{$appointmentData->time}}</span></td>
																	<td>{{$booking_date}}</td>
																	<td>{{'Rs ' .  $appointmentData->total}}</td>
															
																	<td>@if($appointmentData->status=='approved')
<a href="" class="btn btn-sm bg-success-light">
											<i class="fas fa-check"></i> Accepted
			
										</a>


@elseif($appointmentData->status=='cancelled')
<a href="" class="btn btn-sm bg-danger-light">
											<i class="fas fa-times"></i> Cancelled
										</a>



@elseif($appointmentData->status=='pending')
<a href="" class="btn btn-sm bg-warning-light">
											<i class="fas fa-clock"></i> Pending
										</a>									
@endif</td>
																	<td class="text-right">
																		
																	</td>
																</tr>
																@endforeach
															</tbody>
														</table>
													</div>
												</div>
											</div>
										</div>
										<!-- /Appointment Tab -->
										
								
												
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->







            @endsection