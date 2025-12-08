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

                            <form class="mt-4" method="POST" action="<?php echo e(route('password.request')); ?>" aria-label="<?php echo e(__('Reset Password')); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="token" value="<?php echo e($token); ?>">

                                <div class="form-group row">
                                    <label for="email"><?php echo e(__('E-Mail Address')); ?></label>
                                    <input id="email" type="email" class="form-control<?php echo e($errors->has('email') ? ' is-invalid' : ''); ?>" name="email" value="<?php echo e($email ?? old('email')); ?>" required autofocus>

                                        <?php if($errors->has('email')): ?>
                                            <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($errors->first('email')); ?></strong>
                                    </span>
                                        <?php endif; ?>
                                </div>

                                <div class="form-group row">
                                    <label for="password"><?php echo e(__('Password')); ?></label>
                                    <input id="password" type="password" class="form-control<?php echo e($errors->has('password') ? ' is-invalid' : ''); ?>" name="password" required>

                                        <?php if($errors->has('password')): ?>
                                            <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($errors->first('password')); ?></strong>
                                    </span>
                                        <?php endif; ?>
                                </div>

                                <div class="form-group row">
                                    <label for="password-confirm"><?php echo e(__('Confirm Password')); ?></label>
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                                </div>

                                <div class="form-group row mb-0">
                                    <div class="col-md-6 offset-md-4">
                                        <button type="submit" class="btn btn-primary">
                                            <?php echo e(__('Reset Password')); ?>

                                        </button>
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

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('multiauth::layouts.auth', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>