<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-xs-12">
            <section class="panel">
                <header class="panel-heading">
                    <h3><?php echo e($_panel); ?></h3>
                </header>
                <div class="panel-body">
                    <div class="btn-group">
                        <a href="<?php echo e(route($_base_route)); ?>" class="btn btn-info btn-xs"><i class="fa fa-arrow-left">
                                Back</i></a>
                    </div>
                    <br>
                    <br>
                    <div class=" form">
                        <form class="form-horizontal" method="POST" action="<?php echo e(route($_base_route . '.store')); ?>"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="form-group ">
                                <label for="image" class="control-label col-lg-2">App Image(<em
                                        style="color:red">*</em>)</label>
                                <div class="col-lg-10">
                                    <input class=" form-control" type="file" id="image" name="image"
                                        accept="image/png, image/gif, image/jpeg , image/webp" onchange="previewImage(this)">
                                    <img id="previewImg" alt="" style="max-width: 130px; margin-top: 20px;">
                                    <?php if($errors->has('image')): ?>
                                        <span class="help-block" style="color:red">
                                            * <strong><?php echo e($errors->first('image')); ?></strong>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group ">
                                <label for="alt" class="control-label col-lg-2">Image Alt Tag(<em
                                        style="color:red">*</em>)</label>
                                <div class="col-lg-10">
                                    <input class=" form-control" type="text" id="alt_tag" name="alt_tag"
                                       >
                                    <?php if($errors->has('alt_tag')): ?>
                                        <span class="help-block" style="color:red">
                                            *<strong><?php echo e($errors->first('alt_tag')); ?></strong>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group ">
                                <label for="name" class="control-label col-lg-2">Title(<em
                                        style="color:red">*</em>)</label>
                                <div class="col-lg-10">
                                    <input class=" form-control" type="text" id="title" name="title"
                                        value="">
                                    <?php if($errors->has('title')): ?>
                                        <span class="help-block" style="color:red">
                                            * <strong><?php echo e($errors->first('title')); ?></strong>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="form-group ">
                                <label class="control-label col-lg-2">Description</label>
                                <div class="col-lg-10">
                                    <textarea class=" form-control" name="description" id="article-ckeditor"></textarea>
                                    <?php if($errors->has('description')): ?>
                                        <span class="help-block" style="color:red">
                                            * <strong><?php echo e($errors->first('description')); ?></strong>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group ">
                                <label class="control-label col-lg-2">Specification</label>
                                <div class="col-lg-10">
                                    <textarea class=" form-control" name="specification" id="subscription-ckeditor"></textarea>
                                    <?php if($errors->has('specification')): ?>
                                        <span class="help-block" style="color:red">
                                            * <strong><?php echo e($errors->first('specification')); ?></strong>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group ">
                                <div class="col-md-6">
                                    <label for="category" class="">Select Category</label>
                                    <select name="category_id" class="form-control select2" style="width: 100%;">
                                        <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($cat->status != 0): ?>
                                                <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->title); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group ">
                                <div class="col-lg-6">
                                    <label for="category" class="">Rate</label>
                                    <input class=" form-control" type="text" id="rate" name="rate"
                                        value="">
                                    <?php if($errors->has('rate')): ?>
                                        <span class="help-block" style="color:red">
                                            * <strong><?php echo e($errors->first('rate')); ?></strong>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group ">
                                <label for="name" class="control-label col-lg-2">Download URL(<em
                                        style="color:red">*</em>)</label>
                                <div class="col-lg-10">
                                    <input class=" form-control" type="text" id="download_link" name="download_link"
                                        value="">
                                    <?php if($errors->has('download_link')): ?>
                                        <span class="help-block" style="color:red">
                                            * <strong><?php echo e($errors->first('download_link')); ?></strong>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-lg-offset-2 col-lg-10">
                                    <div class="pull-right">
                                        <input class="btn btn-danger" type="submit" value="Submit">
                                        <a href="<?php echo e(route($_base_route)); ?>" class="btn btn-default"
                                            type="button">Cancel</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- ck-editor -->
    <script src="https://cdn.ckeditor.com/4.17.1/full/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('article-ckeditor');
        CKEDITOR.replace( 'subscription-ckeditor',
        {
                toolbar : 'standard',
                allowedContent: 'p b i ul li; img[!src]',
                width:"800px",
                height: "300px"
            });
    </script>
    <script>
        function previewImage(input) {
            var file = $("input[type=file]").get(0).files[0];
            if (file) {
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