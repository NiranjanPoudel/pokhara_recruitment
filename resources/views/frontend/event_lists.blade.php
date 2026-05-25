@extends('frontend.layouts.app')
@section('title',  'NFTA')
@section('content')

    			<!-- CITY EVENT2 WRAP START-->
			<div class="city_event2_wrap">
				<div class="container">
					<div class="row">
                        <div class="col-md-9">
							<div class="city_event2_list2">
								<ul>
                                    @foreach($events as $event)
                                        <li>
                                            <div class="city_event2_list2_row">
                                                <div class="city_event2_list2_fig">
                                                    <figure class="box">
                                                        <div class="box-layer layer-1"></div>
                                                        <div class="box-layer layer-2"></div>
                                                        <div class="box-layer layer-3"></div>
                                                        <img src="{{asset('image/events/'.$event->image)}}" alt="" style="height:150px; width:200px">
                                                        <div class="event_categories_date">
                                                            <h5>{{ \Carbon\Carbon::parse($event->event_date)->format('d') }}</h5>
                                                            <p>{{ \Carbon\Carbon::parse($event->event_date)->format('F Y') }}</p>
                                                        </div>
                                                    </figure>
                                                </div>
                                                <div class="city_blog_text event2">
                                                    <h4><a href="#">{{$event->title}}</a></h4>
                                                    <p>{!! $event->description !!}</p>
                                                    <div class="city_blog_social">
                                                        <a class="theam_btn border-color" href="{{route('event.details',$event->slug)}}" tabindex="0">Read More</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
								</ul>
							</div>
						</div>
						<div class="col-md-3">
							<div class="sidebar_widget">

								<!-- EVENT SIDEBAR START-->
								<div class="event_sidebar event">
									<h4 class="sidebar_heading">Press Realease</h4>
									<div class="event_categories">
										<ul>
                                            @foreach ($press_release as $pr)
                                                <li>
                                                    <div class="event_categories_list">
                                                        <div class="event_categories_date">
                                                            <h5>{{ \Carbon\Carbon::parse($pr->release_date)->format('d') }}</h5>
                                                            <p>{{ \Carbon\Carbon::parse($pr->release_date)->format('F Y') }}</p>
                                                        </div>
                                                        <div class="event_categories_text">
                                                            <a href="{{route('press.details',$pr->id)}}">	<h6 class="event_title">{{$pr->title}}</h6></a>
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
