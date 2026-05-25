@extends('frontend.layouts.app')
@section('title',  e($application->app_title))
@section('content')

		<!-- event-details-section - start
		================================================== -->
		<section id="event-details-section" class="event-details-section sec-ptb-100 clearfix" style="margin-top: 82px;">
			<div class="container">
				<div class="row">

					<!-- col - event-details - start -->
					<div class="col-md-12">
                        <div class="row">
                            <div class="col-md-2" style="text-align: center">

                                <img src="{{ asset('image/application/' . $application->image) }}"  style="height: 100px; width:100px;" alt="{{ $application->image_alt_tag }}">
                            </div>
                            <div class="col-md-10">
						    <!-- event-schedule - start -->
                            <div class="event-schedule mb-80">

                                <div class="section-title text-left mb-2">
                                    <h2 class="big-title"><strong>{{$application->app_title}}</strong></h2>
                                    <span class="ml-2" style="font-size: 14px;"><strong>PRICE : {{$application->rate}}</strong> </span>
                                </div>

                                <!-- schedule-wrapper - start -->
                                <div class="schedule-wrapper">
                                    <ul class="nav schedule-date-menu">
                                        <li><a class="active" href="{{ $application->download_url }}" target="_blank">Download Now</a></li>
                                    </ul>
                                </div>
                                <!-- schedule-wrapper - end -->
                            </div>
                            <!-- event-schedule - end -->
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">

						<!-- event-pricing-plan - start -->
						<div class=" col-md-12">
							<div class="section-title text-left">
								<span class="line-style"></span>
								<h2 class="big-title">Details of {{$application->app_title}}</strong></h2>
							</div>
							<div class="pricing-list ul-li mb-80 clearfix paragraph">
								{!! $application->description !!}
							</div>
						</div>
						<!-- event-pricing-plan - end -->
						<!-- event-pricing-plan - start -->
						<div class=" col-md-12">
							<div class="section-title text-left">
								<span class="line-style"></span>
								<h2 class="big-title">Specification</strong></h2>
							</div>
							<div class="pricing-list" style="color: #333333">
								{!! $application->specification !!}
							</div>
						</div>
						<!-- event-pricing-plan - end -->
					</div>
					<!-- col - event-details - end -->
					<!-- sidebar-section - start -->
                    <section id="event-section" class="event-section sec-ptb-100 bg-gray-light clearfix" style="margin-top:82px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="section-title">
                                        <span class="line-style"></span>
                                        <h2 class="big-title">Related Applications</h2>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        @foreach ($other_application as $other_app)
                                            @if($other_app->category_id == $application->category_id )
                                                @if($other_app->categories->status == 1)
                                                <div class="col-lg-9 col-md-12 col-sm-12">
                                                    <!-- event-item - start -->
                                                    <a href="{{ route('application.view-application', $other_app->slug) }}">
                                                        <div class="event-list-item clearfix">
                                                            <!-- event-image - start -->
                                                            <div class="event-image">
                                                                <div class="post-date">
                                                                    <small class="month">{{$other_app->rate}}</small>
                                                                </div>
                                                                <img src="{{ asset('image/application/' . $other_app->image) }}"
                                                                 alt="Image_not_found">
                                                            </div>
                                                            <!-- event-image - end -->
                                                            <!-- event-content - start -->
                                                            <div class="event-content ">
                                                                <div class="event-title mb-15">
                                                                    <h3 class="title">
                                                                    {{$other_app->app_title}}
                                                                    </h3>
                                                                </div>
                                                                <div class="discription-text mb-30 description" >
                                                                    {!! $other_app->description !!}
                                                                </div>
                                                            </div>
                                                            <!-- event-content - end -->
                                                        </div>
                                                    </a>
                                                    <!-- event-item - end -->
                                                </div>
                                                @endif
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                <!-- sidebar-section - end -->
                            </div>
                        </div>
                    </section>
				</div>
			</div>
		</section>
		<!-- event-details-section - end
		================================================== -->
        <script type='text/javascript' src='https://code.jquery.com/jquery-1.10.1.js'></script>
        <script type='text/javascript'>
            $(document).ready(function() {
                var maxLength = 150;
                    $(".description").each(function () {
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
@endsection
