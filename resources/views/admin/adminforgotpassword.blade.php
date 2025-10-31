		@extends('layout.admin.adminlinks')
		@section('content')
	<!-- Main Wrapper -->
        <div class="main-wrapper login-body">
            <div class="login-wrapper">
            	<div class="container">
                	<div class="loginbox">
                    	<div class="login-left">
											<h1 class="text-white logo-h1">CARE</h1>
                        </div>
                        <div class="login-right">
							<div class="login-right-wrap">
								<h1>Forgot Password?</h1>
								<p class="account-subtitle">Enter your email to get a password reset code</p>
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
								<!-- Form -->
								<form action="{{url('sendcode')}}" method="post">
									
									@csrf
									<div class="form-group">
										<input class="form-control" type="text" placeholder="Email" name="email">
									</div>
									<div class="form-group mb-0">
										<button class="btn btn-primary btn-block" type="submit">Send Verification Code</button>
									</div>
								</form>
								<!-- /Form -->
								
								<div class="text-center dont-have">Remember your password? <a href="authlogin">Login</a></div>
							</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<!-- /Main Wrapper -->















        
		@endsection