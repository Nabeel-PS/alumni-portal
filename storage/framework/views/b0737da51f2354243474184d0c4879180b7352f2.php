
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

                        <div class="row">
                            <div class="col-xl-4 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="<?php echo e(asset('assets/images/services-icon/01.png')); ?>" alt="" >
                                            </div>
                                            <h5 class="font-size-16 text-uppercase mt-0 text-white-50">Registered Alumni</h5>
                                            <h4 class="font-weight-medium font-size-24"><?php echo e(number_format($registeredAlumni)); ?></h4>

                                        </div>
                                        <div class="pt-2">


                                            <p class="text-white-50 mb-0 mt-1">Total registered</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="<?php echo e(asset('assets/images/services-icon/02.png')); ?>" alt="" >
                                            </div>
                                            <h5 class="font-size-16 text-uppercase mt-0 text-white-50">New Registration</h5>
                                            <h4 class="font-weight-medium font-size-24"><?php echo e(number_format($newRegistrationsThisMonth)); ?></h4>
                                        </div>
                                        <div class="pt-2">


                                            <p class="text-white-50 mb-0 mt-1">This month</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card mini-stat bg-primary text-white">
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="float-left mini-stat-img mr-4">
                                                <img src="<?php echo e(asset('assets/images/services-icon/03.png')); ?>" alt="" >
                                            </div>
                                            <h5 class="font-size-16 text-uppercase mt-0 text-white-50">Pending Registration</h5>
                                            <h4 class="font-weight-medium font-size-24"><?php echo e(number_format($pendingRegistrations)); ?></h4>

                                        </div>
                                        <div class="pt-2">


                                            <p class="text-white-50 mb-0 mt-1">Awaiting approval</p>
                                        </div>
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
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        <h2 class="card-title mb-4 font-size-18">Awaiting Approval</h2>
                                        <div class="table-responsive">
                                        <table id="datatable-buttons" class="table table-striped table-bordered nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Image</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Profession</th>
                                                <th>Year of Passing</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>


                                            <tbody>
                                            <?php $__empty_1 = true; $__currentLoopData = $pendingUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td><?php echo e(urldecode($user->name)); ?></td>
                                                <td>
                                                    <?php if($user->profile && $user->profile->photo): ?>
                                                        <?php
                                                            $photos = explode(',', $user->profile->photo);
                                                            $recentPhoto = $photos[0] ?? null;
                                                        ?>
                                                        <?php if($recentPhoto): ?>
                                                            <img class="d-flex mr-3 rounded-circle" src="<?php echo e(asset('photos/' . $recentPhoto)); ?>" alt="Profile image" height="36">
                                                        <?php else: ?>
                                                            <img class="d-flex mr-3 rounded-circle" src="<?php echo e(asset('assets/images/users/profile-image-03.png')); ?>" alt="Generic placeholder image" height="36">
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <img class="d-flex mr-3 rounded-circle" src="<?php echo e(asset('assets/images/users/profile-image-03.png')); ?>" alt="Generic placeholder image" height="36">
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo e(urldecode($user->email)); ?></td>
                                                <td><?php echo e($user->profile ? urldecode($user->profile->phone_no) : 'N/A'); ?></td>
                                                <td><?php echo e($user->profile && $user->profile->profession ? urldecode($user->profile->profession->profession) : 'N/A'); ?></td>
                                                <td><?php echo e($user->profile ? urldecode($user->profile->class_year) : 'N/A'); ?></td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button id="btnGroupVerticalDrop<?php echo e($user->id); ?>" type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="mdi mdi-dots-vertical"></i>
                                                    <i class="mdi mdi-chevron-down"></i>
                                                </button>
                                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop<?php echo e($user->id); ?>">
                                                            <?php if($user->profile): ?>
                                                                <a class="dropdown-item" href="<?php echo e(route('admin.user.profile.view', $user->profile->id)); ?>">View Profile</a>
                                                                <a class="dropdown-item" href="#" onclick="updateStatus(<?php echo e($user->profile->id); ?>, 1)">Accept</a>
                                                                <a class="dropdown-item" href="#" onclick="updateStatus(<?php echo e($user->profile->id); ?>, 2)">Reject</a>
                                                            <?php else: ?>
                                                                <a class="dropdown-item" href="#" disabled>No Profile Available</a>
                                                            <?php endif; ?>
                                                </div>
                                            </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="7" class="text-center">No pending registrations</td>
                                            </tr>
                                            <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->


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

<script>
function updateStatus(profileId, status) {
    if (confirm('Are you sure you want to ' + (status == 1 ? 'accept' : 'reject') + ' this registration?')) {
        // Create a form to submit the status update
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo e(route("admin.profile.update", ":id")); ?>'.replace(':id', profileId);
        
        // Add CSRF token
        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '<?php echo e(csrf_token()); ?>';
        form.appendChild(csrfToken);
        
        // Add status
        var statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        form.appendChild(statusInput);
        
        // Add method override for PATCH
        var methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vz4al7efzx2x/public_html/indianschoolsalalah/alumni/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>