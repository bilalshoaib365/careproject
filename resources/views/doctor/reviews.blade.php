@extends('layout.doctormaster')

@section('breadcrumb')
	@php
					
										use Carbon\Carbon;
							
						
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
									<li class="breadcrumb-item active" aria-current="page">Reviews</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Reviews</h2>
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
	</div>
						<div class="col-md-7 col-lg-8 col-xl-9">
							<div class="doc-review review-listing">
							
								<!-- Review Listing -->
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
											<img class="avatar rounded-circle" alt="User Image" src="{{asset('assets/patient_profile_images/' . $patientImage->profile_img)}}">
											@else

											<img class="avatar rounded-circle" alt="User Image" src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}">


											@endif
											<div class="comment-body">
												<div class="meta-data">
													<span class="comment-author">{{$review->patient_name}}</span>
													<span class="comment-date">Reviewed {{$date}}</span>
													<div class="review-count rating">
														@for($i=0; $i<$review->rating; $i++)
																<i class="fas fa-star filled"></i>

															@endfor
													</div>
												</div>
											@if($review->rating>3)			<p class="recommended"><i class="far fa-thumbs-up"></i>@else  <p class="not_recommended"><i class="far fa-thumbs-down"></i>   @endif{{$review->review_title}}</p>
												<p class="comment-content">
													{{$review->review_desc}}
												

												</p>
												
											</div>
										</div>
										
									
										
									</li>
									<!-- /Comment List -->
									 @endforeach
									@endif
							
									
									
									
									
									
								
									
								
									
								
								</ul>
								<!-- /Comment List -->
								
							</div>
						</div>
					</div>
				</div>

			</div>		
			<!-- /Page Content -->
   








@endsection