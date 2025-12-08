<!doctype html>
<html lang="en">


<head>
    <meta charset="utf-8" />
    <title>Indian School Salalah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Indian School Salalah" name="description" />
    <meta content="Indian School Salalah" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo e(asset('assets/images/favicon.png')); ?>">

    <!-- Lightbox css -->
    <link href="<?php echo e(asset('assets/libs/magnific-popup/magnific-popup.css')); ?>" rel="stylesheet" type="text/css" />

    <!-- Bootstrap Css -->
    <link href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?php echo e(asset('assets/css/icons.min.css')); ?>" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?php echo e(asset('assets/css/app.min.css')); ?>" id="app-style" rel="stylesheet" type="text/css" />

    <link href="<?php echo e(asset('assets/libs/select2/css/select2.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(asset('assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/libs/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css')); ?>" rel="stylesheet" />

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
                                <a href="<?php echo e(route('home')); ?>"><img class="logo1" class="logo1" src="<?php echo e(asset('assets/images/logo.png')); ?>" alt=""></a>

                            </div>
                        </div>
                        <div class="col-sm-6 text-right">
                            <div class="page-title-box">
                                <a href="<?php echo e(route('logout')); ?>"
                                    onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();" class="btn btn2 w-md waves-effect waves-light text-white">Logout</a>
                                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                                    <?php echo csrf_field(); ?>
                                </form>
                            </div>
                        </div>

                    </div>
                <form method="POST" name="regForm" action="<?php echo e(route('my.profile.update', $profile->id)); ?>" enctype="multipart/form-data">
                <?php echo e(method_field('PUT')); ?>

                <?php echo e(csrf_field()); ?>

                    <!-- end page title -->
                    <div class="row">
                        <div class="col-xl-2 col-md-6">


                            <div id="carouselExampleFade" class="carousel slide carousel-fade" data-ride="carousel">

                                <div class="carousel-inner">

                                    <div class="carousel-item active">
                                        <img class="d-block img-fluid" src="<?php echo e(asset('photos/'.explode(',', $profile->photo)[0])); ?>" alt="First slide">
                                    </div>
                                    <div class="carousel-item">
                                        <img class="d-block img-fluid" src="<?php echo e(asset('photos/'.explode(',', $profile->photo)[1])); ?>" alt="Second slide">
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
                                                <input disabled type="text" name="name" value="<?php echo e($profile->name); ?>" class="form-control form1" required="" placeholder="Full Name">
                                                
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <span style="color: #00a2de;font-weight: 400;">Class of <?php echo e($profile->class_year); ?></span>`
                                            </div>
                                        </div>
                                    </h4>
                                    <textarea disabled required="" name="description" placeholder="i am with..." class="form-control text1" rows="4" required><?php echo e($profile->description); ?></textarea>


                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- end row -->
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>
                        <?php if(session('error')): ?>
                            <div class="alert alert-warning alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <?php echo e(session('error')); ?>

                            </div>
                        <?php endif; ?>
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
                                        <input disabled type="date" name="dob"  value="<?php echo e($profile->dob); ?>" class="form-control form1" placeholder="mm/dd/yyyy" id="datepicker-autoclose" required>

                                    </div><!-- input-group -->
                                    <label class="lab2">Date of Birth</label>
                                </div>
                                <div class="col-md-4">
                                    <div class="">
                                        <input disabled type="text" name="marital_status"  value="<?php echo e($profile->gender); ?>" class="form-control form1" />
                                    </div>
                                    <label class="lab2">Gender</label>
                                </div>

                                <div class="col-md-4">
                                    <div class="">
                                        <input disabled type="text" name="marital_status"  value="<?php echo e($profile->marital_status); ?>" class="form-control form1" />
                                    </div>
                                    <label class="lab2">Marital Status</label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input disabled type="text" name="nationality"  value="<?php echo e($profile->nationality); ?>" class="form-control form1" required="" placeholder="Enter Nationality">
                                    </div>
                                    <label class="lab2">Nationality</label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">
                                        <input disabled type="text" name="phone_no"  value="<?php echo e($profile->phone_no); ?>" onblur="javascript:value=value.replace(/\D/g,'');" class="form-control form1" required="" placeholder="Phone Number">
                                    </div>
                                    <label class="lab2">Phone Number</label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input disabled type="text" name="current_residence"  value="<?php echo e($profile->current_residence); ?>" class="form-control form1" required="" placeholder="Enter Location">
                                    </div>
                                    <label class="lab2">Current Residing Location</label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input disabled type="email" name="email"  value="<?php echo e($profile->email); ?>" class="form-control form1" required="" placeholder="Enter Email ID">
                                    </div>
                                    <label class="lab2">Email ID</label>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-md-6 mt-4">
                                    <div class="">

                                        <textarea disabled required="" name="present_address" class="form-control text1" rows="4"><?php echo e($profile->present_address); ?></textarea>
                                    </div>
                                    <label class="lab2">Present Address</label>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="">

                                        <textarea disabled name="permanent_address" required="" class="form-control text1" rows="4"><?php echo e($profile->permanent_address); ?></textarea>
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
                                        <?php $__currentLoopData = $profile->qualification; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $qualification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="col-md-4">
                                                <div class="">
                                                    <input type="hidden" name="qualification_id[]" value="<?php echo e($qualification->id); ?>" required="">
                                                    <input disabled type="text" name="qualification[]" value="<?php echo e($qualification->qualification); ?>" class="form-control form1" required="" placeholder="Enter Qualification">

                                                </div>
                                                <label class="lab2">Qualification</label>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="">

                                                    <input disabled type="text" name="specialization[]" value="<?php echo e($qualification->specialization); ?>" class="form-control form1" required="" placeholder="Enter Specialization">
                                                </div>
                                                <label class="lab2">Specialization</label>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="">

                                                    <input disabled type="number" name="duration[]" value="<?php echo e($qualification->duration); ?>" class="form-control form1" required="" placeholder="Enter Duration">
                                                </div>
                                                <label class="lab2">Course Duration</label>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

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

                                                <input disabled type="text" name="profession"  value="<?php echo e($profile->profession->profession); ?>" class="form-control form1" required="" placeholder="Enter Occupation">
                                            </div>
                                            <label class="lab2">Occupation</label>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="">

                                                <input disabled type="text" name="industry"  value="<?php echo e($profile->profession->industry); ?>" class="form-control form1" required="" placeholder="Enter Industry">
                                            </div>
                                            <label class="lab2">Industry</label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input disabled type="text" name="organization"  value="<?php echo e($profile->profession->organization); ?>" class="form-control form1" required="" placeholder="Enter Organization">
                                            </div>
                                            <label class="lab2">Current Organization</label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input disabled type="text" name="designation"  value="<?php echo e($profile->profession->designation); ?>" class="form-control form1" required="" placeholder="Enter Designation">
                                            </div>
                                            <label class="lab2">Designation</label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input disabled type="text" name="location"  value="<?php echo e($profile->profession->location); ?>" class="form-control form1" required="" placeholder="Enter Location">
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
                                        <?php $__currentLoopData = $contributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $contribution): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="custom-control custom-checkbox">
                                                <input type="hidden" name="contribution_id[<?php echo e($contribution->id); ?>]" value="<?php echo e($contribution->id); ?>" />
                                                <input disabled type="checkbox" name="contribution_answer[<?php echo e($contribution->id); ?>]" <?php echo e($profile->contributions[$contribution->id]==1?'checked=checked':''); ?> value="1" class="custom-control-input" id="customCheck<?php echo e($key+1); ?>">
                                                <label class="custom-control-label lab1" for="customCheck<?php echo e($key+1); ?>"><?php echo e($contribution->question); ?></label>
                                            </div>
                                            <?php if($key == 3 && count($contributions) > 4): ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                                        <input disabled type="text" name="class_year" value="<?php echo e($profile->class_year); ?>" onblur="javascript:value=value.replace(/\D/g,'');" class="form-control form1" placeholder="yyyy" id="datepicker-autoclose" required>

                                    </div><!-- input-group -->
                                    <label class="lab2">Year of Passing</label>
                                </div>
                            </div>

                        <div class="row mt-5">
                            <?php $__currentLoopData = $schoolLives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schoolLife): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label><?php echo e($schoolLife->question); ?></label>
                                        <input type="hidden" name="school_life_id[]" value="<?php echo e($schoolLife->id); ?>" />
                                        <textarea disabled required="" name="school_life_answer[]" class="form-control text1" rows="2" placeholder="<?php echo e($schoolLife->placeholder); ?>"><?php echo e($profile->schoolLives[$schoolLife->id]); ?></textarea>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        </div>
                    </div>
            <p class="text-center mt-3">
                <a href="<?php echo e(route('my.profile.edit', encrypt($profile->id))); ?>" class="btn btn2 w-md waves-effect waves-light">Edit</a>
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
                                    <?php
                                        //\DB::table('visitor_counts')->update(['count' => DB::raw('count+1')]);
                                        echo \DB::table('visitor_counts')->select('count')->first()->count;
                                    ?>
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
<script src="<?php echo e(asset('assets/libs/jquery/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/metismenu/metisMenu.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/simplebar/simplebar.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/node-waves/waves.min.js')); ?>"></script>

<script src="<?php echo e(asset('assets/libs/select2/js/select2.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/admin-resources/bootstrap-filestyle/bootstrap-filestyle.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')); ?>"></script>



<script src="<?php echo e(asset('assets/js/script.js')); ?>"></script>

<!-- Magnific Popup-->
<script src="<?php echo e(asset('assets/libs/magnific-popup/jquery.magnific-popup.min.js')); ?>"></script>

<!-- Tour init js-->
<script src="<?php echo e(asset('assets/js/pages/gallery.init.js')); ?>"></script>

<script src="<?php echo e(asset('assets/js/app.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.validate.min.js')); ?>"></script>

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
                headers: {'x-csrf-token': "<?php echo e(csrf_token()); ?>" },
                url: "<?php echo e(route('check.email')); ?>",
                type: "POST",
                data: {email : email,profile_id: "<?php echo e($profile->id); ?>"},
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
<?php /**PATH /home/vz4al7efzx2x/public_html/indianschoolsalalah/alumni/resources/views/my_profile.blade.php ENDPATH**/ ?>