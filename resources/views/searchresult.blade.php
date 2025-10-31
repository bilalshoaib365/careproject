@extends('layout.master')
@section('content')
	@php
	use App\Models\DoctorsTimeSlots;
										use Illuminate\Support\Str;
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
									<li class="breadcrumb-item active" aria-current="page">Search</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Search</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->				
	<!-- Home Banner -->
			<section class="section section-search" id="search">
				<div class="container-fluid">
					<div class="banner-wrapper">
						<div class="banner-header text-center">
							<h1>Search Doctor, Make an Appointment</h1>
							<p>Discover the best doctors & clinics nearest to you.</p>
						</div>
                         
						<!-- Search -->
					
						<div class="search-box" >
							<form action="{{url('searchDoctor')}}"  method="post">
								@csrf
								<div class="form-group search-location">
									<input type="text" class="form-control" placeholder="Search Location" name="location" value="@if(isset($location)){{$location}}@endif">
									<span class="form-text">Based on your Location</span>
								</div>
								<div class="form-group search-info">
									<input type="text" class="form-control" placeholder="Search Doctors based on clinics, services etc" name="doctor_clinic_services" value="@if(isset($doctor_clinic_services)){{$doctor_clinic_services}}@endif">
									<span class="form-text">Ex : Dental or Sugar Check up etc</span>
								</div>
								<button type="submit" class="btn btn-primary search-btn"><i class="fas fa-search"></i> <span>Search</span></button>
							</form>
						</div>
						<!-- /Search -->
						
					</div>
				</div>
			</section>
			<!-- /Home Banner -->
             		<!-- Popular Section -->
			<section class="section section-doctor" id="section-doctor">
				<div class="container-fluid">
					@if(isset($warning))

	<div class="row d-flex justify-content-center">
		<div class="col-6">
			<p class=" d-flex justify-content-center">{{$warning}}</p>
		</div>
	</div>


					@endif
				 
					@if(isset($allDoctors))
				  <div class="row">
					
						
		
						<div class="col-lg-12">
									
							<div class="doctor-slider slider">
						
							@foreach($allDoctors as $allDoctor)
			
								<!-- Doctor Widget -->
								<div class="profile-widget">
									<div class="doc-img">
										<a href="doctorprofile">
											@if($allDoctor->profile_img !=null)
										<img class="img-fluid" alt="User Image" src="{{asset('assets/doctor_profile_images/' . $allDoctor->profile_img)}}">
										@else
																				<img class="img-fluid img-fluid-customize" alt="User Image" src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}">

																				@endif
										</a>
										<a href="javascript:void(0)" class="fav-btn">
											<i class="far fa-bookmark"></i>
										</a>
									</div>
									<div class="pro-content">
										<h3 class="title">
											<a href="doctorprofile">{{$allDoctor->user_name}}</a> 
											<i class="fas fa-check-circle verified"></i>
										</h3>
											@if($allDoctor->about_doctor!=null)
													<p class="speciality">
									<a href="doctorprofile/{{$allDoctor->id}}">{{Str::words($allDoctor->about_doctor,10,'...')}}</a>
				
											</p>
											@endif
										
												@php
$rating=patient_reviews::where('doctor_id',$allDoctor->doctor_id)->avg('rating');
$avergeRating=round($rating);
$reviewCount=patient_reviews::where('doctor_id',$allDoctor->doctor_id)->count();



										@endphp
										<div class="rating">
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
											<span class="d-inline-block average-rating">({{$reviewCount}})</span>
										</div>
															@php
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
											@endphp
						<ul class="available-info">
	{{-- Location --}}
	@if($allDoctor->city && $allDoctor->country)
		<li>
			<i class="fas fa-map-marker-alt"></i> 
			{{ $allDoctor->city }}, {{ $allDoctor->country }}
		</li>
	@endif

	{{-- Availability --}}
	@if ($allDoctor->timeSlots->isNotEmpty())
   
        @foreach ($allDoctor->timeSlots as $slot)
            @foreach ($days as $day)
                @if (!empty($slot->$day))
                    <li><strong>{{ ucfirst($day) }}:</strong> {{ $slot->$day }}</li>
                @endif
            @endforeach
        @endforeach
   
@endif
	{{-- Price --}}
	@if($allDoctor->price !== null)
		<li>
			<i class="far fa-money-bill-alt"></i> 
			Rs @if($allDoctor->price == 0) Free @else {{ $allDoctor->price }} @endif
		</li>
	@endif
</ul>

										<div class="row row-sm">
											<div class="col-6">
												<a href="doctorprofile/{{$allDoctor->doctor_id}}" class="btn view-btn">View Profile</a>
											</div>
											<div class="col-6">
												<a href="{{url('booking' , $allDoctor->doctor_id)}}" class="btn book-btn">Book Now</a>
											</div>
										</div>
									</div>
								</div>
								<!-- /Doctor Widget -->
				

								@endforeach
										</div>
						</div>
				   </div>
							@endif
							
					
				</div>
			</section>
			<!-- /Popular Section -->
@if(session('searchPerformed') || isset($searchPerformed))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const section = document.getElementById("section-doctor");
        if (section) {
            section.scrollIntoView({ behavior: 'smooth' });
        }
    });
</script>
@endif

            @endsection