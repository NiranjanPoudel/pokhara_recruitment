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
                    <form class="form-horizontal" method="POST" action="<?php echo e(route($_base_route.'.update',$member_database->id)); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="col-lg-6 col-md-6 col-xs-6">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="form-group ">
                                        <label for="image" class="">Name</label>
                                        <input class=" form-control" type="text" id="name" name="name" value="<?php echo e($member_database->name); ?>">
                                        <?php if($errors->has('name')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('name')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="form-group ">
                                        <label for="image" class="">Address</label>
                                        <input class=" form-control" type="text" id="address" name="address" value="<?php echo e($member_database->address); ?>">
                                        <?php if($errors->has('address')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('address')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </section>
                        </div>
                        <div class="col-lg-6 col-md-6 col-xs-6">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="form-group ">
                                        <label for="image" class="">Contact</label>
                                        <input class=" form-control" type="text" id="telephone" name="telephone" value="<?php echo e($member_database->telephone); ?>">
                                        <?php if($errors->has('telephone')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('telephone')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="form-group ">
                                        <label for="image" class="">Email</label>
                                        <input class=" form-control" type="email" id="email" name="email" value="<?php echo e($member_database->email); ?>">
                                        <?php if($errors->has('email')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('email')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </section>
                        </div>
                        <div class="col-lg-6 col-md-6 col-xs-6">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="form-group ">
                                        <label for="image" class="">Website Link</label>
                                        <input class=" form-control" type="text" id="website_link" name="website_link" value="<?php echo e($member_database->website_link); ?>">
                                        <?php if($errors->has('website_link')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('website_link')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>                                    
                                </div>
                            </section>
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