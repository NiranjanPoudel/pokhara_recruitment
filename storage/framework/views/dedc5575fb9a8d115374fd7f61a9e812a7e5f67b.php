<?php $__env->startSection('title', 'Nepal Foreign Trade Association'); ?>
<?php $__env->startSection('content'); ?>

    <div class="container mt-5 user-container pb-5">
        
        <?php $__currentLoopData = $committeeNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $committeeName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        
            <div class="city_health_department">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="city_health2_row">
                                <span class="executive_banners"><?php echo e($committeeName); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php $__currentLoopData = $committees->where('memberCommittee.committee_name', $committeeName); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $com): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div class="card p-3">
                <div class="d-md-flex align-items-center">
                    <div class="image"> <img src="<?php echo e(asset('image/committee/'.$com->image)); ?>" class="rounded"> </div>
                    <div class="ms-md-3 w-md-100">
                        <div class="user-info">
                            <h4 class="mb-0 mt-0"><?php echo e($com->name); ?></h4>

                            <span class="designation"><?php echo e($com->post); ?></span>
                            
                            <span><i class="fa fa-phone"></i><span style="margin-left:1rem;"><?php echo e($com->contact); ?></span></span>
                            <span><i class="fa fa-envelope"></i><span style="margin-left:1rem;"><?php echo e($com->email); ?></span></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>