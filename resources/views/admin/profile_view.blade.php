@extends('admin.layouts.app')
@section('content')
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="page-title-box">
                            <h4 class="font-size-18">Profile View</h4>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item active">Welcome to Indian School Salalah</li>
                            </ol>
                        </div>
                    </div>

                </div>
                <!-- end page title -->

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-warning alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        {{ session('error') }}
                    </div>
                @endif
                <div class="container">
                    <div class="row">
                        <div class="col-xl-2 col-md-6">


                            <div id="carouselExampleFade" class="carousel slide carousel-fade" data-ride="carousel">

                                <div class="carousel-inner">

                                    <div class="carousel-item active">
                                        <img data-toggle="modal" data-target="#pictureModal" class="d-block img-fluid" src="{{ asset('photos/'.explode(',', $profile->photo)[0]) }}" alt="First slide">
                                    </div>
                                    <div class="carousel-item">
                                        <img data-toggle="modal" data-target="#pictureModal" class="d-block img-fluid" src="{{ asset('photos/'.explode(',', $profile->photo)[1]) }}" alt="Second slide">
                                    </div>

                                </div>
                                <a class="carousel-control-prev" href="#carouselExampleFade" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carouselExampleFade" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>

                        </div>

                        <div class="col-xl-10 col-md-6">
                            <div class="project-item card">
                                <div class="card-body">
                                    <h4 class="card-title">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <span style="color: #00a2de;font-weight: 600;">{{ $profile->name }}</span>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <span style="color: #00a2de;font-weight: 400;">Class of {{ $profile->class_year }}</span>
                                            </div>
                                        </div>
                                    </h4>
                                    <p class="card-title-desc"><span style="color: #00a2de;font-weight: 400;">{{ $profile->profession->designation }}</span></p>
                                    <textarea disabled required="" placeholder="i am with..." class="form-control text1" rows="4">{{ $profile->description }}</textarea>

                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-xs-3 col-md-5">

                            <div class="alert alert-info bg-info text-white border-0" role="alert">
                                <strong>Personal Details</strong>
                            </div>


                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">


                                    <div class="input-group">
                                        <input disabled type="date" name="dob"  value="{{ $profile->dob }}" class="form-control form1" placeholder="mm/dd/yyyy" id="datepicker-autoclose" required>

                                    </div><!-- input-group -->
                                    <label class="lab2">Date of Birth</label>
                                </div>
                                <div class="col-md-4">
                                    <div class="">
                                        <input disabled type="text" name="marital_status"  value="{{ $profile->gender }}" class="form-control form1" />
                                    </div>
                                    <label class="lab2">Gender</label>
                                </div>

                                <div class="col-md-4">
                                    <div class="">
                                        <input disabled type="text" name="marital_status"  value="{{ $profile->marital_status }}" class="form-control form1" />
                                    </div>
                                    <label class="lab2">Marital Status</label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input disabled type="text" name="nationality"  value="{{ $profile->nationality }}" class="form-control form1" required="" placeholder="Enter Nationality">
                                    </div>
                                    <label class="lab2">Nationality</label>
                                </div>
                                                                <div class="col-md-4 mt-3">
    <div class="">
        <input type="text" disabled name="gr_no" value="{{ $profile->gr_no }}" class="form-control form1" placeholder="Enter GR. No. (Optional)">
    </div>
    <label class="lab2">GR. No. (Optional )</label>
</div>

<!-- NEW FIELD: Contact Number with Country Code -->
<div class="col-md-4 mt-3">
    <div class="">
        <input type="text" disabled name="contact_number" value="{{ $profile->contact_number }}" class="form-control form1" placeholder="Contact Number (with Country Code)">
    </div>
    <label class="lab2">Contact Number (with Country Code)</label>
