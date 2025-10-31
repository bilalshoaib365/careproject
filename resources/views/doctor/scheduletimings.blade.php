@extends('layout.doctormaster')

@section('breadcrumb')

<!-- Breadcrumb -->
			<div class="breadcrumb-bar" data-doctor-id="{{ session()->get('doctorid') }}">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Schedule Timings</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Schedule Timings</h2>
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
						 
							<div class="row">
								<div class="col-sm-12">
									<div class="card">
										<div class="card-body">
											<h4 class="card-title">Schedule Timings</h4>
											<div class="profile-box">
									
												<div class="row">
													<div class="col-md-12">
														@error('start_time')
														<p class="alert alert-warning">{{$message}}</p>
														@enderror
															@error('end_time')
														<p class="alert alert-warning">{{$message}}</p>
														@enderror
														@if(session()->has('success'))
														<p class="alert alert-success">{{session()->get('success')}}</p>

														@endif
															@if(session()->has('danger'))
														<p class="alert alert-danger">{{session()->get('danger')}}</p>

														@endif
														<div class="card schedule-widget mb-0">
														
															<!-- Schedule Header -->
															<div class="schedule-header">
															
																<!-- Schedule Nav -->
																<div class="schedule-nav">
																	<ul class="nav nav-tabs nav-justified">
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_sunday">Sunday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link active" data-toggle="tab" href="#slot_monday">Monday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_tuesday">Tuesday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_wednesday">Wednesday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_thursday">Thursday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_friday">Friday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_saturday">Saturday</a>
																		</li>
																	</ul>
																</div>
																<!-- /Schedule Nav -->
																
															</div>
															<!-- /Schedule Header -->
															
															<!-- Schedule Content -->
															<div class="tab-content schedule-cont">
															
																<!-- Sunday Slot -->
																<div id="slot_sunday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slot</span> 

																			@if(isset($slot->sunday))
<a href="javascript:void(0)" 
   class="edit-link open-time-slot-modal" 
   data-day="sunday" 
   data-time="{{ $slot->sunday }}"
   data-toggle="modal" 
   data-target="#edit_time_slot">
   <i class="fa fa-edit"></i> Edit Slot
</a>
																	</h4>

	<!-- Slot List -->
																	<div class="doc-times">
																		<div class="doc-slot-list">
																			{{$slot->sunday}}
																			<a href="#" class="delete_schedule delete-time-slot-link2"    data-day="sunday" 
   data-id="{{ session()->get('doctorid') }}">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																	
																	</div>
																	<!-- /Slot List -->
																	 @else
																	 <a class="edit-link open-time-slot-modal" data-toggle="modal" data-day="sunday" href="#add_time_slot_modal">
    <i class="fa fa-plus-circle"></i> Add Slot
</a>
																	</h4>
																	 <p class="text-muted mb-0">Not Available</p>

																@endif
																</div>
																<!-- /Sunday Slot -->

																<!-- Monday Slot -->
																<div id="slot_monday" class="tab-pane fade show active">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slot</span> 

																	
																@if(isset($slot->monday))
<a href="javascript:void(0)" 
   class="edit-link open-time-slot-modal" 
   data-day="monday" 
   data-time="{{ $slot->monday }}"
   data-toggle="modal" 
   data-target="#edit_time_slot">
   <i class="fa fa-edit"></i> Edit Slot
</a>

	
																	</h4>
	<!-- Slot List -->
																	<div class="doc-times">
																		<div class="doc-slot-list">
																			{{$slot->monday}}
																			<a href="#" class="delete_schedule delete-time-slot-link2"    data-day="monday" 
   data-id="{{ session()->get('doctorid') }}">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																	
																	</div>
																	<!-- /Slot List -->
																	 @else
																	 <a class="edit-link open-time-slot-modal" data-toggle="modal" data-day="monday" href="#add_time_slot_modal">
    <i class="fa fa-plus-circle"></i> Add Slot
</a>
																	</h4>
																	 <p class="text-muted mb-0">Not Available</p>

																@endif
																
																</div>
																<!-- /Monday Slot -->

																<!-- Tuesday Slot -->
																<div id="slot_tuesday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slot</span> 

																		@if(isset($slot->tuesday))
