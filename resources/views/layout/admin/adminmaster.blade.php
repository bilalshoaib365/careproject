	
    
    @extends('layout.admin.adminlinks')
		@section('content')



<!-- Main Wrapper -->
        <div class="main-wrapper">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
			<!-- Header -->
            <div class="header ">
			
				<!-- Logo -->
                <div class="header-left d-flex justify-content-center align-items-center">
                    <a href="admindashboard" class="logo">
								<h1 class="text-dark">	@if(isset($websiteSettings)) {{$websiteSettings->website_name}}	 @else CARE @endif	</h1>
					</a>
					<a href="admindashboard" class="logo logo-small">
								<h1 class="text-dark">@if(isset($websiteSettings)) {{$websiteSettings->website_name}}	 @else CARE @endif	</h1>
					</a>
                </div>
				<!-- /Logo -->
				
			
				
				<div class="top-nav-search   ">
					<form>
						<input type="text" class="form-control" placeholder="Search here">
						<button class="btn" type="submit"><i class="fa fa-search"></i></button>
					</form>
				</div>
				
				<!-- Mobile Menu Toggle -->
				<a class="mobile_btn" id="mobile_btn">
					<i class="fa fa-bars"></i>
				</a>
				<!-- /Mobile Menu Toggle -->
				
				<!-- Header Right Menu -->
				<ul class="nav user-menu">

					
					<!-- User Menu -->
					<li class="nav-item dropdown has-arrow">
						<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
									@if(isset($adminData->profile_img))
							<span class="user-img"><img class="rounded-circle" src="{{asset('adminassets/assets/admin_profile_images/' . $adminData->profile_img)}}" width="31" alt="Ryan Taylor"></span>
	@else
							<span class="user-img"><img class="rounded-circle" src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" width="31" alt="Ryan Taylor"></span>

	@endif
						</a>
						<div class="dropdown-menu">
							<div class="user-header">
								<div class="avatar avatar-sm">
										@if(isset($adminData->profile_img))
									<img src="{{asset('adminassets/assets/admin_profile_images/' . $adminData->profile_img)}}" alt="User Image" class="avatar-img rounded-circle">
								@else
														<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image" class="avatar-img rounded-circle">
			
									@endif
								
								</div>
								<div class="user-text">
								@if(session()->has('adminid'))	<h6>{{session()->get('adminname')}}</h6>	<p class="text-muted mb-0">Administrator</p> @endif
								
								</div>
							</div>
							<a class="dropdown-item" href="{{url('adminprofile' , session()->has('adminid'))}}">My Profile</a>
							<a class="dropdown-item" href="{{url('adminprofilesettings')}}">Settings</a>
							<a class="dropdown-item" href="{{url('logout')}}">Logout</a>
						</div>
					</li>
					<!-- /User Menu -->
					
				</ul>
				<!-- /Header Right Menu -->
				
            </div>
			<!-- /Header -->
			
			<!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-inner slimscroll">
					<div id="sidebar-menu" class="sidebar-menu">
						<ul>
	
							<li  class="@if(Request::is('admindashboard')) active @endif"> 
								<a href="{{url('admindashboard')}}"><i class="fe fe-home "></i> <span>Dashboard</span></a>
							</li>
							<li class="@if(Request::is('appointmentlist')) active @endif"> 
								<a href="{{url('appointmentlist')}}"><i class="fe fe-layout"></i> <span>Appointments</span></a>
							</li>
							<li class="@if(Request::is('specialities')) active @endif"> 
								<a href="{{url('specialities')}}"><i class="fe fe-users"></i> <span>Specialities</span></a>
							</li>
							<li class="@if(Request::is('doctorlist')) active @endif"> 
								<a href="{{url('doctorlist')}}"><i class="fe fe-user-plus"></i> <span>Doctors</span></a>
							</li>
							<li class="@if(Request::is('patientlist')) active @endif"> 
								<a href="{{url('patientlist')}}"><i class="fe fe-user"></i> <span>Patients</span></a>
							</li>
							<li class="@if(Request::is('reviewslist')) active @endif"> 
								<a href="{{url('reviewslist')}}"><i class="fe fe-star-o"></i> <span>Reviews</span></a>
							</li>
							
							<li class="@if(Request::is('adminprofilesettings')) active @endif"> 
								<a href="{{url('adminprofilesettings')}}"><i class="fe fe-vector"></i> <span>Settings</span></a>
							</li>
							
						
							<li class="@if(Request::is('adminprofile')) active @endif"> 
								<a href="{{url('adminprofile')}}"><i class="fe fe-user-plus"></i> <span>Profile</span></a>
							</li>
								<li > 
								<a href="{{url('logout')}}"><i class="fe fe-user-plus"></i> <span>Logout</span></a>
							</li>
							
								
						
						</ul>
					</div>
                </div>
            </div>
			<!-- /Sidebar -->
			

@yield('admincontent')



























        @endsection


		