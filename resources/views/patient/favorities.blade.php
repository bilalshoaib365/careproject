@extends('layout.patientmaster')

@section('breadcrumb')
@php
use App\Models\DoctorsTimeSlots;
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
									<li class="breadcrumb-item active" aria-current="page">Favourites</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Favourites</h2>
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
						 @if(session()->has('danger'))
<p class="alert alert-danger">{{session()->get('danger')}}</p>
							@endif
							@if(session()->has('success'))
<p class="alert alert-success">{{session()->get('success')}}</p>
							@endif
							<div class="row row-grid">
								@if($favourites)
								@foreach($favourites as $favourite)
								<div class="col-md-6 col-lg-4 col-xl-3">
									<div class="profile-widget">
										<div class="doc-img">
											<a href="doctorprofile">
												@if(isset($favourite->profile_img))
												<img class="img-fluid big-img" alt="User Image" src="{{asset('assets/doctor_profile_images/' . $favourite->profile_img )}}">
										@else

												<img class="img-fluid small-img"  alt="User Image" src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}
">

										@endif
										
										

											</a>
											<a href="{{url('deletefavorite' , $favourite->doctor_id)}}" class="fav-btn fav-btn-added" title="Remove from favourities">
												<i class="far fa-bookmark "></i>
											</a>
										</div>
										<div class="pro-content">
											<h3 class="title">
												<a href="doctorprofile">Dr {{$favourite->user_name}}</a> 
												<i class="fas fa-check-circle verified"></i>
											</h3>
										@if(isset($favourite->specialization))	<p class="speciality">{{$favourite->specialization}}</p>@endif
										<div class="rating">
											@php
$rating=patient_reviews::where('doctor_id',$favourite->doctor_id)->avg('rating');
$avergeRating=round($rating);
$reviewCount=patient_reviews::where('doctor_id',$favourite->doctor_id)->count();



										@endphp
									@if($avergeRating)
											@for($i=0; $i<$avergeRating;$i++)
											<i class="fas fa-star filled"></i>
											
											@endfor
											@else
											<i class="fas fa-star "></i>
											<i class="fas fa-star "></i>
											<i class="fas fa-star "></i>
											<i class="fas fa-star "></i>
											<i class="fas fa-star "></i>
											@endif
									@if(isset($reviewCount))	<span class="d-inline-block average-rating">({{$reviewCount}})</span>@endif
												</div>
											<ul class="available-info">
												<li>
												@if(isset($favourite->city) && isset($favourite->country))		<i class="fas fa-map-marker-alt"></i> {{$favourite->city . ' , ' . $favourite->country}} @endif
												</li>
											@php
   

    $availability = null;
    $days = [];

    $doctorAvailability = DoctorsTimeSlots::where('doctor_id', $favourite->doctor_id)->first();

    if ($doctorAvailability) {
        $availability = $doctorAvailability;
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    }
@endphp
												@if($availability)
		@foreach($days as $day)
			@if(!empty($availability->$day))
				<li>
					<i class="far fa-clock"></i> 
					<strong>{{ ucfirst($day) }}:</strong> {{ $availability->$day }}
				</li>
			@endif
		@endforeach
	@endif
											<li>
													<i class="far fa-money-bill-alt"></i> 	@if(isset($favourite->price))
													@if($favourite->price==0)
{{$favourite->price}} 
													@else
													{{'Rs. ' . $favourite->price}} 
													@endif
													@else Rs. 0 
													
													@endif<i class="fas fa-info-circle" data-toggle="tooltip" title="Lorem Ipsum"></i>
												</li>
											</ul>
											<div class="row row-sm">
												<div class="col-6">
													<a href="{{url('doctorprofile' , $favourite->doctor_id)}}" class="btn view-btn">View Profile</a>
												</div>
												<div class="col-6">
													<a href="{{url('booking' , $favourite->doctor_id)}}" class="btn book-btn">Book Now</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								
							@endforeach
							@endif
								
							
							
								
								
								
								
							
								
								
								
							</div>
						</div>
					</div>
				</div>

			</div>		
			<!-- /Page Content -->

            @endsection