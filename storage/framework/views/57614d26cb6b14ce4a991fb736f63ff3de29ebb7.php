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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>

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

                <!-- Modal -->
                <div id="pictureModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-primary">
                                <h5 class="modal-title mt-0 text-white" id="myModalLabel">Edit Profile Photo</h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-hidden="true">×</button>
                            </div>
                            <div class="modal-body">
                                <div id="overlay">
                                    <div id="text">Image Uploading...</div>
                                </div>
                                <div class="form-group">
                                    <label>Choose Old Photo</label>
                                    <form id="uploadForm" action="" method="post" enctype="multipart/form-data">
                                        <span class="text-danger">Upload photo and select position to crop</span>
                                        <div id="uploadFormLayer">
                                            <input name="userImage" id="userImage" type="file" class="inputFile" required>
                                            <input type="submit" name="upload" value="Upload" class="btnSubmit">
                                        </div>
                                    </form>
                                    <div class="uploadedImage">
                                        <p class="img-title" id="preview-img-title" style="display: none;">Preview</p>
                                        <img src="" id="cropbox" class="img" style="with:400px !important;"/><br />
                                    </div>
                                    <div class="crop-btn">
                                        <input type='button' id="crop" value='CROP'>
                                    </div>
                                    <div class="croppedImage">
                                        <p class="img-title" id="cropped-img-title" style="display: none;">Cropped Image</p>
                                        <img src="#" id="cropped_img" style="display: none;">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Choose New Photo</label>
                                    <form id="uploadForm1" action="" method="post"  enctype="multipart/form-data">
                                        <span class="text-danger">Upload photo and select position to crop</span>
                                        <div id="uploadFormLayer1">
                                            <input name="userImage" id="userImage1" type="file" class="inputFile" required>
                                            <input type="submit" name="upload" value="Upload" class="btnSubmit1">
                                        </div>
                                    </form>

                                    <div class="uploadedImage">
                                        <p class="img-title-1" id="preview-img-title-1" style="display: none;">Preview</p>
                                        <img src="" id="cropbox1" class="img" style="with:400px !important;"/>
                                    </div>
                                    <div class="crop-btn">
                                        <input type='button' id="crop1" value='CROP'>
                                    </div>
                                    <div class="croppedImage">
                                        <p class="img-title-1" id="cropped-img-title-1" style="display: none;">Cropped Image</p>
                                        <img src="#" id="cropped_img1" style="display: none;">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">Close</button>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <form method="POST" name="regForm" action="<?php echo e(route('my.profile.update', encrypt($profile->id))); ?>" enctype="multipart/form-data">
                <?php echo e(method_field('PUT')); ?>

                <?php echo e(csrf_field()); ?>

                    <input type="hidden" name="childhood_photo" id="childhood_photo" value="" />
                    <input type="hidden" name="recent_photo" id="recent_photo" value="" />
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
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="carouselExampleFade" class="carousel slide carousel-fade" data-ride="carousel">

                                <div class="carousel-inner">

                                    <div class="carousel-item active">
                                        <img data-toggle="modal" data-target="#pictureModal" class="d-block img-fluid cropped_img_slider" src="<?php echo e(asset('photos/'.explode(',', $profile->photo)[0])); ?>" alt="First slide">
                                    </div>
                                    <div class="carousel-item">
                                        <img data-toggle="modal" data-target="#pictureModal" class="d-block img-fluid cropped_img_slider_1" src="<?php echo e(asset('photos/'.explode(',', $profile->photo)[1])); ?>" alt="Second slide">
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
    z-index: 1;" type="button" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#pictureModal"><i style="font-size: 20px;" class="ion ion-md-photos"></i></button>
                        </div>

                        <div class="col-xl-10 col-md-6">
                            <div class="project-item card">
                                <div class="card-body">
                                    <h4 class="card-title">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="text" name="name" value="<?php echo e($profile->name); ?>" class="form-control form1" required="" placeholder="Full Name">
                                                
                                            </div>
                                            <div class="col-md-6 text-right">
                                                <span style="color: #00a2de;font-weight: 400;">Class of <?php echo e($profile->class_year); ?></span>`
                                            </div>
                                        </div>
                                    </h4>
                                    <textarea name="description" placeholder="i am with..." class="form-control text1" rows="4"><?php echo e($profile->description); ?></textarea>


                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- end row -->
                    <?php if(session('success')): ?>
                        <div id="successModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary" style="background-color: #00a2de !important;">
                                        <h5 class="modal-title mt-0 text-white" id="myModalLabel">Profile Edit</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-hidden="true">×</button>
                                    </div>
                                    <div class="modal-body">
                                        <p><?php echo e(session('success')); ?></p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn2 w-md waves-effect waves-light" data-dismiss="modal">Close</button>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger alert-dismissible" role="alert">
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
                                        <input type="date" name="dob"  value="<?php echo e($profile->dob); ?>" class="form-control form1" placeholder="mm/dd/yyyy" id="datepicker-autoclose" required>

                                    </div><!-- input-group -->
                                    <label class="lab2">Date of Birth <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-4">
                                    <div class="">
                                        <select class="form-control form1" name="gender">
                                            <option class="text-center" value="">Select</option>
                                            <option class="text-center" value="male" <?php echo e($profile->gender=="male"?'selected="selected"':''); ?>>Male</option>
                                            <option class="text-center" value="female" <?php echo e($profile->gender=="female"?'selected="selected"':''); ?>>Female</option>
                                        </select>
                                    </div>
                                    <label class="lab2">Gender </label>
                                </div>

                                <div class="col-md-4">
                                    <div class="">
                                        <select class="form-control form1" name="marital_status">
                                            <option class="text-center" value="">Select</option>
                                            <option value="married" <?php echo e($profile->marital_status=="married"?'selected="selected"':''); ?>>Married</option>
                                            <option value="unmarried" <?php echo e($profile->marital_status=="unmarried"?'selected="selected"':''); ?>>UnMarried</option>

                                        </select>
                                    </div>
                                    <label class="lab2">Marital Status </label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input type="text" name="nationality"  value="<?php echo e($profile->nationality); ?>" class="form-control form1" placeholder="Enter Nationality">
                                    </div>
                                    <label class="lab2">Nationality </label>
                                </div>
                                <div class="col-md-4 mt-3">
    <div class="">
        <input type="text" name="gr_no" value="<?php echo e($profile->gr_no); ?>" class="form-control form1" placeholder="Enter GR. No. (Optional)">
    </div>
    <label class="lab2">GR. No. (Optional )</label>
</div>

<!-- NEW FIELD: Contact Number with Country Code -->


<div class="col-md-4 mt-3">
    <div class="">
        <input 
            id="contact_mobile"
            type="tel" 
            class="form-control form1"
            name="contact_number"
            value="<?php echo e($profile->contact_number); ?>"
            required
        >
    </div>
    <label class="lab2">Contact Number (with Country Codes)</label>
</div>


                                <div class="col-md-4 mt-3">
                                    <div class="">
                                        <input type="text" name="phone_no"  value="<?php echo e($profile->phone_no); ?>" onblur="javascript:value=value.replace(/\D/g,'');" class="form-control form1" required="" placeholder="Phone Number">
                                    </div>
                                    <label class="lab2">Phone Number <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input type="text" name="current_residence"  value="<?php echo e($profile->current_residence); ?>" class="form-control form1" placeholder="Enter Location">
                                    </div>
                                    <label class="lab2">Current Residing Location </label>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <div class="">

                                        <input type="email" name="email"  value="<?php echo e($profile->email); ?>" class="form-control form1" required="" placeholder="Enter Email ID">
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

                                        <textarea name="present_address" class="form-control text1" rows="4"><?php echo e($profile->present_address); ?></textarea>
                                    </div>
                                    <label class="lab2">Present Address </label>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="">

                                        <textarea name="permanent_address" class="form-control text1" rows="4"><?php echo e($profile->permanent_address); ?></textarea>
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
                                                    <input type="hidden" name="qualification_id[]" value="<?php echo e($qualification->id); ?>"="">
                                                    <input type="text" name="qualification[]" value="<?php echo e($qualification->qualification); ?>" class="form-control form1" placeholder="Enter Qualification">

                                                </div>
                                                <label class="lab2">Qualification </label>
                                            </div>
                                            <div class="col-md-4 <?php echo e(($key > 0)?'mt-3':''); ?>">
                                                <div class="">

                                                    <input type="text" name="specialization[]" value="<?php echo e($qualification->specialization); ?>" class="form-control form1" placeholder="Enter Specialization">
                                                </div>
                                                <label class="lab2">Specialization </label>
                                            </div>

                                            <div class="col-md-4 <?php echo e(($key > 0)?'mt-3':''); ?>">
                                                <div class="">

                                                    <input type="number" name="duration[]" value="<?php echo e($qualification->duration); ?>" class="form-control form1" placeholder="Enter Duration">
                                                </div>
                                                <label class="lab2">Course Duration </label>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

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

                                                <input type="text" name="profession"  value="<?php echo e($profile->profession->profession); ?>" class="form-control form1" placeholder="Enter Occupation">
                                            </div>
                                            <label class="lab2">Occupation </label>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="">

                                                <input type="text" name="industry"  value="<?php echo e($profile->profession->industry); ?>" class="form-control form1" placeholder="Enter Industry">
                                            </div>
                                            <label class="lab2">Industry </label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input type="text" name="organization"  value="<?php echo e($profile->profession->organization); ?>" class="form-control form1" placeholder="Enter Organization">
                                            </div>
                                            <label class="lab2">Current Organization </label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input type="text" name="designation"  value="<?php echo e($profile->profession->designation); ?>" class="form-control form1" placeholder="Enter Designation">
                                            </div>
                                            <label class="lab2">Designation </label>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="">

                                                <input type="text" name="location"  value="<?php echo e($profile->profession->location); ?>" class="form-control form1" placeholder="Enter Location">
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
                                                <input type="checkbox" name="contribution_answer[<?php echo e($contribution->id); ?>]" <?php echo e($profile->contributions[$contribution->id]==1?'checked=checked':''); ?> value="1" class="custom-control-input" id="customCheck<?php echo e($key+1); ?>">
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
                                        <input type="text" name="class_year" value="<?php echo e($profile->class_year); ?>" onblur="javascript:value=value.replace(/\D/g,'');" class="form-control form1" placeholder="yyyy" id="datepicker-autoclose" required>

                                    </div><!-- input-group -->
                                    <label class="lab2">Year of Passing <span class="text-danger">*</span></label>
                                </div>
                            </div>

                        <div class="row mt-5">
                            <?php $__currentLoopData = $schoolLives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schoolLife): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label><?php echo e($schoolLife->question); ?></label>
                                        <input type="hidden" name="school_life_id[]" value="<?php echo e($schoolLife->id); ?>" />
                                        <textarea name="school_life_answer[]" class="form-control text1" rows="2" placeholder="<?php echo e($schoolLife->placeholder); ?>"><?php echo e($profile->schoolLives[$schoolLife->id]); ?></textarea>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <input type="text" name="qualification[]" class="form-control form1" placeholder="Enter Qualification">

                    </div>
                    <label class="lab2">Qualification </label>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="">

                        <input type="text" name="specialization[]" class="form-control form1" placeholder="Enter Specialization">
                    </div>
                    <label class="lab2">Specialization </label>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="">

                        <input type="number" name="duration[]" class="form-control form1" placeholder="Enter Duration">
                    </div>
                    <label class="lab2">Course Duration </label>
                </div>
            </div>
        </div>

     <?php echo $__env->make('layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
<style>
    .bgColor {
        width: 100%;
        height: 150px;
        background-color: #fff4be;
        border-radius: 4px;
        margin-bottom: 30px;
    }

    .inputFile {
        padding: 5px;
        background-color: #FFFFFF;
        border: #F0E8E0 1px solid;
        border-radius: 4px;
    }

    .btnSubmit, .btnSubmit1 {
        background-color: #ffffff;
        padding: 10px 30px;
        border: #38a4f8 1px solid;
        border-radius: 24px;
        color: #38a4f8;
        margin-top: 10px;
        box-shadow: 5px 5px 20px #00000015;
    }


    .btnSubmit:hover, .btnSubmit1:hover {
        background-color: #00a2de;
        border-radius: 50px;
        border-color: #FFF;
        color: #fff !important;
        box-shadow: 5px 5px 20px #00000020;

    }

    #uploadFormLayer,#uploadFormLayer1 {
        /*padding: 20px;*/
    }
    .uploadedImage {
        padding: 10px;
    }
    .crop-btn {
        padding-left: 10px;
    }
    input#crop,input#crop1 {
        padding: 10px 30px;
        background: #ffffff;
        border: #38a4f8 1px solid;
        border-radius: 24px;
        color: #38a4f8;
        visibility: hidden;
        box-shadow: 5px 5px 20px #00000020;
    }
    #overlay {
        position: fixed;
        display: none;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0,0,0,0.5);
        z-index: 1000;
        cursor: pointer;
    }

    #text{
        position: absolute;
        top: 50%;
        left: 50%;
        font-size: 50px;
        color: white;
        transform: translate(-50%,-50%);
        -ms-transform: translate(-50%,-50%);
    }
    .img-title,.img-title-1 {
        text-align: center;
        font-size: 16px;
    }
    .croppedImage {
        text-align: center;
    }
</style>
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
<link rel="stylesheet" href="<?php echo e(asset('jcrop/jquery.Jcrop.min.css')); ?>" type="text/css" />
<script src="<?php echo e(asset('jcrop/jquery.Jcrop.min.js')); ?>"></script>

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
        // $(".reg-submit").click(function (event) {
        //     event.preventDefault();
        //     var $valid = $("form[name='regForm']").valid();
        //     if (!$valid) {
        //         $validator.focusInvalid();
        //         return false;
        //     } else {
        //         $("form[name='regForm']").submit();
        //     }
        // });
        $(".reg-submit").click(function (event) {
    event.preventDefault();

    var form = $("form[name='regForm']");
    var $valid = form.valid();

    if (!$valid) {
        return false;
    }

    // 🔥 FIX: Always assign full intl-tel-input number before final submit
    var fullNumber = iti.getNumber();
    $("#contact_mobile").val(fullNumber);

    form.off('submit');   // prevent double-binding
    form.submit();         // final submit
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
    $(document).ready(function(){
        /*var size;
        $('#cropbox').Jcrop({
            aspectRatio: 1,
            onSelect: function(c){
                size = {x:c.x,y:c.y,w:c.w,h:c.h};
                $("#crop").css("visibility", "visible");
            }
        });*/
        var size;
        $("form#uploadForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var url = "<?php echo e(route('image.upload')); ?>";
            $.ajax({
                headers: {'x-csrf-token': "<?php echo e(csrf_token()); ?>"},
                url: url,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                beforeSend: function() {
                    $('#overlay').show();
                    $('#text').html('Image Uploading...');
                },
                success: function (data) {
                    $('#overlay').hide();
                    if (data.status == 1) {
                        if ($('#cropbox').data('Jcrop')) {
                            $('#cropbox').data('Jcrop').destroy();
                            $('#cropbox').removeAttr('style');
                        }
                        $('#preview-img-title').show();
                        $("#cropbox").attr('src', data.url);
                        $('#cropbox').Jcrop({
                            boxWidth: 450,   //Maximum width you want for your bigger images
                            boxHeight: 400,  //Maximum Height for your bigger images
                            aspectRatio: 1,
                            onSelect: function (c) {
                                size = {x: c.x, y: c.y, w: c.w, h: c.h};
                                $("#crop").css("visibility", "visible");
                            }
                        });
                    } else {
                        alert('Someting went wrong!');
                    }
                },
                error: function (response) {
                    var jsonValue = jQuery.parseJSON(response.responseText);
                    alert(jsonValue.message);
                },
            });
        });
        $("form#uploadForm1").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var url = "<?php echo e(route('image.upload')); ?>";
            $.ajax({
                headers: {'x-csrf-token': "<?php echo e(csrf_token()); ?>" },
                url: url,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                beforeSend: function() {
                    $('#overlay').show();
                    $('#text').html('Image Uploading...');
                },
                success: function (data) {
                    $('#overlay').hide();
                    if (data.status == 1) {
                        if ($('#cropbox1').data('Jcrop')) {
                            $('#cropbox1').data('Jcrop').destroy();
                            $('#cropbox1').removeAttr('style');
                        }
                        $('#preview-img-title-1').show();
                        $("#cropbox1").attr('src', data.url);
                        $('#cropbox1').Jcrop({
                            boxWidth: 450,   //Maximum width you want for your bigger images
                            boxHeight: 400,  //Maximum Height for your bigger images
                            aspectRatio: 1,
                            onSelect: function(c){
                                size = {x:c.x,y:c.y,w:c.w,h:c.h};
                                $("#crop1").css("visibility", "visible");
                            }
                        });
                    } else {
                        alert('Someting went wrong!');
                    }
                },
                error: function (response) {
                    var jsonValue = jQuery.parseJSON( response.responseText );
                    alert(jsonValue.message);
                },
            });
        });

        $("#crop").click(function(){
            var img = $("#cropbox").attr('src');
            $("#cropped_img").show();
            var url = "<?php echo e(route('image.crop')); ?>";
            //$("#cropped_img").attr('src',url+'?x='+size.x+'&y='+size.y+'&w='+size.w+'&h='+size.h+'&img='+img);
            $.ajax({
                headers: {'x-csrf-token': "<?php echo e(csrf_token()); ?>" },
                url: url,
                type: "GET",
                data: {x : size.x, y : size.y, w : size.w, h : size.h, img :img},
                dataType: "json",
                beforeSend: function() {
                    $('#overlay').show();
                    $('#text').html('Image Cropping...');
                },
                success: function (data) {
                    $('#overlay').hide();
                    if (data.status == 1) {
                        $("#cropped_img").show();
                        $("#cropped-img-title").show();
                        $("#cropped_img").attr('src', data.url);
                        $("#childhood_photo").val(data.file);
                        $(".cropped_img_slider").attr('src', data.url);

                    } else {
                        alert('Someting went wrong!');
                    }
                },
                error: function (response) {
                    var jsonValue = jQuery.parseJSON( response.responseText );
                    alert(jsonValue.message);
                },
            });
        });
        $("#crop1").click(function(){
            var img = $("#cropbox1").attr('src');
            $("#cropped_img1").show();
            var url = "<?php echo e(route('image.crop')); ?>";
            //$("#cropped_img").attr('src',url+'?x='+size.x+'&y='+size.y+'&w='+size.w+'&h='+size.h+'&img='+img);
            $.ajax({
                headers: {'x-csrf-token': "<?php echo e(csrf_token()); ?>" },
                url: url,
                type: "GET",
                data: {x : size.x, y : size.y, w : size.w, h : size.h, img :img},
                dataType: "json",
                beforeSend: function() {
                    $('#overlay').show();
                    $('#text').html('Image Cropping...');
                },
                success: function (data) {
                    $('#overlay').hide();
                    if (data.status == 1) {
                        $("#cropped_img1").show();
                        $("#cropped-img-title-1").show();
                        $("#cropped_img1").attr('src', data.url);
                        $("#recent_photo").val(data.file);
                        $(".cropped_img_slider_1").attr('src', data.url);
                    } else {
                        alert('Someting went wrong!');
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


<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>
<script>
var input = document.querySelector("#contact_mobile");

var iti = window.intlTelInput(input, {
    initialCountry: "auto",
    separateDialCode: true,
    preferredCountries: ["om", "in", "ae", "qa", "us"],
    geoIpLookup: function(callback) {
        fetch('https://ipinfo.io/json?token=YOUR_TOKEN') 
        .then(response => response.json())
        .catch(() => ({ country: "OM" }))
        .then(resp => callback(resp.country));
    },
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
});

// On submit → set full number as value
document.querySelector("form").addEventListener("submit", function() {
    var fullNumber = iti.getNumber();
    input.value = fullNumber;  // Saves +968XXXXXXX to DB
});
</script>
</body>


</html>
<?php /**PATH C:\xampp\htdocs\alumni\resources\views/my_profile_edit.blade.php ENDPATH**/ ?>