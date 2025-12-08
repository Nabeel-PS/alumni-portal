<?php $__env->startSection('content'); ?>
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
                <div class="block-header">
                    <h2>News and Events</h2>
                </div>
                <!-- Body Copy -->
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            
                            <div class="panel-body">
                                <a href="<?php echo e(route('admin.events.create')); ?>" class="btn btn-success btn-sm" title="Create New Banner">
                                    <i class="fa fa-plus" aria-hidden="true"></i> Create New
                                </a>

                                <div class="table-responsive events-datatable">
                                    <table id="datatable-buttons-event" class="table table-striped table-bordered nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>ID</th><th>Title</th><th>Image</th><th>Sort Order</th><th>Status</th><th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php $__currentLoopData = $news_and_events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e($item->id); ?></td>
                                                <td><?php echo e($item->name); ?></td>
                                                <td><img class="d-flex mr-3" src="<?php echo e(asset('events/'.$item->image)); ?>" alt="Generic placeholder image" height="36"></td>
                                                <td><?php echo e($item->sort_order); ?></td>
                                                <td><?php echo e($item->status==1?'Active':'In-active'); ?></td>
                                                <td>
                                                    <a href="<?php echo e(route('admin.events.show', $item->id)); ?>" title="View Banner"><button class="btn btn-info btn-xs"><i class="fa fa-eye" aria-hidden="true"></i> View</button></a>
                                                    <a href="<?php echo e(route('admin.events.edit', $item->id)); ?>" title="Edit Banner"><button class="btn btn-primary btn-xs"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</button></a>
                                                    <?php echo Form::open([
                                                        'method'=>'DELETE',
                                                        'url' => route('admin.events.delete', $item->id),
                                                        'style' => 'display:inline'
                                                    ]); ?>

                                                        <?php echo Form::button('<i class="fa fa-trash-o" aria-hidden="true"></i> Delete', array(
                                                                'type' => 'submit',
                                                                'class' => 'btn btn-danger btn-xs',
                                                                'title' => 'Delete Banner',
                                                                'onclick'=>'return confirm("Confirm delete?")'
                                                        )); ?>

                                                    <?php echo Form::close(); ?>

                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->startPush('jscript'); ?>
    <script type="text/javascript">

        var table = $("#datatable-buttons-event").DataTable().buttons().disable();
    </script>
<?php $__env->stopPush(); ?>



<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/vz4al7efzx2x/public_html/indianschoolsalalah/alumni/resources/views/admin/news_and_events/index.blade.php ENDPATH**/ ?>