<a href="javascript:void(0)" 
   class="edit-link open-time-slot-modal" 
   data-day="tuesday" 
   data-time="{{ $slot->tuesday }}"
   data-toggle="modal" 
   data-target="#edit_time_slot">
   <i class="fa fa-edit"></i> Edit Slot
</a>
																	</h4>

	<!-- Slot List -->
																	<div class="doc-times">
																		<div class="doc-slot-list">
																			{{$slot->tuesday}}
																				<a href="#" class="delete_schedule delete-time-slot-link2"    data-day="tuesday" 
   data-id="{{ session()->get('doctorid') }}">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																	
																	</div>
																	<!-- /Slot List -->
																	 @else
																	 <a class="edit-link open-time-slot-modal" data-toggle="modal" data-day="tuesday" href="#add_time_slot_modal">
    <i class="fa fa-plus-circle"></i> Add Slot
</a>
																	</h4>
																	 <p class="text-muted mb-0">Not Available</p>

																@endif
																</div>
																<!-- /Tuesday Slot -->

																<!-- Wednesday Slot -->
																<div id="slot_wednesday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slot</span> 

																				@if(isset($slot->wednesday))

																				<a href="javascript:void(0)" 
   class="edit-link open-time-slot-modal" 
   data-day="wednesday" 
   data-time="{{ $slot->wednesday }}"
   data-toggle="modal" 
   data-target="#edit_time_slot">
   <i class="fa fa-edit"></i> Edit Slot
</a>
																	</h4>
	<!-- Slot List -->
																	<div class="doc-times">
																		<div class="doc-slot-list">
																			{{$slot->wednesday}}
																				<a href="#" class="delete_schedule delete-time-slot-link2"    data-day="wednesday" 
   data-id="{{ session()->get('doctorid') }}">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																	
																	</div>
																	<!-- /Slot List -->
																	  @else
																	 <a class="edit-link open-time-slot-modal" data-toggle="modal" data-day="wednesday" href="#add_time_slot_modal">
    <i class="fa fa-plus-circle"></i> Add Slot
</a>
																	</h4>
																	 <p class="text-muted mb-0">Not Available</p>

																@endif
																</div>
																<!-- /Wednesday Slot -->

																<!-- Thursday Slot -->
																<div id="slot_thursday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slot</span> 

																				@if(isset($slot->thursday))
																			<a href="javascript:void(0)" 
   class="edit-link open-time-slot-modal" 
   data-day="thursday" 
   data-time="{{ $slot->thursday }}"
   data-toggle="modal" 
   data-target="#edit_time_slot">
   <i class="fa fa-edit"></i> Edit Slot
</a>
																	</h4>
	<!-- Slot List -->
																	<div class="doc-times">
																		<div class="doc-slot-list">
																			{{$slot->thursday}}
																			<a href="#" class="delete_schedule delete-time-slot-link2"    data-day="thursday" 
   data-id="{{ session()->get('doctorid') }}">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																	
																	</div>
																	<!-- /Slot List -->
																	 @else
																	 <a class="edit-link open-time-slot-modal" data-toggle="modal" data-day="thursday" href="#add_time_slot_modal">
    <i class="fa fa-plus-circle"></i> Add Slot
</a>
																	</h4>
																	 <p class="text-muted mb-0">Not Available</p>

																@endif
																</div>
																<!-- /Thursday Slot -->

																<!-- Friday Slot -->
																<div id="slot_friday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slot</span> 

																				@if(isset($slot->friday))
																				<a href="javascript:void(0)" 
   class="edit-link open-time-slot-modal" 
   data-day="friday" 
   data-time="{{ $slot->friday }}"
   data-toggle="modal" 
   data-target="#edit_time_slot">
   <i class="fa fa-edit"></i> Edit Slot
</a>
																	</h4>
	<!-- Slot List -->
																	<div class="doc-times">
																		<div class="doc-slot-list">
																			{{$slot->friday}}
																				<a href="#" class="delete_schedule delete-time-slot-link2"    data-day="friday" 
   data-id="{{ session()->get('doctorid') }}">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																	
																	</div>
																	<!-- /Slot List -->
																	 @else
																	 <a class="edit-link open-time-slot-modal" data-toggle="modal" data-day="friday" href="#add_time_slot_modal">
    <i class="fa fa-plus-circle"></i> Add Slot
