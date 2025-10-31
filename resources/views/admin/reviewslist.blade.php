@extends('layout.admin.adminmaster')

@section('admincontent')

			@php
										use Carbon\Carbon;
										use App\Models\patient_reviews;
										use App\Models\patient_profile_data;
										use App\Models\doctor_profile_data;
										@endphp
			<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">Reviews</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admindashboard">Dashboard</a></li>
									<li class="breadcrumb-item active">Reviews</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<div class="row">
						<div class="col-sm-12">
								@if(session()->has('danger'))

<p class="alert alert-danger">{{session()->get('danger')}}</p>

@endif
	@if(session()->has('success'))

<p class="alert alert-success">{{session()->get('success')}}</p>

@endif
							<div class="card">
								<div class="card-body">
									<div class="table-responsive">
										<table class="datatable table table-hover table-center mb-0">
											<thead>
												<tr>
													<th>Patient Name</th>
													<th>Doctor Name</th>
													<th>Ratings</th>
													<th>Description</th>
													<th>Date</th>
													<th class="text-right">Actions</th>
												</tr>
											</thead>
											<tbody>
												@if($reviews)
												@foreach($reviews as $review)
												<tr>
													
@php
$rating=patient_reviews::where('doctor_id',$review->doctor_id)->avg('rating');
$avergeRating=round($rating);
$date=Carbon::parse($review->created_at)->format('d M Y');
$time=Carbon::parse($review->created_at)->format('h: i A');
$patient_img=patient_profile_data::where('patient_id',$review->patient_id)->first();
$doctor_img=doctor_profile_data::where('doctor_id',$review->doctor_id)->first();

										@endphp
													<td>
														<h2 class="table-avatar">
															<a href="{{url('patientprofile' , $review->patient_id)}}" class="avatar avatar-sm mr-2">

@if(isset($patient_img->profile_img))

																<img class="avatar-img rounded-circle" src="{{asset('assets/patient_profile_images/' . $patient_img->profile_img )}}" alt="User Image">
									@else
																			<img class="avatar-img rounded-circle" src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image">
						
									
									@endif
															
															</a>
															<a href="{{url('patientprofile' , $review->patient_id)}}">{{$review->patient_name}}</a>
														</h2>
													</td>
													<td>
														<h2 class="table-avatar">
															<a href="{{url('doctorprofile' , $review->doctor_id)}}" class="avatar avatar-sm mr-2">
																@if(isset($doctor_img->profile_img))

																<img class="avatar-img rounded-circle" src="{{asset('assets/doctor_profile_images/' . $doctor_img->profile_img )}}" alt="User Image">
									@else
																			<img class="avatar-img rounded-circle" src="{{asset('adminassets/assets/admin_profile_images/default.jpg')}}" alt="User Image">
						
									
									@endif
															</a>
															<a href="{{url('doctorprofile' , $review->doctor_id)}}">Dr. {{$review->doctor_name}}</a>
														</h2>
													</td>

													<td>
														@for($i=0;$i<$avergeRating;$i++)
														<i class="fe fe-star text-warning"></i>
														@endfor
													</td>
													
													<td>
													{{$review->review_desc}}
													</td>
														<td>{{$date}} <br><small>{{$time}}</small></td>
													<td class="text-right">
														<div class="actions">
															<a class="btn btn-sm bg-danger-light" data-toggle="modal" href="#delete_modal">
																<i class="fe fe-trash"></i> Delete
															</a>
															
														</div>
													</td>
												</tr>
												<!-- Delete Modal -->
			<div class="modal fade" id="delete_modal" aria-hidden="true" role="dialog">
				<div class="modal-dialog modal-dialog-centered" role="document" >
					<div class="modal-content">
					<!--	<div class="modal-header">
							<h5 class="modal-title">Delete</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>-->
					
						<div class="modal-body">
							<div class="form-content p-2">
								<h4 class="modal-title">Delete</h4>
								<p class="mb-4">Are you sure want to delete?</p>
								<button type="button" class="btn btn-primary"><a href="{{url('deleteReview' , $review->id)}}" >Save </a></button>
								<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- /Delete Modal -->
												@endforeach
											@endif
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>			
					</div>
					
				</div>			
			</div>
			<!-- /Page Wrapper -->
			
			
        </div>
		<!-- /Main Wrapper -->
























@endsection