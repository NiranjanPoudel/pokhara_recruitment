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
                        <a href="<?php echo e(route($_base_route . '.create')); ?>" class="btn btn-success btn-xs"><i
                                class="fa fa-plus">Add
                                App</i></a>
                    </div>
                    <table class="table table-bordered table-striped" id="sliderTable">
                        <thead>
                            <tr role="row">
                                <th style="width:25px">#</th>
                                <th>Image</th>
                                <th style="width:250px">Title</th>
                                <th>Category</th>
                                <th>Rate</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                            <tbody>
                                <?php $__currentLoopData = $application; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($app->id); ?></td>

                                    
                                    <td>
                                        <img src="<?php echo e(asset('image/application/' . $app->image)); ?>" alt=""
                                            height="100" width="100">
                                    </td>
                                    <td><?php echo e($app->app_title); ?></td>
                                    <td><?php echo e($app->categories->title); ?></td>
                                    <td><?php echo e($app->rate); ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="<?php echo e(route($_base_route . '.edit', $app->id)); ?>"
                                                class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                                            <a href="<?php echo e(route($_base_route . '.delete', $app->id)); ?>"
                                                class="btn btn-danger btn-xs"
                                                onclick="return confirm('Are you sure you want to delete?')"><i
                                                    class="fa fa-trash-o"></i></a>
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
    
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" ></script>
    
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js">
    </script>
    <script>
        $(document).ready(function() {
            $('#sliderTable').DataTable();
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>