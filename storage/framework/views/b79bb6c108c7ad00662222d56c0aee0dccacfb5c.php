<?php $__env->startSection('title', 'Nepal Foreign Trade Association'); ?>
<?php $__env->startSection('content'); ?>
    
    <div class="container mt-5 user-container pb-5">
        <?php $__currentLoopData = $member_database; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $md): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card p-3">
                <div class="d-md-flex align-items-center">
                    <div class="ms-md-3 w-md-100">
                        <div class="user-info">
                            <h4 class="mb-0 mt-0"><?php echo e($md->name); ?></h4>
                            <span><i class="fa fa-map-marker"></i><span style="margin-left:1rem;"><?php echo e($md->address); ?></span></span>
                            <span><i class="fa fa-phone"></i><span style="margin-left:1rem;"><?php echo e($md->telephone); ?></span></span>
                            <span><i class="fa fa-envelope"></i><span style="margin-left:1rem;"><?php echo e($md->email); ?></span></span>
                            <?php if($md->website_link): ?>
                                <span><i class="fa fa-globe"></i><span style="margin-left:1rem;"><?php echo e($md->website_link); ?></span></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>                
            </div> 
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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


<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>