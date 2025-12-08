<?php $__env->startSection('content'); ?>
        <div class="card shadow-none">
            <div class="card-block">

                <div class="account-box">

                    <div class="card-box shadow-none p-3">
                        <div class="p-2">
                            <div class="text-center">
                                <a class="logo2" href="<?php echo e(route('home')); ?>"><img src="<?php echo e(asset('assets/images/logo.png')); ?>" alt="logo" height="80"></a>
                            </div>

                            <h4 class="font-size-18 mt-4 text-center" style=" color: #00a2de;"><?php echo e(__('Reset Password')); ?></h4>

                            <?php if(session('status')): ?>
                            <div class="alert alert-success mt-4" role="alert">
                                <?php echo e(session('status')); ?>

                            </div>
                            <?php endif; ?>
                            <form class="mt-4" method="POST" action="<?php echo e(route('password.email')); ?>" aria-label="<?php echo e(__('Reset Password')); ?>">
                                <?php echo e(csrf_field()); ?>


                                <div class="form-group <?php echo e($errors->has('email') ? ' has-error' : ''); ?>">
                                    <label for="username">Email ID</label>
                                    <input type="email" class="form-control<?php echo e($errors->has('email') ? ' is-invalid' : ''); ?>" id="username" placeholder="Enter Email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
                                    <?php if($errors->has('email')): ?>
                                        <span class="help-block">
                                    <strong><?php echo e($errors->first('email')); ?></strong>
                                </span>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group row">
                                    <div class="col-12 text-right mt-3">
                                        <button type="submit" class="btn btn2 w-md waves-effect waves-light">Send</button>
                                    </div>
                                   
                                </div>
                            </form>

                            <div class="mt-2 pt-3 text-center">
                                Copyrights © <a href="https://www.indianschoolsalalah.com"><u><strong>Indian School Salalah</strong></u></a>. Sultanate of Oman All rights reserved.</span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('multiauth::layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vz4al7efzx2x/public_html/indianschoolsalalah/alumni/resources/views/auth/passwords/email.blade.php ENDPATH**/ ?>