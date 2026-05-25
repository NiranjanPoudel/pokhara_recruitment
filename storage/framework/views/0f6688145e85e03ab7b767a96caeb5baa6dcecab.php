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
                    <a href="<?php echo e(route($_base_route.'.create')); ?>" class="btn btn-success btn-md"><i class="fa fa-plus"> Create </i></a>
                </div>
                <table class="table table-bordered table-striped" id="executiveTable">
                    <thead>
                        <tr role="row">
                            <th >#</th>
                            <th style="width: 200px">Image</th>
                            <th >Title</th>
                            <th >Status</th>
                            <th >Action</th>
                        </tr>
                    </thead>
                   
                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                            <?php $__currentLoopData = $slider; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($slider->id); ?></td>
                                <td>
                                    <img src="<?php echo e(asset('image/slider/'.$slider->image)); ?>" alt="" style="width:150px; height:70px">
                                </td>
                                <td><?php echo e($slider->title); ?></td>
                                <td><?php echo e($slider->status); ?></td>
                                <td>
                                <div class="btn-group">
                                    <a href="<?php echo e(route($_base_route.'.edit',$slider->id)); ?>" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                                    <a href="<?php echo e(route($_base_route.'.delete',$slider->id)); ?>" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete?')"><i class="fa fa-trash-o"></i></a>
                                </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                 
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