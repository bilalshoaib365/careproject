@extends('layout.doctormaster')

@section('breadcrumb')
		@php
use App\Models\appointments;
use App\Models\patient_profile_data;
		@endphp
			<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Dashboard</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Dashboard</h2>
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
						
						<div class="col-md-7 col-lg-8 col-xl-9">

							<div class="row">
								<div class="col-md-12">
									<div class="card dash-card">
										<div class="card-body">
											<div class="row">
												<div class="col-md-12 col-lg-4">
													<div class="dash-widget dct-border-rht">
														<div class="circle-bar circle-bar1">
															<div class="circle-graph1" data-percent="75">
																<img src="assets/img/icon-01.png" class="img-fluid" alt="patient">
															</div>
														</div>
														<div class="dash-widget-info">
															<h6>Total Patient</h6>
															<h3>{{$total_patient}}</h3>
															<p class="text-muted">Till Today</p>
														</div>
													</div>
												</div>
												
												<div class="col-md-12 col-lg-4">
													<div class="dash-widget dct-border-rht">
														<div class="circle-bar circle-bar2">
															<div class="circle-graph2" data-percent="65">
																<img src="assets/img/icon-02.png" class="img-fluid" alt="Patient">
															</div>
														</div>
														<div class="dash-widget-info">
															<h6>Today Patient</h6>
															<h3>{{$today_patient}}</h3>
															<p class="text-muted">{{$today}}</p>
														</div>
													</div>
												</div>
												
												<div class="col-md-12 col-lg-4">
													<div class="dash-widget">
														<div class="circle-bar circle-bar3">
															<div class="circle-graph3" data-percent="50">
																<img src="assets/img/icon-03.png" class="img-fluid" alt="Patient">
															</div>
														</div>
														<div class="dash-widget-info">
															<h6>Appoinments</h6>
															<h3>{{$today_patient}}</h3>
															<p class="text-muted">{{$today}}</p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="row">
								<div class="col-md-12">
									<h4 class="mb-4">Patient Appoinment</h4>
									<div class="appointment-tab">
									@if(session()->has('success'))
<p class="alert alert-success">{{session()->get('success')}}</p>
	@endif
		
								@if(session()->has('danger'))
<p class="alert alert-danger">{{session()->get('danger')}}</p>
	@endif
										<!-- Appointment Tab -->
										<ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded">
											<li class="nav-item">
												<a class="nav-link active" href="#upcoming-appointments" data-toggle="tab">Upcoming</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" href="#today-appointments" data-toggle="tab">Today</a>
											</li> 
										</ul>
										<!-- /Appointment Tab -->
										
										<div class="tab-content">
										
											<!-- Upcoming Appointment Tab -->
											<div class="tab-pane show active" id="upcoming-appointments">
												<div class="card card-table mb-0">
													<div class="card-body">
														<div class="table-responsive">
															<table class="table table-hover table-center mb-0">
																<thead>
																	<tr>
																		<th>Patient Name</th>
																		<th>Appt Date</th>
																		<th>Purpose</th>
																		<th>Type</th>
																		<th class="text-center"> Amount </th>
																		<th></th>
																	</tr>
																</thead>
																<tbody>

																@if($upcoming_appointments->isNotEmpty())
																@foreach($upcoming_appointments as $upcoming_appointment)
																@php
																$patient_img=patient_profile_data::where('patient_id',$upcoming_appointment->patient_id)->first()
																@endphp
																	<tr>
																	
																		<td>
																			<h2 class="table-avatar">
																				@if($patient_img && isset($patient_img->profile_img))
																				<a href="{{url('patientprofile' , $patient_img->patient_id)}}" class="avatar avatar-sm mr-2"><img class="avatar-img rounded-circle" src="{{asset('assets/patient_profile_images/' . $patient_img->profile_img)}}" alt="User Image"></a>
																				@else
<a href="{{url('patientprofile' , $patient_img->patient_id)}}" class="avatar avatar-sm mr-2"><img class="avatar-img rounded-circle" 	src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image"></a>

																		
																			@endif
																				<a href="{{url('patientprofile' , $patient_img->patient_id)}}">{{$upcoming_appointment->first_name . " " . $upcoming_appointment->last_name}} </a>
																			</h2>
																		</td>
																		<td>{{$upcoming_appointment->date}} <span class="d-block text-info">{{$upcoming_appointment->time}} </span></td>
																		<td>{{$upcoming_appointment->purpose}} </td>
																		@php
