<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="//cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('admin.common.flash_message', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">
    <div class="col-sm-12">
       <section class="panel">
            <header class="panel-heading">
            <?php echo e($_panel); ?>

            </header>
            <div class="panel-body">
                <div class="btn-group">
                    <a href="<?php echo e(route($_base_route.'.create')); ?>" class="btn btn-success btn-md"><i class="fa fa-plus"> Add Regulation</i></a>
                </div>
                <table class="table table-bordered table-striped" id="executiveTable">
                    <thead>
                        <tr role="row">
                            <th >#</th>
                            <th >File</th>
                            <th >Title</th>
                            <th >Action</th>
                        </tr>
                    </thead>
                    <?php $__currentLoopData = $regulations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $regulation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                            <tr>
                                <td><?php echo e($regulation->id); ?></td>
                                <td>
                                    <a href="<?php echo e(asset('image/regulations/'.$regulation->resource_file)); ?>" target="_blank"><i class="fa fa-view"><?php echo e($regulation->resource_file); ?></i></a>
                                </td>
                                <td><?php echo e($regulation->title); ?></td>
                                <td>
                                <div class="btn-group">
                                    <a href="<?php echo e(route($_base_route.'.edit',$regulation->id)); ?>" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                                    <a href="<?php echo e(route($_base_route.'.delete',$regulation->id)); ?>" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete?')"><i class="fa fa-trash-o"></i></a>
                                </div>
                                </td>
                            </tr>
                        </tbody>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </table>
          </div>
       </section>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" ></script>
    <script>
        $(document).ready( function () {
            $('#executiveTable').DataTable();
        } );
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>