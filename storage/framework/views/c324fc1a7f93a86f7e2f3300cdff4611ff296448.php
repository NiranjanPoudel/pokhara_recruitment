<?php $__env->startSection('title', 'Nepal Foreign Trade Association'); ?>
<?php $__env->startSection('content'); ?>
    <div class="city_health_department">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="city_health2_row">
                        <span class="executive_banners">NFTA office Bearers</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5 user-container pb-5">
        <?php $__currentLoopData = $executive_members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $executive_member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card p-3">
                <div class="d-md-flex align-items-center">
                    <div class="image"> <img src="<?php echo e(asset('image/executive/'.$executive_member->image)); ?>" class="rounded"> </div>
                    <div class="ms-md-3 w-md-100">
                        <div class="user-info">
                            <h4 class="mb-0 mt-0"><?php echo e($executive_member->name); ?></h4>
                            <span class="designation"><?php echo e($executive_member->position); ?></span>
                            <span><i class="fa fa-building"></i> <span style="margin-left:1rem;"><?php echo e($executive_member->company_name); ?></span></span>
                            <span><i class="fa fa-phone"></i><span style="margin-left:1rem;"><?php echo e($executive_member->contact); ?></span></span>
                            <span><i class="fa fa-envelope"></i><span style="margin-left:1rem;"><?php echo e($executive_member->email); ?></span></span>
                        </div>
                    </div>
                </div>                
            </div> 
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>  
    <div class="city_health_department">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="city_health2_row">
                        <span class="executive_banners">Executive Members</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5 user-container pb-5">
        <?php $__currentLoopData = $executive_members_rest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $executive_member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card p-3">
                <div class="d-md-flex align-items-center">
                    <div class="image"> <img src="<?php echo e(asset('image/executive/'.$executive_member->image)); ?>" class="rounded"> </div>
                    <div class="ms-md-3 w-md-100">
                        <div class="user-info">
                            <h4 class="mb-0 mt-0"><?php echo e($executive_member->name); ?></h4>
                            <span class="designation"><?php echo e($executive_member->position); ?></span>
                            <span><i class="fa fa-building"></i> <span style="margin-left:1rem;"><?php echo e($executive_member->company_name); ?></span></span>
                            <span><i class="fa fa-phone"></i><span style="margin-left:1rem;"><?php echo e($executive_member->contact); ?></span></span>
                            <span><i class="fa fa-envelope"></i><span style="margin-left:1rem;"><?php echo e($executive_member->email); ?></span></span>
                        </div>
                    </div>
                </div>                
            </div> 
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>  
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>