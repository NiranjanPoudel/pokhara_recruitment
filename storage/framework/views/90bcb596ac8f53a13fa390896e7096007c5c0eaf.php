<?php if(count($errors) > 0): ?>
    <div class="alert alert-danger">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p class="alert alert-danger">
                    <?php echo e($error); ?>

                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>	
                </p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>

