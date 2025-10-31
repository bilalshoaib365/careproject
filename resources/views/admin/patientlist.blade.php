@extends('layout.admin.adminmaster')

@section('admincontent')
@php
use Carbon\Carbon;
@endphp
			<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">List of Patient</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admindashboard">Dashboard</a></li>
						
									<li class="breadcrumb-item active">Patient</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<div class="row">
						<div class="col-sm-12">
							<div class="card">
								<div class="card-body">
									<div class="table-responsive">
										<div class="table-responsive">
										<table class="datatable table table-hover table-center mb-0">
											<thead>
												<tr>
													<th>Patient ID</th>
													<th>Patient Name</th>
													<th>Age</th>
													<th>Address</th>
													<th>Phone</th>
													<th>Blood Group</th>
													
												</tr>
											</thead>
											<tbody>
												@if($patients)
												@foreach($patients as $patient)
												<tr>
													<td>#P00{{$patient->patient_id}}</td>
													<td>
														<h2 class="table-avatar">
															<a href="{{url('patientprofile' , $patient->patient_id)}}" class="avatar avatar-sm mr-2">
																@if(isset($patient->profile_img))
																<img class="avatar-img rounded-circle" src="{{asset('assets/patient_profile_images/' . $patient->profile_img)}}" alt="User Image">
															@else

																<img class="avatar-img rounded-circle" src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">


															@endif
															
															
															</a>
														@if(isset($patient->user_name))	<a href="{{url('patientprofile' , $patient->patient_id)}}">{{$patient->user_name}} </a> @else Not Mentioned yet @endif
														</h2>
													</td>
													@php
													$age=Carbon::parse($patient->date_of_birth)->age;
													@endphp
												<td>	@if(isset($patient->date_of_birth)){{$age}} @else Not Mentioned yet @endif</td>
												<td>	@if(isset($patient->address)){{$patient->address}} @else Not Mentioned yet @endif </td>
												<td>	@if(isset($patient->number)){{$patient->number}} @else Not Mentioned yet @endif </td>
												<td>	@if(isset($patient->blood_group)){{$patient->blood_group}} @else Not Mentioned yet @endif</td>
													
												</tr>
												@endforeach
												@endif
											</tbody>
										</table>
									</div>
									</div>
								</div>
							</div>
						</div>			
					</div>
					
				</div>			
			</div>
			<!-- /Page Wrapper -->
		
        </div>
		<!-- /Main Wrapper -->



















@endsection