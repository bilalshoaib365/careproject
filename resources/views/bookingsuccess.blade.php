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
									<li class="breadcrumb-item active" aria-current="page">Booking</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Booking</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content success-page-cont">
				<div class="container-fluid">
				
					<div class="row justify-content-center">
						<div class="col-lg-6">
						
							<!-- Success Card -->
							<div class="card success-card">
								<div class="card-body">
									<div class="success-cont">
										<i class="fas fa-check"></i>
										<h3>Appointment Applied Successfully!</h3>
										<p>
You have applied for an appointment with <strong>Dr. {{session()->get('doctor_name_appointment')}}</strong> on <strong>{{session()->get('date') . ' , ' .  session()->get('time') . '.' }}</strong> 

Please note: This is a pending request. The doctor and clinic administration will review your application and either approve or reject the appointment.
You can check the status of your appointment anytime in your profile.
<br>
You will receive an email once your appointment status is updated.  
<br>
Thank you for your patience!
										</p>
										<a href="/" class="btn btn-primary view-inv-btn">Back to Home</a>
									</div>
								</div>
							</div>
							<!-- /Success Card -->
							
						</div>
					</div>
					
				</div>
			</div>		
			<!-- /Page Content -->
@endsection
