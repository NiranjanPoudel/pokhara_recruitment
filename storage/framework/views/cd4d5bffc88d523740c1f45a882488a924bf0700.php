<?php $__env->startSection('content'); ?>

    <div class="row">
        <div class="col-lg-12 col-md-12 col-xs-12">
            <section class="panel">
                <header class="panel-heading">
                    <h3>Edit <?php echo e($_panel); ?></h3>
                </header>
                <div class="panel-body">
                    <div class="btn-group">
                    <a href="<?php echo e(route($_base_route)); ?>" class="btn btn-info btn-md"><i class="fa fa-arrow-left"> Back</i></a>
                </div>
                <br>
                <br>
                <div class=" form">
                    <form class="form-horizontal" method="POST" action="<?php echo e(route($_base_route.'.update',$press_release->id)); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <div class="col-lg-8 col-md-8 col-xs-8">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="form-group ">
                                        <label for="image" class="">Title</label>
                                        <input class=" form-control" type="text" id="title" name="tilte" value="<?php echo e($press_release->title); ?>">
                                        <?php if($errors->has('title')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('name')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>                                    
                            </section>
                        </div>

                        <div class="col-md-4">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="form-group ">
                                        <label for="date" class="">Date</label>
                                        <input class=" form-control" type="text" id="release_date" name="release_date" value="<?php echo e($press_release->release_date); ?>">
                                        <?php if($errors->has('release_date')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('release_date')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>                                    
                            </section>
                        </div>

                        <div class="col-lg-6 col-md-6 col-xs-6">
                            <div class="form-group ">
                                <label for="image" class="">Image</label>
                                <input class=" form-control" type="file" id="image" name="image" accept="image/png, image/gif, image/jpeg" onchange="previewImage(this)" value="<?php echo e($press_release->image); ?>">
                                <img id="previewImg" src="<?php echo e(asset('image/press_release/'.$press_release->image)); ?>" alt="" style="max-width: 130px; margin-top: 20px;">
                                <?php if($errors->has('image')): ?>
                                    <span class="help-block" style="color:red">
                                        * <strong><?php echo e($errors->first('image')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group ">
                                <label class="description">Description</label>
                                <textarea class=" form-control" name="description" id="article-ckeditor"><?php echo e(strip_tags($press_release->description)); ?></textarea>
                                <?php if($errors->has('description')): ?>
                                    <span class="help-block" style="color:red">
                                        * <strong><?php echo e($errors->first('description')); ?></strong>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        

                        <div class="form-group">
                            <div class="col-lg-10 ml-4">
                                <input class="btn btn-danger" type="submit" value="Update">
                                <a href="<?php echo e(route($_base_route)); ?>" class="btn btn-default" type="button">Cancel</a>
                            </div>
                        </div>

                    </form>
                </div>
            </section>
        </div>
    </div>

    <!-- ck-editor -->
    <script src="https://cdn.ckeditor.com/4.17.1/full/ckeditor.js"></script>
    <script>
        CKEDITOR.replace( 'article-ckeditor' );
    </script>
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