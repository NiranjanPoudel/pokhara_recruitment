<?php $__env->startSection('content'); ?>

<?php echo $__env->make('admin.common.flash_message', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<div class="row">
    <div class="col-sm-12">
       <section class="panel">
            <header class="panel-heading">
                <span><b>President Message</b></span>
            </header>
            <div class="panel-body">
                <form class=" form-horizontal" method="POST" action="<?php echo e(route('admin.president_message.update',$president_message->id)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="form-group ">
                        <label for="name" class="control-label col-lg-2">title</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="text" id="title" name="title" value="<?php echo e($president_message->title); ?>">
                        </div>
                    </div>

                    <div class="form-group ">
                        <label class="control-label col-lg-2">Description</label>
                        <div class="col-lg-10">
                            <textarea class=" form-control" name="description" id="article-ckeditor-about"><?php echo $president_message->description; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="image" class="control-label col-lg-2">Image</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="file" id="image" name="image" accept="image/png, image/gif, image/jpeg" onchange="previewImage(this)" value="<?php echo e($president_message->image); ?>">
                            <img id="previewImg" src="<?php echo e(asset('image/president_message/'.$president_message->image)); ?>" alt="" style="max-width: 130px; margin-top: 20px;">
                            <?php if($errors->has('image')): ?>
                                <span class="help-block" style="color:red">
                                    * <strong><?php echo e($errors->first('image')); ?></strong>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-lg-offset-2 col-lg-10">
                            <div class="">
                                <input class="btn btn-danger" type="submit" value="Submit">
                                <a href="<?php echo e(route('admin.settings')); ?>" class="btn btn-default" type="button">Cancel</a>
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
        CKEDITOR.replace( 'article-ckeditor-about' );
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