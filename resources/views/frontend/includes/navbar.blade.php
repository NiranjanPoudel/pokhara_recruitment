<body class="demo-5">
    <!-- Body main wrapper start -->
    <div class="wrapper">
<!--========== HEADER ==========-->
<header id="header_3">
    <!--===== HEADER BOTTOM =====-->
    <div id="header-bottom">
      <div class="container">
        <div class="row">
            <div class="col-md-2 hidden-xs hidden-sm">
                <a href="index_1.html" class="logo">
                <img src="{{asset('image/sitesettings/'.$setting->logo)}}" alt="logo"/>
                {{-- <h1 class="logo-text">POKHARA RECRUITMENT</h1> --}}
                </a>
            </div>
          <div class="col-md-10 col-sm-12 col-xs-12">
            <div class="get-tuch text-left pt30">
              <i class="fa fa-phone" aria-hidden="true"></i>
              <ul>
                <li>
                  <h4>Phone Number</h4>
                </li>
                <li>
                  <p>{{ $setting->contact_phone}}</p>
                  <p>{{ $setting->contact_phone2}}</p>
                </li>
              </ul>
            </div>
            <div class="get-tech-line">
            <img src="{{asset('frontend/assets/images/get-tuch-line.png')}}" alt="line"/>
            </div>
                <div class="get-tuch text-left pt30">
                  <i class="fa fa-envelope-o" aria-hidden="true"></i>
                  <ul>
                    <li>
                      <h4>Email Address</h4>
                    </li>
                    <li>
                      <p><a href="#">{{ $setting->contact_email }}</a></p>
                    </li>
                  </ul>
                </div>
              <div class="get-tech-line"><img src="{{asset('frontend/assets/images/get-tuch-line.png')}}" alt="line"/></div>
                <div class="get-tuch text-left pt30">
                <i class="fa fa-street-view" aria-hidden="true"></i>
                <ul>
                  <li>
                    <h4>Location</h4>
                  </li>
                  <li>
                    <p>{{  $setting->address_1}} </p>
                  </li>
                </ul>
              </div>
              </div>
        </div>
      </div>
    </div>
    <!--===== #/HEADER BOTTOM =====--> 
    <!--===== NAV-BAR =====-->
    
  <nav class="navbar navbar-default navbar-sticky navbar-scrollspy bootsnav" data-minus-value-desktop="70" data-minus-value-mobile="55" data-speed="1000">
  
      <div class="container">      
          <!-- Start Header Navigation -->
          <div class="navbar-header">
              <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                  <i class="fa fa-bars"></i>
              </button>
              <a class="navbar-brand" href="#brand">
                <img src="{{asset('frontend/assets/images/logo.png')}}" class="logo" alt="">
                {{-- <h1 class="logo-text">POKHARA RECRUITMENT</h1> --}}
            </a>
          </div>
          <!-- End Header Navigation -->
          
          <!-- Collect the nav links, forms, and other content for toggling -->
          <div class="collapse navbar-collapse" id="myNavbar">
              <ul class="nav navbar-nav">
                  <li class="active scroll"> <a href="#header_3">Home</a> </li>
                  <li class="scroll"><a href="#about">About Us</a></li>
                  <li class="scroll"> <a href="#services">Services</a> </li>
                  <li class="scroll"> <a href="#gallery-section">Gallery</a> </li>
                  <li class="scroll"> <a href="#our-clients">Clients</a> </li>
                  <li class="scroll"> <a href="#index1-conatcat">Contact Us</a> </li>
              </ul>
          </div><!-- /.navbar-collapse -->
      </div>  
  </nav>
    <!--===== #/NAV-BAR =====--> 
  </header>
  <!--========== #/HEADER ==========-->
