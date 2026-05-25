<?php $__env->startSection('content'); ?>
    <div class="container form-color">
        <form  id="target" class="form-signin" method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo e(csrf_field()); ?>

            <div class="login-img">
                <img src="<?php echo e(asset('image/logo.png')); ?>">
            </div>
            <h2 class="form-signin-heading">sign in now</h2>
            <div class="login-wrap">
                <input id="email" type="email" placeholder="User ID"
                    class="form-control<?php echo e($errors->has('email') ? ' is-invalid' : ''); ?>" name="email"
                    value="<?php echo e(old('email')); ?>" required autofocus style="margin-bottom: 10px;">
                <?php if($errors->has('email')): ?>
                    <span class="invalid-feedback" role="alert">
                        <strong><?php echo e($errors->first('email')); ?></strong>
                    </span>
                <?php endif; ?>
                <input id="password" type="password" placeholder="Password"
                    class="form-control<?php echo e($errors->has('password') ? ' is-invalid' : ''); ?>" name="password" required>
                <?php if($errors->has('password')): ?>
                    <span class="invalid-feedback" role="alert">
                        <strong><?php echo e($errors->first('password')); ?></strong>
                    </span>
                <?php endif; ?>
                <div class="form-group" style="padding-top: 1em">
                    <label id="firstValue" style="font-size: 15px;"><?php echo e(rand(0, 10)); ?></label>
                    <label style="font-size: 15px;">+</label>
                    <label style="font-size: 15px;" id="secondValue"><?php echo e(rand(0, 10)); ?></label>
                    <label style="font-size: 15px;">=</label>
                    <input id="totalValue" name="totalValue" type="number" required
                        style="border: 1px solid #e3e3e3;border-radius: 4px;color: #565656;padding: 8px 12px;height: 40px;" />
                    <label><a onclick="return window.location.reload()" style="padding: 0.3em;"><i
                                class="fa fa-refresh"></i>
                        </a></label>
                </div>
                <label class="checkbox">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                        <?php echo e(old('remember') ? 'checked' : ''); ?>> Remember me
                </label>
                <div class="form-group">
                    <button type="button" class="btn btn-primary" id="submitBtn" style="width: 100%">LOGIN</button>
                </div>
            </div>
        </form>

    </div>

<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>