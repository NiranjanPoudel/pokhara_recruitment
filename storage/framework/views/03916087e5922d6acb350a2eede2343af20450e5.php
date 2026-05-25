<?php $__env->startSection('content'); ?>
    <div class="city_health_department">
        <div class="container">
            <div class="city_health2_fig">
                <figure class="box">
                    <div class="box-layer layer-1"></div>
                    <div class="box-layer layer-2"></div>
                    <div class="box-layer layer-3"></div>
                    <img src="extra-images/health01.jpg" alt="">
                </figure>
            </div>
            <div class="row">
                    <div class="col-md-9">
                    <div class="city_health2_row">
                        <!--CITY HEALTH TEXT START-->
                        <div class="city_health2_text text2">
                            <!--SECTION HEADING START-->
                            <div class="section_heading margin30">
                                <h3>Past President</h3>
                            </div>
                            <!--SECTION HEADING END-->
                            <div class="row">
                                <?php $__currentLoopData = $president; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pres): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="city_senior_team margin0">
                                            <figure class="box" >
                                                <div class="box-layer layer-1"></div>
                                                <div class="box-layer layer-2"></div>
                                                <div class="box-layer layer-3"></div>
                                                <img src="<?php echo e(asset('image/president/'.$pres->image)); ?>" alt="" >
                                            </figure>
                                            <div class="city_senior_team_text">
                                                <h5><?php echo e($pres->name); ?></h5>
                                                <h5>Period: <?php echo e($pres->period); ?></h5>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                        <!--CITY HEALTH TEXT END-->
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sidebar_widget">

                        <div class="event_sidebar event">
                            <h4 class="sidebar_heading">Press Realease</h4>
                            <div class="event_categories">
                                <ul>
                                    <?php $__currentLoopData = $press_release; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <div class="event_categories_list">
                                                <div class="event_categories_date">
                                                    <h5><?php echo e(\Carbon\Carbon::parse($pr->release_date)->format('d')); ?></h5>
                                                    <p><?php echo e(\Carbon\Carbon::parse($pr->release_date)->format('F Y')); ?></p>
                                                </div>
                                                <div class="event_categories_text">
                                                    <a href="<?php echo e(route('press.details',$pr->id)); ?>">	<h6 class="event_title"><?php echo e($pr->title); ?></h6></a>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>

                        <div class="event_sidebar event">
                            <h4 class="sidebar_heading">Events</h4>
                            <div class="event_categories">
                                <ul>
                                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <div class="event_categories_list">
                                                <div class="event_categories_date">
                                                    <h5><?php echo e(\Carbon\Carbon::parse($event->release_date)->format('d')); ?></h5>
                                                    <p><?php echo e(\Carbon\Carbon::parse($event->release_date)->format('F Y')); ?></p>
                                                </div>
                                                <div class="event_categories_text">
                                                    <a href="<?php echo e(route('event.details',$event->slug)); ?>">	<h6 class="event_title"><?php echo e($event->title); ?></h6></a>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>

                        <div class="side_notice_list">
                            <h4 class="sidebar_title">Downloads</h4>
                            <ul class="side_notice_row">
                                <li>
                                    <div class="side_notice_detail">
                                        <a href="#"><i class="fa icon-pdf"></i></a>
                                        <div class="side_notice_text">
                                            <h6><a href="<?php echo e(asset('downloads/NFTA  Membership Application Final.pdf')); ?>">Membership Application Form</a></h6>

                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="side_notice_detail">
                                        <a href="#"><i class="fa icon-pdf"></i></a>
                                        <div class="side_notice_text">
                                            <h6><a href="<?php echo e(asset('downloads/US Dollar Exchange Form.pdf')); ?>">Forex Application Form</a></h6>
                                            <span>Forex Application</span>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <script type='text/javascript' src='https://code.jquery.com/jquery-1.10.1.js'></script>
    <script type='text/javascript'>
        $(document).ready(function() {
            var maxLength = 25;
                $(".event_title").each(function () {
                    var myStr = $(this).text();
                    if ($.trim(myStr).length > maxLength) {
                        var newStr = myStr.substring(0, maxLength);
                        var removedStr = myStr.substring(maxLength, $.trim(myStr).length);
                        $(this).empty().html(newStr);
                        $(this).append('...');
                    }
                });
            });
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>