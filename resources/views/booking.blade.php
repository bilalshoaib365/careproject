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
			<div class="content">
				<div class="container">
				
					<div class="row">
						<div class="col-12">
						
							<div class="card">
								<div class="card-body">
									<div class="booking-doc-info">
										<a href="{{url('doctorprofile' , $doctorData->doctor_id)}}" class="booking-doc-img">
											@if(!empty($doctorData) && isset($doctorData->profile_img))
											<img src="{{asset('assets/doctor_profile_images/' . $doctorData->profile_img)}}" alt="User Image">
										@else


										<img src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" class="img-fluid" alt="User Image">

										@endif
										
										</a>
										<div class="booking-info">
												@if(!empty($doctorData) && isset($doctorData->user_name))
											<h4><a href="{{url('doctorprofile' , $doctorData->doctor_id)}}">Dr. {{$doctorData->user_name}}</a></h4>
											@endif
																@php
$rating=patient_reviews::where('doctor_id',$doctorData->doctor_id)->avg('rating');
$avergeRating=round($rating);
$reviewCount=patient_reviews::where('doctor_id',$doctorData->doctor_id)->count();



										@endphp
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
												@if(!empty($doctorData) && isset($doctorData->country) && isset($doctorData->city))
											<p class="text-muted mb-0"><i class="fas fa-map-marker-alt"></i> {{$doctorData->city . ',' . $doctorData->country}}</p>
									@endif
										</div>
									</div>
								</div>
							</div>
								@if(session()->has('danger'))
							<p class="alert alert-danger">{{session()->get('danger')}}</p>
						@endif
							@if(session()->has('warning'))
<p class="alert alert-warning">{{session()->get('warning')}}</p>

							@endif
							<form  method="POST" @if(!empty($doctorData) && isset($doctorData->doctor_id)) action="{{ url('checkoutProceed' , $doctorData->doctor_id ) }}" @endif id="bookingForm">
							@csrf
							<!-- Schedule Widget -->
					
							<div class="card booking-schedule schedule-widget">
							
								<!-- Schedule Header -->
								<div class="schedule-header">
									<div class="row">
										<div class="col-md-12">
										
											<!-- Day Slot -->
											<div class="day-slot">
												<ul>
													
													@foreach($weekDates as $date)
													<li>
														<span>{{$date['day']}}</span>
														<span class="slot-date">{{$date['date']}} <small class="slot-year">{{$date['year']}}</small></span>
													</li>
													@endforeach
													
												</ul>
											</div>
											<!-- /Day Slot -->
											
										</div>
									</div>
								</div>
								<!-- /Schedule Header -->
								
								<!-- Schedule Content -->
								<div class="schedule-cont">
									<div class="row">
										<div class="col-md-12">
										
											<!-- Time Slot -->
											<div class="time-slot">
												<ul class="clearfix">
    @foreach($weekDates as $day)
        @php
            $dayKey = $day['dayHalf'];
            $slots = $timeSlotsByDay[$dayKey] ?? [];
        @endphp
        <li>
            @forelse($slots as $slot)
                @php
                    [$hour, $meridian] = explode(' ', $slot); 
                @endphp
                <a class="timing "data-time="{{ $slot }}"  data-date="{{ $day['date'] }} {{ $day['year'] }}" >
                    <span >{{ $hour }}</span> <span>{{ $meridian }}</span>
                </a>
            @empty
			<div class="col-12  text-center">
                <span >No slots</span>
				
</div>
            @endforelse
        </li>
    @endforeach
</ul>
											</div>
											<!-- /Time Slot -->
											
										</div>
									</div>
								</div>
								<!-- /Schedule Content -->
								
							</div>
							<!-- /Schedule Widget -->
							<input type="hidden" name="time" id="selected_time_input" value="">
<input type="hidden" name="date" id="selected_date_input" value="">
							<!-- Submit Section -->
							<div class="submit-section proceed-btn text-right">
								<button type="submit" class=" btn btn-primary submit-btn">Proceed to Book</button>
							</div>
							<!-- /Submit Section -->
</form>
						</div>
					</div>
				</div>

			</div>		
			<!-- /Page Content -->






























@endsection