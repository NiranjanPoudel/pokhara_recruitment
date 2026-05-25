<?php $__env->startSection('content'); ?>

<?php echo $__env->make('admin.common.flash_message', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<div class="row">
    <div class="col-sm-12">
       <section class="panel">
            <header class="panel-heading">
                <span><b>Introduction NFTA</b></span>
            </header>
            <div class="panel-body">
                <form class=" form-horizontal" method="POST" action="<?php echo e(route('admin.about.update',$about->id)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="form-group ">
                        <label class="control-label col-lg-2">Mission</label>
                        <div class="col-lg-10">
                            <textarea class=" form-control" name="mission" id="article-ckeditor-mission"><?php echo $about->mission; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group ">
                        <label class="control-label col-lg-2">Vision</label>
                        <div class="col-lg-10">
                            <textarea class=" form-control" name="vision" id="article-ckeditor-vision"><?php echo $about->vision; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group ">
                        <label class="control-label col-lg-2">Objectives</label>
                        <div class="col-lg-10">
                            <textarea class=" form-control" name="objectives" id="article-ckeditor-objectives"><?php echo $about->objectives; ?></textarea>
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