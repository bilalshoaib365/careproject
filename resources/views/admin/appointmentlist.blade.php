@extends('layout.admin.adminmaster')

@section('admincontent')
@php
use App\Models\doctor_profile_data;
use App\Models\patient_profile_data;

@endphp

		<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">Appointments</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admindashboard">Dashboard</a></li>
									<li class="breadcrumb-item active">Appointments</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					<div class="row">
						<div class="col-md-12">
						
							<!-- Recent Orders -->
							<div class="card">
								<div class="card-body">
									<div class="table-responsive">
										<table class="datatable table table-hover table-center mb-0">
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


															@endif		<a href="{{url('patientprofile' , $patientData->patient_id)}}">{{$appointment->first_name . ' ' . $appointment->last_name}} </a>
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