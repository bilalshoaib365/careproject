@extends('layout.doctormaster')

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

		
						</div>
						<div class="col-md-7 col-lg-8 col-xl-9">
			<form action="{{ url('updateDoctorProfile', session()->get('doctorid')) }}" method="post" enctype="multipart/form-data">
	@csrf

	<!-- Basic Information -->
	<div class="card">
		<div class="card-body">
			<h4 class="card-title">Basic Information</h4>
			<div class="row form-row">
				<div class="col-md-12">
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

					<div class="form-group">
						<div class="change-avatar">
							<div class="profile-img">
								@if(isset($doctorData->	profile_img))
																<img src="{{ asset('assets/doctor_profile_images/' . $doctorData->profile_img) }}" alt="User Image">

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

				<div class="col-md-6">
					<div class="form-group">
						<label>Username <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="user_name" value="{{ $doctorData->user_name ?? '' }}">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>Email <span class="text-danger">*</span></label>
						<input type="email" class="form-control" name="email" value="{{ $doctorData->email ?? '' }}" readonly>
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
						<label>Phone Number</label>
						<input type="text" class="form-control" name="number" value="{{ $doctorData->number ?? '' }}">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>Gender</label>
						<select class="form-control select" name="gender">
							<option value="NULL">Select</option>
							<option value="male" @if(isset($doctorData->gender)) @if($doctorData->gender=='male') selected @endif @endif>Male</option>
							<option value="female" @if(isset($doctorData->gender)) @if($doctorData->gender=='female') selected @endif @endif>Female</option>
							<option value="other" @if(isset($doctorData->gender)) @if($doctorData->gender=='other') selected @endif @endif>Other</option>
						</select>
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group mb-0">
						<label>Date of Birth</label> 
						<input type="text" class="form-control" name="date_of_birth" value="{{ $doctorData->date_of_birth ?? '' }}">
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- /Basic Information -->
<!-- About Me --> <div class="card"> <div class="card-body"> <h4 class="card-title">About Me</h4> <div class="form-group mb-0"> <label>Biography</label> <textarea class="form-control" rows="5" name="about_doctor" >@if(isset($doctorData->about_doctor)) {{$doctorData->about_doctor}} @endif</textarea> </div> </div> </div> <!-- /About Me --> 
<!-- Clinic Info -->
<div class="card">
	<div class="card-body">
		<h4 class="card-title">Clinic Info</h4>

		<div class="row form-row">
			<div class="col-md-6">
				<div class="form-group">
					<label>Clinic Name</label>
					<input type="text" class="form-control" name="clinic_name" value="@if(isset($doctorData->clinic_name)) {{$doctorData->clinic_name}} @endif">
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label>Clinic Address</label>
					<input type="text" class="form-control" name="clinic_address" value="@if(isset($doctorData->clinic_address)) {{$doctorData->clinic_address}} @endif">
				</div>
			</div>
		</div>

		<div class="row form-row">
			<div class="col-md-12">
				<div class="form-group">
					<label>Clinic Image</label>

					<div class="upload-wrapper">
						@if(isset($doctorData->clinic_img))
							<div>
								<div class="label2">
									<label for="clinic_img">
										<div class="img">
											<img src="{{ asset('assets/doctor_clinic_images/' . $doctorData->clinic_img) }}" alt="Clinic Image">
										</div>
									</label>
								</div>
								<div class="input">
									<input type="file" name="clinic_img" id="clinic_img" title="Click To Change The Image">
								</div>
							</div>
						@else
							<div class="dropzone">
								<div class="label">
									<label for="clinic_img">Drop A File To Upload</label>
								</div>
								<div class="input">
									<input type="file" name="clinic_img" id="clinic_img">
								</div>
							</div>
						@endif
					</div>

				</div>
			</div>
		</div>
	</div>
