<?php $__env->startSection('content'); ?>
<section class="wrapper">
            <!-- page start-->
<div class="row">
    <aside class="profile-nav col-lg-3">
    <section class="panel">
        <div class="user-heading round">
             
                <a href="#">
                    <img alt="" src="https://kathmandu.edcu.gov.np/assets/dcms/img/lochan.png">
                </a>
                        <h1><?php echo e(Auth::user()->name); ?></h1>
            <p><?php echo e(Auth::user()->email); ?></p>
        </div>

        <ul class="nav nav-pills nav-stacked">
            <li class="active"><a href="#"> <i class="fa fa-user"></i> Profile</a></li>
        </ul>

    </section>
</aside>    <aside class="profile-info col-lg-9">
        <section class="panel">
            <div class="bio-graph-heading">
            <?php echo e(Auth::user()->name); ?>'s Profile
            </div>
            <div class="panel-body bio-graph-info">
                <h1>Bio Graph</h1>
                <div class="row">
                    <div class="bio-row">
                        <p><span>Name </span>: <?php echo e(Auth::user()->name); ?></p>
                    </div>
                    <div class="bio-row">
                        <p><span>Email </span>:<?php echo e(Auth::user()->email); ?></p>
                    </div>
                    <div class="bio-row">
                        <p><span>Phone </span>:<?php echo e(Auth::user()->phone); ?> </p>
                    </div>
                   
                </div>
            </div>
        </section>
    </aside>
</div>
<!-- page end-->

          </section>
          <?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>