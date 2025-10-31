@extends('layout.admin.adminmaster')

@section('admincontent')
<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">General Settings</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admindashboard">Dashboard</a></li>
		
									<li class="breadcrumb-item active">General Settings</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<div class="row">
						
						<div class="col-12">
							
							<!-- General -->
							
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">General</h4>
									</div>
									@if(session()->has('success'))
									<p class="alert alert-success">{{session()->get('success')}}</p> 


									@endif
									@if(session()->has('danger'))
									<p class="alert alert-danger">{{session()->get('danger')}}</p> 


									@endif
									<div class="card-body">
										<form action="editwebsettings/1" method="post">
									@csrf
											<div class="form-group">
												<label>Website Name</label>
    @if(isset($data))
        <input type="text" class="form-control" value="{{ $data->website_name }}" name="website_name">
    @else
        <input type="text" class="form-control" value="CARE" name="website_name">
    @endif											</div>
											@error('website_name')
<p class="alert alert-warning">{{$message}}</p>

											@enderror
                                            	<div class="form-group">
												<label>Website Link</label>
												@if(isset($data))
																								<input type="text" class="form-control" value="{{ $data->website_link }}" name="website_link">

												@else
																								<input type="text" class="form-control" value="https://.care.hospital/" name="website_link">

												@endif
											</div>
																@error('website_link')
<p class="alert alert-warning">{{$message}}</p>

											@enderror
											<div class="form-group">
												<label>Hospital Contact Number</label>
												@if(isset($data))
												<input type="text" class="form-control" value="{{ $data->Hospital_contact_number }}" name="Hospital_contact_number">
												@else
												<input type="text" class="form-control" value="13153695943" name="Hospital_contact_number">

												@endif

											</div>
																@error('Hospital_contact_number')
<p class="alert alert-warning">{{$message}}</p>

											@enderror
												<div class="submit-section submit-btn-bottom">
						<button type="submit" class="btn btn-primary submit-btn">Save Changes</button>
							</div>
											
										</form>
									</div>
								</div>
							
							<!-- /General -->
								
						</div>
					</div>
					
				</div>			
			</div>
			<!-- /Page Wrapper -->
		
        </div>
		<!-- /Main Wrapper -->

























@endsection