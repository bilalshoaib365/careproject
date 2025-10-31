@include('layout.patientmenu')

@yield('breadcrumb')
				<div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">
		<!-- Profile Sidebar -->
		
							<div class="profile-sidebar">
								<div class="widget-profile pro-widget-content">
									<div class="profile-info-widget">
										<a href="#" class="booking-doc-img">
											@if($patientData && isset($patientData->profile_img))
															<img src="{{asset('assets/patient_profile_images/' . $patientData->profile_img)}}" alt="User Image">
											@else
																				<img src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">

											@endif
										</a>
										<div class="profile-det-info">
											<h3>{{session()->get('username')}}</h3>
											<div class="patient-details">
											@if($patientData && isset($patientData->date_of_birth))	<h5><i class="fas fa-birthday-cake"></i>  {{ \Carbon\Carbon::parse($patientData->date_of_birth)->format('Y-m-d') }} , 
    {{ \Carbon\Carbon::parse($patientData->date_of_birth)->age }} Years </h5> @endif
												@if($patientData && isset($patientData->city)  && isset($patientData->country))<h5 class="mb-0"><i class="fas fa-map-marker-alt"></i>{{$patientData->city . ' , ' . $patientData->country}} </h5> @endif
											</div>
										</div>
									</div>
								</div>
								<div class="dashboard-widget">
									<nav class="dashboard-menu">
										<ul>
											<li class=" @if(Request::is('patientdashboard')) active @endif">
												<a href="patientdashboard">
													<i class="fas fa-columns"></i>
													<span>Dashboard</span>
												</a>
											</li>
											<li  class=" @if(Request::is('favorities')) active @endif">
												<a href="favorities">
													<i class="fas fa-bookmark"></i>
													<span>Favourites</span>
												</a>
											</li>
											
											<li class=" @if(Request::is('profilesettings')) active @endif">
												<a href="profilesettings">
													<i class="fas fa-user-cog"></i>
													<span>Profile Settings</span>
												</a>
											</li>
											<li class=" @if(Request::is('changepassword')) active @endif">
												<a href="changepassword">
													<i class="fas fa-lock"></i>
													<span>Change Password</span>
												</a>
											</li>
											<li>
												<a href="
												logout">
													<i class="fas fa-sign-out-alt"></i>
													<span>Logout</span>
												</a>
											</li>
										</ul>
									</nav>
								</div>

							</div>
						</div>
						<!-- / Profile Sidebar -->


                        @yield('content')


						
@include('layout.footer')