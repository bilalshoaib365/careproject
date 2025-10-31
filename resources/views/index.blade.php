@extends('layout.master')
@section('content')
	@php
										use Illuminate\Support\Str;
										use App\Models\patient_reviews;
										@endphp
	<!-- Home Banner -->
	
			<section class="section section-search" id="search">
				
				<div class="container-fluid">
					<div class="banner-wrapper">
						<div class="banner-header text-center">
							<h1>Search Doctor, Make an Appointment</h1>
							<p>Discover the best doctors & clinics nearest to you.</p>
						</div>
                         
						<!-- Search -->
					
						<div class="search-box">
							
							<form action="{{url('searchDoctor')}}"  method="post">
								@csrf
								<div class="form-group search-location">
									<input type="text" class="form-control" placeholder="Search Location" name="location">
									<span class="form-text">Based on your Location</span>
								</div>
								<div class="form-group search-info">
									<input type="text" class="form-control" placeholder="Search Doctors, Clinics,services Etc" name="doctor_clinic_services">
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

			  <!-- Common Diseases Section -->
<section class="section common-diseases py-5">
  <div class="container">
    <div class="section-title text-center mb-5">
      <h2 class="mb-2">Common Diseases</h2>
      <p class="text-muted">Learn about the most frequent conditions treated by our doctors</p>
    </div>
    <div class="row g-4">

      <!-- Disease Card -->
      <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm disease-card h-100">
          <div class="card-img-top position-relative overflow-hidden rounded-top">
            <img src="assets/common diseases/unpleased-young-ill-man-with-scarf-around-neck-wearing-winter-hat-wipes-his-nose-with-tissue-holds-cup-sitting-couch-living-room.jpg" class="img-fluid w-100" alt="Common Cold">
          </div>
          <div class="card-body text-center">
            <h5 class="card-title">Common Cold</h5>
            <p class="text-muted small"><strong>Description:</strong> Sneezing, sore throat, and congestion caused by viruses.</p>
                     <p class="text-muted small"><strong>Cure:</strong> No specific cure (it's viral), but rest, fluids, and over-the-counter meds help.</p>
                     <p class="text-muted small"><strong>Prevention:</strong> Boost immunity with proper sleep and nutrition.</p>

		</div>
        </div>
      </div>

      <!-- Disease Card -->
      <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm disease-card h-100">
          <div class="card-img-top position-relative overflow-hidden rounded-top">
            <img src="assets/common diseases/
			sick-adult-blowing-their-snot.jpg" class="img-fluid w-100" alt="Common Cold">
          </div>
          <div class="card-body text-center">
            <h5 class="card-title">Influenza (Flu)</h5>
            <p class="text-muted small"><strong>Description:</strong> Fever, chills, body aches, and fatigue from a viral infection.</p>
            <p class="text-muted small"><strong>Cure:</strong> Antiviral medications (like Tamiflu) may shorten the duration if taken early.</p>
            <p class="text-muted small"><strong>Prevention:</strong> Maintain hygiene: handwashing, covering mouth while sneezing/coughing.</p>
          </div>
        </div>
      </div>

      <!-- Disease Card -->
      <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm disease-card h-100">
          <div class="card-img-top position-relative overflow-hidden rounded-top">
            <img src="assets/common diseases/
			person-dealing-with-rosacea.jpg" class="img-fluid w-100" alt="Common Cold">
          </div>
          <div class="card-body text-center">
            <h5 class="card-title">Allergies</h5>
            <p class="text-muted small"><strong>Description:</strong> Reactions like sneezing, itching, or rashes from allergens.</p>
            <p class="text-muted small"><strong>Cure:</strong> Corticosteroids or allergy shots for chronic conditions.</p>
            <p class="text-muted small"><strong>Prevention:</strong>Avoid known allergens (e.g., dust, pollen, certain foods).</p>
          </div>
        </div>
      </div>

      <!-- Disease Card -->
      <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm disease-card h-100">
          <div class="card-img-top position-relative overflow-hidden rounded-top">
            <img src="assets/common diseases/
			young-hispanic-man-using-inhaler-sitting-sofa-home.jpg" class="img-fluid w-100" alt="Common Cold">
          </div>
          <div class="card-body text-center">
            <h5 class="card-title">Asthma</h5>
            <p class="text-muted small"><strong>Description:</strong> Breathing issues due to airway inflammation and narrowing.</p>
            <p class="text-muted small"><strong>Cure:</strong> Rescue inhalers (like Albuterol) during attacks, and corticosteroids for control.</p>
            <p class="text-muted small"><strong>Prevention:</strong>Regular checkups and lung function tests. Follow a treatment plan and always carry your inhaler.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Medical News & Innovations Section -->
<section class="section medical-news py-5 bg-light">
  <div class="container">
    <div class="section-title text-center mb-5">
      <h2 class="mb-2">Latest Medical News & Innovations</h2>
      <p class="text-muted">Stay updated with breakthroughs and important medical advancements</p>
    </div>

    <div class="row g-4">

      <!-- News Card 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm">
          <img src="assets/News&Innovations/
			close-up-man-getting-vaccine.jpg" class="card-img-top" alt="Vaccine Discovery">
          <div class="card-body">
            <h5 class="card-title">New Universal Flu Vaccine Shows 90% Effectiveness</h5>
            <p class="card-text small text-muted">
              Researchers have developed a universal flu vaccine that could protect against multiple flu strains for several years.
            </p>
            <p class="text-muted small mb-1"><i class="far fa-calendar-alt me-1"></i> Published: Sep 5, 2025</p>
        
          </div>
        </div>
      </div>

      <!-- News Card 2 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm">
          <img src="assets/News&Innovations/
			doctor-from-future-concept.jpg" class="card-img-top" alt="AI Surgery">
          <div class="card-body">
            <h5 class="card-title">AI-Assisted Robotic Surgery Approved in Europe</h5>
            <p class="card-text small text-muted">
              A breakthrough in AI-guided surgeries helps reduce complications and increases precision in operating rooms.
            </p>
            <p class="text-muted small mb-1"><i class="far fa-calendar-alt me-1"></i> Published: Sep 1, 2025</p>
        
          </div>
        </div>
      </div>

      <!-- News Card 3 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm">
          <img src="assets/News&Innovations/
			researching-laboratory.jpg" class="card-img-top" alt="Gene Therapy">
          <div class="card-body">
            <h5 class="card-title">Gene Therapy Offers Hope for Rare Blood Disorder</h5>
            <p class="card-text small text-muted">
              Scientists have successfully edited defective genes responsible for Thalassemia in new clinical trials.
            </p>
            <p class="text-muted small mb-1"><i class="far fa-calendar-alt me-1"></i> Published: Aug 30, 2025</p>
       
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


			<!-- Clinic and Specialities -->
			<section class="section section-specialities" id="section-specialities">
				<div class="container-fluid">
					<div class="section-header text-center">
						<h2>Clinic and Specialities</h2>
<p class="sub-title">Discover a wide range of medical services and specialties tailored to meet your health needs . Our experienced professionals are dedicated to providing personalized, compassionate care.</p>					</div>
					<div class="row justify-content-center">
						<div class="col-md-9">
							<!-- Slider -->
							<div class="specialities-slider slider">
								@if($specialities->isNotEmpty())
							@foreach($specialities as $speciality)
								<!-- Slider Item -->
								<div class="speicality-item text-center">
									<div class="speicality-img">
										<img src="{{asset('assets/speciality_images/' . $speciality->speciality_img)}}" class="img-fluid" alt="Speciality">
										<span><i class="fa fa-circle" aria-hidden="true"></i></span>
									</div>
									<p>{{$speciality->speciality_name}}</p>
								</div>	

								<!-- /Slider Item -->
								
								
								@endforeach
						
	
							
								
								
								
					
							@else
									</div>
							<div class=" col-12 d-flex justify-content-center">
<p >There are no medical specialties listed at the moment.</p>
</div> 
					@endif
									<!-- /Slider -->
								
						</div>
					</div>
				</div>   
			</section>	 
			<!-- Clinic and Specialities -->
		  
			<!-- Popular Section -->
			<section class="section section-doctor" id="section-doctor">
				<div class="container-fluid">
				   <div class="row">
						<div class="col-lg-4">
							
							<div class="section-header">
    <h2>Book Our Doctor</h2>
    <p>Schedule an appointment with our expert medical professionals at your convenience.</p>
</div>

<div class="about-content">
    <p>Our clinic makes it easy for you to connect with experienced doctors across a variety of specialties. Whether you need a routine check up or a specialist consultation, booking is simple and quick.</p>
    
    <p>We offer flexible appointment times, both in person and online, to fit your schedule. Our team is committed to delivering high quality, personalized care for every patient.</p>
    
    <p>Don’t wait to get the care you need. Book your appointment today and take the first step toward better health and well being.</p>
</div>

						</div>
						<div class="col-lg-8">
							<div class="doctor-slider slider">
								@if($allDoctors->isNotEmpty())
							@foreach($allDoctors as $allDoctor)
								<!-- Doctor Widget -->
								<div class="profile-widget">
									<div class="doc-img">
										<a href="doctorprofile/{{$allDoctor->doctor_id}}">
											@if($allDoctor->profile_img !=null)
										<img class="img-fluid big-img" alt="User Image" src="{{asset('assets/doctor_profile_images/' . $allDoctor->profile_img)}}">
										@else
					<img class="img-fluid img-fluid-customize small-img" alt="User Image" 
					src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}">

																				@endif
										</a>
										<a href="{{url('addfavorite' , $allDoctor->doctor_id)}}" class="fav-btn">
											<i class="far fa-bookmark"></i>
										</a>
									</div>
									<div class="pro-content">
										<h3 class="title">
											<a href="doctorprofile/{{$allDoctor->doctor_id}}">{{$allDoctor->user_name}}</a> 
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
											    $availability = $doctorAvailability->firstWhere('doctor_id', $allDoctor->doctor_id);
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

	{{-- Price --}}
	@if($allDoctor->price !== null)
		<li>
			<i class="far fa-money-bill-alt"></i> 
		 @if($allDoctor->price == 0) Free @else  Rs {{ $allDoctor->price }} @endif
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
					
							
										@else
										</div>
								<div class=" col-12 d-flex justify-content-center align-items-center">
