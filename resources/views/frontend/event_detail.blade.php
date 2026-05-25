@extends('frontend.layouts.app')
@section('title', 'Nepal Foreign Trade Association')
@section('content')
    			<!-- CITY EVENT2 WRAP START-->
			<div class="city_event2_wrap">
				<div class="container">
					<div class="row">

						<div class="col-md-9">
							<div class="city_event_detail">
								<div class="event_detail_text">
									<figure>
										<img src="{{asset('image/events/'.$events->image)}}" alt="">
									</figure>
									<h3 class="event_heading">{{$events->title}}</h3>
									<p>{!! $events->description  !!} </p>
								</div>
							</div>
						</div>
                        <div class="col-md-3">
							<div class="sidebar_widget">

								<!-- EVENT SIDEBAR START-->
								<div class="event_sidebar event">
									<h4 class="sidebar_heading">Other Events</h4>
									<div class="event_categories">
										<ul>
                                            @foreach ($other_events as $event)
                                                <li>
                                                    <div class="event_categories_list">
                                                        <div class="event_categories_date">
                                                            <h5>{{ \Carbon\Carbon::parse($event->release_date)->format('d') }}</h5>
                                                            <p>{{ \Carbon\Carbon::parse($event->release_date)->format('F Y') }}</p>
                                                        </div>
                                                        <div class="event_categories_text">
                                                            <a href="{{route('press.details',$event->id)}}"><h6 class="event_title">{{$event->title}}</h6></a>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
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
@endsection
