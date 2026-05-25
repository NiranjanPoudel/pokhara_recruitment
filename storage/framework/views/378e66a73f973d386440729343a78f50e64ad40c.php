<?php $__env->startSection('content'); ?>

<?php echo $__env->make('admin.common.flash_message', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<div class="row">
    <div class="col-sm-12">
       <section class="panel">
            <header class="panel-heading">
                General Settings
            </header>
            <div class="panel-body">
                <form class=" form-horizontal" method="POST" action="<?php echo e(route('admin.settings.update',$general->id)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="form-group ">
                        <label for="image" class="control-label col-lg-2">Favicon</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="file" id="image" name="favicon" accept="image/png, image/gif, image/jpeg" onchange="previewImage(this)">
                            <img id="previewImg" src="<?php echo e(asset('image/sitesettings/'.$general->favicon)); ?>" alt="" style="max-width: 130px; margin-top: 20px;">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="image" class="control-label col-lg-2">Logo</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="file" id="image" name="logo" accept="image/png, image/gif, image/jpeg" onchange="previewImage(this)">
                            <img id="previewImg" src="<?php echo e(asset('image/sitesettings/'.$general->logo)); ?>" style="max-width: 130px; margin-top: 20px;">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="name" class="control-label col-lg-2">Site Name</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="text" id="name" name="site_name" value="<?php echo e($general->site_name); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Site Title</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="text" id="slogan" name="site_title" value="<?php echo e($general->site_title); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="meta" class="control-label col-lg-2">Enter Meta Title</label>
                        <div class="col-lg-10 ">
                            <input id="tags" type="text" class="form-control" name="meta_title"  value="<?php echo e($general->meta_title); ?>" data-role="tagsinput">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="image" class="control-label col-lg-2">About Image</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="file" id="image" name="about_image" accept="image/png, image/gif, image/jpeg" onchange="previewImage(this)">
                            <img id="previewImg" src="<?php echo e(asset('image/sitesettings/'.$general->about_image)); ?>" style="max-width: 130px; margin-top: 20px;">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label class="control-label col-lg-2">About Description</label>
                        <div class="col-lg-10">
                            <textarea class=" form-control" name="about_description" id="article-ckeditor-about"><?php echo $general->about_description; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Facebook</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="url" id="slogan" name="social_profile_fb" value="<?php echo e($general->social_profile_fb); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Instagram</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="url" id="slogan" name="social_profile_insta" value="<?php echo e($general->social_profile_insta); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Youtube</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="url" id="slogan" name="social_profile_youtube" value="<?php echo e($general->social_profile_youtube); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Twitter</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="url" id="slogan" name="social_profile_twitter" value="<?php echo e($general->social_profile_twitter); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Linkedin</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="url" id="slogan" name="social_profile_linkedin" value="<?php echo e($general->social_profile_linkedin); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Contact Number</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="number" id="slogan" name="contact_phone" value="<?php echo e($general->contact_phone); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Contact Number Alternative</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="number" id="slogan" name="contact_phone2" value="<?php echo e($general->contact_phone2); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Contact Email</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="email" id="slogan" name="contact_email" value="<?php echo e($general->contact_email); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Contact Email 2</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="email" id="slogan" name="contact_email2" value="<?php echo e($general->contact_email2); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Address 1</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="text" id="slogan" name="address_1" value="<?php echo e($general->address_1); ?>">
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="slogan" class="control-label col-lg-2">Address 2</label>
                        <div class="col-lg-10">
                            <input class=" form-control" type="text" id="slogan" name="address_2" value="<?php echo e($general->address_2); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-lg-offset-2 col-lg-10">
                            <div class="pull-right">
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