<p >There are no doctors available at the moment.</p>
</div> 
								@endif
						</div>
				   </div>
				</div>
			</section>
			<!-- /Popular Section -->
		   
		   <!-- Availabe Features -->
		   <section class="section section-features">
				<div class="container-fluid">
				   <div class="row">
						<div class="col-md-5 features-img">
							<img src="assets/img/features/feature.png" class="img-fluid" alt="Feature">
						</div>
						<div class="col-md-7">
							<div class="section-header">	
								<h2 class="mt-2">Availabe Features in Our Clinic</h2>
   <p>Our clinic is equipped with state of the art facilities designed to ensure comfort, safety, and the highest standard of care for every patient.</p>							</div>	
							<div class="features-slider slider">
								<!-- Slider Item -->
								<div class="feature-item text-center">
									<img src="assets/img/features/feature-01.jpg" class="img-fluid" alt="Feature">
									<p>Patient Ward</p>
								</div>
								<!-- /Slider Item -->
								
								<!-- Slider Item -->
								<div class="feature-item text-center">
									<img src="assets/img/features/feature-02.jpg" class="img-fluid" alt="Feature">
									<p>Test Room</p>
								</div>
								<!-- /Slider Item -->
								
								<!-- Slider Item -->
								<div class="feature-item text-center">
									<img src="assets/img/features/feature-03.jpg" class="img-fluid" alt="Feature">
									<p>ICU</p>
								</div>
								<!-- /Slider Item -->
								
								<!-- Slider Item -->
								<div class="feature-item text-center">
									<img src="assets/img/features/feature-04.jpg" class="img-fluid" alt="Feature">
									<p>Laboratory</p>
								</div>
								<!-- /Slider Item -->
								
								<!-- Slider Item -->
								<div class="feature-item text-center">
									<img src="assets/img/features/feature-05.jpg" class="img-fluid" alt="Feature">
									<p>Operation</p>
								</div>
								<!-- /Slider Item -->
								
								<!-- Slider Item -->
								<div class="feature-item text-center">
									<img src="assets/img/features/feature-06.jpg" class="img-fluid" alt="Feature">
									<p>Medical</p>
								</div>
								<!-- /Slider Item -->
							</div>
						</div>
				   </div>
				</div>
			</section>		
			<!-- Availabe Features -->
			


@endsection