$type_patient_upcoming=appointments::where('patient_id',$upcoming_appointment->patient_id)->count()
																		@endphp
																		<td>@if($type_patient_upcoming > 2 ) Old Patient  @else New Patient @endif</td>
																		<td class="text-center">Rs {{$upcoming_appointment->total}}</td>
																		<td class="text-right">
																			<div class="table-action">
																				
																				
																				
																				@if($upcoming_appointment->status=='approved')
<a href="" class="btn btn-sm bg-success-light">
											<i class="fas fa-check"></i> Accepted
			
										</a>


@elseif($upcoming_appointment->status=='cancelled')
<a href="" class="btn btn-sm bg-danger-light">
											<i class="fas fa-times"></i> Cancelled
										</a>



@elseif($upcoming_appointment->status=='pending')
<a href="acceptAppointment/{{$upcoming_appointment->id}}" class="btn btn-sm bg-success-light">
											<i class="fas fa-check"></i> Accept
										</a>
										<a href="rejectAppointment/{{ $upcoming_appointment->id}}" class="btn btn-sm bg-danger-light">
											<i class="fas fa-times"></i> Cancel
										</a>									
										@endif
																			</div>
																		</td>
																	</tr>
																	@endforeach
																@endif
																</tbody>
															</table>		
														</div>
													</div>
												</div>
											</div>
											<!-- /Upcoming Appointment Tab -->
									   
											<!-- Today Appointment Tab -->
											<div class="tab-pane" id="today-appointments">
												<div class="card card-table mb-0">
													<div class="card-body">
														<div class="table-responsive">
															<table class="table table-hover table-center mb-0">
																<thead>
																
																	
																	<tr>
																		<th>Patient Name</th>
																		<th>Appt Date</th>
																		<th>Purpose</th>
																		<th>Type</th>
																		<th class="text-center"> Amount</th>
																		<th></th>
																	</tr>
																</thead>
																<tbody>
																		@if($today_appointments->isNotEmpty())
																	@foreach($today_appointments as $today_appointment)
																	@php
																$patient_img=patient_profile_data::where('patient_id',$today_appointment->patient_id)->first();
																
																@endphp
																	<tr>
																		<td>
																			@php
$type_patient=appointments::where('patient_id',$today_appointment->patient_id)->count()
																			@endphp
																			<h2 class="table-avatar">
																				@if($patient_img && isset($patient_img->profile_img))
																				<a href="{{url('patientprofile' , $patient_img->patient_id)}}" class="avatar avatar-sm mr-2"><img class="avatar-img rounded-circle" src="{{asset('assets/patient_profile_images/' . $patient_img->profile_img)}}" alt="User Image"></a>
																				@else
<a href="{{url('patientprofile' , $patient_img->patient_id)}}" class="avatar avatar-sm mr-2"><img class="avatar-img rounded-circle" 	src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image"></a>

																		
																			@endif
																				<a href="{{url('patientprofile' , $patient_img->patient_id)}}">{{$today_appointment->first_name . " " . $today_appointment->last_name}} </a>
																			</h2>
																		</td>
																		<td>{{$today_appointment->date}} <span class="d-block text-info">{{$today_appointment->time}} </span></td>
																		<td>{{$today_appointment->purpose}}</td>
																		<td>@if($type_patient > 2) Old Patient @else New Patient @endif</td>
																		<td class="text-center">Rs {{$today_appointment->total}}</td>
																		<td class="text-right">
																			<div class="table-action">
																				
																				
																				@if($today_appointment->status=='approved')
<a href="" class="btn btn-sm bg-success-light">
											<i class="fas fa-check"></i> Accepted
			
										</a>


@elseif($today_appointment->status=='cancelled')
<a href="" class="btn btn-sm bg-danger-light">
											<i class="fas fa-times"></i> Cancelled
										</a>



@elseif($today_appointment->status=='pending')
<a href="acceptAppointment/{{$today_appointment->id}}" class="btn btn-sm bg-success-light">
											<i class="fas fa-check"></i> Accept
										</a>
										<a href="rejectAppointment/{{ $today_appointment->id}}" class="btn btn-sm bg-danger-light">
											<i class="fas fa-times"></i> Cancel
										</a>										
@endif
																			</div>
																		</td>
																	</tr>
																
																	
																	
																	
																	@endforeach

																	@endif
																</tbody>
															</table>		
														</div>	
													</div>	
												</div>	
											</div>
											<!-- /Today Appointment Tab -->
											
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->
   
            @endsection