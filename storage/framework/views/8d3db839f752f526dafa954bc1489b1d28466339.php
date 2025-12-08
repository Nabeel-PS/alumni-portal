<?php $__env->startSection('content'); ?>
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                <div class="block-header">
                    <h2>News and Events #<?php echo e($newsAndEvents->id); ?></h2>
                </div>
                <!-- Body Copy -->
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            
                    <div class="panel-body">

                        <a href="<?php echo e(url('/admin/events')); ?>" title="Back"><button class="btn btn-warning btn-xs"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</button></a>
                        <a href="<?php echo e(url('/admin/events/' . $newsAndEvents->id . '/edit')); ?>" title="Edit Banner"><button class="btn btn-primary btn-xs"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</button></a>
                        <?php echo Form::open([
                            'method'=>'DELETE',
                            'url' => route('admin.events.delete', $newsAndEvents->id),
                            'style' => 'display:inline'
                        ]); ?>

                            <?php echo Form::button('<i class="fa fa-trash-o" aria-hidden="true"></i> Delete', array(
                                    'type' => 'submit',
                                    'class' => 'btn btn-danger btn-xs',
                                    'title' => 'Delete Banner',
                                    'onclick'=>'return confirm("Confirm delete?")'
                            )); ?>

                        <?php echo Form::close(); ?>

                        <br/>
                        <br/>

                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <th>ID</th><td><?php echo e($newsAndEvents->id); ?></td>
                                    </tr>
                                    <tr>
                                        <th> Title </th><td> <?php echo e($newsAndEvents->name); ?> </td>
                                    </tr>
                                    <tr>
                                        <th> Short Description </th><td> <?php echo e($newsAndEvents->short_description); ?> </td>
                                    </tr>
                                    <tr>
                                        <th> Long Description </th><td> <?php echo e($newsAndEvents->long_description); ?> </td>
                                    </tr>
                                    <tr>
                                        <th> Image 1</th><td> <img class="d-flex mr-3" src="<?php echo e(asset('events/'.$newsAndEvents->image)); ?>" alt="Generic placeholder image" height="36"> </td>
                                    </tr>
                                    <tr>
                                        <th> Image 2</th><td> <img class="d-flex mr-3" src="<?php echo e(asset('events/'.$newsAndEvents->image2)); ?>" alt="Generic placeholder image" height="36"> </td>
                                    </tr>
                                    <tr>
                                        <th> Image 3</th><td> <img class="d-flex mr-3" src="<?php echo e(asset('events/'.$newsAndEvents->image3)); ?>" alt="Generic placeholder image" height="36"> </td>
                                    </tr>
                                    <tr>
                                        <th> Sort Order </th><td> <?php echo e($newsAndEvents->sort_order); ?> </td>
                                    </tr>
                                    <tr>
                                        <th> Status </th><td> <?php echo e($newsAndEvents->status==1?'Active':'In-active'); ?> </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- #END# Body Copy -->
        <!-- Headings -->

        <!-- #END# Unordered List -->
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\alumni\resources\views/admin/news_and_events/show.blade.php ENDPATH**/ ?>