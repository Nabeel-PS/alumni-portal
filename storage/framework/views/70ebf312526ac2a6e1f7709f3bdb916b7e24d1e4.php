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
                        <div class="col-sm-6">
                            <div class="page-title-box">
                                <a href="<?php echo e(route('home')); ?>"><img class="logo1" class="logo1" src="<?php echo e(asset('assets/images/logo.png')); ?>" alt=""></a>

                            </div>
                        </div>



                    </div>
                    <!-- end page title -->
                    <div class="row">
                        <div class="col-xl-2 col-md-6">


                            <div id="carouselExampleFade" class="carousel slide carousel-fade" data-ride="carousel">

                                <div class="carousel-inner">

                                    <div class="carousel-item active">
                                        <img data-toggle="modal" data-target="#pictureModal" class="d-block img-fluid" src="<?php echo e(asset('photos/'.explode(',', $profile->photo)[0])); ?>" alt="First slide">
                                    </div>
                                    <div class="carousel-item">
                                        <img data-toggle="modal" data-target="#pictureModal" class="d-block img-fluid" src="<?php echo e(asset('photos/'.explode(',', $profile->photo)[1])); ?>" alt="Second slide">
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
                                                <span style="color: #00a2de;font-weight: 600;"><?php echo e($profile->name); ?></span>
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <span style="color: #00a2de;font-weight: 400;">Class of <?php echo e($profile->class_year); ?></span>
                                            </div>
                                        </div>
                                    </h4>
                                    <p class="card-title-desc"><span style="color: #00a2de;font-weight: 400;"><?php echo e($profile->profession->designation); ?></span></p>
                                    <textarea disabled required="" placeholder="i am with..." class="form-control text1" rows="4"><?php echo e($profile->description); ?></textarea>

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
                                    <div class="">
                                        <input disabled type="text" name="marital_status"  value="<?php echo e($profile->gender); ?>" class="form-control form1" />
                                    </div>
                                    <label class="lab2">Gender </label>
                                </div>

                                <div class="col-md-4">
                                    <div class="">

                                        <input disabled type="text" name="marital_status"  value="<?php echo e($profile->marital_status); ?>" class="form-control form1" />
                                    </div>
                                    <label class="lab2">Marital Status </label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input type="text" name="nationality" disabled  value="<?php echo e($profile->nationality); ?>" class="form-control form1" required="" placeholder="Enter Nationality">
                                    </div>
                                    <label class="lab2">Nationality </label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">
                                        <input type="text" name="phone_no"  disabled value="<?php echo e($profile->phone_no); ?>" onblur="javascript:value=value.replace(/\D/g,'');" class="form-control form1" required="" placeholder="Phone Number">
                                    </div>
                                    <label class="lab2">Phone Number </label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input type="text" disabled name="current_residence"  value="<?php echo e($profile->current_residence); ?>" class="form-control form1" required="" placeholder="Enter Location">
                                    </div>
                                    <label class="lab2">Current Residing Location </label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input type="email" name="email"  disabled value="<?php echo e($profile->email); ?>" class="form-control form1" required="" placeholder="Enter Email ID">
                                    </div>
                                    <label class="lab2">Email ID </label>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="">

                                        <textarea required="" disabled name="present_address" class="form-control text1" rows="4"><?php echo e($profile->present_address); ?></textarea>
                                    </div>
                                    <label class="lab2">Present Address </label>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="">

                                        <textarea name="permanent_address" disabled required="" class="form-control text1" rows="4"><?php echo e($profile->permanent_address); ?></textarea>
                                    </div>
                                    <label class="lab2">Permanent Address </label>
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
                                        <?php $__currentLoopData = $profile->qualification; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $qualification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="col-md-4 <?php echo e(($key > 0)?'mt-3':''); ?>">
                                                <div class="">
                                                    <input type="text" disabled name="qualification[]" value="<?php echo e($qualification->qualification); ?>" class="form-control form1" required="" placeholder="Enter Qualification">

                                                </div>
                                                <label class="lab2">Qualification </label>
                                            </div>
                                            <div class="col-md-4 <?php echo e(($key > 0)?'mt-3':''); ?>">
                                                <div class="">

                                                    <input type="text" disabled name="specialization[]" value="<?php echo e($qualification->specialization); ?>" class="form-control form1" required="" placeholder="Enter Specialization">
                                                </div>
                                                <label class="lab2">Specialization </label>
                                            </div>

                                            <div class="col-md-4 <?php echo e(($key > 0)?'mt-3':''); ?>">
                                                <div class="">

                                                    <input type="number" disabled name="duration[]" value="<?php echo e($qualification->duration); ?>" class="form-control form1" required="" placeholder="Enter Duration">
                                                </div>
                                                <label class="lab2">Course Duration </label>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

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

                                                <input type="text" disabled name="profession"  value="<?php echo e($profile->profession->profession); ?>" class="form-control form1" required="" placeholder="Enter Occupation">
                                            </div>
                                            <label class="lab2">Occupation </label>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="">

                                                <input type="text" disabled name="industry"  value="<?php echo e($profile->profession->industry); ?>" class="form-control form1" required="" placeholder="Enter Industry">
                                            </div>
                                            <label class="lab2">Industry </label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input type="text" disabled name="organization"  value="<?php echo e($profile->profession->organization); ?>" class="form-control form1" required="" placeholder="Enter Organization">
                                            </div>
                                            <label class="lab2">Current Organization </label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input type="text" disabled name="designation"  value="<?php echo e($profile->profession->designation); ?>" class="form-control form1" required="" placeholder="Enter Designation">
                                            </div>
                                            <label class="lab2">Designation </label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input type="text" disabled name="location"  value="<?php echo e($profile->profession->location); ?>" class="form-control form1" required="" placeholder="Enter Location">
                                            </div>
                                            <label class="lab2">Location </label>
                                        </div>


                                    </div>
                                    <p class="text-center mt-5 p-2">
                                        &#X00A0;
                                    </p>

                                </div>
                            </div>
                        </div>
                    </div>
                <p class="text-center mt-3"></button>
                    <a href="<?php echo e(URL::previous()); ?>" class="btn btn2 w-md waves-effect waves-light">Back</a>
                </p>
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
        $(".add-more").click(function(){
            var html = $(".copy").html();
            $(".qualification-div").append(html);
        });
        $(".reg-edit").click(function () {
           $(this).addClass('d-none');
           $('.reg-submit').removeClass('d-none');
        });
    });
</script>
</body>


</html>
<?php /**PATH /home/vz4al7efzx2x/public_html/indianschoolsalalah/alumni/resources/views/profile.blade.php ENDPATH**/ ?>