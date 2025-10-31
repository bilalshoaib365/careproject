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
									<li class="breadcrumb-item active" aria-current="page">Reset Password</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Reset Password</h2>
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
							
							<!-- Account Content -->
							<div class="account-content">
								<div class="row align-items-center justify-content-center">
									<div class="col-md-7 col-lg-6 login-left">
										<img src="assets/img/login-banner.png" class="img-fluid" alt="Login Banner">	
									</div>
									<div class="col-md-12 col-lg-6 login-right">
										<div class="login-header">
											<h3>Reset Password</h3>
											<p class="small text-muted">Enter your new password</p>
										</div>
										@if(
											session()->has('success')
										)


<p class="alert alert-success">{{session()->get('success')}}</p>
										@endif


											
										
										@if(
											session()->has('danger')
										)


<p class="alert alert-danger">{{session()->get('danger')}}</p>
										@endif
										<!-- Forgot Password Form -->
										<form action="{{url('resetPassword')}}" method="post">
											@csrf
											<div class="form-group form-focus">
												<input type="password" class="form-control floating" name="password">
												<label class="focus-label">New Password</label>
											</div>
												@error('password')
						<p class="alert alert-warning">{{$message}}</p>
											@enderror
											<div class="text-right">
												<a class="forgot-link" href="login">Remember your password?</a>
											</div>
											<button class="btn btn-primary btn-block btn-lg login-btn" type="submit">Reset Password</button>
										</form>
										<!-- /Forgot Password Form -->
										
									</div>
								</div>
							</div>
							<!-- /Account Content -->
							
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->








@endsection