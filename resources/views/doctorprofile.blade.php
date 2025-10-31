



@extends('layout.master')
@section('content')
	@php
										use Illuminate\Support\Str;
										use Carbon\Carbon;
										$today=Carbon::now();
										$todayDay=Str::lcfirst($today->format('l'));
										use App\Models\patient_profile_data;
										@endphp




		<!-- Breadcrumb -->
			<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Doctor Profile</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Doctor Profile</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			<div class="info-widget">
											
			<!-- Page Content -->
			<div class="content">
				<div class="container">
@if($doctorData)
					<!-- Doctor Widget -->
					<div class="card">
						<div class="card-body">
							<div class="doctor-widget">
								<div class="doc-info-left">
									<div class="doctor-img">
														@if($doctorData->profile_img != null)
										<img src="{{asset('assets/doctor_profile_images/' . $doctorData->profile_img )}}" class="img-fluid" alt="User Image">
									@else

										<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" class="img-fluid" alt="User Image">


									@endif
									
									
									</div>
									<div class="doc-info-cont">
@if($doctorData->user_name!= null)
<h4 class="doc-name">Dr. {{$doctorData->user_name}}</h4>
@endif
										
									



										@if($doctorData->about_doctor != null)
										<p class="doc-speciality">
									<a href="#widget">	{{Str::words($doctorData->about_doctor,10,'...')}}</a>
										</p>
										@endif
												@if($doctorData->specialization !=null)
										<p class="doc-department ">{{$doctorData->specialization}}</p>
										@endif
										<div class="rating">
											@if($avergeRating)
											@for($i=0 ; $i < $avergeRating ; $i++)
											<i class="fas fa-star filled"></i>
											@endfor
											@else
<i class="fas fa-star "></i><i class="fas fa-star "></i><i class="fas fa-star "></i><i class="fas fa-star "></i><i class="fas fa-star "></i>

											@endif
											<span class="d-inline-block average-rating">({{$reviewCount}})</span>
										</div>
										<div class="clinic-details">
											@if($doctorData->city!=null && $doctorData->country!=null) 
											<p class="doc-location"><i class="fas fa-map-marker-alt"></i>
											
											{{$doctorData->city . ',' . $doctorData->country}}
											
										</p>
										@endif

										@if($doctorData->clinic_img != null)
											<ul class="clinic-gallery ">
												<li>
													<a href="{{asset('assets/doctor_clinic_images/' . $doctorData->clinic_img )}}" data-fancybox="gallery">
														<img src="{{asset('assets/doctor_clinic_images/' . $doctorData->clinic_img )}}" alt="Feature" >
													</a>
												</li>
												
											</ul>
											@endif
										</div>
										
										@if($doctorData && $doctorData->services)
										<div class="clinic-services">
    @foreach(explode(',', $doctorData->services) as $service)
        <span>{{ trim($service) }}</span>
    @endforeach
		</div>
@endif
										
										
									
									</div>
								</div>
								<div class="doc-info-right">
									<div class="clini-infos">
										<ul>
								
											<li><i class="far fa-comment"></i>{{$reviewCount}} @if($reviewCount>1)Feedbacks @else Feedback @endif</li>
										@if($doctorData && $doctorData->country && $doctorData->city)	<li><i class="fas fa-map-marker-alt"></i> {{$doctorData->city . ',' . $doctorData->country}}</li> @endif
											@if($doctorData && $doctorData->price)	<li><i class="far fa-money-bill-alt"></i> Rs {{$doctorData->price}} per hour </li>@endif
										</ul>
									</div>
									<div class="doctor-action">
										<a href="{{url('addfavorite' , $doctorData->doctor_id)}}" class="btn btn-white fav-btn">
											<i class="far fa-bookmark"></i>
										</a>
										<a href="doctorprofile#write-review" class="btn btn-white msg-btn">
											<i class="far fa-comment-alt"></i>
										</a>
										
									</div>
									<div class="clinic-booking">
										<a class="apt-btn" href="{{url('booking' , $doctorData->doctor_id)}}">Book Appointment</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					@endif
					<!-- /Doctor Widget -->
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
	@if(session()->has('success'))

<p class="alert alert-success">{{session()->get('success')}}</p>

