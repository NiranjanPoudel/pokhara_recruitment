<?php $__env->startSection('content'); ?>

<?php echo $__env->make('admin.common.flash_message', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<div class="row">
    <div class="col-sm-12">
       <section class="panel">
            <header class="panel-heading">
                <span><b>Pokhara Recruitment Introduction</b></span>
            </header>
            <div class="panel-body">
                <form class=" form-horizontal" method="POST" action="<?php echo e(route('admin.about.update',$about->id)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="form-group ">
                        <label for="image" class="control-label col-lg-2">About Image(<em
                                style="color:red">*</em>)</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="file" id="image" name="about_image"
                                accept="image/png, image/gif, image/jpeg ,image/webp" onchange="previewImage(this)"
                                value="<?php echo e($about->about_image); ?>">
                            <img id="previewImg" src="<?php echo e(asset('image/about/' . $about->about_image)); ?>"
                                alt="" style="max-width: 130px; margin-top: 20px;">
                            <?php if($errors->has('image')): ?>
                                <span class="help-block" style="color:red">
                                    * <strong><?php echo e($errors->first('image')); ?></strong>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="form-group ">
                        <label class="control-label col-lg-2">About Description</label>
                        <div class="col-lg-10">
                            <textarea class=" form-control" name="about_description" id="article-ckeditor-mission"><?php echo $about->about_description; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="image" class="control-label col-lg-2">President Image(<em
                                style="color:red">*</em>)</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="file" id="image" name="president_image"
                                accept="image/png, image/gif, image/jpeg ,image/webp" onchange="previewImage(this)"
                                value="<?php echo e($about->president_image); ?>">
                            <img id="previewImg" src="<?php echo e(asset('image/about/' . $about->president_image)); ?>"
                                alt="" style="max-width: 130px; margin-top: 20px;">
                            <?php if($errors->has('image')): ?>
                                <span class="help-block" style="color:red">
                                    * <strong><?php echo e($errors->first('image')); ?></strong>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="form-group ">
                        <label class="control-label col-lg-2">President Description</label>
                        <div class="col-lg-10">
                            <textarea class=" form-control" name="president_description" id="article-ckeditor-objectives"><?php echo $about->president_description; ?></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-lg-offset-2 col-lg-10">
                            <div class="">
                                <input class="btn btn-danger" type="submit" value="Update">
                                <a href="<?php echo e(route('admin.about')); ?>" class="btn btn-default" type="button">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
       </section>
    </div>
</div>
    <script src="https://cdn.ckeditor.com/4.17.1/full/ckeditor.js"></script>

    <script>
        CKEDITOR.replace( 'article-ckeditor' );
    </script>
    <script>
        CKEDITOR.replace( 'article-ckeditor-vision' );
    </script>
    <script>
        CKEDITOR.replace( 'article-ckeditor-mission' );
    </script>
    <script>
        CKEDITOR.replace( 'article-ckeditor-objectives' );
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>