</a>
																	</h4>
																	 <p class="text-muted mb-0">Not Available</p>

																@endif
																</div>
																<!-- /Friday Slot -->

																<!-- Saturday Slot -->
																<div id="slot_saturday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slot</span> 

																				@if(isset($slot->saturday))
																			<a href="javascript:void(0)" 
   class="edit-link open-time-slot-modal" 
   data-day="saturday" 
   data-time="{{ $slot->saturday }}"
   data-toggle="modal" 
   data-target="#edit_time_slot">
   <i class="fa fa-edit"></i> Edit Slot
</a>
																	</h4>
	<!-- Slot List -->
																	<div class="doc-times">
																		<div class="doc-slot-list">
																			{{$slot->saturday}}
																			<a href="#" class="delete_schedule delete-time-slot-link2"    data-day="saturday" 
   data-id="{{ session()->get('doctorid') }}">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																	
																	</div>
																	<!-- /Slot List -->
																	 @else
																	 <a class="edit-link open-time-slot-modal" data-toggle="modal" data-day="saturday" href="#add_time_slot_modal">
    <i class="fa fa-plus-circle"></i> Add Slot
</a>
																	</h4>
																	 <p class="text-muted mb-0">Not Available</p>

																@endif
																</div>
																<!-- /Saturday Slot -->

															</div>
															<!-- /Schedule Content -->
															
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
								
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->







@endsection



	<!-- Add Time Slot Modal -->
		<div class="modal fade custom-modal" id="add_time_slot_modal">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Add Time Slots</h5>


				
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<form method="post" action="addTimeSlot/{{session()->get('doctorid')}}">
							@csrf
							 <input type="hidden" name="day" id="selected-day">
							<div class="hours-info">
								<div class="row form-row hours-cont">
									<div class="col-12 col-md-10">
										<div class="row form-row">
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>Start Time</label>
													<select class="form-control" name="start_time">
													
												<option value="12.00 am">12.00 am</option>
<option value="12.30 am">12.30 am</option>
<option value="1.00 am">1.00 am</option>
<option value="1.30 am">1.30 am</option>
<option value="2.00 am">2.00 am</option>
<option value="2.30 am">2.30 am</option>
<option value="3.00 am">3.00 am</option>
<option value="3.30 am">3.30 am</option>
<option value="4.00 am">4.00 am</option>
<option value="4.30 am">4.30 am</option>
<option value="5.00 am">5.00 am</option>
<option value="5.30 am">5.30 am</option>
<option value="6.00 am">6.00 am</option>
<option value="6.30 am">6.30 am</option>
<option value="7.00 am">7.00 am</option>
<option value="7.30 am">7.30 am</option>
<option value="8.00 am">8.00 am</option>
<option value="8.30 am">8.30 am</option>
<option value="9.00 am">9.00 am</option>
<option value="9.30 am">9.30 am</option>
<option value="10.00 am">10.00 am</option>
<option value="10.30 am">10.30 am</option>
<option value="11.00 am">11.00 am</option>
<option value="11.30 am">11.30 am</option>
<option value="12.00 pm">12.00 pm</option>
<option value="12.30 pm">12.30 pm</option>
<option value="1.00 pm">1.00 pm</option>
<option value="1.30 pm">1.30 pm</option>
<option value="2.00 pm">2.00 pm</option>
<option value="2.30 pm">2.30 pm</option>
<option value="3.00 pm">3.00 pm</option>
<option value="3.30 pm">3.30 pm</option>
<option value="4.00 pm">4.00 pm</option>
<option value="4.30 pm">4.30 pm</option>
<option value="5.00 pm">5.00 pm</option>
<option value="5.30 pm">5.30 pm</option>
<option value="6.00 pm">6.00 pm</option>
<option value="6.30 pm">6.30 pm</option>
<option value="7.00 pm">7.00 pm</option>
<option value="7.30 pm">7.30 pm</option>
<option value="8.00 pm">8.00 pm</option>
<option value="8.30 pm">8.30 pm</option>
<option value="9.00 pm">9.00 pm</option>
<option value="9.30 pm">9.30 pm</option>
<option value="10.00 pm">10.00 pm</option>
<option value="10.30 pm">10.30 pm</option>
<option value="11.00 pm">11.00 pm</option>
<option value="11.30 pm">11.30 pm</option>


													</select>
												</div> 
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>End Time</label>
													<select class="form-control" name="end_time"> 
												
												<option value="12.00 am">12.00 am</option>