@endif
					<!-- Doctor Details Tab -->
					<div class="card">
						<div class="card-body pt-0">
						
							<!-- Tab Menu -->
							<nav class="user-tabs mb-4">
								<ul class="nav nav-tabs nav-tabs-bottom nav-justified">
									<li class="nav-item">
										<a class="nav-link active" href="#doc_overview" data-toggle="tab">Overview</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="#doc_locations" data-toggle="tab">Locations</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="#doc_reviews" data-toggle="tab">Reviews</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="#doc_business_hours" data-toggle="tab">Business Hours</a>
									</li>
								</ul>
							</nav>
							<!-- /Tab Menu -->
							
							<!-- Tab Content -->
							<div class="tab-content pt-0">
							
								<!-- Overview Content -->
								<div role="tabpanel" id="doc_overview" class="tab-pane fade show active">
									<div class="row">
										<div class="col-md-12 col-lg-9">
											<!-- About Details -->
											<div class="widget about-widget" id="widget">
												<h4 class="widget-title">About Me</h4>
										@if($doctorData && $doctorData->about_doctor)
											
												<p>

{{
		$doctorData->about_doctor
}}												
	@else
											Not mentioned yet
									

</p>
										
											 @endif
											 	</div>
											<!-- /About Details -->
											 		<div class="widget education-widget">
												<h4 class="widget-title">Education</h4>
									
										
												@if(!empty($doctorEducation) && $doctorEducation->isNotEmpty())

											<!-- Education Details -->
									
												<div class="experience-box">
													<ul class="experience-list">
														
														@foreach($doctorEducation as $doctorEducation)
														<li>
															<div class="experience-user">
																<div class="before-circle"></div>
															</div>
															<div class="experience-content">
																<div class="timeline-content">
																	<a href="#/" class="name">Institute Name : {{$doctorEducation->college_institute_university}}</a>
																<div>Degree : {{$doctorEducation->degree}}</div>
																	<span class="time">Year Of Completion : {{$doctorEducation->year_of_completion}}</span>
																</div>
															</div>
														</li>
														@endforeach
														
										
													</ul>
														
												</div>
										
											@else
											Not mentioned yet
									
											<!-- /Education Details -->
											
									@endif
	</div>
								
											<!-- Experience Details -->
											<div class="widget experience-widget">
												<h4 class="widget-title">Work & Experience</h4>
												@if(!empty($doctorExperience) && $doctorExperience->isNotEmpty())
												
												<div class="experience-box">

													<ul class="experience-list">
														@foreach($doctorExperience as $doctorExperience)
														<li>
															<div class="experience-user">
																<div class="before-circle"></div>
															</div>
															<div class="experience-content">
																<div class="timeline-content">
																	<a href="#/" class="name">{{$doctorExperience->hospital_name}}</a>
																
																	<span class="time">{{$doctorExperience->from  . ' - ' . $doctorExperience->to . ' as ' . $doctorExperience->designation}}</span>
																</div>
															</div>
														</li>
														@endforeach
														
													</ul>
												</div>
												@else
											Not mentioned yet
									
															 @endif
											</div>
											<!-- /Experience Details -->
								
							
											<!-- Awards Details -->
											<div class="widget awards-widget">
												<h4 class="widget-title">Awards</h4>
													@if(!empty($doctorAward) && $doctorAward->isNotEmpty())
												<div class="experience-box">
													<ul class="experience-list">
														@foreach($doctorAward as $doctorAward)
														<li>
															<div class="experience-user">
																<div class="before-circle"></div>
															</div>
															<div class="experience-content">
																<div class="timeline-content">
																	<p class="exp-year">{{$doctorAward->year}}</p>
																	<h4 class="exp-title">{{$doctorAward->awards}}</h4>
																</div>
															</div>
														</li>
													
													@endforeach
													</ul>
												</div>
												@else
											Not mentioned yet
									
												 @endif
											</div>
											<!-- /Awards Details -->
											<!-- Services List -->
											<div class="service-list">
												<h4>Services</h4>
											@if($doctorData && $doctorData->services)
											
												<ul class="clearfix">
													@foreach(explode(',' , $doctorData->services ) as $service)
													
													<li>{{trim($service)}}</li>
													@endforeach
												</ul>
								@else
											Not mentioned yet
											@endif
														</div>
											<!-- /Services List -->

	<!-- Specializations List -->
											<div class="service-list">
												<h4>Specializations</h4>
											@if($doctorData && $doctorData->specialization)
										
												<ul class="clearfix">
													@foreach(explode(',' , $doctorData->specialization ) as $specialization)
													
													<li>{{trim($specialization)}}</li>
													@endforeach
												</ul>
					@else
											Not mentioned yet						
