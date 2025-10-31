@extends('layout.admin.adminmaster')

@section('admincontent')
@php
use App\Models\doctor_profile_data;
use App\Models\patient_profile_data;
use App\Models\patient_reviews;
@endphp

<!-- Page Wrapper -->
            <div class="page-wrapper">
			@if(session()->has('danger'))
			<p class="alert alert-danger">{{session()->get('danger')}}</p>
			@endif
                <div class="content container-fluid">
					
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">Welcome Admin!</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item active">Dashboard</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->

					<div class="row">
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="card">
								<div class="card-body">
									<div class="dash-widget-header">
										<span class="dash-widget-icon text-primary border-primary">
											<i class="fe fe-users"></i>
										</span>
										<div class="dash-count">
											<h3>{{$countOfDoctors}}</h3>
										</div>
									</div>
									<div class="dash-widget-info">
										<h6 class="text-muted">@if($countOfDoctors>1) Doctors @else Doctor @endif</h6>
										<div class="progress progress-sm">
											<div class="progress-bar bg-primary w-50"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="card">
								<div class="card-body">
									<div class="dash-widget-header">
										<span class="dash-widget-icon text-success">
											<i class="fe fe-credit-card"></i>
										</span>
										<div class="dash-count">
											<h3>{{$countOfPatients}}</h3>
										</div>
									</div>
									<div class="dash-widget-info">
										
										<h6 class="text-muted">@if($countOfPatients>1) Patients @else Patient @endif</h6>
										<div class="progress progress-sm">
											<div class="progress-bar bg-success w-50"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="card">
								<div class="card-body">
									<div class="dash-widget-header">
										<span class="dash-widget-icon text-danger border-danger">
											<i class="fe fe-money"></i>
										</span>
										<div class="dash-count">
											<h3>{{$countOfAppoinments}}</h3>
										</div>
									</div>
									<div class="dash-widget-info">
										
										<h6 class="text-muted">Appointment</h6>
										<div class="progress progress-sm">
											<div class="progress-bar bg-danger w-50"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="card">
								<div class="card-body">
									<div class="dash-widget-header">
										<span class="dash-widget-icon text-warning border-warning">
											<i class="fe fe-folder"></i>
										</span>
										<div class="dash-count">
											<h3>{{'Rs ' .  $count}}</h3>
										</div>
									</div>
									<div class="dash-widget-info">
										
										<h6 class="text-muted">Revenue</h6>
										<div class="progress progress-sm">
											<div class="progress-bar bg-warning w-50"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				
					<div class="row">
						<div class="col-md-6 d-flex">
						
							<!-- Recent Orders -->
							<div class="card card-table flex-fill">
								<div class="card-header">
									<h4 class="card-title">Doctors List</h4>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table class="table table-hover table-center mb-0">
											<thead>
												<tr>
													<th>Doctor Name</th>
													<th>Speciality</th>
													
													<th>Reviews</th>
												</tr>
											</thead>
											<tbody>
												@if($doctors)
												@foreach($doctors as $doctor)
												<tr>
													<td>
														<h2 class="table-avatar">
															<a href="doctorprofile/{{$doctor->doctor_id}}" class="avatar avatar-sm mr-2">
																@if($doctor->profile_img)
																<img class="avatar-img rounded-circle" src="{{ asset('assets/doctor_profile_images/' . $doctor->profile_img) }}" alt="User Image">
															@else
																<img class="avatar-img rounded-circle" src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">




															@endif
															
															</a>
										@if(isset($doctor->user_name))<a href="doctorprofile/{{$doctor->doctor_id}}">Dr. {{$doctor->user_name}}</a>@endif
														</h2>
													</td>
											<td>@if(isset($doctor->specialization)){{$doctor->specialization}} @else Not Mentioned Yet  @endif  </td>
													
													<td>
														  @php
