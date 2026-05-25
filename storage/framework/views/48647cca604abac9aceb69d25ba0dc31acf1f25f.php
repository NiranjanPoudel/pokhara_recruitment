<?php $__env->startSection('content'); ?>

<div class="row">
        <div class="col-lg-12 col-md-12 col-xs-12">
            <section class="panel">
                <header class="panel-heading">
                    <h3>Users</h3>
                </header>
                <div class="panel-body">
                    <div class="btn-group">
                    <a href="<?php echo e(route('admin.register')); ?>" class="btn btn-info btn-xs"><i class="fa fa-arrow-left"> Back</i></a>
                </div>    
                <br>
                <br>                    
                <div class=" form">
                    <form class="form-horizontal" method="POST" action="<?php echo e(route('admin.register.update',$users->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="form-group ">
                            <label for="name" class="control-label col-lg-2">Name (<em style="color:red">*</em>)</label>
                            <div class="col-lg-10">
                                <input type="text" id="name" class="form-control <?php echo e($errors->has('name') ? ' is-invalid' : ''); ?>" name="name" value="<?php echo e($users->name); ?>">
                                <?php if($errors->has('name')): ?>
                                    <span class="help-block" style="color:red">
                                        * <strong><?php echo e($errors->first('name')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>         
                        <div class="form-group ">
                            <label for="name" class="control-label col-lg-2">Email (<em style="color:red">*</em>)</label>
                            <div class="col-lg-10">
                            <input id="email" type="email" class="form-control<?php echo e($errors->has('email') ? ' is-invalid' : ''); ?>" name="email" value="<?php echo e($users->email); ?>" >
                                <?php if($errors->has('email')): ?>
                                    <span class="help-block" style="color:red">
                                        * <strong><?php echo e($errors->first('email')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>  
                        <div class="form-group ">
                            <label for="name" class="control-label col-lg-2">Phone</label>
                            <div class="col-lg-10">
                            <input id="phone" type="phone" class="form-control<?php echo e($errors->has('phone') ? ' is-invalid' : ''); ?>" name="phone" value="<?php echo e($users->phone); ?>" >
                                <?php if($errors->has('phone')): ?>
                                    <span class="help-block" style="color:red">
                                        * <strong><?php echo e($errors->first('phone')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>   
                        <div class="form-group ">
                            <label for="name" class="control-label col-lg-2">Password (<em style="color:red">*</em>)</label>
                            <div class="col-lg-10">
                            <input id="password" type="password" class="form-control<?php echo e($errors->has('password') ? ' is-invalid' : ''); ?>" name="password" >
                                <?php if($errors->has('password')): ?>
                                    <span class="help-block" style="color:red">
                                        * <strong><?php echo e($errors->first('password')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="name" class="control-label col-lg-2">Confirm Password (<em style="color:red">*</em>)</label>
                            <div class="col-lg-10">
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" >
                                <?php if($errors->has('password_confirmation')): ?>
                                    <span class="help-block" style="color:red">
                                        * <strong><?php echo e($errors->first('password_confirmation')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>                     
                        <div class="form-group">
                            <div class="col-lg-offset-2 col-lg-10">
                                <div class="pull-right">
                                    <input class="btn btn-danger" type="submit" value="Submit">
                                    <a href="<?php echo e(route('admin.register')); ?>" class="btn btn-default" type="button">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>
<script>
        function previewImage(input) {
            var file = $("input[type=file]").get(0).files[0];
            if(file) {
                var reader = new FileReader();
                reader.onload = function() {
                    $('#previewImg').attr("src", reader.result);
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>