@endif
</div>
											<!-- /Specializations List -->
										</div>
									</div>
								</div>
								<!-- /Overview Content -->
								
								<!-- Locations Content -->
								<div role="tabpanel" id="doc_locations" class="tab-pane fade">
									<!-- Location List -->
									<div class="location-list">
										<div class="row">
																		@if($doctorData->clinic_name && $doctorData->clinic_address && $doctorData->clinic_img )

										<!-- Clinic Content -->
<div class="col-12">
	<div class="row align-items-center flex-column flex-md-row-reverse text-center text-md-start">
		
		<!-- Clinic Image -->
		<div class="col-md-6 mb-3 mb-md-0 d-flex justify-content-center">
			<a href="{{ asset('assets/doctor_clinic_images/' . $doctorData->clinic_img) }}" data-fancybox="gallery2">
				<img src="{{ asset('assets/doctor_clinic_images/' . $doctorData->clinic_img) }}" alt="Feature Image" class="img-fluid rounded" style="max-width: 100%; height: auto; max-height: 300px;">
			</a>
		</div>

		<!-- Clinic Info -->
		<div class="col-md-6">
			<div class="clinic-content">
				<h4 class="clinic-name">
					<a href="#">{{ $doctorData->clinic_name }}</a>
				</h4>
				<div class="clinic-details mb-0">
					{{ $doctorData->clinic_address }} <br>
					<!-- Any other info can go here -->
				</div>
			</div>
		</div>
	</div>
</div>
<!-- /Clinic Content -->
											
											
											
											
		@else
											Not mentioned yet
											@endif
										</div>
									</div>
									<!-- /Location List -->
									
						
</div>
								<!-- Reviews Content -->
								<div role="tabpanel" id="doc_reviews" class="tab-pane fade">
								
									<!-- Review Listing -->
									<div class="widget review-listing">
										<ul class="comments-list">
										
											<!-- Comment List -->
											 @if($reviews)
											 @foreach($reviews as $review)
											 @php
