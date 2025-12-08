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
                <form method="POST" name="regForm" action="{{ route('my.profile.update', $profile->id) }}" enctype="multipart/form-data">
                {{ method_field('PUT') }}
                {{ csrf_field() }}
                    <!-- end page title -->
                    <div class="row">
                        <div class="col-xl-2 col-md-6">


                            <div id="carouselExampleFade" class="carousel slide carousel-fade" data-ride="carousel">

                                <div class="carousel-inner">

                                    <div class="carousel-item active">
                                        <img class="d-block img-fluid" src="{{ asset('photos/'.explode(',', $profile->photo)[0]) }}" alt="First slide">
                                    </div>
                                    <div class="carousel-item">
                                        <img class="d-block img-fluid" src="{{ asset('photos/'.explode(',', $profile->photo)[1]) }}" alt="Second slide">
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
                                                <input disabled type="text" name="name" value="{{ $profile->name }}" class="form-control form1" required="" placeholder="Full Name">
                                                {{--<span style="color: #00a2de;font-weight: 600;">FULL NAME</span>--}}
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <span style="color: #00a2de;font-weight: 400;">Class of {{ $profile->class_year }}</span>`
                                            </div>
                                        </div>
                                    </h4>
                                    <textarea disabled required="" name="description" placeholder="i am with..." class="form-control text1" rows="4" required>{{ $profile->description }}</textarea>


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
                        @if(session('error'))
                            <div class="alert alert-warning alert-dismissible" role="alert">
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
                                    <p class="text-center mt-5">
                                        <button disabled class="btn btn2 w-md waves-effect waves-light text-white add-more">+ Add More</button>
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
            <p class="text-center mt-3">
                <a href="{{ route('my.profile.edit', encrypt($profile->id)) }}" class="btn btn2 w-md waves-effect waves-light">Edit</a>
            </p>

            </form>
            </div>
            <div class="copy d-none">
                <div class="col-md-4">
                    <div class="">
                        <input type="text" name="qualification[]" class="form-control form1" required="" placeholder="Enter Qualification">

                    </div>
                    <label class="lab2">Qualification</label>
                </div>
                <div class="col-md-4">
                    <div class="">

                        <input type="text" name="specialization[]" class="form-control form1" required="" placeholder="Enter Specialization">
                    </div>
                    <label class="lab2">Specialization</label>
                </div>

                <div class="col-md-4">
                    <div class="">

                        <input type="number" name="duration[]" class="form-control form1" required="" placeholder="Enter Duration">
                    </div>
                    <label class="lab2">Course Duration</label>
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
                        <p class="mb-0 text-white"><b>Office:</b> +968 23235700 | <b>Email:</b> contactus@indianschoolsalalah.com</p>
                        <p class="mb-0 text-white">For Registration Related Queries Please Contact </br> <strong class="text-white">Mr. Parvinder Singh</strong> on <strong class="text-white">+968 92601164</strong> (WhatsApp)</p>
                        <hr style="border: 1px solid #fff;" />
                        <p class="mb-0 text-white">Copyrights © <a href="#"><strong class="text-white">Indian School Salalah</strong></a>. Sultanate of Oman All rights reserved.<br/>
                            <span class="font-size-12">Powered by: <u>Megastore</u></span><br />
                            <span class="visitor-counts">
                                    @php
                                        //\DB::table('visitor_counts')->update(['count' => DB::raw('count+1')]);
                                        echo \DB::table('visitor_counts')->select('count')->first()->count;
                                    @endphp
                                </span>
                        </p>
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
        var $validator = $("form[name='regForm']").validate({
            errorElement: "div",
            //errorClass: 'validate-error',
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
                }

            },
            messages: {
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
        $(".reg-edit").click(function () {
           $(this).addClass('d-none');
           $('.reg-submit').removeClass('d-none');
            $("form[name='regForm'] :input").prop("disabled", false);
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
</script>
</body>


</html>
