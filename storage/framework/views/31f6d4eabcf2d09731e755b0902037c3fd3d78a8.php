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
                        <a href="<?php echo e(route($_base_route.'.create')); ?>" class="btn btn-success mb-4"><i class="fa fa-plus"> Create Gallery</i></a>
                    </div>
                    
                    <table class="table table-bordered table-striped" id="executiveTable">
                        <thead>
                            <tr role="row">
                                <th >#</th>
                                <th style="width: 150px">Image</th>
                                <th >title</th>
                                <th >Action</th>
                            </tr>
                        </thead>
                        <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                <tr>
                                    <td><?php echo e($gallery->id); ?></td>
                                    <td style="display: flex;">
                                        <?php $__currentLoopData = json_decode($gallery->image); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <figure>
                                            <img class="" src="<?php echo e(asset('image/gallery/'.$img)); ?>" alt="" style="height:100px; width:100px">
                                            <a href="<?php echo e(route('admin.gallery.delete', ['gallery_id' => $gallery->id, 'image_index' => $index])); ?>" class='btn btn-danger btn-xs' onclick="return confirm('Are you sure you want to delete this image?')"><i class="fa fa-trash-o"></i> Delete Picture</a>
                                        </figure>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </td>
                                    <td><?php echo e($gallery->title); ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="<?php echo e(route($_base_route.'.edit',$gallery->id)); ?>" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                                            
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


<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>