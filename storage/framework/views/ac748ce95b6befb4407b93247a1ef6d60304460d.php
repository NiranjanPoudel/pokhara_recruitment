<?php $__env->startSection('title', 'Nepal Foreign Trade Association'); ?>
<?php $__env->startSection('content'); ?>
    		<!-- CITY EVENT2 WRAP START-->
			<div class="city_event2_wrap">
				<div class="container">
					<div class="row">
						<div class="col-md-9">
							<div class="city_event_detail">
								<div class="event_detail_text">
									<figure>
										<img src="<?php echo e(asset('image/press_release/'.$press_release->image)); ?>" alt="">
									</figure>
									<h3 class="event_heading"><?php echo e($press_release->title); ?></h3>
									<p><?php echo $press_release->description; ?> </p>
								</div>
							</div>
						</div>
                        <div class="col-md-3">
							<div class="sidebar_widget">
								<!-- EVENT SIDEBAR START-->
								<div class="event_sidebar event">
									<h4 class="sidebar_heading">Other Realease</h4>
									<div class="event_categories">
										<ul>
                                            <?php $__currentLoopData = $other_press_release; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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


<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>