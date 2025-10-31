@extends('layout.patientmaster')

@section('breadcrumb')


			<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Profile Settings</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Profile Settings</h2>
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
								<div class="card-body">
									@if(session()->has('success'))
						<p class="alert alert-success">{{ session()->get('success') }}</p>
					@endif
					@if(session()->has('danger'))
						<p class="alert alert-danger">{{ session()->get('danger') }}</p>
					@endif
					@if($errors->any())
						<div class="alert alert-danger">
							<ul>
								@foreach($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif
									<!-- Profile Settings Form -->
									<form method="post" action="{{url('updatePatientProfile' , $patientData->patient_id)}}" enctype="multipart/form-data">
									@csrf
									<div class="row form-row">
											<div class="col-12 col-md-12">
												<div class="form-group">
													<div class="change-avatar">
														<div class="profile-img">
															@if($patientData && isset($patientData->profile_img))
															<img src="{{asset('assets/patient_profile_images/' . $patientData->profile_img)}}" alt="User Image">
															@else
																				<img src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">


															@endif
														</div>
														<div class="upload-img">
															<div class="change-photo-btn">
																<span><i class="fa fa-upload"></i> Upload Photo</span>
																<input type="file" class="upload" name="profile_img">
															</div>
															<small class="form-text text-muted">Allowed JPG, GIF or PNG. Max size of 2MB</small>
														</div>
													</div>
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>User Name</label>
													<input type="text" class="form-control" value="@if($patientData && isset($patientData->user_name)) {{$patientData->user_name}} @endif" name="user_name">
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>First Name</label>
													<input type="text" class="form-control" value="@if($patientData && isset($patientData->first_name)) {{$patientData->first_name}} @endif" name="first_name">
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>Last Name</label>
													<input type="text" class="form-control" value="@if($patientData && isset($patientData->last_name)) {{$patientData->last_name}} @endif" name="last_name">
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>Date of Birth</label>
													<div class="cal-icon">
														<input type="text" class="form-control datetimepicker" value="@if($patientData && isset($patientData->date_of_birth)) {{$patientData->date_of_birth}} @endif" name="date_of_birth">
													</div>
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>Blood Group</label>
													<select class="form-control select" name="blood_group">
								<option value="" >-</option>

														<option value="A-" @if($patientData && isset($patientData->blood_group)) @if($patientData->blood_group=='A-') selected @endif @endif >A-</option>
														<option value="A+" @if($patientData && isset($patientData->blood_group)) @if($patientData->blood_group=='A+') selected @endif @endif>A+</option>
														<option value="B-" @if($patientData && isset($patientData->blood_group)) @if($patientData->blood_group=='B-') selected @endif @endif>B-</option>
														<option value="B+" @if($patientData && isset($patientData->blood_group)) @if($patientData->blood_group=='B+') selected @endif @endif>B+</option>
														<option value="AB-" @if($patientData && isset($patientData->blood_group)) @if($patientData->blood_group=='AB-') selected @endif @endif>AB-</option>
														<option value="AB+" @if($patientData && isset($patientData->blood_group)) @if($patientData->blood_group=='AB+') selected @endif @endif>AB+</option>
														<option value="O-" @if($patientData && isset($patientData->blood_group)) @if($patientData->blood_group=='O-') selected @endif @endif>O-</option>
														<option value="O+" @if($patientData && isset($patientData->blood_group)) @if($patientData->blood_group=='O+') selected @endif @endif>O+</option>
													</select>
												</div>
											</div>
												<div class="col-12 col-md-6">
												<div class="form-group">
													<label>Gender</label>
													<select class="form-control select" name="gender">
																	<option value="">Select</option>
														<option value="male" @if($patientData && isset($patientData->gender)) @if($patientData->gender=='male') selected @endif @endif>Male</option>
														<option value="female"  @if($patientData && isset($patientData->gender)) @if($patientData->gender=='female') selected @endif @endif>Female</option>
														<option value="other" @if($patientData && isset($patientData->gender)) @if($patientData->gender=='other') selected @endif @endif>Other</option>
														
													</select>
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>Email ID</label>
													<input type="email" class="form-control" readonly value="@if($patientData && isset($patientData->email)) {{$patientData->email}} @endif"  name="email">
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>Mobile</label>
													<input type="text" value="@if($patientData && isset($patientData->number)) {{$patientData->number}} @endif" class="form-control" name="number">
												</div>
											</div>
											<div class="col-12">
												<div class="form-group">
												<label>Address</label>
													<input type="text" class="form-control" value="@if($patientData && isset($patientData->address)) {{$patientData->address}} @endif" name="address">
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>City</label>
													<input type="text" class="form-control" value="@if($patientData && isset($patientData->city)) {{$patientData->city}} @endif" name="city">
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>State</label>
													<input type="text" class="form-control" value="@if($patientData && isset($patientData->state)) {{$patientData->state}} @endif" name="state">
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>Zip Code</label>
													<input type="text" class="form-control" value="@if($patientData && isset($patientData->zip_code)) {{$patientData->zip_code}} @endif" name="zip_code">
												</div>
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>Country</label>
													<input type="text" class="form-control" value="@if($patientData && isset($patientData->country)) {{$patientData->country}} @endif" name="country">
												</div>
											</div>
										</div>
										<div class="submit-section">
											<button type="submit" class="btn btn-primary submit-btn">Save Changes</button>
										</div>
									</form>
									<!-- /Profile Settings Form -->
									
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>		
			<!-- /Page Content -->








          @endsection