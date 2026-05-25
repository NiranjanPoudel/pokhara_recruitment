<?php $__env->startSection('title',  'NFTA'); ?>
<?php $__env->startSection('content'); ?>

    			<!-- CITY EVENT2 WRAP START-->
			<div class="city_event2_wrap">
				<div class="container">
					<div class="row">
                        <div class="col-md-9">
							<div class="city_event2_list2">
								<ul>
                                    <?php $__currentLoopData = $press_release; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <div class="city_event2_list2_row">
                                                <div class="city_event2_list2_fig">
                                                    <figure class="box">
                                                        <div class="box-layer layer-1"></div>
                                                        <div class="box-layer layer-2"></div>
                                                        <div class="box-layer layer-3"></div>
                                                        <img src="<?php echo e(asset('image/press_release/'.$pr->image)); ?>" alt="" style="height:150px; width:200px">
                                                        <div class="event_categories_date">
                                                            <h5><?php echo e(\Carbon\Carbon::parse($pr->release_date)->format('d')); ?></h5>
                                                            <p><?php echo e(\Carbon\Carbon::parse($pr->release_date)->format('F Y')); ?></p>
                                                        </div>
                                                    </figure>
                                                </div>
                                                <div class="city_blog_text event2">
                                                    <h4><a href="#"><?php echo e($pr->title); ?></a></h4>
                                                    <span class="press_title"><?php echo $pr->description; ?></span>
                                                    <div class="city_blog_social">
                                                        <a class="theam_btn border-color" href="<?php echo e(route('press.details',$pr->id)); ?>" tabindex="0">Read More</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</ul>
							</div>
						</div>
						<div class="col-md-3">
							<div class="sidebar_widget">

								<!-- EVENT SIDEBAR START-->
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
								<!-- EVENT SIDEBAR END-->
							</div>
						</div>

					</div>
				</div>
			</div>
			<!-- CITY EVENT2 WRAP END-->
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
            <script type='text/javascript'>
                $(document).ready(function() {
                    var maxLength = 200;
                        $(".press_title").each(function () {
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