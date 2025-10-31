@include('layout.patientmenu')

@yield('breadcrumb')
@php

use Illuminate\Support\Str;

@endphp
		<div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">
			<!-- Profile Sidebar -->
							<div class="profile-sidebar">
								<div class="widget-profile pro-widget-content">
									<div class="profile-info-widget">
										<a href="#" class="booking-doc-img">
@if(isset($doctorData->	profile_img))
																<img src="{{ asset('assets/doctor_profile_images/' . $doctorData->profile_img) }}" alt="User Image">

								@else
							<img src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">



								@endif										</a>
										<div class="profile-det-info">
											@if(session()->has('doctorid'))

<h3>
				Dr {{session()->get('username')}}							</h3>

											@endif
									
									<div class="patient-details">
									@if(isset($doctorData->specialization))

											
												<h5 class="mb-0">{{Str::ucfirst($doctorData->specialization)}}</h5>
											
@else

<h5 class="mb-0">No specialization mentioned yet</h5>

											@endif
											</div>
										</div>
									</div>
								</div>
								<div class="dashboard-widget">
									<nav class="dashboard-menu">
										<ul>
											<li class="@if(Request::is('doctordashboard')) active @endif">
												<a href="{{url('doctordashboard')}}">
													<i class="fas fa-columns"></i>
													<span>Dashboard</span>
												</a>
											</li>
											<li class="@if(Request::is('appointments')) active @endif">
												<a href="{{url('appointments')}}">
													<i class="fas fa-calendar-check"></i>
													<span>Appointments</span>
												</a>
											</li>
											<li class="@if(Request::is('mypatients')) active @endif">
												<a href="{{url('mypatients')}}">
													<i class="fas fa-user-injured"></i>
													<span>My Patients</span>
												</a>
											</li>
											<li class="@if(Request::is('scheduletimings')) active @endif">
												<a href="{{url('scheduletimings')}}">
													<i class="fas fa-hourglass-start"></i>
													<span>Schedule Timings</span>
												</a>
											</li>
											
											<li class="@if(Request::is('reviews')) active @endif">
												<a href="{{url('reviews')}}">
													<i class="fas fa-star"></i>
													<span>Reviews</span>
												</a>
											</li>
											
											<li class="@if(Request::is('doctorprofilesettings')) active @endif">
												<a href="{{url('doctorprofilesettings' , session()->get('doctorid'))}}">
													<i class="fas fa-user-cog"></i>
													<span>Profile Settings</span>
												</a>
											</li>
											
											<li class="@if(Request::is('doctorchangepassword')) active @endif">
												<a href="{{url('doctorchangepassword')}}">
													<i class="fas fa-lock"></i>
													<span>Change Password</span>
												</a>
											</li>
											<li>
												<a href="{{url('logout')}}">
													<i class="fas fa-sign-out-alt"></i>
													<span>Logout</span>
												</a>
											</li>
										</ul>
									</nav>
								</div>
							</div>
							<!-- /Profile Sidebar -->











   @yield('content')


						
@include('layout.footer')