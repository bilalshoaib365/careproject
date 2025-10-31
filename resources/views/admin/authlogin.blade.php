		
		@extends('layout.admin.adminlinks')
		@section('content')
		<!-- Main Wrapper -->
        <div class="main-wrapper login-body">
            <div class="login-wrapper">
            	<div class="container">
                	<div class="loginbox">
                    	<div class="login-left">
												<h1 class="text-white logo-h1">							@if(isset($websiteSettings)) {{$websiteSettings->website_name}}	 @else CARE @endif	</h1>

                        </div>
                        <div class="login-right">
							<div class="login-right-wrap">
								<h1>Login</h1>
								<p class="account-subtitle">Access to our dashboard</p>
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
										@if(session()->has('unregisteredadmin'))
<p class="alert alert-warning">{{session()->get('unregisteredadmin')}}</p>
											@endif
								<!-- Form -->
								<form action="adminlogin" method="post">
									@csrf
									<div class="form-group">
										<input class="form-control" type="text" placeholder="Email" name="email">
									</div>
									@error('email')
						<p class="alert alert-warning">{{$message}}</p>
											@enderror
									<div class="form-group">
										<input class="form-control" type="password" placeholder="Password" name="password">
									</div>
									@error('password')
						<p class="alert alert-warning">{{$message}}</p>
											@enderror
									<div class="form-group">
										<button class="btn btn-primary btn-block" type="submit">Login</button>
									</div>
								</form>
								<!-- /Form -->
								
								<div class="text-center forgotpass"><a href="adminforgotpassword">Forgot Password?</a></div>
								<div class="login-or">
									<span class="or-line"></span>
									<span class="span-or">or</span>
								</div>
								  
								<!-- Social Login -->
								<div class="social-login">
									<span>Login with</span>
							<a href="{{url('continueWithGoogle')}}" class="google"><i class="fa fa-google"></i></a>
								</div>
								<!-- /Social Login -->
								
								<div class="text-center dont-have">Want to Sign up as A User? <a href="register">Register</a></div>
							</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<!-- /Main Wrapper -->

		@endsection