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
                    <div class="card">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
                                <li class="breadcrumb-item"><a href="<?php echo e(route('news.events')); ?>">Events</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo e($news_and_event->name); ?></li>
                            </ol>
                        </nav>
                        
                        <div class="card-body">
                            <h3><?php echo e($news_and_event->name); ?></h3>
                            <div id="carouselExampleFade" class="carousel slide carousel-fade" data-ride="carousel" data-interval="2000">

                                <div class="carousel-inner event-images">
                                    <?php if($news_and_event->image != null): ?>
                                        <div class="carousel-item active">
                                            <img data-toggle="modal" data-target="#pictureModal" class="d-block img-fluid" src="<?php echo e(asset('events/'.$news_and_event->image)); ?>" alt="First slide">
                                        </div>
                                    <?php endif; ?>
                                    <?php if($news_and_event->image2 != null): ?>
                                    <div class="carousel-item">
                                        <img data-toggle="modal" data-target="#pictureModal" class="d-block img-fluid" src="<?php echo e(asset('events/'.$news_and_event->image2)); ?>" alt="Second slide">
                                    </div>
                                    <?php endif; ?>
                                    <?php if($news_and_event->image3 != null): ?>
                                        <div class="carousel-item">
                                            <img data-toggle="modal" data-target="#pictureModal" class="d-block img-fluid" src="<?php echo e(asset('events/'.$news_and_event->image3)); ?>" alt="Second slide">
                                        </div>
                                    <?php endif; ?>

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
                            <div class="text-justify">
                                <p></p>
                                <p><?php echo e($news_and_event->long_description); ?></p>
                            </div>
                        
                            <p class="text-center mt-3"></button>
                                <a href="<?php echo e(route('news.events')); ?>" class="btn btn2 w-md waves-effect waves-light">Back</a>
                            </p>
                        </div>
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
<?php /**PATH /home/vz4al7efzx2x/public_html/indianschoolsalalah/alumni/resources/views/event_view.blade.php ENDPATH**/ ?>