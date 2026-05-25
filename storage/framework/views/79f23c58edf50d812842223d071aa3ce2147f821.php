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
                    <form class="form-horizontal" method="POST" action="<?php echo e(route($_base_route.'.update',$executiveCommittee->id)); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="col-lg-6 col-md-6 col-xs-6">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="form-group ">
                                        <label for="image" class="">Name</label>
                                        <input class=" form-control" type="text" id="name" name="name" value="<?php echo e($executiveCommittee->name); ?>">
                                        <?php if($errors->has('name')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('name')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>


                                    <div class="form-group ">
                                        <label for="company_name" class="">Company Name</label>
                                        <input class=" form-control" type="text" id="company_name" name="company_name" value="<?php echo e($executiveCommittee->company_name); ?>">
                                        <?php if($errors->has('company_name')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('company_name')); ?></strong>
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
                                        <input class=" form-control" type="text" id="contact" name="contact" value="<?php echo e($executiveCommittee->contact); ?>">
                                        <?php if($errors->has('contact')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('contact')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="form-group ">
                                        <label for="image" class="">Email</label>
                                        <input class=" form-control" type="email" id="email" name="email" value="<?php echo e($executiveCommittee->email); ?>">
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
                                        <label for="position" class="">Position</label>
                                        <input class=" form-control" type="text" id="position" name="position" value="<?php echo e($executiveCommittee->position); ?>">
                                        <?php if($errors->has('position')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('position')); ?></strong>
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
                                        <label for="image" class="">Executive Image</label>
                                        <input class=" form-control" type="file" id="image" name="image" accept="image/png, image/gif, image/jpeg" onchange="previewImage(this)" value="<?php echo e($executiveCommittee->image); ?>">
                                        <img id="previewImg" src="<?php echo e(asset('image/executive/'.$executiveCommittee->image)); ?>" alt="" style="max-width: 130px; margin-top: 20px;">
                                        <?php if($errors->has('image')): ?>
                                            <span class="help-block" style="color:red">
                                                * <strong><?php echo e($errors->first('image')); ?></strong>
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