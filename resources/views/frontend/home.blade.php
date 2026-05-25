@extends('frontend.layouts.app')
@section('title', 'Pokhara Recruitment')
@section('content')
   <!--========== SLIDER ==========-->
<section id="main-slider" class="carousel">
    <div class="carousel slide">
      <div class="carousel-inner">
        @foreach($slider as $slide)
        <div class="item active">
          <img src="{{asset('image/slider/'.$slide->image)}}">
          {{-- <div class="container">
            <div class="row">
              <div class="col-sm-12">
                <div class="carousel-content">
                  <p class="animation animated-item-1">Namaste & Greetings from Pokhara Recruitment</p>
                  <h1 class="animation animated-item-2"><strong>Namaste & Greetings </strong><br>
                    from Pokhara Recruitment</h1>
                  <br>
                  <a class="animation animated-item-3 banner-button-1" href="#">Read More</a> <a class="animation animated-item-3 banner-button-2" href="#">Buy Now</a> </div>
              </div>
            </div>
          </div> --}}
        </div>
        @endforeach
        <!--/.item-->
      </div>
      <!--/.carousel-inner--> 
    </div>
    <!--/.carousel--> 
    <a class="prev hidden-xs" href="#main-slider" data-slide="prev"> <i class="fa fa-chevron-left"></i> </a> <a class="next hidden-xs" href="#main-slider" data-slide="next"> <i class="fa fa-chevron-right"></i> </a> 
  </section>
  <!--========== #/SLIDER ==========-->

  <section id="about">
    <div class="container">
        <div class="about-area area-padding">
            <div class="container">
                <div class="row">
         
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="about-image">
                            <img src="{{asset('image/about/'.$about->about_image)}}" alt="">
                            
                        </div>
                    </div>
                    <!-- column end -->
                    <div class="col-md-6 col-sm-6 col-xs-12">
                   
                            <div class="text-center ">
                                <h2 class="text-uppercase">About <span class="color_yellow bolder">Us</span></h2>
                              </div>
                            <p class="hidden-sm" style="text-align: justify;">
                               {!! $about->about_description !!} </p>
                      
                    </div>
                
                </div>
            </div>
        </div>
    </div>
  </section>


  <!-- Message from the CEO -->

    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <img src="{{asset('image/about/'.$about->president_image)}}" alt="CEO image">
                </div>

                <div class="col-md-6 description">
                    <div class="text-center">
                        <h2 class="text-uppercase">Message From <span class="color_yellow bolder">CEO</span></h2>
                      </div>
                    <p>{!! $about->president_description !!}</p>
                </div>
            </div>
        </div>
    </section>

  <!-- Message ends -->

  <!-- Message from the CEO -->

    {{-- <section>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <img src="{{asset('frontend/assets/images/ceo.jpg')}}" alt="CEO image">
                </div>

                <div class="col-md-6 description">
                    <div class="col-md-12 text-center index1-heading">
                        <h2 class="text-uppercase">Nepal & <span class="color_yellow bolder">Nepalese</span></h2>
                      </div>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut<br>
                        et dolore magna aliqua. Ut enim ad minim veniam
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Hic soluta dicta at unde iste, atque non pariatur maiores doloremque laudantium doloribus iure alias sit, voluptas ut labore eveniet quasi consequatur.</p>
                </div>
            </div>
        </div>
    </section> --}}

  <!-- Message ends -->
  
  <!--========== WHY CHOSE US ==========-->
  {{-- <section id="index1-chose">
      <div class="container">
          <div class="row">
            <div class="col-md-12 text-center index1-heading">
              <h2 class="text-uppercase">WHY CHOSE <span class="color_yellow bolder">US ?</span></h2>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut<br>
            et dolore magna aliqua. Ut enim ad minim veniam</p>
            </div>
          </div>
          <div class="row">
              <div class="col-md-3 col-sm-6 col-xs-12 text-center">
                  <div class="chose_box">
                      <i class="fa fa-clock-o"></i>
                      <h4>Quick in Response</h4>
                      <p>Behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                  </div>
              </div>
              <div class="col-md-3 col-sm-6 col-xs-12 text-center">
                  <div class="chose_box">
                      <i class="fa fa-clock-o"></i>
                      <h4>Professional Approch</h4>
                      <p>Behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                  </div>
              </div>
              <div class="col-md-3 col-sm-6 col-xs-12 text-center">
                  <div class="chose_box">
                      <i class="fa fa-bank"></i>
                      <h4>Satisfaction Guarantee</h4>
                      <p>Behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                  </div>
              </div>
              <div class="col-md-3 col-sm-6 col-xs-12 text-center">
                  <div class="chose_box">
                      <i class="fa fa-bolt"></i>
                      <h4>High Quality Work</h4>
                      <p>Behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                  </div>
              </div>
              <div class="col-md-3 col-sm-6 col-xs-12 text-center">
                  <div class="chose_box">
                      <i class="fa fa-bolt"></i>
                      <h4>High Quality Work</h4>
                      <p>Behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                  </div>
              </div>
              <div class="col-md-3 col-sm-6 col-xs-12 text-center">
                  <div class="chose_box">
                      <i class="fa fa-briefcase"></i>
                      <h4>Expert & Professional</h4>
                      <p>Behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                  </div>
              </div>
              <div class="col-md-3 col-sm-6 col-xs-12 text-center">
                  <div class="chose_box">
                      <i class="fa fa-clock-o"></i>
                      <h4>24/7 Emergency</h4>
                      <p>Behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                  </div>
              </div>
              <div class="col-md-3 col-sm-6 col-xs-12 text-center">
                  <div class="chose_box">
                      <i class="fa fa-clock-o"></i>
                      <h4>Quick in Response</h4>
                      <p>Behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                  </div>
              </div>
          </div>
      </div>
  </section> --}}
  <!--========== #/WHY CHOSE US ==========-->
  
  