</div>
                                <div class="col-md-4 mt-3">
                                    <div class="">
                                        <input disabled type="text" name="phone_no"  value="{{ $profile->phone_no }}" onblur="javascript:value=value.replace(/\D/g,'');" class="form-control form1" required="" placeholder="Phone Number">
                                    </div>
                                    <label class="lab2">Phone Number</label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input disabled type="text" name="current_residence"  value="{{ $profile->current_residence }}" class="form-control form1" required="" placeholder="Enter Location">
                                    </div>
                                    <label class="lab2">Current Residing Location</label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input disabled type="email" name="email"  value="{{ $profile->email }}" class="form-control form1" required="" placeholder="Enter Email ID">
                                    </div>
                                    <label class="lab2">Email ID</label>
                                </div>
                                {{--<div class="col-md-4 mt-3">
                                    <div class="">

                                        <input disabled type="password" name="password" id="password" class="form-control form1" placeholder="Enter Choose Password">
                                    </div>
                                    <label class="lab2">Choose Password</label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">
                                        <input disabled type="password" name="password_confirmation" class="form-control form1" placeholder="Enter Conform Password">
                                    </div>
                                    <label class="lab2">Conform Password</label>
                                </div>--}}
                            </div>
                            <div class="row">
                                <div class="col-md-6 mt-4">
                                    <div class="">

                                        <textarea disabled required="" name="present_address" class="form-control text1" rows="4">{{ $profile->present_address }}</textarea>
                                    </div>
                                    <label class="lab2">Present Address</label>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="">

                                        <textarea disabled name="permanent_address" required="" class="form-control text1" rows="4">{{ $profile->permanent_address }}</textarea>
                                    </div>
                                    <label class="lab2">Permanent Address</label>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-xs-3 col-md-5">

                            <div class="alert alert-info bg-info text-white border-0" role="alert">
                                <strong>Professional Details</strong>
                            </div>


                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title text-center mb-5" style="color: #00A2DE">Educational Qualification</h4>

                                    <div class="row qualification-div">
                                        @foreach($profile->qualification as $qualification)
                                            <div class="col-md-4">
                                                <div class="">
                                                    <input type="hidden" name="qualification_id[]" value="{{ $qualification->id }}" required="">
                                                    <input disabled type="text" name="qualification[]" value="{{ $qualification->qualification }}" class="form-control form1" required="" placeholder="Enter Qualification">

                                                </div>
                                                <label class="lab2">Qualification</label>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="">

                                                    <input disabled type="text" name="specialization[]" value="{{ $qualification->specialization }}" class="form-control form1" required="" placeholder="Enter Specialization">
                                                </div>
                                                <label class="lab2">Specialization</label>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="">

                                                    <input disabled type="number" name="duration[]" value="{{ $qualification->duration }}" class="form-control form1" required="" placeholder="Enter Duration">
                                                </div>
                                                <label class="lab2">Course Duration</label>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title text-center mb-5" style="color: #00A2DE">Professional Experience</h4>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="">

                                                <input disabled type="text" name="profession"  value="{{ $profile->profession->profession }}" class="form-control form1" required="" placeholder="Enter Occupation">
                                            </div>
                                            <label class="lab2">Occupation</label>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="">

                                                <input disabled type="text" name="industry"  value="{{ $profile->profession->industry }}" class="form-control form1" required="" placeholder="Enter Industry">
                                            </div>
                                            <label class="lab2">Industry</label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input disabled type="text" name="organization"  value="{{ $profile->profession->organization }}" class="form-control form1" required="" placeholder="Enter Organization">
                                            </div>
                                            <label class="lab2">Current Organization</label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input disabled type="text" name="designation"  value="{{ $profile->profession->designation }}" class="form-control form1" required="" placeholder="Enter Designation">
                                            </div>
                                            <label class="lab2">Designation</label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input disabled type="text" name="location"  value="{{ $profile->profession->location }}" class="form-control form1" required="" placeholder="Enter Location">
                                            </div>
                                            <label class="lab2">Location</label>
                                        </div>


                                    </div>
                                    <p class="text-center mt-5 p-2">
                                        &#X00A0;
                                    </p>

                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-xs-3 col-md-5">

                            <div class="alert alert-info bg-info text-white border-0" role="alert">
                                <strong>Contribution Preference</strong>
                            </div>


                        </div>
                    </div>
                    <div class="">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        @foreach($contributions  as $key => $contribution)
                                            <div class="custom-control custom-checkbox">
                                                <input type="hidden" name="contribution_id[{{ $contribution->id }}]" value="{{ $contribution->id }}" />
                                                <input disabled type="checkbox" name="contribution_answer[{{ $contribution->id }}]" {{ $profile->contributions[$contribution->id]==1?'checked=checked':'' }} value="1" class="custom-control-input" id="customCheck{{ $key+1 }}">
                                                <label class="custom-control-label lab1" for="customCheck{{ $key+1 }}">{{ $contribution->question }}</label>
                                            </div>
                                            @if($key == 3 && count($contributions) > 4)
                                    </div>
                                    <div class="col-md-6">
                                        @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-xs-3 col-md-5">

                            <div class="alert alert-info bg-info text-white border-0" role="alert">
                                <strong>School Life</strong>
                            </div>


                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">

                                    <div class="">
                                        <input disabled type="text" name="class_year" value="{{ $profile->class_year }}" onblur="javascript:value=value.replace(/\D/g,'');" class="form-control form1" placeholder="yyyy" id="datepicker-autoclose" required>

                                    </div><!-- input-group -->
                                    <label class="lab2">Year of Passing</label>
                                </div>
                            </div>

                            <div class="row mt-5">
                                @foreach($schoolLives  as $schoolLife)
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>{{ $schoolLife->question }}</label>
                                            <input type="hidden" name="school_life_id[]" value="{{ $schoolLife->id }}" />
                                            <textarea disabled required="" name="school_life_answer[]" class="form-control text1" rows="2" placeholder="{{ $schoolLife->placeholder }}">{{ $profile->schoolLives[$schoolLife->id] }}</textarea>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->



        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        Copyrights © <a href="https://www.indianschoolsalalah.com"><u><strong>Indian School Salalah</strong></u></a>. Sultanate of Oman All rights reserved.</span>
                    </div>
                </div>
            </div>
        </footer>

    </div>
@endsection

