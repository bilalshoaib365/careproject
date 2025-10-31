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
									<li class="breadcrumb-item active" aria-current="page">Login As Doctor</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Login As Doctor</h2>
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
							
							<!-- Login Tab Content -->
							<div class="account-content">
								<div class="row align-items-center justify-content-center">
									<div class="col-md-7 col-lg-6 login-left">
										<img src="assets/img/login-banner.png" class="img-fluid" alt="Doccure Login">	
									</div>
									<div class="col-md-12 col-lg-6 login-right">
										<div class="login-header">
											<h3>Login <span>As Doctor</span></h3>
										</div>
	@if(session()->has('unregistereddoctor'))
<p class="alert alert-warning">{{session()->get('unregistereddoctor')}}</p>
											@endif
										@if(session()->has('warning'))
	<div class="alert alert-warning mt-3">{{session()->get('warning')}}
</div>
										@endif
											@if(session()->has('danger'))
	<div class="alert alert-danger mt-3">{{session()->get('danger')}}
</div>
										@endif
										<form action="doctorauthlogin" method="POST">
											@csrf
											<div class="form-group form-focus">
												<input type="email" class="form-control floating" name="email">
												<label class="focus-label">Email</label>
											</div>
											@error('email')

										<p class="alert alert-warning">{{$message}}</p>


												@enderror
											<div class="form-group form-focus">
												<input type="password" class="form-control floating" name="password">
												<label class="focus-label">Password</label>
											</div>
											@error('password')

										<p class="alert alert-warning">{{$message}}</p>


												@enderror
											<div class="text-right">
												<a class="forgot-link" href="forgotpassword">Forgot Password ?</a>
											</div>
											<button class="btn btn-primary btn-block btn-lg login-btn" type="submit">Login</button>
											<div class="login-or">
												<span class="or-line"></span>
												<span class="span-or">or</span>
											</div>
											<div class="row form-row social-login">
																							<div class="col-12 ">
													<a href="{{url('continueWithGoogle')}}" class="btn btn-google btn-block "><i class="fab fa-google mr-1"></i> Continue With Google</a>
												</div>

											</div>
											

											<div class="text-center dont-have">Don’t have an account? <a href="register">Register</a></div>

										</form>
                                           
									</div>
								</div>
							</div>
							<!-- /Login Tab Content -->
								
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->









@endsection