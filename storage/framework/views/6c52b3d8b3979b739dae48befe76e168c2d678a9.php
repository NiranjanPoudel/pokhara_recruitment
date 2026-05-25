<?php $__env->startSection('content'); ?>
<div class="row">
        <div class="col-lg-12 col-md-12 col-xs-12">
            <section class="panel">
                <header class="panel-heading">
                    <h3><?php echo e($_panel); ?></h3>
                </header>
                <div class="panel-body">
                    <div class="btn-group">
                    <a href="<?php echo e(route($_base_route)); ?>" class="btn btn-info btn-md"><i class="fa fa-arrow-left"> Back</i></a>
                </div>
                <br>
                <br>
                <div class=" form">
                    <form class="form-horizontal" method="POST" action="<?php echo e(route($_base_route.'.store')); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="form-group ">
                            <label for="image" class="control-label col-lg-2">Title(<em style="color:red">*</em>)</label>
                            <div class="col-lg-10">
                            <input class=" form-control" type="text" id="title" name="title" value="">
                                <?php if($errors->has('title')): ?>
                                    <span class="help-block" style="color:red">
                                        * <strong><?php echo e($errors->first('title')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group ">
                            <label for="image" class="control-label col-lg-2">Image(<em style="color:red">*</em>)</label>
                            <div class="col-lg-10">
                                <input class=" form-control" type="file" id="image" name="image[]" multiple accept="image/png, image/gif, image/jpeg" onchange="previewImage(this)">
                                <img id="previewImg" alt="" style="max-width: 130px; margin-top: 20px;">
                                    <?php if($errors->has('image')): ?>
                                        <span class="help-block" style="color:red">
                                            * <strong><?php echo e($errors->first('image')); ?></strong>
                                        </span>
                                    <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-lg-10">
                                <input class="btn btn-danger" type="submit" value="Submit">
                                <a href="<?php echo e(route($_base_route)); ?>" class="btn btn-default" type="button">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>