<option value="12.30 am">12.30 am</option>
<option value="1.00 am">1.00 am</option>
<option value="1.30 am">1.30 am</option>
<option value="2.00 am">2.00 am</option>
<option value="2.30 am">2.30 am</option>
<option value="3.00 am">3.00 am</option>
<option value="3.30 am">3.30 am</option>
<option value="4.00 am">4.00 am</option>
<option value="4.30 am">4.30 am</option>
<option value="5.00 am">5.00 am</option>
<option value="5.30 am">5.30 am</option>
<option value="6.00 am">6.00 am</option>
<option value="6.30 am">6.30 am</option>
<option value="7.00 am">7.00 am</option>
<option value="7.30 am">7.30 am</option>
<option value="8.00 am">8.00 am</option>
<option value="8.30 am">8.30 am</option>
<option value="9.00 am">9.00 am</option>
<option value="9.30 am">9.30 am</option>
<option value="10.00 am">10.00 am</option>
<option value="10.30 am">10.30 am</option>
<option value="11.00 am">11.00 am</option>
<option value="11.30 am">11.30 am</option>
<option value="12.00 pm">12.00 pm</option>
<option value="12.30 pm">12.30 pm</option>
<option value="1.00 pm">1.00 pm</option>
<option value="1.30 pm">1.30 pm</option>
<option value="2.00 pm">2.00 pm</option>
<option value="2.30 pm">2.30 pm</option>
<option value="3.00 pm">3.00 pm</option>
<option value="3.30 pm">3.30 pm</option>
<option value="4.00 pm">4.00 pm</option>
<option value="4.30 pm">4.30 pm</option>
<option value="5.00 pm">5.00 pm</option>
<option value="5.30 pm">5.30 pm</option>
<option value="6.00 pm">6.00 pm</option>
<option value="6.30 pm">6.30 pm</option>
<option value="7.00 pm">7.00 pm</option>
<option value="7.30 pm">7.30 pm</option>
<option value="8.00 pm">8.00 pm</option>
<option value="8.30 pm">8.30 pm</option>
<option value="9.00 pm">9.00 pm</option>
<option value="9.30 pm">9.30 pm</option>
<option value="10.00 pm">10.00 pm</option>
<option value="10.30 pm">10.30 pm</option>
<option value="11.00 pm">11.00 pm</option>
<option value="11.30 pm">11.30 pm</option>


													</select>
												</div> 
											</div>
										</div>
									</div>
								</div>
							</div>
							
						
							<div class="submit-section text-center">
								<button type="submit" class="btn btn-primary submit-btn">Save Changes</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
		<!-- /Add Time Slot Modal -->
		
		<!-- Edit Time Slot Modal -->
		<div class="modal fade custom-modal" id="edit_time_slot">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Edit Time Slots</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<form method="post" action="addTimeSlot/{{ session()->get('doctorid') }}">
							 @csrf
    <input type="hidden" name="day" value="">
							<div class="hours-info">
								<div class="row form-row hours-cont">
									<div class="col-12 col-md-10">
										<div class="row form-row">
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>Start Time</label>
													   <select class="form-control" name="start_time">
													
														<option value="12.00 am">12.00 am</option>
