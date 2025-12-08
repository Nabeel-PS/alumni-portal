@extends('admin.layouts.app')
@section('content')
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4 class="font-size-18">Dashboard</h4>
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item active">Welcome to Indian School Salalah</li>
                                    </ol>
                                </div>
                            </div>

                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-xl-4 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="{{ asset('assets/images/services-icon/01.png') }}" alt="" >
                                            </div>
                                            <h5 class="font-size-16 text-uppercase mt-0 text-white-50">Registered Alumni</h5>
                                            <h4 class="font-weight-medium font-size-24">{{ number_format($registeredAlumni) }}</h4>

                                        </div>
                                        <div class="pt-2">


                                            <p class="text-white-50 mb-0 mt-1">Total registered</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="{{ asset('assets/images/services-icon/02.png') }}" alt="" >
                                            </div>
                                            <h5 class="font-size-16 text-uppercase mt-0 text-white-50">New Registration</h5>
                                            <h4 class="font-weight-medium font-size-24">{{ number_format($newRegistrationsThisMonth) }}</h4>
                                        </div>
                                        <div class="pt-2">


                                            <p class="text-white-50 mb-0 mt-1">This month</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="{{ asset('assets/images/services-icon/03.png') }}" alt="" >
                                            </div>
                                            <h5 class="font-size-16 text-uppercase mt-0 text-white-50">Pending Registration</h5>
                                            <h4 class="font-weight-medium font-size-24">{{ number_format($pendingRegistrations) }}</h4>

                                        </div>
                                        <div class="pt-2">


                                            <p class="text-white-50 mb-0 mt-1">Awaiting approval</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- end row -->

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                {{ session('success') }}
                            </div>
                        @endif

<div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        <h2 class="card-title mb-4 font-size-18">Awaiting Approval</h2>
                                        <div class="table-responsive">
                                        <table id="datatable-buttons" class="table table-striped table-bordered nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Image</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Profession</th>
                                                <th>Year of Passing</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>


                                            <tbody>
                                            @forelse($pendingUsers as $user)
                                            <tr>
                                                <td>{{ urldecode($user->name) }}</td>
                                                <td>
                                                    @if($user->profile && $user->profile->photo)
                                                        @php
                                                            $photos = explode(',', $user->profile->photo);
                                                            $recentPhoto = $photos[0] ?? null;
                                                        @endphp
                                                        @if($recentPhoto)
                                                            <img class="d-flex mr-3 rounded-circle" src="{{ asset('photos/' . $recentPhoto) }}" alt="Profile image" height="36">
                                                        @else
                                                            <img class="d-flex mr-3 rounded-circle" src="{{ asset('assets/images/users/profile-image-03.png') }}" alt="Generic placeholder image" height="36">
                                                        @endif
                                                    @else
                                                        <img class="d-flex mr-3 rounded-circle" src="{{ asset('assets/images/users/profile-image-03.png') }}" alt="Generic placeholder image" height="36">
                                                    @endif
                                                </td>
                                                <td>{{ urldecode($user->email) }}</td>
                                                <td>{{ $user->profile ? urldecode($user->profile->phone_no) : 'N/A' }}</td>
                                                <td>{{ $user->profile && $user->profile->profession ? urldecode($user->profile->profession->profession) : 'N/A' }}</td>
                                                <td>{{ $user->profile ? urldecode($user->profile->class_year) : 'N/A' }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button id="btnGroupVerticalDrop{{ $user->id }}" type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                    <i class="mdi mdi-chevron-down"></i>
                                                </button>
                                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop{{ $user->id }}">
                                                            @if($user->profile)
                                                                <a class="dropdown-item" href="{{ route('admin.user.profile.view', $user->profile->id) }}">View Profile</a>
                                                                <a class="dropdown-item" href="#" onclick="updateStatus({{ $user->profile->id }}, 1)">Accept</a>
                                                                <a class="dropdown-item" href="#" onclick="updateStatus({{ $user->profile->id }}, 2)">Reject</a>
                                                            @else
                                                                <a class="dropdown-item" href="#" disabled>No Profile Available</a>
                                                            @endif
                                                </div>
                                            </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No pending registrations</td>
                                            </tr>
                                            @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->


                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->


                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                Copyrights © <a href="#"><u><strong>Indian School Salalah</strong></u></a>. Sultanate of Oman All rights reserved.</span>
                            </div>
                        </div>
                    </div>
                </footer>

            </div>

<script>
function updateStatus(profileId, status) {
    if (confirm('Are you sure you want to ' + (status == 1 ? 'accept' : 'reject') + ' this registration?')) {
        // Create a form to submit the status update
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.profile.update", ":id") }}'.replace(':id', profileId);
        
        // Add CSRF token
        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Add status
        var statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        form.appendChild(statusInput);
        
        // Add method override for PATCH
        var methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection