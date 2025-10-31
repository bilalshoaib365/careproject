@extends('layout.admin.adminmaster')

@section('admincontent')
<!-- Page Wrapper -->
<div class="page-wrapper">
    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <h3 class="page-title">List of Doctors</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="doctordashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Doctor</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        @if(session()->has('success'))
            <p class="alert alert-success">{{ session()->get('success') }}</p>
        @endif

        @if(session()->has('danger'))
            <p class="alert alert-danger">{{ session()->get('danger') }}</p>
        @endif

        <!-- Doctor Table -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="datatable table table-hover table-center mb-0">
                                <thead>
                                    <tr>
                                        <th>Doctor Name</th>
                                        <th>Speciality</th>
                                        <th>Member Since</th>
                                        <th>Account Status</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach($doctorData as $doctor)
                                        <tr>
                                            <td>
                                                <h2 class="table-avatar">
                                                    <a href="doctorprofile/{{$doctor->id}}" class="avatar avatar-sm mr-2">
                                                        @php
                                                            $specialities = $doctorSpeciality->where('doctor_id', $doctor->id);
                                                        @endphp
                                                        @if($specialities->count() > 0 && $specialities->first()->profile_img != '')
                                                            <img class="avatar-img rounded-circle" src="{{ asset('assets/doctor_profile_images/' . $specialities->first()->profile_img) }}" alt="User Image">
                                                        @else
                                                            <img class="avatar-img rounded-circle" src="{{ asset('adminassets/assets/admin_profile_images/default.jpg') }}" alt="User Image">
                                                        @endif
                                                    </a>
                                                    <a href="doctorprofile/{{$doctor->id}}">Dr. {{ $doctor->user_name }}</a>
                                                </h2>
                                            </td>

                                           <td>
    @php
        $specialities = $doctorSpeciality->where('doctor_id', $doctor->id);
    @endphp

    @if($doctor->status == 'approved')
        @if($specialities && $specialities->count() > 0)
            @foreach($specialities as $speciality)
                @if($speciality->specialization)
                    <p>{{ $speciality->specialization }}</p>
                @else
                    <p>Not mentioned yet</p>
                @endif
            @endforeach
        @else
            <p>Not mentioned yet</p>
        @endif
    @else
        <p>Speciality visible after approval</p>
    @endif
</td>


                                            <td>
                                                {{ $doctor->created_at->format('d/m/Y') }}<br>
                                                <small>{{ $doctor->created_at->format('h:i A') }}</small>
                                            </td>

                                        <td>
    <form action="{{ url('updateDoctorStatus/' . $doctor->id) }}" method="POST">
        @csrf
        <div class="dropdown">
            <button class="btn btn-sm 
                @if($doctor->status == 'approved') btn-success 
                @elseif($doctor->status == 'pending') btn-warning 
                @else btn-danger 
                @endif 
                dropdown-toggle" type="button" id="statusDropdown{{ $doctor->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                {{ ucfirst($doctor->status) }}
            </button>
            <div class="dropdown-menu" aria-labelledby="statusDropdown{{ $doctor->id }}">
                <button class="dropdown-item" type="submit" name="status" value="approved">✅ Approved</button>
                <button class="dropdown-item" type="submit" name="status" value="pending">⏳ Pending</button>
                <button class="dropdown-item" type="submit" name="status" value="cancelled">❌ Cancelled</button>
            </div>
        </div>
    </form>
</td>


                                            <td>
                                         
                                                </form>
                                            </td>
                                        </tr>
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
@endsection
