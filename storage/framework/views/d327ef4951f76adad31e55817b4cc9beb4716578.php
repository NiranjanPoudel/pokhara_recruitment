<?php $__env->startSection('title', 'Nepal Foreign Trade Association'); ?>
<?php $__env->startSection('content'); ?>
    <!-- - - - - - - - MAIN  - - - - - - - -->

    <!--CITY MAIN BANNER START-->
    <div class="city_main_banner">
        <div class="main-banner-slider">
            <?php $__currentLoopData = $slider; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <figure class="overlay">
                        <img src="<?php echo e(asset('image/slider/' . $slider->image)); ?>" alt="">
                    </figure>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <!--CITY MAIN BANNER END-->

        <!--CITY BANNER SERVICES START-->
    <div class="city_banner_services">
        <div class="container-fluid">
            <div class="city_service_list">
                <ul>
                    <li>
                        <div class="city_service_text">
                            <span><i class="fa icon-news"></i></span>
                            <h5><a href="#">News & Notices</a></h5>
                        </div>
                    </li>
                    <li>
                        <div class="city_service_text">
                            <span><i class="fa icon-research"></i></span>
                            <h5><a href="#">Reports </a></h5>
                        </div>
                    </li>
                    <li>
                        <div class="city_service_text">
                            <span><i class="fa icon-play-button"></i></span>
                            <h5><a href="#">Media Center</a></h5>
                        </div>
                    </li>
                    <li>
                        <div class="city_service_text">
                            <span><i class="fa icon-pdf"></i></span>
                            <h5><a href="#">Download</a></h5>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="city_about_wrap">
        <div class="container">
            <div class="row">

                <div class="col-md-6">
                    <div class="city_about_fig">
                        <figure class="box">
                            <div class="box-layer layer-1"></div>
                            <div class="box-layer layer-2"></div>
                            <div class="box-layer layer-3"></div>
                            <img src="<?php echo e(asset('image/sitesettings/'.$setting->about_image)); ?>" alt="" style="height: 301px;width:407px">
                        </figure>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="city_about_list">
                        <!--SECTION HEADING START-->
                        <div class="section_heading border">
                            
                            <h2>About US</h2>
                        </div>

                        <!--SECTION HEADING END-->
                        <div class="city_about_text">
                            <h6><?php echo e($setting->site_title); ?></h6>
                            <p><?php echo $setting->about_description; ?> </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!--CITY BANNER SERVICES END-->
    
    <!--CITY ABOUT WRAP START-->

    <section class=" city_about_wrap page-section-ptb">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <img class="img-fluid full-width mb-20" src="<?php echo e(asset('image/president_message/'.$president->image)); ?>" alt="">
                </div>
                <div class="col-lg-6 ">
                    <div class="section-title pt-lg-50">
                        <h6><?php echo e($president->title); ?></h6>
                        <h2 class="title-effect2"><span translate="no">Message from the President</span></h2>
                    </div>
                    <?php echo $president->description; ?> 
                    
                </div>
            </div>
        </div>
    </section>

    <!--CITY ABOUT WRAP END-->
    <!--<div class="city_event2_wrap about-backkground">-->
    <!--    <div class="page-section-ptb">-->
    <!--        <div class="container">-->
    <!--            <div class="row">-->
    <!--                <div class="col-lg-12 col-md-12 col-sm-12">-->
    <!--                    <div class="highlight-box text-white">-->
    <!--                        <h1 class="text-white">Vision</h1>-->
    <!--                        <div class="text-white"><?php echo $about->vision; ?></div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--                <div class="col-lg-12 col-md-12 col-sm-12">-->
    <!--                    <div class="highlight-box">-->
    <!--                        <h1 class="text-white">Mission</h1>-->
    <!--                        <div class="text-white"><?php echo $about->mission; ?>-->
    <!--                        </div>-->
    <!--                    </div>-->

    <!--                </div>-->

    <!--                <div class="col-lg-12 col-md-12 col-sm-12">-->
    <!--                    <div class="highlight-box">-->
    <!--                        <h1 class="text-white">Objectives</h1>-->
    <!--                        <div class="text-white"><?php echo $about->objectives; ?></div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
        <div class="city_event2_wrap about-backkground">
        <div class="page-section-ptb">
            <div class="container">
                <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="highlight-box text-white">
                            <h1 class="text-white">Vision</h1>
                            <div class="text-white"><?php echo $about->vision; ?></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="highlight-box">
                            <h1 class="text-white">Mission</h1>
                            <div class="text-white"><?php echo $about->mission; ?>

                            </div>
                        </div>

                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="highlight-box">
                            <h1 class="text-white">Objectives</h1>
                            <div class="text-white"><?php echo $about->objectives; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!--CITY EVENT WRAP START-->
    <div class="city_event_wrap">
        <div class="bg_white width">
            <div class="container-fluid">
                <!--SECTION HEADING START-->
                <div class="heding_full">
                    <div class="section_heading">
                        
                        <h2>Events</h2>
                    </div>
                    <p>Events For the Nepal Foreign Trade And Association (NFTA)</p>
                </div>
                <div class="row">
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-6 col-sm-6">
                            <div class="city_event_fig">
                                <figure class="box">
                                    <div class="box-layer layer-1"></div>
                                    <div class="box-layer layer-2"></div>
                                    <div class="box-layer layer-3"></div>
                                    <img src="<?php echo e(asset('image/events/'.$event->image)); ?>" alt="">
                                    <a class="paly_btn" data-rel="prettyPhoto" href="<?php echo e(route('view-events',$event->slug)); ?>"
                                    >
                                    </a>
                                </figure>
                                <div class="city_event_text">
                                    <div class="city_event_history">
                                        <a href="<?php echo e(route('event.details',$event->slug)); ?>"
                                            >
                                        <div class="event_date">
                                            <span><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('d')); ?></span>
                                            <strong><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('F Y')); ?></strong>
                                        </div>
                                        <div class="city_date_text">
                                            <h5 class="custom_size event_title"><?php echo e($event->title); ?></h5>
                                            
                                        </div>
                                        </a>
                                    </div>
                                    <p><?php echo $event->description; ?></p>
                                    
                                </div>
                            </div>
                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="col-md-12">
                    <div class="city_service2_btn">
                        <a class="theam_btn border-color color" href="<?php echo e(route('event.lists')); ?>" tabindex="0">See More</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--CITY EVENT WRAP END-->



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