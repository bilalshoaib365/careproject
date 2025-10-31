@extends('layout.admin.adminmaster')

@section('admincontent')

	<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-7 col-auto">
								<h3 class="page-title">Specialities</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admindashboard">Dashboard</a></li>
									<li class="breadcrumb-item active">Specialities</li>
								</ul>
							</div>
							<div class="col-sm-5 col">
								<a href="#Add_Specialities_details" data-toggle="modal" class="btn btn-primary float-right mt-2">Add</a>
							</div>
						</div>
					</div>
@if(session()->has('success'))
<p class="alert alert-success">{{session()->get('success')}}</p>
@endif

@if(session()->has('danger'))
<p class="alert alert-danger">{{session()->get('danger')}}</p>
@endif
					@error('speciality_name')
						<p class="alert alert-warning">{{$message}}</p>
											@enderror
											@error('speciality_img')
											<p class="alert alert-warning">{{$message}}</p>
											@enderror
					<!-- /Page Header -->
					<div class="row">
						<div class="col-sm-12">
							<div class="card">
								<div class="card-body">
									<div class="table-responsive">
										<table class="datatable table table-hover table-center mb-0">
											<thead>
												<tr>
													<th>#</th>
													<th>Specialities</th>
													<th class="text-right">Actions</th>
												</tr>
											</thead>
											<tbody>
											@foreach($data as $speciality)
<tr>
    <td>#SP00{{$i++}}</td>
    <td>
        <h2 class="table-avatar">
            <a href="/#section-specialities" class="avatar avatar-sm mr-2" target="_blank">
                <img class="avatar-img" src="{{ asset('assets/speciality_images/' . $speciality->speciality_img) }}" alt="{{ $speciality->speciality_name }}">
            </a>
            <a href="/#section-specialities" target="_blank">{{ $speciality->speciality_name }}</a>
        </h2>
    </td>
    <td class="text-right">
        <div class="actions">
      
            <a class="btn btn-sm bg-success-light" data-toggle="modal" href="#edit_speciality_{{ $speciality->id }}">
                <i class="fe fe-pencil"></i> Edit
            </a>
			<a  data-toggle="modal" href="#delete_modal" class="btn btn-sm bg-danger-light"> <i class="fe fe-trash"></i> Delete </a> </div> </td> </tr> 
			<!-- Delete Modal -->
			  <div class="modal fade" id="delete_modal" aria-hidden="true" role="dialog"> <div class="modal-dialog modal-dialog-centered" role="document" > <div class="modal-content"> <!--	<div class="modal-header"> <h5 class="modal-title">Delete</h5> <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button> </div>--> 
			<div class="modal-body"> <div class="form-content p-2"> <h4 class="modal-title">Delete</h4> <p class="mb-4">Are you sure want to delete?</p> <button type="button" class="btn btn-primary"><a href="deleteSpeciality/{{$speciality->id}}">Save</a> </button> <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> </div> </div> </div> </div> </div>
        </div>
    </td>
</tr>

<div class="modal fade" id="edit_speciality_{{ $speciality->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="post" action="editspeciality/{{$speciality->id}}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Edit Speciality</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Speciality Name</label>
                        <input type="text" name="speciality_name" class="form-control" value="{{ $speciality->speciality_name }}">
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="speciality_img" class="form-control">
                        <br>
                        <img src="{{ asset('assets/speciality_images/' . $speciality->speciality_img) }}" width="100">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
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
			
			
			<!-- Add Modal -->
			<div class="modal fade" id="Add_Specialities_details" aria-hidden="true" role="dialog">
				<div class="modal-dialog modal-dialog-centered" role="document" >
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title">Add Specialities</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
			
						<div class="modal-body">
							<form method="post" action="addSpeciality" enctype="multipart/form-data">
								@csrf
								<div class="row form-row">
									<div class="col-12 col-sm-6">
										<div class="form-group">
											<label>Specialities</label>
											<input type="text" class="form-control" name="speciality_name">
										</div>
									</div>
											
									<div class="col-12 col-sm-6">
										<div class="form-group">
											<label>Image</label>
											<input type="file"  class="form-control" name="speciality_img">
										</div>
									</div>
									
								</div>
								<button type="submit" class="btn btn-primary btn-block">Save Changes</button>
							</form>
						</div>
					</div>
				</div>
			</div>
			<!-- /ADD Modal -->
			
		
			

        </div>
		<!-- /Main Wrapper -->



















@endsection