</div>
<!-- /Clinic Info -->

	<!-- Contact Details -->
	<div class="card contact-card">
		<div class="card-body">
			<h4 class="card-title">Contact Details</h4>

			<div class="row form-row">
				<div class="col-md-6">
					<div class="form-group">
						<label>Address Line 1</label>
						<input type="text" class="form-control" name="address_line1" value="{{ $doctorData->address_line1 ?? '' }}">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>Address Line 2</label>
						<input type="text" class="form-control" name="address_line2" value="{{ $doctorData->address_line2 ?? '' }}">
					</div>
				</div>
			</div>

			<div class="row form-row">
				<div class="col-md-6">
					<div class="form-group">
						<label>City</label>
						<input type="text" class="form-control" name="city" value="{{ $doctorData->city ?? '' }}">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>State / Province</label>
						<input type="text" class="form-control" name="state" value="{{ $doctorData->state ?? '' }}">
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
						<label>Country</label>
						<input type="text" class="form-control" name="country" value="{{ $doctorData->country ?? '' }}">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>Postal Code</label>
						<input type="text" class="form-control" name="postal_code" value="{{ $doctorData->postal_code ?? '' }}">
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- /Contact Details -->

	<!-- Pricing -->
	<div class="card">
		<div class="card-body">
			<h4 class="card-title">Pricing</h4>

			<div class="form-group mb-0">
				<div id="pricing_select">
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="price_free" name="rating_option" class="custom-control-input" value="0" @if(isset($doctorData->price)) @if($doctorData->price == '0') checked @endif @endif>
						<label class="custom-control-label" for="price_free">Free</label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="price_custom" name="rating_option" class="custom-control-input" value="1" @if(isset($doctorData->price)) @if($doctorData->price != '0') checked @endif @endif>
						<label class="custom-control-label" for="price_custom">Custom Price (per hour in PKR)</label>
					</div>
				</div>
			</div>

			<div class="row custom_price_cont" id="custom_price_cont" style="display: none;">
				<div class="col-md-4">
					<input type="text" class="form-control" id="custom_rating_input" name="custom_rating_count" placeholder="20" value=" @if(isset($doctorData->price)) @if($doctorData->price != 'Rs 0'){{$doctorData->price}}   @endif @endif">
					<small class="form-text text-muted">Custom price you can add</small>
				</div>
			</div>

		</div>
	</div>
	<!-- /Pricing -->

							
							<!-- Services and Specialization -->
							<div class="card services-card">
								<div class="card-body">
									<h4 class="card-title">Services and Specialization</h4>
									<div class="form-group">
										<label>Services</label>
										<input type="text" data-role="tagsinput" class="input-tags form-control border-class" placeholder="Enter Services" name="services" value="@if(isset($doctorData->services)) {{$doctorData->services}} @endif" id="services">
										<small class="form-text text-muted">Note :Type to add new services, each separated by a comma.</small>
									</div> 
									<div class="form-group mb-0">
										<label>Specialization </label>
										<input class="input-tags form-control" type="text" data-role="tagsinput" placeholder="Enter Specialization" name="specialization" value="@if(isset($doctorData->specialization)) {{$doctorData->specialization}} @endif" id="specialist">
										<small class="form-text text-muted">Note :Type to add new specialization, each separated by a comma.</small>
									</div> 
								</div>              
							</div>
							<!-- /Services and Specialization -->
						 
							<!-- Education -->
							
							<div class="card">
								<div class="card-body">
									<h4 class="card-title">Education</h4>
									<div class="education-info">
										<div class="row form-row education-cont">
											<div class="col-12 col-md-10 col-lg-11">
												@if($doctorEducations && $doctorEducations->isNotEmpty())
