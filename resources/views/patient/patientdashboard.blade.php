@extends('layout.patientmaster')

@section('breadcrumb')
@php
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


	<div class="col-md-7 col-lg-8 col-xl-9">

							<div class="card">
								<div class="card-body pt-0">
								
									<!-- Tab Menu -->
									<nav class="user-tabs mb-4">
										<ul class="nav nav-tabs nav-tabs-bottom nav-justified">
											<li class="nav-item">
												<a class="nav-link active" href="#pat_appointments" data-toggle="tab">Appointments</a>
											</li>
										
										</ul>
									</nav>
									<!-- /Tab Menu -->
									
									<!-- Tab Content -->
									<div class="tab-content pt-0">
										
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
																@foreach($appointments as $appointment)
																@php
																$doctor_info=doctor_profile_data::where('doctor_id',$appointment->doctor_id)->first();
																@endphp
																<tr>
																	<td>
																		<h2 class="table-avatar">
																			<a href="doctorprofile/{{$doctor_info->doctor_id}}" class="avatar avatar-sm mr-2">
																				@if(isset($doctor_info->profile_img))
																				<img class="avatar-img rounded-circle" src="{{asset('assets/doctor_profile_images/' . $doctor_info->profile_img )}}" alt="User Image">
																			@else
						<img class="avatar-img rounded-circle" src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image">
	@endif
																			</a>
																			<a href="doctorprofile/{{$doctor_info->doctor_id}}">Dr. {{$appointment->doctor_name}} <span>{{$doctor_info->specialization}}</span></a>
																		</h2>
																	</td>
																	@php
																	$booking_date=$appointment->created_at->format('d M Y');
																
																	@endphp
																	<td>{{$appointment->date}} <span class="d-block text-info">{{$appointment->time}}</span></td>
																	<td>{{$booking_date}}</td>
																	<td>Rs {{$appointment->total}}</td>
																	@if($appointment->status=='pending')
																<td><span class="badge badge-pill bg-warning-light">{{$appointment->status}}</span></td>

																
																															@elseif($appointment->status=='approved')
																<td><span class="badge badge-pill bg-success-light">{{$appointment->status}}</span></td>
	@elseif($appointment->status=='cancelled')
																<td><span class="badge badge-pill bg-danger-light">{{$appointment->status}}</span></td>
																	@endif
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
									<!-- Tab Content -->
									
								</div>
							</div>
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->



            @endsection