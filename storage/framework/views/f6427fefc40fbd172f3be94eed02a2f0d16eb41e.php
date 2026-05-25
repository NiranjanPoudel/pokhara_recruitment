<?php $__env->startSection('title', 'Nepal Foreign Trade Association'); ?>
<?php $__env->startSection('content'); ?>

		<!-- CITY EVENT2 WRAP START-->
        <div class="city_blog2_wrap">
            <div class="container">
                <div class="city_news2_post">
                    <ul>
                        <?php $__currentLoopData = $treaties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $treaty): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <div class="city_news2_detail">
                                <h3><?php echo e($treaty->title); ?></h3>
                                <a class="theam_btn bg-color color" href="#" tabindex="0"><i class="fa fa-pdf">Download file</i></a>
                            </div>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <?php echo e($treaties->links()); ?>

                
            </div>
        </div>
        <!-- CITY EVENT2 WRAP END-->



<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>