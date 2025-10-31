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
									<li class="breadcrumb-item active" aria-current="page">Change Password</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Change Password</h2>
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
									<div class="row">
										
										
											<div class="col-md-12 col-lg-10">
										@if(session()->has('success'))
										<p class="alert alert-success">{{session()->get('success')}}</p>
										@endif
										@if(session()->has('danger'))
										<p class="alert alert-danger">{{session()->get('danger')}}</p>
										@endif
									
										<div class="col-md-12 col-lg-6">
										
											<!-- Change Password Form -->
											<form method="post" action="{{url('patientchangepassword', session()->get('userid'))}}">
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
												<div class="submit-section">
													<button type="submit" class="btn btn-primary submit-btn">Save Changes</button>
												</div>
											</form>
											<!-- /Change Password Form -->
											
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>		
			<!-- /Page Content -->
           @endsection