<option value="12.30 am">12.30 am</option>
<option value="1.00 am">1.00 am</option>
<option value="1.30 am">1.30 am</option>
<option value="2.00 am">2.00 am</option>
<option value="2.30 am">2.30 am</option>
<option value="3.00 am">3.00 am</option>
<option value="3.30 am">3.30 am</option>
<option value="4.00 am">4.00 am</option>
<option value="4.30 am">4.30 am</option>
<option value="5.00 am">5.00 am</option>
<option value="5.30 am">5.30 am</option>
<option value="6.00 am">6.00 am</option>
<option value="6.30 am">6.30 am</option>
<option value="7.00 am">7.00 am</option>
<option value="7.30 am">7.30 am</option>
<option value="8.00 am">8.00 am</option>
<option value="8.30 am">8.30 am</option>
<option value="9.00 am">9.00 am</option>
<option value="9.30 am">9.30 am</option>
<option value="10.00 am">10.00 am</option>
<option value="10.30 am">10.30 am</option>
<option value="11.00 am">11.00 am</option>
<option value="11.30 am">11.30 am</option>
<option value="12.00 pm">12.00 pm</option>
<option value="12.30 pm">12.30 pm</option>
<option value="1.00 pm">1.00 pm</option>
<option value="1.30 pm">1.30 pm</option>
<option value="2.00 pm">2.00 pm</option>
<option value="2.30 pm">2.30 pm</option>
<option value="3.00 pm">3.00 pm</option>
<option value="3.30 pm">3.30 pm</option>
<option value="4.00 pm">4.00 pm</option>
<option value="4.30 pm">4.30 pm</option>
<option value="5.00 pm">5.00 pm</option>
<option value="5.30 pm">5.30 pm</option>
<option value="6.00 pm">6.00 pm</option>
<option value="6.30 pm">6.30 pm</option>
<option value="7.00 pm">7.00 pm</option>
<option value="7.30 pm">7.30 pm</option>
<option value="8.00 pm">8.00 pm</option>
<option value="8.30 pm">8.30 pm</option>
<option value="9.00 pm">9.00 pm</option>
<option value="9.30 pm">9.30 pm</option>
<option value="10.00 pm">10.00 pm</option>
<option value="10.30 pm">10.30 pm</option>
<option value="11.00 pm">11.00 pm</option>
<option value="11.30 pm">11.30 pm</option>


													</select>
												</div> 
											</div>
											<div class="col-12 col-md-6">
												<div class="form-group">
													<label>End Time</label>
													    <select class="form-control" name="end_time">
													
												<option value="12.00 am">12.00 am</option>
<option value="12.30 am">12.30 am</option>
<option value="1.00 am">1.00 am</option>
<option value="1.30 am">1.30 am</option>
<option value="2.00 am">2.00 am</option>
<option value="2.30 am">2.30 am</option>
<option value="3.00 am">3.00 am</option>
<option value="3.30 am">3.30 am</option>
<option value="4.00 am">4.00 am</option>
<option value="4.30 am">4.30 am</option>
<option value="5.00 am">5.00 am</option>
<option value="5.30 am">5.30 am</option>
<option value="6.00 am">6.00 am</option>
<option value="6.30 am">6.30 am</option>
<option value="7.00 am">7.00 am</option>
<option value="7.30 am">7.30 am</option>
<option value="8.00 am">8.00 am</option>
<option value="8.30 am">8.30 am</option>
<option value="9.00 am">9.00 am</option>
<option value="9.30 am">9.30 am</option>
<option value="10.00 am">10.00 am</option>
<option value="10.30 am">10.30 am</option>
<option value="11.00 am">11.00 am</option>
<option value="11.30 am">11.30 am</option>
<option value="12.00 pm">12.00 pm</option>
<option value="12.30 pm">12.30 pm</option>
<option value="1.00 pm">1.00 pm</option>
<option value="1.30 pm">1.30 pm</option>
<option value="2.00 pm">2.00 pm</option>
<option value="2.30 pm">2.30 pm</option>
<option value="3.00 pm">3.00 pm</option>
<option value="3.30 pm">3.30 pm</option>
<option value="4.00 pm">4.00 pm</option>
<option value="4.30 pm">4.30 pm</option>
<option value="5.00 pm">5.00 pm</option>
<option value="5.30 pm">5.30 pm</option>
<option value="6.00 pm">6.00 pm</option>
<option value="6.30 pm">6.30 pm</option>
<option value="7.00 pm">7.00 pm</option>
<option value="7.30 pm">7.30 pm</option>
<option value="8.00 pm">8.00 pm</option>
<option value="8.30 pm">8.30 pm</option>
<option value="9.00 pm">9.00 pm</option>
<option value="9.30 pm">9.30 pm</option>
<option value="10.00 pm">10.00 pm</option>
<option value="10.30 pm">10.30 pm</option>
<option value="11.00 pm">11.00 pm</option>
<option value="11.30 pm">11.30 pm</option>


													</select>
												</div> 
											</div>
										</div>
									</div>
								</div>
								
							

							</div>
							
							<div class="add-more mb-3">
								<a href="#" class="text-danger delete-time-slot-link"> Delete</a>
							</div>
							<div class="submit-section text-center">
								<button type="submit" class="btn btn-primary submit-btn">Save Changes</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
		<!-- /Edit Time Slot Modal -->
