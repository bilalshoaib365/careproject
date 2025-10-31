@extends('layout.admin.adminmaster')

@section('admincontent')

<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">
					
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col">
								<h3 class="page-title">Profile</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admindashboard">Dashboard</a></li>
									<li class="breadcrumb-item active">Profile</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<div class="row">
						<div class="col-md-12">
							@if(session()->has('success2'))
<p class="alert alert-success">{{session()->get('success2')}}</p>
							@endif
							@if(session()->has('danger2'))
<p class="alert alert-danger">{{session()->get('danger2')}}</p>
							@endif
							<div class="profile-header">
								<div class="row align-items-center">
									<div class="col-auto profile-image">
										<a href="#">
										@if(isset($adminData->profile_img))

											<img class="rounded-circle" alt="User Image" src="{{asset('adminassets/assets/admin_profile_images/' . $adminData->profile_img)}}">


										@else
											<img class="rounded-circle" alt="User Image" src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}">


										@endif
										</a>
									</div>
									<div class="col ml-md-n2 profile-user-info">
										<h4 class="user-name mb-0">@if(isset($adminData)){{$adminData->full_name}} @endif</h4>
										<h6 class="text-muted">@if(isset($adminData)){{$adminData->email}} @endif</h6>
										@if(isset($adminData->country) && isset($adminData->state))<div class="user-Location"><i class="fa fa-map-marker"></i>{{$adminData->state . ',' .$adminData->country}}</div> @endif
										
										@if(isset($adminData->about_admin))
										<div class="about-text">
{{$adminData->about_admin}}

																				</div>
										 @endif

									</div>
									
								</div>
							</div>
							<div class="profile-menu">
								<ul class="nav nav-tabs nav-tabs-solid">
									<li class="nav-item">
										<a class="nav-link active" data-toggle="tab" href="#per_details_tab">About</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" data-toggle="tab" href="#password_tab">Password</a>
									</li>
								</ul>
							</div>	
							<div class="tab-content profile-tab-cont">
								
								<!-- Personal Details Tab -->
								<div class="tab-pane fade show active" id="per_details_tab">
								
									<!-- Personal Details -->
									<div class="row">
										<div class="col-lg-12">
											<div class="card">
												<div class="card-body">
													<h5 class="card-title d-flex justify-content-between">
														<span>Personal Details</span> 
														<a class="edit-link" data-toggle="modal" href="#edit_personal_details"><i class="fa fa-edit mr-1"></i>Edit</a>
													</h5>
													<div class="row">
														<p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Name</p>
														<p class="col-sm-10">@if(isset($adminData)){{$adminData->full_name}} @endif</p>
													</div>
													@if(isset($adminData->date_of_birth))
													<div class="row">
														<p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Date of Birth</p>
														<p class="col-sm-10">{{$adminData->date_of_birth}}</p>
													</div>
													 @endif
													<div class="row">
														<p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Email ID</p>
														<p class="col-sm-10">@if(isset($adminData)){{$adminData->email}} @endif</p>
													</div>
													<div class="row">
														<p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Mobile</p>
														<p class="col-sm-10">@if(isset($adminData)){{$adminData->number}} @endif</p>
													</div>
													@if(isset($adminData->address))
													<div class="row">
														<p class="col-sm-2 text-muted text-sm-right mb-0">Address</p>
														<p class="col-sm-10 mb-0">{{$adminData->address}} ,<br>
														{{$adminData->city}} ,<br>
														{{$adminData->state}}  - {{$adminData->zip_code}} ,<br>
														{{$adminData->country}} .</p>
														
													</div>
													@endif
												</div>
											</div>
											
											<!-- Edit Details Modal -->
											<div class="modal fade" id="edit_personal_details" aria-hidden="true" role="dialog">
												<div class="modal-dialog modal-dialog-centered" role="document" >
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Personal Details</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
															<form method="post" action="@if(isset($adminData->id)){{url('updateAdminProfile' , $adminData->id)}} @endif" enctype="multipart/form-data"> 
																@csrf
																<div class="row form-row">
																	<div class="col-12 ">
																		<div class="form-group">
																			<label>Full Name</label>
																			<input type="text" name="full_name" class="form-control" value="@if(isset($adminData->full_name)) {{$adminData->full_name}} @endif">
																		</div>
																	</div>
																	@error('full_name')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
																	
																	<div class="col-12">
																		<div class="form-group">
																			<label>Date of Birth</label>
																			<div class="cal-icon">
																				<input type="text" name="date_of_birth" class="form-control" value="@if(isset($adminData->date_of_birth)) {{$adminData->date_of_birth}} @endif">
																			</div>
																		</div>
																	</div>
																		@error('date_of_birth')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
                                                                    <div class="col-12">
																		<div class="form-group">
																			<label>Profile Image</label>
																		
																				<input type="file" class="form-control" name="profile_img" >
																		
																		</div>
																	</div>
																		@error('profile_img')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
																	<div class="col-12 col-sm-6">
																		<div class="form-group">
																			<label>Email ID</label>
																			<input type="email" name="email" class="form-control" value="@if(isset($adminData->email)) {{$adminData->email}} @endif" readonly>
																		</div>
																	</div>
																		@error('email')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
																	<div class="col-12 col-sm-6">
																		<div class="form-group">
																			<label>Mobile</label>
																			<input type="text" name="number" value="@if(isset($adminData->number)) {{$adminData->number}} @endif" class="form-control">
																		</div>
																	</div>
																		@error('number')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
                                                                    <div class="col-12 ">
																		<div class="form-group">
																			<label>About</label>
																			<input type="text" name="about_admin" value="@if(isset($adminData->about_admin)) {{$adminData->about_admin}} @endif" class="form-control">
																		</div>
																	</div>
																		@error('about_admin')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
																	<div class="col-12">
																		<h5 class="form-title"><span>Address</span></h5>
																	</div>
																	<div class="col-12">
																		<div class="form-group">
																		<label>Address</label>
																			<input type="text" name="address" class="form-control" value="@if(isset($adminData->address)) {{$adminData->address}} @endif">
																		</div>
																	</div>
																		@error('address')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
																	<div class="col-12 col-sm-6">
																		<div class="form-group">
																			<label>City</label>
																			<input type="text" name="city" class="form-control" value="@if(isset($adminData->city)) {{$adminData->city}} @endif">
																		</div>
																	</div>
																		@error('city')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
																	<div class="col-12 col-sm-6">
																		<div class="form-group">
																			<label>State</label>
																			<input type="text" name="state" class="form-control" value="@if(isset($adminData->state)) {{$adminData->state}} @endif">
																		</div>
																	</div>
																		@error('state')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
																	<div class="col-12 col-sm-6">
																		<div class="form-group">
																			<label>Zip Code</label>
																			<input type="text" name="zip_code" class="form-control" value="@if(isset($adminData->zip_code)) {{$adminData->zip_code}} @endif">
																		</div>
																	</div>
																		@error('zip_code')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
																	<div class="col-12 col-sm-6">
																		<div class="form-group">
																			<label>Country</label>
																			<input type="text"  name="country" class="form-control" value="@if(isset($adminData->country)) {{$adminData->country}} @endif">
																		</div>
																	</div>
																		@error('country')
																	<p class="alert alert-warning">{{$message}}</p>


																	@enderror
																</div>
																<button type="submit" class="btn btn-primary btn-block">Save Changes</button>
															</form>
														</div>
													</div>
												</div>
											</div>
											<!-- /Edit Details Modal -->
											
										</div>

									
									</div>
									<!-- /Personal Details -->

								</div>
								<!-- /Personal Details Tab -->
								
								<!-- Change Password Tab -->
								<div id="password_tab" class="tab-pane fade">
								
									<div class="card">
										<div class="card-body">
											<h5 class="card-title">Change Password</h5>
											
											<div class="row">
												<div class="col-md-10 col-lg-6">
													@if(session()->has('success'))
											<p class="alert alert-success">{{session()->get('success')}}</p>

											@endif
											@if(session()->has('danger'))
											<p class="alert alert-danger">{{session()->get('danger')}}</p>

											@endif
													<form method="post" action="{{url('adminchangepassword' , session()->get('adminid'))}}">
														@csrf
														<div class="form-group">
															<label>Old Password</label>
															<input type="password" class="form-control" name="old_password">
														</div>
														@error('old_password')
														<p class="alert alert-warning">{{$message}}</p>

														@enderror
														<div class="form-group">
															<label>New Password</label>
															<input type="password" class="form-control" name="new_password">
														</div>
																@error('new_password')
														<p class="alert alert-warning">{{$message}}</p>

														@enderror
														<div class="form-group">
															<label>Confirm Password</label>
															<input type="password" class="form-control" name="confirm_password">
														</div>
																@error('confirm_password')
														<p class="alert alert-warning">{{$message}}</p>

														@enderror
														<button class="btn btn-primary" type="submit">Save Changes</button>
													</form>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!-- /Change Password Tab -->
								
							</div>
						</div>
					</div>
				
				</div>			
			</div>
			<!-- /Page Wrapper -->
		
        </div>
		<!-- /Main Wrapper -->






















@endsection