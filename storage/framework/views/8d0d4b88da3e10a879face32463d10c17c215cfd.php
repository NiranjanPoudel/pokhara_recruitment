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
                    <a href="<?php echo e(route($_base_route.'.create')); ?>" class="btn btn-success btn-xs"><i class="fa fa-plus"> Create Category</i></a>
                </div>
                <table class="table table-bordered table-striped" id="sliderTable">
                    <thead>
                        <tr role="row">
                            <th style="width:25px">#</th>
                            <th style="width:250px">Title</th>
                            <th >Description</th>
                            <th >Image</th>
                            <th >Status</th>
                            <th >Action</th>
                            </tr>
                    </thead>
                    <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tbody>
                            <tr >
                                <td><?php echo e($cat->id); ?></td>
                                <td><?php echo e($cat->title); ?></td>
                                <td><?php echo str_limit($cat->description, 150); ?></td>
                                <td>
                                    <img src="<?php echo e(asset('image/category/'.$cat->image)); ?>" alt="" height="100" width="100">
                                </td>
                                <td width="25px" class="hidden-phone ">
                                    <?php if($cat->status == "1"): ?>
                                        <button class="btn btn-round btn-success btn-xs">
                                            <i class="fa fa-check"></i>
                                        </button>
                                        <?php else: ?>
                                        <button class="btn btn-round btn-danger btn-xs">
                                            <i class="fa fa-minus-circle"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                                <td>
                                <div class="btn-group">
                                    <a href="<?php echo e(route($_base_route.'.edit',$cat->id)); ?>" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                                    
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
            $('#sliderTable').DataTable();
        } );
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>