<?php $__env->startSection('content'); ?>
    <div class="card shadow-none mb-0">
        <div class="card-block">

            <div class="account-box">

                <div class="card-box shadow-none p-2">
                    <div class="p-2">
                        <div class="text-center">
                            <a class="logo2" href="<?php echo e(route('home')); ?>"><img src="<?php echo e(asset('assets/images/logo.png')); ?>" alt="logo" height="80"></a>
                            <h4 class="font-size-18 mt-4 text-center" style=" color: #00a2de;">ALUMNI PORTAL</h4>

                        </div>
                                <?php if(session('error')): ?>
                                    <div class="alert alert-danger mt-4" role="alert">
                                        <?php echo e(session('error')); ?>

                                    </div>
                                <?php endif; ?>
                                <?php if(session('success')): ?>
                                    <div class="alert alert-success mt-4" role="alert">
                                        <?php echo e(session('success')); ?>

                                    </div>
                                <?php endif; ?>
                                <?php if(session('status')): ?>
                                    <div class="alert alert-success mt-4" role="alert">
                                        <?php echo e(session('status')); ?>

                                    </div>
                                <?php endif; ?>
                            <form class="mt-3" method="POST" action="<?php echo e(route('login')); ?>" aria-label="<?php echo e(__('Login')); ?>">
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

                                <div class="form-group<?php echo e($errors->has('password') ? ' has-error' : ''); ?>">
                                    <label for="userpassword">Password</label>
                                    <input type="password" class="form-control <?php echo e($errors->has('password') ? ' is-invalid' : ''); ?>"
                                           name="password" required id="userpassword" placeholder="Enter password">
                                    <?php if($errors->has('password')): ?>
                                        <span class="help-block">
                                    <strong><?php echo e($errors->first('password')); ?></strong>
                                </span>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <div class="custom-control custom-checkbox pb-0">
                                            <input type="checkbox" class="custom-control-input" id="customControlInline" name="remember" id="remember"
                                                <?php echo e(old( 'remember') ? 'checked' : ''); ?>>
                                            <label class="custom-control-label" for="customControlInline">Remember Me</label>
                                        </div>
                                    </div>

                                </div>

                                <div class="form-group row mt-3">
                                    <div class="col-sm-12 col-12 col-xs-12">
                                        <button type="submit" class="btn btn2 w-md waves-effect waves-light">Log In</button>

                                        <a href="<?php echo e(route('alumni.register')); ?>" class="btn btn2 w-md waves-effect waves-light ml-3">Register</a>
                                    </div>
                                </div>

                                <div class="form-group mt-2 mb-0 row">
                                    <div class="col-12">
                                        <a href="<?php echo e(route('password.request')); ?>"><i class="mdi mdi-lock"></i> Forgot Password?</a>
                                    </div>
                                </div>

                            </form>

                            <div class="mt-2 pt-3 text-center foot2">
                                Copyrights © <a href="https://www.indianschoolsalalah.com"><u><strong>Indian School Salalah</strong></u></a>. Sultanate of Oman All rights reserved.</span>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('multiauth::layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vz4al7efzx2x/public_html/indianschoolsalalah/alumni/resources/views/auth/login.blade.php ENDPATH**/ ?>