$date=Carbon::parse($review->created_at)->diffForHumans();
$patientImage=patient_profile_data::where('patient_id',$review->patient_id)->first();
											 @endphp
											<li>
												<div class="comment">
													@if(isset($patientImage->profile_img))
													<img class="avatar avatar-sm rounded-circle" alt="User Image" src="{{asset('assets/patient_profile_images/' . $patientImage->profile_img)}}">
													@else

													<img class="avatar avatar-sm rounded-circle" alt="User Image" src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}">



													@endif
													
													
													
													<div class="comment-body">
														<div class="meta-data">
															<span class="comment-author">{{$review->patient_name}}</span>
															<span class="comment-date">Reviewed {{$date}} </span>
															<div class="review-count rating">
																@for($i=0; $i<$review->rating; $i++)
																<i class="fas fa-star filled"></i>

															@endfor
															</div>
														</div>
											@if($review->rating>=3)			<p class="recommended"><i class="far fa-thumbs-up"></i>@else  <p class="not_recommended"><i class="far fa-thumbs-down"></i>   @endif{{$review->review_title}}</p>
														<p class="comment-content">
															{{$review->review_desc}}
														</p>
													
													</div>
												</div>
												
												
												
											</li>
											@endforeach

											@endif
											<!-- /Comment List -->
											
										
											
										</ul>
										
										
										
									</div>
									<!-- /Review Listing -->
								
									<!-- Write Review -->
									<div class="write-review" id="write-review">
								@if($doctorData->user_name!= null)		<h4>Write a review for <strong>Dr. {{$doctorData->user_name}}</strong></h4>@endif
										
										<!-- Write Review Form -->
										<form method="post" action="{{url('addReview',$doctorData->doctor_id )}}">
											@csrf
											<div class="form-group">
												<label>Review</label>
												<div class="star-rating">
													<input id="star-5" type="radio" name="rating" value="5">
													<label for="star-5" title="5 stars">
														<i class="active fa fa-star"></i>
													</label>
													<input id="star-4" type="radio" name="rating" value="4">
													<label for="star-4" title="4 stars">
														<i class="active fa fa-star"></i>
													</label>
													<input id="star-3" type="radio" name="rating" value="3">
													<label for="star-3" title="3 stars">
														<i class="active fa fa-star"></i>
													</label>
													<input id="star-2" type="radio" name="rating" value="2">
													<label for="star-2" title="2 stars">
														<i class="active fa fa-star"></i>
													</label>
													<input id="star-1" type="radio" name="rating" value="1">
													<label for="star-1" title="1 star">
														<i class="active fa fa-star"></i>
													</label>
												</div>
											</div>
											<div class="form-group">
												<label>Title of your review</label>
												<input class="form-control" type="text" name="review_title" placeholder="If you could say it in one sentence, what would you say?">
											</div>
											<div class="form-group">
												<label>Your review</label>
												<textarea id="review_desc" name="review_desc" maxlength="100" class="form-control"></textarea>
											  
											  <div class="d-flex justify-content-between mt-3"><small class="text-muted"><span id="chars">100</span> characters remaining</small></div>
											</div>
											<hr>
											<div class="form-group">
												<div class="terms-accept">
													<div class="custom-checkbox">
													   <input type="checkbox" id="terms_accept" name="terms_accept">
													   <label for="terms_accept">I have read and accept <a href="{{url('termsandconditions')}}">Terms &amp; Conditions</a></label>
													</div>
												</div>
											</div>
											<div class="submit-section">
												<button type="submit" class="btn btn-primary submit-btn">Add Review</button>
											</div>
										</form>
										<!-- /Write Review Form -->
										
									</div>
									<!-- /Write Review -->
						
								</div>
								<!-- /Reviews Content -->
								
								<!-- Business Hours Content -->
								<div role="tabpanel" id="doc_business_hours" class="tab-pane fade">
									<div class="row">
										<div class="col-md-6 offset-md-3">
										@if(!empty($doctorTiming))
											<!-- Business Hours Widget -->
											<div class="widget business-widget">
												<div class="widget-content">
													<div class="listing-hours">
														<div class="listing-day current">
															<div class="day">Today   </div>
															<div class="time-items">
																<span class="open-status"><span class="badge bg-success-light"></span></span>
																<span class="time">@if(isset($doctorTiming->$todayDay)){{$doctorTiming->$todayDay}}@else <span class="badge bg-danger-light">Closed</span>@endif</span>
															</div>
														</div>
														<div class="listing-day">
															<div class="day">Monday</div>
															<div class="time-items">
																<span class="time">@if(isset($doctorTiming->monday)){{$doctorTiming->monday}} @else <span class="badge bg-danger-light">Closed</span>@endif </span>
															</div>
														</div>
														<div class="listing-day">
															<div class="day">Tuesday</div>
															<div class="time-items">
																<span class="time">@if(isset($doctorTiming->tuesday)){{$doctorTiming->tuesday}} @else <span class="badge bg-danger-light">Closed</span>@endif </span>
															</div>
														</div>
														<div class="listing-day">
															<div class="day">Wednesday</div>
															<div class="time-items">
																<span class="time">@if(isset($doctorTiming->wednesday)){{$doctorTiming->wednesday}} @else <span class="badge bg-danger-light">Closed</span>@endif </span>
															</div>
														</div>
														<div class="listing-day">
															<div class="day">Thursday</div>
															<div class="time-items">
																<span class="time">@if(isset($doctorTiming->thursday)){{$doctorTiming->thursday}} @else <span class="badge bg-danger-light">Closed</span>@endif </span>
															</div>
														</div>
														<div class="listing-day">
															<div class="day">Friday</div>
															<div class="time-items">
																<span class="time">@if(isset($doctorTiming->friday)){{$doctorTiming->friday}} @else <span class="badge bg-danger-light">Closed</span>@endif </span>
															</div>
														</div>
														<div class="listing-day">
															<div class="day">Saturday</div>
															<div class="time-items">
																<span class="time">@if(isset($doctorTiming->saturday)){{$doctorTiming->saturday}} @else <span class="badge bg-danger-light">Closed</span>@endif </span>
															</div>
														</div>
														<div class="listing-day closed">
															<div class="day">Sunday</div>
															<div class="time-items">
																<span class="time">@if(isset($doctorTiming->sunday)){{$doctorTiming->sunday}} @else <span class="badge bg-danger-light">Closed</span>@endif </span>
															</div>
														</div>
													</div>
												</div>
											</div>
											<!-- /Business Hours Widget -->
											 @else 
										
											Not mentioned yet
									@endif
										</div>
									</div>
								</div>
								<!-- /Business Hours Content -->
								
							</div>
						</div>
					</div>
					<!-- /Doctor Details Tab -->

				</div>
			</div>		
			<!-- /Page Content -->


            @endsection