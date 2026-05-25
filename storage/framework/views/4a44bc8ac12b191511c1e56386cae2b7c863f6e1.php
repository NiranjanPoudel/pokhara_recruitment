<?php $__env->startSection('title', 'Pokhara Recruitment'); ?>
<?php $__env->startSection('content'); ?>
   <!--========== SLIDER ==========-->
<section id="main-slider" class="carousel">
    <div class="carousel slide">
      <div class="carousel-inner">
        <?php $__currentLoopData = $slider; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="item active">
          <img src="<?php echo e(asset('image/slider/'.$slide->image)); ?>">
          
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                            <img src="<?php echo e(asset('image/about/'.$about->about_image)); ?>" alt="">
                            
                        </div>
                    </div>
                    <!-- column end -->
                    <div class="col-md-6 col-sm-6 col-xs-12">
                   
                            <div class="text-center ">
                                <h2 class="text-uppercase">About <span class="color_yellow bolder">Us</span></h2>
                              </div>
                            <p class="hidden-sm" style="text-align: justify;">
                               <?php echo $about->about_description; ?> </p>
                      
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
                    <img src="<?php echo e(asset('image/about/'.$about->president_image)); ?>" alt="CEO image">
                </div>

                <div class="col-md-6 description">
                    <div class="text-center">
                        <h2 class="text-uppercase">Message From <span class="color_yellow bolder">CEO</span></h2>
                      </div>
                    <p><?php echo $about->president_description; ?></p>
                </div>
            </div>
        </div>
    </section>

  <!-- Message ends -->

  <!-- Message from the CEO -->

    

  <!-- Message ends -->
  
  <!--========== WHY CHOSE US ==========-->
  
  <!--========== #/WHY CHOSE US ==========-->
  
  
<!--========== FEATURES ==========-->
<section id="services" class="features">
  <div class="container">
    <div class="row"> 
        <div class="col-md-12 text-center index1-heading">
          <h2 class="text-uppercase">WHY CHOSE <span class="color_yellow bolder">US ?</span></h2>
          
        </div>
      <!-- service item -->
      <?php $__currentLoopData = $service; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      
        <div class="col-md-4 "  style="text-align: center;">
          <div class="card">
          <div class="service-item">
            
            <img src="<?php echo e(asset('image/service/'.$service->image)); ?>" alt="service-image" style="height: 293px;width:286px">
          </div>
          <div class="service-desc">
            <h3><?php echo e($service->title); ?></h3>
            <p><?php echo $service->description; ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
        <?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $__currentLoopData = json_decode($gal->image); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

          <article class="slide-item">
            <figure class="image-box"><a href="#" class="lightbox-image" title="Awsome Title Here"><img src="<?php echo e(asset('image/gallery/'.$img)); ?>" alt=""></a></figure>
            <a href="<?php echo e(asset('image/gallery/'.$img)); ?>" class="overlay lightbox-image" title="Awsome Title Here"></a>
            <div class="item-caption">
              <h4><strong>Information</strong></h4>
              <p><?php echo e($gal->title); ?></p>
            </div>
          </article>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
        <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $__currentLoopData = json_decode($client->image); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="item">
              <div class="logo"><img src="<?php echo e(asset('image/clients/'.$img)); ?>" class="responsive-img" alt="Global client-1"></div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                                  <span><?php echo e($setting->address_1); ?></span>
                              </p>
                          </div>
                      </div>
                      
                      <div class="col-md-12">
                          <div class="index1_adress">
                              <i class="fa fa-envelope-o" aria-hidden="true"></i>
                              <p>
                                  <span><a href="#"><?php echo e($setting->contact_email); ?></a></span>
                              </p>
                          </div>
                      </div>
                      
                      <div class="col-md-12">
                          <div class="index1_adress">
                              <i class="fa fa-phone" aria-hidden="true"></i>
                              <p>
                                  <span><?php echo e($setting->contact_phone); ?></span>
                                  <span><?php echo e($setting->contact_phone2); ?></span>
                                  
                              </p>
                          </div>
                      </div>
                      
                  </div>
              </div>
              <form action="<?php echo e(route('customer.contact-us.store')); ?>" method="post" role="form" enctype="multipart/form-data" >
                <?php echo csrf_field(); ?>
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>