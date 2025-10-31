@extends('layout.master')
@section('content')
<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Register</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Register</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
	<!-- Page Content -->
			<div class="content">
				<div class="container-fluid">
					
					<div class="row">
						<div class="col-md-8 offset-md-2">
								
							<!-- Register Content -->
							<div class="account-content">
								<div class="row align-items-center justify-content-center">
									<div class="col-md-7 col-lg-6 login-left">
										<img src="assets/img/login-banner.png" class="img-fluid" alt="Doccure Register">	
									</div>
									<div class="col-md-12 col-lg-6 login-right">
										<div class="login-header">
											<h3>Patient Register <a href="doctorregister">Are you a Doctor?</a></h3>
                                        
										</div>
                                        
										
										<!-- Register Form -->
										<form action="patientregister" method="post">
											@csrf
											<div class="form-group form-focus">
												<input type="text" class="form-control floating" name="name">
												<label class="focus-label">Name</label>
											
											</div>
												@error('name')

										<p class="alert alert-warning">{{$message}}</p>


												@enderror
											<div class="form-group form-focus">
												<input type="email" class="form-control floating" name="email">
												<label class="focus-label">Email</label>
											</div>

												@error('email')

										<p class="alert alert-warning">{{$message}}</p>


												@enderror
											<div class="form-group form-focus">
												<input type="text" class="form-control floating" name="number">
												<label class="focus-label">Mobile Number</label>
											</div>

												@error('number')

										<p class="alert alert-warning">{{$message}}</p>


												@enderror
											<div class="form-group form-focus">
												<input type="password" class="form-control floating" name="password">
												<label class="focus-label">Create Password</label>
											</div>
											@error('password')

										<p class="alert alert-warning">{{$message}}</p>


												@enderror
											<div class="text-right">
												<a class="forgot-link" href="login">Already have an account?</a>
											</div>


												
											<button class="btn btn-primary btn-block btn-lg login-btn" type="submit">Signup</button>
											<div class="login-or">
												<span class="or-line"></span>
												<span class="span-or">or</span>
											</div>
											<div class="row form-row social-login">
												
												<div class="col-12">
													<a href="{{url('continueWithGoogle')}}" class="btn btn-google btn-block"><i class="fab fa-google mr-1"></i> Continue With Google</a>
												</div>
											</div>
										</form>
                                    
										<!-- /Register Form -->
										
									</div>
								</div>
							</div>
							<!-- /Register Content -->
								
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->





@endsection