<!--========== FEATURES ==========-->
<section id="services" class="features">
  <div class="container">
    <div class="row"> 
        <div class="col-md-12 text-center index1-heading">
          <h2 class="text-uppercase">WHY CHOSE <span class="color_yellow bolder">US ?</span></h2>
          {{-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut<br>
        et dolore magna aliqua. Ut enim ad minim veniam</p> --}}
        </div>
      <!-- service item -->
      @foreach($service as $service)
      
        <div class="col-md-4 "  style="text-align: center;">
          <div class="card">
          <div class="service-item">
            {{-- <i class="fa fa-building fa-2x" aria-hidden="true"></i> --}}
            <img src="{{asset('image/service/'.$service->image)}}" alt="service-image" style="height: 293px;width:286px">
          </div>
          <div class="service-desc">
            <h3>{{$service->title}}</h3>
            <p>{!! $service->description !!}</p>
          </div>
        </div>
      </div>
      @endforeach
      <!-- end service item --> 
      
     
      
    </div>
  </div>
</section>
<!--========== #/FEATURES ==========-->
  
  <!--========== RECENT PROJECTS ==========-->
  <section class="gallery-section" id="gallery-section">
    <div class="container">
      <div class="row">
            <div class="col-md-12 text-center index1-heading">
              <h2 class="text-uppercase">Documents <span class="color_yellow bolder">Gallery</span></h2>
            </div>
          </div>
    </div>
    <div class="container-fluid"> 
      <!--Carousel-->
      <div id="gallery-slider" class="owlCarouse">
        @foreach($gallery as $gal)
          @foreach(json_decode($gal->image) as $index => $img)

          <article class="slide-item">
            <figure class="image-box"><a href="#" class="lightbox-image" title="Awsome Title Here"><img src="{{asset('image/gallery/'.$img)}}" alt=""></a></figure>
            <a href="{{asset('image/gallery/'.$img)}}" class="overlay lightbox-image" title="Awsome Title Here"></a>
            <div class="item-caption">
              <h4><strong>Information</strong></h4>
              <p>{{$gal->title}}</p>
            </div>
          </article>
          @endforeach
        @endforeach
      </div>
    </div>
  </section>
  <!--========== #/RECENT PROJECTS ==========-->
  
  
  <!--========== CLIENT ==========-->
  <div id="client">
    <div class="container" id="our-clients">
        <div class="row">
            <div class="col-md-12 text-center index1-heading">
              <h2 class="text-uppercase">Our <span class="color_yellow bolder">Clients</span></h2>
            </div>
          </div>
      <div class="client-owl">
        @foreach($clients as $client)
          @foreach(json_decode($client->image) as $index => $img)
            <div class="item">
              <div class="logo"><img src="{{asset('image/clients/'.$img)}}" class="responsive-img" alt="Global client-1"></div>
            </div>
          @endforeach
        @endforeach
      </div>
    </div>
  </div>
  <!--========== #/CLIENT ==========-->
  
  
  <!--========== CONTACT ==========--> 
  <section id="index1-conatcat">
      <div class="container">
          <div class="row">
        <div class="col-md-12 index1-heading">
          <h2 class="text-uppercase">Get in <span class="color_yellow bolder">Touch</span></h2>
          <p>We are very approachable and would love to speak to you. Feel free to call, send <br>
            us an email, Tweet us or simply complete the enquiry form.</p>
        </div>
      </div>
      
          <div class="row">
              <div class="col-md-4 col-sm-6 col-xs-12">
                  <div class="row">
                  
                      <div class="col-md-12">
                          <div class="index1_adress">
                              <i class="fa fa-map-marker" aria-hidden="true"></i>
                              <p>
                                  <span>{{ $setting->address_1 }}</span>
                              </p>
                          </div>
                      </div>
                      
                      <div class="col-md-12">
                          <div class="index1_adress">
                              <i class="fa fa-envelope-o" aria-hidden="true"></i>
                              <p>
                                  <span><a href="#">{{ $setting->contact_email }}</a></span>
                              </p>
                          </div>
                      </div>
                      
                      <div class="col-md-12">
                          <div class="index1_adress">
                              <i class="fa fa-phone" aria-hidden="true"></i>
                              <p>
                                  <span>{{ $setting->contact_phone }}</span>
                                  <span>{{ $setting->contact_phone2 }}</span>
                                  
                              </p>
                          </div>
                      </div>
                      
                  </div>
              </div>
              <form action="{{ route('customer.contact-us.store') }}" method="post" role="form" enctype="multipart/form-data" >
                @csrf
                <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="index1-form">
                        <input type="text" class="form-control" name="name" placeholder="Name" required/>
                        <input type="text" class="form-control" name="number" placeholder="Number" required/>
                        <input type="email" class="form-control" name="email" placeholder="Email" required/>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="index1-form">
                        <textarea name="message" id="massage" class="form-control" placeholder="Message here...."></textarea>
                    </div>
                </div>
                <div class="col-md-4 hidden-xs"></div>
                <div class="col-md-8">
                    <div class="index1-form">
                        {{-- <input type="submit" value="Submit" class="form_button" name="button"/> --}}
                        
                          <button type="submit" class="form_button">Send Message</button>
                  
                    </div>
                </div>
              </form>
          </div>
      </div>
  </section>
  <div class="index1-map">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d56525.60519730732!2d85.21029488622511!3d27.691020573946176!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb1901941d022b%3A0x558e6d0454284216!2sPokhara%20Recruitment!5e0!3m2!1sen!2snp!4v1712565831372!5m2!1sen!2snp" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
  <!--========== #/CONTACT ==========-->  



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