@foreach($doctorEducations as $doctorEducation)
												<div class="row form-row">
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>Degree</label>
															<input type="text" class="form-control" name="degree" value="{{$doctorEducation->degree}}">
														</div> 
													</div>
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>College/Institute</label>
															<input type="text" class="form-control" name="college_institute_university" value="{{$doctorEducation->college_institute_university}}">
														</div> 
													</div>
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>Year of Completion</label>
															<input type="text" class="form-control" name="year_of_completion" value="{{$doctorEducation->year_of_completion}}">
														</div> 
													</div>
												</div>
	@endforeach




												
												@else
												<div class="row form-row">
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>Degree</label>
															<input type="text" class="form-control" name="degree" >
														</div> 
													</div>
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>College/Institute</label>
															<input type="text" class="form-control" name="college_institute_university" >
														</div> 
													</div>
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>Year of Completion</label>
															<input type="text" class="form-control" name="year_of_completion" >
														</div> 
													</div>
												</div>
											
												@endif
											</div>
										</div>
									</div>
									<div class="add-more">
										<a href="javascript:void(0);" class="add-education"><i class="fa fa-plus-circle"></i> Add More</a>
									</div>
								</div>
							</div>
							

							<!-- /Education -->
						
							<!-- Experience -->
							<div class="card">
								<div class="card-body">
									<h4 class="card-title">Experience</h4>
									<div class="experience-info">
										<div class="row form-row experience-cont">
											<div class="col-12 col-md-10 col-lg-11">
@if($doctorExperiences && $doctorExperiences->isNotEmpty())

@foreach($doctorExperiences as $doctorExperience)
<div class="row form-row">
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>Hospital Name</label>
															<input type="text" class="form-control" name="hospital_name" value="{{$doctorExperience->hospital_name}}">
														</div> 
													</div>
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>From</label>
															<input type="text" class="form-control" name="from" value="{{$doctorExperience->from}}">
														</div> 
													</div>
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>To</label>
															<input type="text" class="form-control" name="to" value="{{$doctorExperience->to}}">
														</div> 
													</div>
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>Designation</label>
															<input type="text" class="form-control" name="designation" value="{{$doctorExperience->designation}}">
														</div> 
													</div>
												</div>

@endforeach


@else

												<div class="row form-row">
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>Hospital Name</label>
															<input type="text" class="form-control" name="hospital_name">
														</div> 
													</div>
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>From</label>
															<input type="text" class="form-control" name="from">
														</div> 
													</div>
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>To</label>
															<input type="text" class="form-control" name="to">
														</div> 
													</div>
													<div class="col-12 col-md-6 col-lg-4">
														<div class="form-group">
															<label>Designation</label>
															<input type="text" class="form-control" name="designation">
														</div> 
													</div>
												</div>
@endif


												
											
											
											
											
											</div>
										</div>
									</div>
									<div class="add-more">
										<a href="javascript:void(0);" class="add-experience"><i class="fa fa-plus-circle"></i> Add More</a>
									</div>
								</div>
							</div>
							<!-- /Experience -->
							
							<!-- Awards -->
							<div class="card">
								<div class="card-body">
									<h4 class="card-title">Awards</h4>
									<div class="awards-info">


									@if($doctorAwards && $doctorAwards->isNotEmpty())
@foreach($doctorAwards as $doctorAward)
<div class="row form-row awards-cont">
											<div class="col-12 col-md-5">
												<div class="form-group">
													<label>Awards</label>
													<input type="text" class="form-control" name="awards" value="{{$doctorAward->awards}}">
												</div> 
											</div>
											<div class="col-12 col-md-5">
												<div class="form-group">
													<label>Year</label>
													<input type="text" class="form-control" name="year" value="{{$doctorAward->year}}">
												</div> 
											</div>
										</div>

@endforeach

									@else

		<div class="row form-row awards-cont">
											<div class="col-12 col-md-5">
												<div class="form-group">
													<label>Awards</label>
													<input type="text" class="form-control" name="awards">
												</div> 
											</div>
											<div class="col-12 col-md-5">
												<div class="form-group">
													<label>Year</label>
													<input type="text" class="form-control" name="year">
												</div> 
											</div>
										</div>
									@endif
								
									
									
									
									</div>
									<div class="add-more">
										<a href="javascript:void(0);" class="add-award"><i class="fa fa-plus-circle"></i> Add More</a>
									</div>
								</div>
							</div>
							<!-- /Awards -->
							
							
							
							
						
							<div class="submit-section submit-btn-bottom">
								<button type="submit" class="btn btn-primary submit-btn">Save Changes</button>
							</div>
								</form>
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->

		
	






@endsection