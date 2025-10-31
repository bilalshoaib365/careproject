@extends('layout.master')
@section('content')
@php
				
										use App\Models\patient_reviews;
										@endphp

			<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Checkout</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Checkout</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content">
				<div class="container">

					<div class="row">
						<div class="col-md-7 col-lg-8">
							<div class="card">
								<div class="card-body">
								
									<!-- Checkout Form -->
									<form action="{{url('appointmentProceed')}}" method="post">
									@csrf

									
										<!-- Personal Information -->
										<div class="info-widget">
											@if($errors->any())
						<div class="alert alert-danger">
							<ul>
								@foreach($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif
											@if(session()->has('danger'))

<p class="alert alert-danger">{{session()->get('danger')}}</p>

@endif
											<h4 class="card-title">Personal Information</h4>
											<div class="row">
												<div class="col-md-6 col-sm-12">
													<div class="form-group card-label">
														<label>First Name</label>
														<input class="form-control" type="text" name="first_name">
													</div>
												</div>
												<div class="col-md-6 col-sm-12">
													<div class="form-group card-label">
														<label>Last Name</label>
														<input class="form-control" type="text" name="last_name">
													</div>
												</div>
												<div class="col-md-6 col-sm-12">
													<div class="form-group card-label">
														<label>Email</label>
														<input class="form-control" type="email" name="email">
													</div>
												</div>
												<div class="col-md-6 col-sm-12">
													<div class="form-group card-label">
														<label>Purpose</label> 
														<input class="form-control" type="text" name="purpose">
													</div>
												</div>
												<div class="col-md-12 col-sm-12">
													<div class="form-group card-label">
														<label>Phone</label>
														<input class="form-control" type="text" name="number">
													</div>
												</div>
													
                                                	<div class="col-md-12 col-sm-12">
													<div class="form-group card-label">
														<label>Address</label>
														<input class="form-control" type="text" name="address">
													</div>
												</div>
											</div>
										</div>
										<!-- /Personal Information -->
										
										<div class="payment-widget">
					
											
										
									
											
											<!-- Submit Section -->
											<div class="submit-section mt-4">
												<button type="submit" class="btn btn-primary submit-btn">Confirm and Book</button>
											</div>
											<!-- /Submit Section -->
											
										</div>
									</form>
									<!-- /Checkout Form -->
									
								</div>
							</div>
							
						</div>
						
						<div class="col-md-5 col-lg-4 theiaStickySidebar">
						
							<!-- Booking Summary -->
							<div class="card booking-card">
								<div class="card-header">
									<h4 class="card-title">Booking Summary</h4>
								</div>
								<div class="card-body">
								
									<!-- Booking Doctor Info -->
									<div class="booking-doc-info">
										<a href="{{url('doctorprofile' , $doctorData->doctor_id)}}" class="booking-doc-img">
											@if(isset($doctorData->profile_img))
											<img src="{{asset('assets/doctor_profile_images/' . $doctorData->profile_img)}}" alt="User Image">
											@else

											<img src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">

											@endif
										</a>
																			@php
$rating=patient_reviews::where('doctor_id',$doctorData->doctor_id)->avg('rating');
$avergeRating=round($rating);
$reviewCount=patient_reviews::where('doctor_id',$doctorData->doctor_id)->count();



										@endphp
										<div class="booking-info">
											<h4><a href="{{url('doctorprofile' , $doctorData->doctor_id)}}">Dr. {{session()->get('doctor_name_appointment')}}</a></h4>
											<div class="rating">
											@if($avergeRating)
												@for($i=0;$i<$avergeRating ; $i++)
												<i class="fas fa-star filled"></i>
												@endfor
												@else
												<i class="fas fa-star "></i>
													<i class="fas fa-star "></i>
												<i class="fas fa-star "></i>
												<i class="fas fa-star "></i>
												<i class="fas fa-star"></i>
												@endif
												<span class="d-inline-block average-rating">{{$reviewCount}}</span>
											</div>
										
											@if(session()->has('doctor_city') && session()->has('doctor_country'))
											
												<div class="clinic-details">
											
											<p class="doc-location"><i class="fas fa-map-marker-alt"></i> {{session()->get('doctor_city') . ',' . session()->get('doctor_country')}}</p>
											</div>
											@endif
											
										</div>
									</div>
									<!-- Booking Doctor Info -->
									
									<div class="booking-summary">
										<div class="booking-item-wrap">
											<ul class="booking-date mt-2">
												<li>Date <span>{{session()->get('date')}}</span></li>
												<li>Time <span>{{session()->get('time')}}</span></li>
											</ul>
											<ul class="booking-fee">
										<li>Consulting Fee 	@if(session()->has('consultingFee'))	<span>Rs. {{session()->get('consultingFee')}} </span>
									@else
									<span>
Rs. 0
									</span>
									@endif
									</li>
												<li>Booking Fee <span>Rs. 100</span></li>
											
											</ul>
											<div class="booking-total">
												<ul class="booking-total-list">
													<li>
														<span>Total</span>
														<span class="total-cost">Rs. {{session()->get('consultingFee') + 100}}</span>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</div>
							</div>
							<!-- /Booking Summary -->
							
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->














@endsection