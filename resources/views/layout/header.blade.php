<!DOCTYPE html> 
<html lang="en">
	

<head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
		<title>	@if(isset($websiteSettings)) {{$websiteSettings->website_name}}	 @else CARE @endif
</title>
		
		<!-- Favicons -->
		<link type="image/x-icon" href="{{asset('assets/img/favicon.png')}}" rel="icon">
		
		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
		
		<!-- Fontawesome CSS -->
		<link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/fontawesome.min.css')}}">
		<link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/all.min.css')}}">
	
		<!-- Main CSS -->
		<link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
		
		<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->
	
	</head>
	<body>

		<!-- Main Wrapper -->
		<div class="main-wrapper">
		
			<!-- Header -->
			<header class="header">
				<nav class="navbar navbar-expand-lg header-nav">
					<div class="navbar-header">
						<a id="mobile_btn" href="javascript:void(0);">
							<span class="bar-icon">
								<span></span>
								<span></span>
								<span></span>
							</span>
						</a>
						<a href="/" class="navbar-brand logo">
								<h1 >							@if(isset($websiteSettings)) {{$websiteSettings->website_name}}	 @else CARE @endif	</h1>
	
						</a>
					</div>
					<div class="main-menu-wrapper">
						<div class="menu-header">
							<a href="/" class="menu-logo">
								<h1 >							@if(isset($websiteSettings)) {{$websiteSettings->website_name}}	 @else CARE @endif	</h1>
							</a>
								<a id="menu_close" class="menu-close" href="javascript:void(0);">
								<i class="fas fa-times"></i>
							</a>
						</div>
							 <ul class="main-nav">
								<li class="nav-item d-lg-none @if(Request::is('/')) active @endif">
		<a class="nav-link" href="/">Home</a>
	</li>


	@if(session()->has('userid') || session()->has('doctorid'))
		<!-- User Menu -->
						<li class="nav-item dropdown d-lg-none has-arrow logged-item">
							<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
								<span class="user-img">
										@if(session()->get('doctorid'))
										@if(isset($doctorData->profile_img))
										<img src="{{asset('assets/doctor_profile_images/' . $doctorData->profile_img)}}" alt="User Image" class="avatar-img rounded-circle">
									


										
										
										@else
										<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image" class="avatar-img rounded-circle">

									
									
									@endif
									@endif

	@if(session()->get('userid'))
		@if(isset($patientData->profile_img))
<img src="{{asset('assets/patient_profile_images/' . $patientData->profile_img)}}" alt="User Image" class="avatar-img rounded-circle">
									
						@else
<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image" class="avatar-img rounded-circle">


						@endif
								

									@endif
								</span>
							</a>
							<div class="dropdown-menu dropdown-menu-right">
								<div class="user-header">
									<div class="avatar avatar-sm">
										@if(session()->get('doctorid'))
										@if(isset($doctorData->profile_img))
										<img src="{{asset('assets/doctor_profile_images/' . $doctorData->profile_img)}}" alt="User Image" class="avatar-img rounded-circle">
										@else
										<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image" class="avatar-img rounded-circle">

										@endif

									
		
									@endif

									@if(session()->get('userid'))
										@if(isset($patientData->profile_img))
										<img src="{{asset('assets/patient_profile_images/' . $patientData->profile_img)}}" alt="User Image" class="avatar-img rounded-circle">
										@else
										<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image" class="avatar-img rounded-circle">

										@endif

									
									@endif
									
									</div>
									<div class="user-text">
										<h6>{{session()->get('username')}}</h6>
										<p class="text-muted mb-0">{{session()->get('userrole')}}</p>
									</div>
								</div>
								@if(session()->has('doctorid'))
								<a class="dropdown-item" href="doctordashboard">Dashboard</a>
								<a class="dropdown-item" href="{{url('doctorprofilesettings' , session()->get('doctorid'))}}">Profile Settings</a>
								
								@else
																<a class="dropdown-item" href="patientdashboard">Dashboard</a>
								<a class="dropdown-item" href="profilesettings">Profile Settings</a>

								@endif
								<a class="dropdown-item" href="logout">Logout</a>
							</div>
						</li>
						<!-- /User Menu -->				
@else
<li class="nav-item d-lg-none @if(Request::is('login')) active @endif">
		<a class="nav-link" href="login">Login</a>
	</li>
	<li class="nav-item d-lg-none @if(Request::is('register')) active @endif">
		<a class="nav-link" href="register">Signup</a>
	</li>
	@endif
	
</ul>
					</div>		 
					<ul class="nav header-navbar-rht">
						<li class="nav-item contact-item">
							<div class="header-contact-img">
								<i class="far fa-hospital"></i>							
							</div>
							<div class="header-contact-detail">
								<p class="contact-header">Contact</p>
								<p class="contact-info-header"> 
									@if(isset($websiteSettings)) {{$websiteSettings->Hospital_contact_number}}	 @else 13153695943 @endif	</p>
							</div>
						</li>
						
	@if(session()->has('userid') || session()->has('doctorid'))
	<!-- User Menu -->
						<li class="nav-item dropdown has-arrow logged-item">
							<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
								<span class="user-img">
										@if(session()->get('doctorid'))
										@if(isset($doctorData->profile_img))
										<img src="{{asset('assets/doctor_profile_images/' . $doctorData->profile_img)}}" alt="User Image" class="avatar-img rounded-circle">
										@else
										<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image" class="avatar-img rounded-circle">

										@endif

									

									@endif
									@if(session()->get('userid'))
										@if(isset($patientData->profile_img))
										<img src="{{asset('assets/patient_profile_images/' . $patientData->profile_img)}}" alt="User Image" class="avatar-img rounded-circle">
										@else
										<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image" class="avatar-img rounded-circle">

										@endif

									

									@endif
								</span>
							</a>
							<div class="dropdown-menu dropdown-menu-right">
								<div class="user-header">
									<div class="avatar avatar-sm">
										@if(session()->get('doctorid'))
										@if(isset($doctorData->profile_img))
										<img src="{{asset('assets/doctor_profile_images/' . $doctorData->profile_img)}}" alt="User Image" class="avatar-img rounded-circle">
										@else
										<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image" class="avatar-img rounded-circle">

										@endif

									
									@endif
									@if(session()->get('userid'))
										@if(isset($patientData->profile_img))
										<img src="{{asset('assets/patient_profile_images/' . $patientData->profile_img)}}" alt="User Image" class="avatar-img rounded-circle">
										@else
										<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image" class="avatar-img rounded-circle">

										@endif

									
									@endif
									</div>
									<div class="user-text">
										<h6>{{session()->get('username')}}</h6>
										<p class="text-muted mb-0">{{session()->get('userrole')}}</p>
									</div>
								</div>
								<a class="dropdown-item" href="@if(session()->has('userid')){{url('patientdashboard')}} @elseif(session()->has('doctorid')) {{url('doctordashboard')}} @endif">Dashboard</a>
								<a class="dropdown-item" href="@if(session()->has('userid')) {{url('profilesettings')}} @elseif(session()->has('doctorid')) {{url('doctorprofilesettings' , session()->get('doctorid'))}} @endif">Profile Settings</a>
								<a class="dropdown-item" href="{{url('logout')}}">Logout</a>
							</div>
						</li>
						<!-- /User Menu -->
	@else
						<li class="nav-item">
							<a class="nav-link header-login" href="login">login / Signup </a>
						</li>


						@endif
					</ul>
				</nav>
			</header>
			<!-- /Header -->