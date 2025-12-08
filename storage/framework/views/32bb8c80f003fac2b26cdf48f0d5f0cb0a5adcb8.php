<?php $__env->startSection('content'); ?>
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="page-title-box">
                            <h4 class="font-size-18">Popup</h4>
                            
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
                        <form method="POST" class="form-horizontal" action="<?php echo e(route('admin.popup.update')); ?>" aria-label="Admin Send Invite" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="form-group row">
                                <label for="title"><?php echo e(__('Title')); ?></label>
                                <input id="title" type="text" class="form-control<?php echo e($errors->has('title') ? ' is-invalid' : ''); ?>" name="title" value="<?php echo e($popup->title ?? old('title')); ?>" placeholder="Enter Title">

                                <?php if($errors->has('title')): ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($errors->first('title')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group row">
                                <label for="description">Description</label>
                                <?php if($errors->has('description')): ?>
                                    <p class="text-danger" role="alert">
                                        <strong><?php echo e($errors->first('description')); ?></strong>
                                    </p>
                                <?php endif; ?>
                                <textarea cols="80" id="editor1" class="form-control ckeditor" name="description"><?php echo e($popup->description); ?></textarea>

                            </div>
                            <div class="form-group row">
                                <label for="image"><?php echo e(__('Image(600x300)')); ?></label>
                                <input id="image" type="file" class="form-control<?php echo e($errors->has('image') ? ' is-invalid' : ''); ?>" name="image">

                                <?php if($errors->has('image')): ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($errors->first('image')); ?></strong>
                                    </span>
                                <?php endif; ?>
                                <?php if($popup->image): ?>
                                <img class="img-responsive img-thumbnail" src="<?php echo e(asset('popup/'.$popup->image)); ?>" width="600" alt="">
                                <?php endif; ?>
                            </div>
                            <div class="form-group row">
                                <label for="image"><?php echo e(__('Show Image')); ?> </label>
                                <div id="show_image" role="radiogroup">
                                    <label><input type="radio" name="show_image" value="1" <?php echo e($popup->show_image == 1?'checked=""':''); ?>> Yes</label>
                                    <label><input type="radio" name="show_image" value="0" <?php echo e($popup->show_image == 0?'checked=""':''); ?>> No</label>
                                </div>
                                <?php if($errors->has('show_image')): ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($errors->first('show_image')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="form-group row">
                                <label for="image"><?php echo e(__('Show Popup')); ?> </label>
                                <div id="show_popup" role="radiogroup">
                                    <label><input type="radio" name="show_popup" value="1" <?php echo e($popup->show_popup == 1?'checked=""':''); ?>> Yes</label>
                                    <label><input type="radio" name="show_popup" value="0" <?php echo e($popup->show_popup == 0?'checked=""':''); ?>> No</label>
                                </div>
                                <?php if($errors->has('show_popup')): ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($errors->first('show_popup')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        Update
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
                        Copyrights © <a href="https://www.indianschoolsalalah.com"><u><strong>Indian School Salalah</strong></u></a>. Sultanate of Oman All rights reserved.</span>
                    </div>
                </div>
            </div>
        </footer>

    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vz4al7efzx2x/public_html/indianschoolsalalah/alumni/resources/views/admin/popup.blade.php ENDPATH**/ ?>