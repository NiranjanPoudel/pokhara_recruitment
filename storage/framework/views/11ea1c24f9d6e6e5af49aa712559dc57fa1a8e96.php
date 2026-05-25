<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="FlatLab, Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">
    <link rel="shortcut icon" href="img/favicon.html">

    <title>Admin Panel</title>

    <!-- Bootstrap core CSS -->
    <link href="<?php echo e(asset('backend/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('backend/css/bootstrap-reset.css')); ?>" rel="stylesheet">
    <!--external css-->
    <link href="<?php echo e(asset('backend/assets/font-awesome/css/font-awesome.css')); ?>" rel="stylesheet" />
    <!-- <link href="<?php echo e(asset('backend/assets/jquery-easy-pie-chart/jquery.easy-pie-chart.css')); ?>" rel="stylesheet" type="text/css" media="screen"/> -->
    <link rel="stylesheet" href="<?php echo e(asset('backend/css/owl.carousel.css')); ?>" type="text/css">

    <!--right slidebar-->
    <link href="<?php echo e(asset('backend/css/slidebars.css')); ?>" rel="stylesheet">

    <link href="<?php echo e(asset('backend/assets/fancybox/source/jquery.fancybox.css')); ?>" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('backend/css/gallery.css')); ?>" />

    <!-- Custom styles for this template -->

    <link href="<?php echo e(asset('backend/css/style.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('backend/css/style-responsive.css')); ?>" rel="stylesheet" />

    <!-- Tags input -->
    <!-- <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap-tagsinput.css')); ?>"> -->


    <!-- Toaster -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/x-editable/1.5.0/jquery-editable/css/jquery-editable.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.0/css/select2.min.css" />


    <?php echo $__env->yieldContent('css'); ?>

    <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
    <!--[if lt IE 9]>
      <script src="js/html5shiv.js"></script>
      <script src="js/respond.min.js"></script>
    <![endif]-->
  </head>

  <body>
  <section id="container">
      <!--header start-->
      <?php echo $__env->make('admin.includes.header', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>

      <!--sidebar start-->
      <aside>
          <?php echo $__env->make('admin.includes.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
      </aside>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class="wrapper">

                <?php echo $__env->yieldContent('content'); ?>

          </section>
      </section>
      <!--main content end-->


      <!--footer start-->
      <footer class="site-footer">
          <div class="text-center">
              <?php echo e(date('Y')); ?> &copy; Nepal Foreign Trade Association
          </div>
      </footer>
      <!--footer end-->
  </section>
    

    <!-- js placed at the end of the document so the pages load faster -->
    <script src="<?php echo e(asset('backend/js/jquery.js')); ?>"></script>
    
    <script src="<?php echo e(asset('backend/js/bootstrap.min.js')); ?>"></script>
    <script class="include" type="text/javascript" src="<?php echo e(asset('backend/js/jquery.dcjqaccordion.2.7.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/js/jquery.scrollTo.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/js/jquery.nicescroll.js')); ?>" type="text/javascript"></script>
    <script src="<?php echo e(asset('backend/js/jquery.sparkline.js')); ?>" type="text/javascript"></script>
    <script src="<?php echo e(asset('backend/assets/jquery-easy-pie-chart/jquery.easy-pie-chart.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/js/owl.carousel.js')); ?>" ></script>
    <script src="<?php echo e(asset('backend/js/jquery.customSelect.min.js')); ?>" ></script>
    <script src="<?php echo e(asset('backend/js/respond.min.js')); ?>" ></script>
    

    <script src="<?php echo e(asset('backend/js/dynamic_table_init.js')); ?>" ></script>


    <!--right slidebar-->
    <script src="<?php echo e(asset('backend/js/slidebars.min.js')); ?>"></script>

    <!--common script for all pages-->
    <script src="<?php echo e(asset('backend/js/common-scripts.js')); ?>"></script>
    
    <script src="<?php echo e(asset('backend/assets/data-tables/jquery.dataTables.js')); ?>" ></script>

    <!-- script for this page -->
    <script src="<?php echo e(asset('backend/js/sparkline-chart.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/js/easy-pie-chart.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/js/count.js')); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/x-editable/1.5.0/jquery-editable/js/jquery-editable-poshytip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/x-editable/1.5.0/jquery-editable/js/jquery-editable.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.0/js/select2.min.js"></script>


    <!--Tags Input  -->

    


    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script>
      //owl carousel
      $(document).ready(function() {
          $("#owl-demo").owlCarousel({
              navigation : true,
              slideSpeed : 300,
              paginationSpeed : 400,
              singleItem : true,
			  autoPlay:true
          });
      });
      //custom select box
      $(function(){
          $('select.styled').customSelect();
      });
      $(window).on("resize",function(){
          var owl = $("#owl-demo").data("owlCarousel");
          owl.reinit();
      });
  </script>
    <?php if(Session::has('success_message')): ?>
        <script>
            toastr.success("<?php echo Session::get('success_message'); ?>");
        </script>
    <?php endif; ?>
    <?php if(Session::has('updated_message')): ?>
        <script>
            toastr.info("<?php echo Session::get('updated_message'); ?>");
        </script>
    <?php endif; ?>
    <?php if(Session::has('delete_message')): ?>
        <script>
            toastr.warning("<?php echo Session::get('delete_message'); ?>");
        </script>
    <?php endif; ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>

  </body>
</html>

