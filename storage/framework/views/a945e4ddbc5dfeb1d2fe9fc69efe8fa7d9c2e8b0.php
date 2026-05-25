<body class="demo-5">
    <div class="wrapper">
        <header>
            <!--CITY TOP WRAP START-->
                <div class="city_top_wrap">
                    <div class="container-fluid">
                        <div class="city_top_logo">
                            <figure>
                                <h1><a href="#"><img src="<?php echo e(asset('image/sitesettings/'.$setting->logo)); ?>" alt="NFTA"></a></h1>
                            </figure>
                        </div>
                        <div class="city_top_news">
                            <span>NEPAL FOREIGN TRADE ASSOCIATION <br>
                                नेपाल समुद्रपार निकासी पैठारी संघ
                            </span>
                            
                        </div>
                        <div class="city_top_social">
                            <ul>
                                <li><a href="<?php echo e($setting->social_profile_fb); ?>" target="_blank"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="<?php echo e($setting->social_profile_youtube); ?>" target="_blank"><i class="fa fa-youtube"></i></a></li>
                                <li><a href="https://plus.google.com/u/0/103934813227553472645" target="_blank"><i class="fa fa-google"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            <!--CITY TOP WRAP END-->

            <!--CITY TOP NAVIGATION START-->
                <div class="city_top_navigation">
                    <div class="city_top_logo_nav">
                        <figure>
                            <h1><a href="#"><img src="<?php echo e(asset('image/sitesettings/'.$setting->logo)); ?>" alt="NFTA"></a></h1>
                        </figure>
                    </div>
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="navigation">
                                    <ul>
                                        <li><a href="<?php echo e(route('customer.index')); ?>">Home</a></li>
                                        <li><a href="#">About Us</a>
                                            <ul class="child">
                                                
                                                <li><a href="<?php echo e(route('executive_member')); ?>">Executive Committee</a></li>
                                                
                                                <li><a href="<?php echo e(route('president')); ?>">Past Presidents</a></li>
                                                
                                                <li><a href="javascript:(void);">Secretariat</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="<?php echo e(route('young_forum')); ?>">Young Forum</a></li>
                                        <li><a href="#">Members</a>
                                            <ul class="child">
                                                <li><a href="<?php echo e(route('member-database')); ?>">Members Database</a></li>
                                                <li><a href="<?php echo e(route('committee')); ?>">Committee</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Publications</a>
                                            <ul class="child">
                                                <li><a href="javascript:(void);">Reports</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Downloads</a>
                                            <ul class="child">
                                                <li><a href="<?php echo e(asset('downloads/NFTA  Membership Application Final.pdf')); ?>" download>Membership application form</a></li>
                                                <li><a href="<?php echo e(asset('downloads/US Dollar Exchange Form.pdf')); ?>" download>Forex Application form</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Media Center</a>
                                            <ul class="child">
                                                <li><a href="<?php echo e(route('press.lists')); ?>">Press Release</a>
                                                </li>
                                                <li><a href="<?php echo e(route('gallery')); ?>">Gallery</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="<?php echo e(route('event.lists')); ?>">Events</a>
                                        </li>
                                        <li><a href="#">Resource Center</a>
                                            <ul class="child">
                                                <li><a href="<?php echo e(route('treaties.lists')); ?>">Treaties & Agreements</a>
                                                </li>
                                                <li><a href="<?php echo e(route('acts.lists')); ?>">Acts</a>
                                                </li>
                                                <li><a href="<?php echo e(route('laws.lists')); ?>">By-Laws</a>
                                                </li>
                                                <li><a href="<?php echo e(route('regulations.lists')); ?>">Regulations</a>
                                                </li>
                                                <li><a href="<?php echo e(route('directives.lists')); ?>">Directives</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="javascript:(void);">Contact Us</a></li>
                                    </ul>
                                </div>
                                <!--DL Menu Start-->
                                <div id="kode-responsive-navigation" class="dl-menuwrapper">
                                    <button class="dl-trigger">Open Menu</button>
                                    <ul class="dl-menu">
                                        <li><a class="active" href="<?php echo e(route('customer.index')); ?>">Home</a></li>
                                        <li class="menu-item kode-parent-menu"><a href="#">About Us</a>
                                            <ul class="dl-submenu">
                                                
                                                <li><a href="<?php echo e(route('executive_member')); ?>">Executive Committee</a></li>
                                                
                                                <li><a href="<?php echo e(route('president')); ?>">Past Presidents</a></li>
                                                
                                                <li><a href="javascript:(void);">Secretariat</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-item kode-parent-menu"><a href="<?php echo e(route('young_forum')); ?>">Young Forum</a></li>
                                        <li class="menu-item kode-parent-menu"><a href="#">Members</a>
                                            <ul class="dl-submenu">
                                            <li><a href="<?php echo e(route('member-database')); ?>">Members Database</a></li>
                                            <li><a href="<?php echo e(route('committee')); ?>">Committee</a></li>
                                        </ul>
                                        </li>
                                        <li class="menu-item kode-parent-menu"><a href="#">Publications</a>
                                            <ul class="dl-submenu">
                                                <li><a href="javascript:(void);">Reports</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-item kode-parent-menu"><a href="#">Downloads</a>
                                            <ul class="dl-submenu">
                                                <li><a href="<?php echo e(asset('downloads/NFTA  Membership Application Final.pdf')); ?>" download>Membership application form</a></li>
                                                <li><a href="<?php echo e(asset('downloads/US Dollar Exchange Form.pdf')); ?>" download>Forex Application form</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-item kode-parent-menu"><a href="#">Media Center</a>
                                            <ul class="dl-submenu">
                                                <li><a href="<?php echo e(route('press.lists')); ?>">Press Release</a>
                                                </li>
                                                <li><a href="<?php echo e(route('gallery')); ?>">Gallery</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="menu-item kode-parent-menu"><a href="<?php echo e(route('event.lists')); ?>">Event</a>
                                        </li>
                                        <li class="menu-item kode-parent-menu" ><a href="#">Resource Center</a>
                                            <ul class="dl-submenu">
                                                <li><a href="<?php echo e(route('treaties.lists')); ?>">Treaties & Agreements</a>
                                                </li>
                                                <li><a href="<?php echo e(route('acts.lists')); ?>">Acts</a>
                                                </li>
                                                <li><a href="<?php echo e(route('laws.lists')); ?>">By-Laws</a>
                                                </li>
                                                <li><a href="<?php echo e(route('regulations.lists')); ?>">Regulations</a>
                                                </li>
                                                <li><a href="<?php echo e(route('directives.lists')); ?>">Directives</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="javascript:(void);">Contact Us</a></li>
                                    </ul>
                                </div>
                                <!--DL Menu END-->
                            </div>
                        </div>
                    </div>
                </div>
            <!--CITY TOP NAVIGATION END-->

            <!--CITY TOP NAVIGATION START-->
                <div class="city_top_navigation hide">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="navigation">
                                    <ul>
                                        <li><a href="<?php echo e(route('customer.index')); ?>">Home</a></li>
                                        <li><a href="#">About Us</a>
                                            <ul class="child">
                                                
                                                <li><a href="<?php echo e(route('executive_member')); ?>">Executive Committee</a></li>
                                                
                                                <li><a href="<?php echo e(route('president')); ?>">Past Presidents</a></li>
                                                
                                                <li><a href="javascript:(void);">Secretariat</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="<?php echo e(route('young_forum')); ?>">Young Forum</a></li>

                                        <li><a href="#">Members</a>
                                            <ul class="child">
                                                <li><a href="<?php echo e(route('member-database')); ?>">Members Database</a></li>
                                                <li><a href="<?php echo e(route('committee')); ?>">Committee</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Publications</a>
                                            <ul class="child">
                                                <li><a href="javascript:(void);">Reports</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Downloads</a>
                                            <ul class="child">
                                                <li><a href="<?php echo e(asset('downloads/NFTA  Membership Application Final.pdf')); ?>" download>Membership application form</a></li>
                                                <li><a href="<?php echo e(asset('downloads/US Dollar Exchange Form.pdf')); ?>" download>Forex Application form</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Media Center</a>
                                            <ul class="child">
                                                <li><a href="<?php echo e(route('press.lists')); ?>">Press Release</a>
                                                </li>
                                                <li><a href="<?php echo e(route('gallery')); ?>">Gallery</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="<?php echo e(route('event.lists')); ?>">Event</a>
                                        </li>
                                        <li><a href="#">Resource Center</a>
                                            <ul class="child">
                                                <li><a href="<?php echo e(route('treaties.lists')); ?>">Treaties & Agreements</a>
                                                </li>
                                                <li><a href="<?php echo e(route('acts.lists')); ?>">Acts</a>
                                                </li>
                                                <li><a href="<?php echo e(route('laws.lists')); ?>">By-Laws</a>
                                                </li>
                                                <li><a href="<?php echo e(route('regulations.lists')); ?>">Regulations</a>
                                                </li>
                                                <li><a href="<?php echo e(route('directives.lists')); ?>">Directives</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="javascript:(void);">Contact Us</a></li>
                                    </ul>
                                </div>
                                <!--DL Menu Start-->
                                <div id="kode-responsive-navigation1" class="dl-menuwrapper">
                                    <button class="dl-trigger">Open Menu</button>
                                    <ul class="dl-menu">
                                        <li><a class="active" href="javascript:(void);">Home</a></li>
                                        <li class="menu-item kode-parent-menu"><a href="#">About Us</a>
                                            <ul class="dl-submenu">
                                                
                                                <li><a href="<?php echo e(route('executive_member')); ?>">Executive Committee</a></li>
                                                
                                                <li><a href="<?php echo e(route('president')); ?>">Past Presidents</a></li>
                                                
                                                <li><a href="javascript:(void);">Secretariat</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-item kode-parent-menu"><a href="<?php echo e(route('young_forum')); ?>">Young Forum</a></li>
                                        <li class="menu-item kode-parent-menu"><a href="#">Members</a>
                                            <ul class="dl-submenu">
                                                <li><a href="<?php echo e(route('member-database')); ?>">Members Database</a></li>
                                                <li><a href="<?php echo e(route('committee')); ?>">Committee</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-item kode-parent-menu"><a href="#">Publications</a>
                                            <ul class="dl-submenu">
                                                <li><a href="javascript:(void);">Reports</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-item kode-parent-menu"><a href="#">Downloads</a>
                                            <ul class="dl-submenu">
                                                <li><a href="<?php echo e(asset('downloads/NFTA  Membership Application Final.pdf')); ?>" download>Membership application form</a></li>
                                                <li><a href="<?php echo e(asset('downloads/US Dollar Exchange Form.pdf')); ?>" download>Forex Application form</a></li>
                                            </ul>
                                        </li>
                                        <li class="menu-item kode-parent-menu"><a href="#">Media Center</a>
                                            <ul class="dl-submenu">
                                                <li><a href="javascript:(void);">Press Release</a>
                                                </li>
                                                <li><a href="<?php echo e(route('gallery')); ?>">Gallery</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="menu-item kode-parent-menu"><a href="<?php echo e(route('event.lists')); ?>">Event</a>
                                        </li>
                                        <li class="menu-item kode-parent-menu" ><a href="#">Resource Center</a>
                                            <ul class="dl-submenu">
                                                <li><a href="<?php echo e(route('treaties.lists')); ?>">Treaties & Agreements</a>
                                                </li>
                                                <li><a href="<?php echo e(route('acts.lists')); ?>">Acts</a>
                                                </li>
                                                <li><a href="<?php echo e(route('laws.lists')); ?>">By-Laws</a>
                                                </li>
                                                <li><a href="<?php echo e(route('regulations.lists')); ?>">Regulations</a>
                                                </li>
                                                <li><a href="<?php echo e(route('directives.lists')); ?>">Directives</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a href="javascript:(void);">Contact Us</a></li>
                                    </ul>
                                </div>
                                <!--DL Menu END-->
                            </div>
                        </div>
                    </div>
                </div>
            <!--CITY TOP NAVIGATION END-->
        </header>



