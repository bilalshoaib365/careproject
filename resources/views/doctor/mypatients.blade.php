@extends('layout.doctormaster')

@section('breadcrumb')
@php
use App\Models\patient_profile_data;
use Carbon\Carbon;
@endphp
	<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/">Home</a></li>
                                    		
									<li class="breadcrumb-item active" aria-current="page">My Patients</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">My Patients</h2>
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
						
							<div class="row row-grid">
								@if($patients)
								@foreach($patients as $patient)
								@php
								$patientExtraData=patient_profile_data::where('patient_id',$patient->patient_id)->first();
@endphp
								<div class="col-md-6 col-lg-4 col-xl-3">
									<div class="card widget-profile pat-widget-profile">
										<div class="card-body">
											<div class="pro-widget-content">
												<div class="profile-info-widget">
													<a href="{{url('patientprofile' , $patient->patient_id)}}`" class="booking-doc-img">
														@if($patientExtraData && isset($patientExtraData->profile_img))
														<img src="{{asset('assets/patient_profile_images/' . $patientExtraData->profile_img)}}" alt="User Image">
												@else
<img src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">
												@endif
												
													</a>
													<div class="profile-det-info">
														<h3><a href="{{url('patientprofile' , $patient->patient_id)}}">{{$patient->first_name . ' ' . $patient->last_name}}</a></h3>
														
														<div class="patient-details">
														@if($patientExtraData)	<h5><b>Patient ID :</b>{{' #P00' .  $patientExtraData->patient_id}}</h5>@endif
															<h5 class="mb-0"><i class="fas fa-map-marker-alt"></i>{{$patient->address}}</h5>
														</div>
													</div>
												</div>
											</div>
											<div class="patient-info">
												<ul>
													@php
													if($patientExtraData)
$age=Carbon::parse($patientExtraData->date_of_birth)->age;

													@endphp
				<li>Phone <span>{{$patient->number}}</span></li>
												@if($patientExtraData && isset($patientExtraData->date_of_birth))<li>Age <span>{{$age}} Years</span></li>@endif
							@if($patientExtraData && isset($patientExtraData->gender))<li>Gender <span> {{$patientExtraData->gender}}</span></li>@endif

														@if($patientExtraData && isset($patientExtraData->blood_group))<li>Blood Group <span>{{$patientExtraData->blood_group}}</span></li>@endif
												</ul>
											</div>
										</div>
									</div>
								</div>
								@endforeach
							@endif
								
							
						
								
							</div>

						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->


@endsection
