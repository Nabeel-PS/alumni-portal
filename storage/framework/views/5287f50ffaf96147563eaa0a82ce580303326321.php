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
                <?php
                    $total = \App\Profile::where('status', 1)->count();
                    $thisMonth = \App\Profile::where('status', 1)->whereMonth('created_at', \Carbon\Carbon::now()->format('m'))->count();
                    $pending = \App\Profile::whereIn('status', [0,2,3])->count();
                ?>
                <div class="row">
                    <div class="col-xl-4 col-md-6">
                        <div class="card mini-stat bg-primary text-white">
                            <div class="card-body">
                                <a href="<?php echo e(route('admin.manage')); ?>">
                                <div class="mb-4">
                                    <div class="float-left mini-stat-img mr-4">
                                        <img src="<?php echo e(asset('assets/images/services-icon/01.png')); ?>" alt="" >
                                    </div>
                                    <h5 class="font-size-16 text-uppercase mt-0 text-white-50">Registered Alumni</h5>
                                    <h4 class="font-weight-medium font-size-24 text-white"><?php echo e($total); ?></h4>

                                </div>
                                <div class="pt-2">


                                   
                                </div>
                                </a>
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
                                    <h5 class="font-size-16 text-uppercase mt-0 text-white-50">New Registration (Current Month)</h5>
                                    <h4 class="font-weight-medium font-size-24"><?php echo e($thisMonth); ?></h4>
                                </div>
                                <div class="pt-2">


                                    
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
                                    <h4 class="font-weight-medium font-size-24"><?php echo e($pending); ?></h4>

                                </div>
                                <div class="pt-2">


                                    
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
                <?php
                $users = \App\Profile::whereIn('status', [0,2,3])->orderBy('id','desc')->get();
                $statuses = array('Pending','Approved','Rejected','De-Activated');
                $btn_classes = array('btn-warning','btn-success','btn-danger','btn-secondary');
                ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h2 class="card-title mb-4 font-size-18">Awaiting Approval</h2>
                                <div class="table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th class="noExport d-none"></th>
                                            <th>Name</th>
                                            <th class="noExport">Image</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Profession</th>
                                            <th>Year of Passing</th>
                                            <th>Status</th>
                                            <th class="noExport" style="width: 150px;">Action</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php if(count($users)): ?>
                                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="d-none"><?php echo e($user->id); ?></td>
                                            <td><?php echo e($user->name); ?></td>
                                            <td><img class="d-flex mr-3 rounded-circle" src="<?php echo e(asset('photos/'.explode(',', $user->photo)[0])); ?>" alt="Generic placeholder image" height="36"></td>
                                            <td><?php echo e($user->email); ?></td>
                                            <td><?php echo e($user->phone_no); ?></td>
                                            <td><?php echo e($user->profession->profession ?? ''); ?></td>
                                            <td><?php echo e($user->class_year); ?></td>
                                            <td><?php echo e($statuses[$user->status]); ?></td>
                                            <td>
                                                <a href="<?php echo e(route('admin.user.profile.view', $user->id)); ?>" target="_blank" class="btn btn-primary">View</a>
                                                <div class="btn-group" role="group">
                                                    <button id="btnGroupVerticalDrop1" type="button" class="btn <?php echo e($btn_classes[$user->status]); ?> dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="mdi mdi-dots-vertical"></i>
                                                        <i class="mdi mdi-chevron-down"></i>
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">
                                                        <a class="dropdown-item"><form action="<?php echo e(route('admin.profile.update', $user->id)); ?>" method="POST" onsubmit="return confirm('Are you sure!');" style="display: inline-block;">
                                                            <input type="hidden" name="_method" value="PATCH">
                                                            <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                                                            <input type="hidden" name="status" value="1">
                                                            <input type="submit" class="dropdown-item" value="Accept">
                                                        </form></a>
                                                        <a class="dropdown-item">
                                                        <form action="<?php echo e(route('admin.profile.update', $user->id)); ?>" method="POST" onsubmit="return confirm('Are you sure!');" style="display: inline-block;">
                                                            <input type="hidden" name="_method" value="PATCH">
                                                            <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                                                            <input type="hidden" name="status" value="2">
                                                            <input type="submit" class="dropdown-item" value="Reject">
                                                        </form></a>
                                                        <a class="dropdown-item">
                                                            <form action="<?php echo e(route('admin.profile.update', $user->id)); ?>" method="POST" onsubmit="return confirm('Are you sure!');" style="display: inline-block;">
                                                                <input type="hidden" name="_method" value="PATCH">
                                                                <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                                                                <input type="hidden" name="status" value="3">
                                                                <input type="submit" class="dropdown-item" value="De-Activate">
                                                            </form>
                                                        </a>
                                                        
                                                    </div>
                                                </div>

                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        Copyrights © <a href="https://www.indianschoolsalalah.com"><u><strong>Indian School Salalah</strong></u></a>. Sultanate of Oman All rights reserved.</span>
                    </div>
                </div>
            </div>
        </footer>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('multiauth::layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>