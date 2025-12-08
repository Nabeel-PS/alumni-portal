<?php $__env->startSection('content'); ?>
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
                <div class="row container">
                    <div class="col-md-8 col-md-offset-4 justify-content-center">
                        <form method="POST" class="form-horizontal" action="<?php echo e(route('admin.send.invite')); ?>" aria-label="Admin Send Invite">
                            <?php echo csrf_field(); ?>
                            <div class="form-group row">
                                <label for="email"><?php echo e(__('E-Mail Address')); ?></label>
                                <input id="email" type="text" class="form-control<?php echo e($errors->has('email') ? ' is-invalid' : ''); ?>" name="email" value="<?php echo e($email ?? old('email')); ?>" required placeholder="Enter Multiple Emails with Comma Seperator">

                                <?php if($errors->has('email')): ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($errors->first('email')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group row">
                                <label for="subject">Subject</label>
                                <input id="subject" type="text" class="form-control<?php echo e($errors->has('subject') ? ' is-invalid' : ''); ?>" name="subject" required>

                                <?php if($errors->has('subject')): ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($errors->first('subject')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group row">
                                <label for="message">Message</label>
                                <?php if($errors->has('message')): ?>
                                    <p class="text-danger" role="alert">
                                        <strong><?php echo e($errors->first('message')); ?></strong>
                                    </p>
                                <?php endif; ?>
                                <textarea cols="80" id="editor1" class="form-control ckeditor" name="message" required></textarea>

                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        Send
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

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
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vz4al7efzx2x/public_html/indianschoolsalalah/alumni/resources/views/admin/invite.blade.php ENDPATH**/ ?>