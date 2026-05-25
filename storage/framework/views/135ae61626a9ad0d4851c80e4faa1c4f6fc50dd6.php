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
                    <a href="<?php echo e(route($_base_route.'.create')); ?>" class="btn btn-success btn-md"><i class="fa fa-plus"> Create Executive Committee</i></a>
                </div>
                <table class="table table-bordered table-striped" id="executiveTable">
                    <thead>
                        <tr role="row">
                            <th >#</th>
                            <th style="width: 150px">Image</th>
                            <th >Name</th>
                            <th >Company Name</th>
                            <th >Position</th>
                            <th >Contact</th>
                            <th >Email</th>
                            <th >Action</th>
                        </tr>
                    </thead>
                   
                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                             <?php $__currentLoopData = $executiveCommittee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $executive): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($executive->id); ?></td>
                                <td>
                                    <img src="<?php echo e(asset('image/executive/'.$executive->image)); ?>" alt="" style="width:50px; height:50px">
                                </td>
                                <td><?php echo e($executive->name); ?></td>
                                <td><?php echo e($executive->company_name); ?></td>
                                <td><?php echo e($executive->position); ?></td>
                                <td><?php echo e($executive->contact); ?></td>
                                <td><?php echo e($executive->email); ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?php echo e(route($_base_route.'.edit',$executive->id)); ?>" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                                        <a href="<?php echo e(route($_base_route.'.delete',$executive->id)); ?>" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete?')"><i class="fa fa-trash-o"></i></a>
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