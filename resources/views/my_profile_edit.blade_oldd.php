<!doctype html>
<html lang="en">


<head>
    <meta charset="utf-8" />
    <title>Indian School Salalah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Indian School Salalah" name="description" />
    <meta content="Indian School Salalah" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">

    <!-- Lightbox css -->
    <link href="{{ asset('assets/libs/magnific-popup/magnific-popup.css') }}" rel="stylesheet" type="text/css" />

    <!-- Bootstrap Css -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/libs/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css') }}" rel="stylesheet" />

</head>

<body data-sidebar="dark">

<!-- Begin page -->
<div id="layout-wrapper">


    <!-- ========== Left Sidebar Start ========== -->

    <!-- Left Sidebar End -->

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="">

        <div class="page-content pb-0 pt-3">
            <div class="container">
                <!-- start page title -->
                    <div class="row align-items-center">
                        <div class="col-sm-6 col-6">
                            <div class="page-title-box">
                                <a href="{{ route('home') }}"><img class="logo1" class="logo1" src="{{ asset('assets/images/logo.png') }}" alt=""></a>

                            </div>
                        </div>
                        <div class="col-sm-6 text-right">
                            <div class="page-title-box">
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();" class="btn btn2 w-md waves-effect waves-light text-white">Logout</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </div>

                    </div>
                <form method="POST" name="regForm" action="{{ route('my.profile.update', encrypt($profile->id)) }}" enctype="multipart/form-data">
                {{ method_field('PUT') }}
                {{ csrf_field() }}
                    <!-- end page title -->
                    <div class="row">
                        <div class="col-xl-2 col-md-6">

                            <!-- Modal -->
                            <div id="pictureModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary">
                                            <h5 class="modal-title mt-0 text-white" id="myModalLabel">Edit Profile Photo</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-hidden="true">×</button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Choose Old Photo</label>
                                                <input type="file" onchange="validateimg(this);" class="form-control" name="childhood_photo" id="childhood_image">
                                                <span class="text-danger">Image size must be 300*350 pixels</span>
                                            </div>
                                            <div class="form-group">
                                                <label>Choose New Photo</label>
                                                <input type="file" onchange="validateimg(this);" class="form-control" name="recent_photo" id="recent_image">
                                                <span class="text-danger">Image size must be 300*350 pixels</span>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">Close</button>
                                            {{--<button type="button" class="btn btn-primary">Save changes</button>--}}
                                        </div>
                                    </div>
                                </div>
                            </div>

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
                            <button style="margin-top: -50px;
    /* position: absolute; */
    z-index: 9999;" type="button" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#pictureModal"><i style="font-size: 20px;" class="ion ion-md-photos"></i></button>
                        </div>

                        <div class="col-xl-10 col-md-6">
                            <div class="project-item card">
                                <div class="card-body">
                                    <h4 class="card-title">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="text" name="name" value="{{ $profile->name }}" class="form-control form1" required="" placeholder="Full Name">
                                                {{--<span style="color: #00a2de;font-weight: 600;">FULL NAME</span>--}}
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <span style="color: #00a2de;font-weight: 400;">Class of {{ $profile->class_year }}</span>`
                                            </div>
                                        </div>
                                    </h4>
                                    <textarea required="" name="description" placeholder="i am with..." class="form-control text1" rows="4" required>{{ $profile->description }}</textarea>


                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- end row -->
                    @if(session('success'))
                        <div id="successModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary" style="background-color: #00a2de !important;">
                                        <h5 class="modal-title mt-0 text-white" id="myModalLabel">Profile Edit</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-hidden="true">×</button>
                                    </div>
                                    <div class="modal-body">
                                        <p>{{ session('success') }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn2 w-md waves-effect waves-light" data-dismiss="modal">Close</button>
                                        {{--<button type="button" class="btn btn-primary">Save changes</button>--}}
                                    </div>
                                </div>
                            </div>
                        </div>

                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            {{ session('error') }}
                        </div>
                    @endif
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
                                        <input type="date" name="dob"  value="{{ $profile->dob }}" class="form-control form1" placeholder="mm/dd/yyyy" id="datepicker-autoclose" required>

                                    </div><!-- input-group -->
                                    <label class="lab2">Date of Birth <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-4">
                                    <div class="">
                                        <select class="form-control form1" name="gender" required>
                                            <option class="text-center" value="">Select</option>
                                            <option class="text-center" value="male" {{ $profile->gender=="male"?'selected="selected"':'' }}>Male</option>
                                            <option class="text-center" value="female" {{ $profile->gender=="female"?'selected="selected"':'' }}>Female</option>
                                        </select>
                                    </div>
                                    <label class="lab2">Gender <span class="text-danger">*</span></label>
                                </div>

                                <div class="col-md-4">
                                    <div class="">
                                        <select class="form-control form1" name="marital_status" required>
                                            <option class="text-center" value="">Select</option>
                                            <option value="married" {{ $profile->marital_status=="married"?'selected="selected"':'' }}>Married</option>
                                            <option value="unmarried" {{ $profile->marital_status=="unmarried"?'selected="selected"':'' }}>UnMarried</option>

                                        </select>
                                    </div>
                                    <label class="lab2">Marital Status <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input type="text" name="nationality"  value="{{ $profile->nationality }}" class="form-control form1" required="" placeholder="Enter Nationality">
                                    </div>
                                    <label class="lab2">Nationality <span class="text-danger">*</span></label>
                                </div>
                                <!-- NEW FIELD: GR. No. -->
<div class="col-md-4 mt-3">
    <div class="">
        <input type="text" name="gr_no" value="{{ $profile->gr_no }}" class="form-control form1" placeholder="Enter GR. No. (Optional)">
    </div>
    <label class="lab2">GR. No.</label>
</div>

<!-- NEW FIELD: Contact Number with Country Code -->
<div class="col-md-4 mt-3">
    <div class="">
        <input type="text" name="contact_number" value="{{ $profile->contact_number }}" class="form-control form1" placeholder="Contact Number (with Country Code)">
    </div>
    <label class="lab2">Contact Number (with Country Code)</label>
</div>

                                <div class="col-md-4 mt-3">
                                    <div class="">
                                        <input type="text" name="phone_no"  value="{{ $profile->phone_no }}" onblur="javascript:value=value.replace(/\D/g,'');" class="form-control form1" required="" placeholder="Phone Number">
                                    </div>
                                    <label class="lab2">Phone Number <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input type="text" name="current_residence"  value="{{ $profile->current_residence }}" class="form-control form1" required="" placeholder="Enter Location">
                                    </div>
                                    <label class="lab2">Current Residing Location <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input type="email" name="email"  value="{{ $profile->email }}" class="form-control form1" required="" placeholder="Enter Email ID">
                                    </div>
                                    <label class="lab2">Email ID <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input type="password" name="password" id="password" class="form-control form1" placeholder="Choose A Password">
                                    </div>
                                    <label class="lab2">Password<span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">
                                        <input type="password" name="password_confirmation" class="form-control form1" placeholder="Re-enter Password">
                                    </div>
                                    <label class="lab2">Confirm Password<span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="">

                                        <textarea required="" name="present_address" class="form-control text1" rows="4">{{ $profile->present_address }}</textarea>
                                    </div>
                                    <label class="lab2">Present Address <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="">

                                        <textarea name="permanent_address" required="" class="form-control text1" rows="4">{{ $profile->permanent_address }}</textarea>
                                    </div>
                                    <label class="lab2">Permanent Address <span class="text-danger">*</span></label>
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
                                        @foreach($profile->qualification as $key => $qualification)
                                            <div class="col-md-4 {{ ($key > 0)?'mt-3':'' }}">
                                                <div class="">
                                                    <input type="hidden" name="qualification_id[]" value="{{ $qualification->id }}" required="">
                                                    <input type="text" name="qualification[]" value="{{ $qualification->qualification }}" class="form-control form1" required="" placeholder="Enter Qualification">

                                                </div>
                                                <label class="lab2">Qualification <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-md-4 {{ ($key > 0)?'mt-3':'' }}">
                                                <div class="">

                                                    <input type="text" name="specialization[]" value="{{ $qualification->specialization }}" class="form-control form1" required="" placeholder="Enter Specialization">
                                                </div>
                                                <label class="lab2">Specialization <span class="text-danger">*</span></label>
                                            </div>

                                            <div class="col-md-4 {{ ($key > 0)?'mt-3':'' }}">
                                                <div class="">

                                                    <input type="number" name="duration[]" value="{{ $qualification->duration }}" class="form-control form1" required="" placeholder="Enter Duration">
                                                </div>
                                                <label class="lab2">Course Duration <span class="text-danger">*</span></label>
                                            </div>
                                        @endforeach

                                    </div>
                                    <p class="text-center mt-5">
                                        <button class="btn btn2 w-md waves-effect waves-light text-white add-more">+ Add More</button>
                                    </p>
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

                                                <input type="text" name="profession"  value="{{ $profile->profession->profession }}" class="form-control form1" required="" placeholder="Enter Occupation">
                                            </div>
                                            <label class="lab2">Occupation <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="">

                                                <input type="text" name="industry"  value="{{ $profile->profession->industry }}" class="form-control form1" required="" placeholder="Enter Industry">
                                            </div>
                                            <label class="lab2">Industry <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input type="text" name="organization"  value="{{ $profile->profession->organization }}" class="form-control form1" required="" placeholder="Enter Organization">
                                            </div>
                                            <label class="lab2">Current Organization <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input type="text" name="designation"  value="{{ $profile->profession->designation }}" class="form-control form1" required="" placeholder="Enter Designation">
                                            </div>
                                            <label class="lab2">Designation <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input type="text" name="location"  value="{{ $profile->profession->location }}" class="form-control form1" required="" placeholder="Enter Location">
                                            </div>
                                            <label class="lab2">Location <span class="text-danger">*</span></label>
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
                                                <input type="checkbox" name="contribution_answer[{{ $contribution->id }}]" {{ $profile->contributions[$contribution->id]==1?'checked=checked':'' }} value="1" class="custom-control-input" id="customCheck{{ $key+1 }}">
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
                                        <input type="text" name="class_year" value="{{ $profile->class_year }}" onblur="javascript:value=value.replace(/\D/g,'');" class="form-control form1" placeholder="yyyy" id="datepicker-autoclose" required>

                                    </div><!-- input-group -->
                                    <label class="lab2">Year of Passing <span class="text-danger">*</span></label>
                                </div>
                            </div>

                        <div class="row mt-5">
                            @foreach($schoolLives  as $schoolLife)
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ $schoolLife->question }}</label>
                                        <input type="hidden" name="school_life_id[]" value="{{ $schoolLife->id }}" />
                                        <textarea name="school_life_answer[]" class="form-control text1" rows="2" placeholder="{{ $schoolLife->placeholder }}">{{ $profile->schoolLives[$schoolLife->id] }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        </div>
                    </div>
            <p class="text-center mt-3">
                <button type="submit" class="btn btn2 w-md waves-effect waves-light reg-submit">Update</button>
            </p>

            </form>
            </div>
            <div class="copy d-none">
                <div class="col-md-4 mt-3">
                    <div class="">
                        <input type="text" name="qualification[]" class="form-control form1" required="" placeholder="Enter Qualification">

                    </div>
                    <label class="lab2">Qualification <span class="text-danger">*</span></label>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="">

                        <input type="text" name="specialization[]" class="form-control form1" required="" placeholder="Enter Specialization">
                    </div>
                    <label class="lab2">Specialization <span class="text-danger">*</span></label>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="">

                        <input type="number" name="duration[]" class="form-control form1" required="" placeholder="Enter Duration">
                    </div>
                    <label class="lab2">Course Duration <span class="text-danger">*</span></label>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 col-md-6" style="background-color: #00a2de;">
                <div class="directory-card">
                    <div class="card-body text-center">
                        <h5 class="mt-0 mb-1 text-white" style="font-size: 27px;font-weight: 600;">Indian School Salalah</h5>
                        <p class="mb-0 text-white">P.O. Box, 2305, Salalah - 211</p>
                        <p class="mb-0 text-white">Sultanate Of Oman.</p>
                        <p class="mb-0 text-white"><b>Mobile:</b> +968 23235700 | <b>Email:</b> contactus@indianschoolsalalah.com</p>
                        <hr style="border: 1px solid #fff;" />
                        <p class="mb-0 text-white">Copyrights © <a href="#"><strong class="text-white">Indian School Salalah</strong></a>. Sultanate of Oman All rights reserved.<br/><span class="font-size-12">Powered by: <u>Megastore</u></span></p>
                    </div>

                </div>
            </div>


        </div>
        <!-- end row -->

    </div> <!-- container-fluid -->

</div>
<!-- End Page-content -->





</div>
<!-- end main content-->

</div>
<!-- END layout-wrapper -->



<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>

<a href="#" id="return-to-top"><i class="fas fa-angle-up"></i></a>

<!-- JAVASCRIPT -->
<script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>

<script src="{{ asset('assets/libs/select2/js/select2.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js') }}"></script>
<script src="{{ asset('assets/libs/admin-resources/bootstrap-filestyle/bootstrap-filestyle.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>

{{--<script src="{{ asset('assets/js/pages/form-advanced.init.js') }}"></script>--}}

<script src="{{ asset('assets/js/script.js') }}"></script>

<!-- Magnific Popup-->
<script src="{{ asset('assets/libs/magnific-popup/jquery.magnific-popup.min.js') }}"></script>

<!-- Tour init js-->
<script src="{{ asset('assets/js/pages/gallery.init.js') }}"></script>

<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('js/jquery.validate.min.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function () {
        /*jQuery.validator.addMethod("allRequired", function(value, elem){
            // Use the name to get all the inputs and verify them
            var name = elem.name;
            return  $('input[name="'+name+'"]').map(function(i,obj){return $(obj).val();}).get().every(function(v){ return v; });
        });*/

        var $validator = $("form[name='regForm']").validate({
            errorElement: "div",
            //errorClass: 'validate-error',
            ignore: [],
            rules: {
                password : {
                    minlength : 6
                },
                password_confirmation : {
                    minlength : 6,
                    equalTo : "#password"
                },
                class_year: {
                    required: true,
                    digits: true
                },
               /* "qualification[]": "allRequired"
                ,
                "specialization[]": "allRequired"
                ,
                "duration[]": "allRequired"
                ,
*/
            },
            messages: {
                /*"qualification[]": "This field is required."
                ,
                "specialization[]": "This field is required."
                ,
                "duration[]": "This field is required."*/
            }
        });
        $(".reg-submit").click(function (event) {
            event.preventDefault();
            var $valid = $("form[name='regForm']").valid();
            if (!$valid) {
                $validator.focusInvalid();
                return false;
            } else {
                $("form[name='regForm']").submit();
            }
        });
        $(document).on('click', '.add-more', function(e){
            e.preventDefault();
            if(($('input[name="qualification[]"]').length) >= 4) {
                $(".add-more").prop("disabled", true).addClass('gray-out').removeClass('add-more');
                return false;
            }
            var html = $(".copy").html();
            $(".qualification-div").append(html);
        });
        $("#email").on("blur", function (event) {
            event.preventDefault();
            //alert('ddd');
            var email = $('#email').val();
            $.ajax({
                headers: {'x-csrf-token': "{{ csrf_token() }}" },
                url: "{{ route('check.email') }}",
                type: "POST",
                data: {email : email,profile_id: "{{ $profile->id }}"},
                dataType: "json",
                success: function (data) {
                    if (data.status == 1) {
                        $('#email').focus().addClass('error');
                        $('<div id="email-error" class="error">Email already registered.</div>').insertAfter('#email');

                    } else {
                    }
                },
                error: function (response) {
                    var jsonValue = jQuery.parseJSON( response.responseText );
                    alert(jsonValue.message);
                },
            });
        });

    });
    function validateimg(ctrl) {
        var fileUpload = ctrl;
        var regex = new RegExp("([a-zA-Z0-9\s_\\.\-:])+(.jpg|.png|.jpeg)$");
        if (regex.test(fileUpload.value.toLowerCase())) {
            if (typeof (fileUpload.files) != "undefined") {
                var reader = new FileReader();
                reader.readAsDataURL(fileUpload.files[0]);
                reader.onload = function (e) {
                    var image = new Image();
                    image.src = e.target.result;
                    image.onload = function () {
                        var height = this.height;
                        var width = this.width;
                        if (height != 350 || width != 300) {
                            alert("You must upload a 300*350 photo size.");
                            fileUpload.value = '';
                            return false;
                        } else {
                            //alert("Uploaded image has valid Height and Width.");
                            return true;
                        }
                    };
                }
            } else {
                alert("This browser does not support HTML5.");
                return false;
            }
        } else {
            alert("Please select a valid Image file.");
            return false;
        }
    }
</script>
</body>


</html>