$rating=patient_reviews::where('doctor_id',$doctor->doctor_id)->avg('rating');
$avergeRating=round($rating);
											 @endphp
											 @if($avergeRating)
											 @for($i=0;$i<$avergeRating;$i++)
														<i class="fe fe-star text-warning"></i>
														@endfor
														@else


														@endif
													</td>
												</tr>
												
												@endforeach
												@endif
											</tbody>
										</table>
									</div>
								</div>
							</div>
							<!-- /Recent Orders -->
							
						</div>
						<div class="col-md-6 d-flex">
						
							<!-- Feed Activity -->
							<div class="card  card-table flex-fill">
								<div class="card-header">
									<h4 class="card-title">Patients List</h4>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table class="table table-hover table-center mb-0">
											<thead>
												<tr>													
													<th>Patient Name</th>
													<th>Phone</th>
													<th>Blood Group</th>
																						
												</tr>
											</thead>
											<tbody>
												@if($patients)
												@foreach($patients as $patient)
												<tr>
													<td>
														<h2 class="table-avatar">
															<a href="{{url('patientprofile' , $patient->patient_id)}}" class="avatar avatar-sm mr-2">
																@if(isset($patient->profile_img))
															<img class="avatar-img rounded-circle" src="{{asset('assets/patient_profile_images/' . $patient->profile_img)}}" alt="User Image">
														@else
															<img class="avatar-img rounded-circle" src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">


														@endif
														
														
														</a>
															<a href="{{url('patientprofile' , $patient->patient_id)}}">{{$patient->user_name}}</a>
														</h2>
													</td>
													<td>@if(isset($patient->number)){{$patient->number}}@else Not mentioned yet @endif</td>
													<td >@if(isset($patient->blood_group)){{$patient->blood_group}} @else Not mentioned yet @endif</td>
										
												</tr>
												@endforeach
												@endif
											</tbody>
										</table>
									</div>
								</div>
							</div>
							<!-- /Feed Activity -->
							
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
						
							<!-- Recent Orders -->
							<div class="card card-table">
								<div class="card-header">
									<h4 class="card-title">Appointment List</h4>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table class="table table-hover table-center mb-0">
											<thead>
												<tr>
													<th>Doctor Name</th>
													<th>Speciality</th>
													<th>Patient Name</th>
													<th>Apointment Time</th>
													<th>Status</th>
													<th class="text-right">Amount</th>
												</tr>
											</thead>
											<tbody>
												@if($appointments)
												@foreach($appointments as $appointment)
												@php
$doctorData=doctor_profile_data::where('doctor_id', $appointment->doctor_id)->first();
$patientData=patient_profile_data::where('patient_id', $appointment->patient_id)->first();

												@endphp
												<tr>
													<td>
														<h2 class="table-avatar">
															<a href="doctorprofile/{{$appointment->doctor_id}}" class="avatar avatar-sm mr-2">
																@if(isset($doctorData->profile_img))
																<img class="avatar-img rounded-circle" src="{{ asset('assets/doctor_profile_images/' . $doctorData->profile_img) }}" alt="User Image">
															
															@else

<img class="avatar-img rounded-circle" src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">


															@endif
															
															
															</a>
															<a href="doctorprofile/{{$appointment->doctor_id}}">Dr. {{$appointment->doctor_name}}</a>
														</h2>
													</td>
													<td>@if(isset($doctorData->specialization)){{$doctorData->specialization}} @else Not Mentioned yet @endif</td>
													<td>
														<h2 class="table-avatar">
															<a href="{{url('patientprofile' , $patientData->patient_id)}}" class="avatar avatar-sm mr-2">
																
@if(isset($patientData->profile_img))
<img class="avatar-img rounded-circle" src="{{ asset('assets/patient_profile_images/' . $patientData->profile_img) }}" alt="User Image">
															
															@else

<img class="avatar-img rounded-circle" src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">


															@endif	
															<a href="{{url('patientprofile' , $patientData->patient_id)}}">{{$appointment->first_name . ' ' . $appointment->last_name}} </a>
														</h2>
													</td>
													<td>{{$appointment->date}} <span class="text-primary d-block">{{$appointment->time}}</span></td>
													<td>
														<div class="status-toggle">
														@if($appointment->status=='approved')
<a href="" class="btn btn-sm bg-success-light">
											<i class="fas fa-check"></i> Accepted
			
										</a>


@elseif($appointment->status=='cancelled')
<a href="" class="btn btn-sm bg-danger-light">
											<i class="fas fa-times"></i> Cancelled
										</a>



@elseif($appointment->status=='pending')
<a href="" class="btn btn-sm bg-warning-light">
											<i class="fas fa-clock"></i> Pending
										</a>									
@endif
														</div>
													</td>
													<td class="text-right">
													{{'Rs ' . $appointment->total}}
													</td>
												</tr>
												@endforeach
												@endif
											</tbody>
										</table>
									</div>
								</div>
							</div>
							<!-- /Recent Orders -->
							
						</div>
					</div>
					
				</div>			
			</div>
			<!-- /Page Wrapper -->
		
        </div>
		<!-- /Main Wrapper -->



















@endsection