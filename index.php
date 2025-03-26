<?php include('links.php');?>


<?php include('bottom-header.php');?>

<!-- carousel section  -->
<section id="home">
  <div class="tp-banner-container">
    <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
      <ol class="carousel-indicators">
        <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
        <li data-target="#carousec-example-generic" data-slide-to="1"></li>
        <li data-target="#carousel-example-generic" data-slide-to="2"></li>
        <li data-target="#carousel-example-generic" data-slide-to="3"></li>
      </ol>
      <div class="carousel-inner" role="listbox">
        
        <div class="item active">
          <img src="assets/images/vdtec.jpg" alt="<?= $website_name  ?>, Leading Travel Technology provider">
          <div class="carousel-caption center-mid">
            <h3 data-animation="animated slideInLeft"> (3rd) One Point Travel Solution</h3>
            <p data-animation="animated slideInRight">Enabling Travel Agents Worldwide</p>
            
          </div>          
        </div>
        <div class="item">
          <img src="assets/images/take-your-online-travel-business-to-the-next-leavel.jpg" alt="<?= $website_name  ?>, Leading Travel Technology provider">
          <div class="carousel-caption center-mid">
            <h3 data-animation="animated slideInLeft">(4th) Travel Solution for Online Travel
            Agencies</h3>
            <!-- <p data-animation="animated slideInRight">Join <?= $website_name  ?>'s travel technology platform to build your Travel Portal.</p> -->
           
          </div>          
        </div>
        <div class="item">
          <img src="assets/images/travel-website-solution.1.jpg" alt="<?= $website_name  ?>, Leading Travel Technology provider">
          <div class="carousel-caption center-mid">
            <h3 data-animation="animated slideInLeft">(1st) VDTechWorld Leads Online Travel
            Technology Solution</h3>
            <p data-animation="animated slideInRight">Employ our Advanced Solution for your Online Travel Agency</p>
            
          </div>
        </div>
        <div class="item">
          <img src="assets/images/technology-for-online-travel-agencies.jpg" alt="<?= $website_name  ?>, Leading Travel Technology provider">
          <div class="carousel-caption left-top">
            <h3 data-animation="animated slideInDown">(2nd) Lift Your Online Travel Agency To
            Greater Heights</h3>  
            <p data-animation="animated slideInRight">Create your Travel Portal by signing up for VDTechWorld&#39;s Travel Technology Platform.</p>
                      
          </div>
        </div>        
        </div>
      </div>
      <!-- Controls -->
      <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
        <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
        <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
        <span class="sr-only"></span>
      </a>
    </div>
  </div>
  <script>
    (function($) {

      //Function to animate slider captions
      function doAnimations(elems) {
        //Cache the animationend event in a variable
        var animEndEv = 'webkitAnimationEnd animationend';

        elems.each(function() {
          var $this = $(this),
            $animationType = $this.data('animation');
          $this.addClass($animationType).one(animEndEv, function() {
            $this.removeClass($animationType);
          });
        });
      }

      //Variables on page load
      var $myCarousel = $('#carousel-example-generic'),
        $firstAnimatingElems = $myCarousel.find('.item:first').find("[data-animation ^= 'animated']");
      //Initialize carousel
      $myCarousel.carousel();
      //Animate captions in first slide on page load
      doAnimations($firstAnimatingElems);
      //Pause carousel
      $myCarousel.carousel('pause');
      //Other slides to be animated on carousel slide event
      $myCarousel.on('slide.bs.carousel', function(e) {
        var $animatingElems = $(e.relatedTarget).find("[data-animation ^= 'animated']");
        doAnimations($animatingElems);
      });
    })(jQuery);
  </script>

  </section>
  <!-- Banner ends here -->

  <!-- Second section -->
  <div class="get-agency">
    <div class="container">
      <div class="main-header">
        <h1>START YOUR ONLINE TRAVEL AGENCY IN 2
        WEEKS!</h1>
        <div class="border-500">
          <div class="tp-border"></div>
        </div>
      </div>
      <div class="get-agency-content border-bottom">
        <div class="row">
          <div class="col-md-3 col-sm-6 col-xs-12 border-right ">
            <div class="get-agency-wraper ">
              <div class="icon-div">

              <?php include 'assets/images/biggest-inventory.svg'; ?>
              </div>
              <div class="content">
                <p class="head">
                Advanced Travel Technology-</p>
                <p>
                Personalized Solutions and Design for OTA</p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12 border-right">
            <div class="get-agency-wraper ">
              <div class="icon-div">
                <img src="assets/images/travel-portal-solution-development.svg" alt="Layers" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">
                Dedicated account management ! </p>
                <p>
                For Business Growth and IT Support</p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12 border-right">
            <div class="get-agency-wraper ">
              <div class="icon-div"> <img src="assets/images/custom-development.svg" alt="Advanced Travel Technology" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head"> Customer Analytics and Dashboards-</p>
                <p> Use Data, Make Better Decisions &amp; Boost Profit
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="get-agency-wraper ">
              <div class="icon-div">
                <img src="assets/images/marketing-and-technology.svg" alt="Dedicated account" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">
                B2C and B2B Booking Interface- </p>
                <p>Develop Innovative &amp; Advanced Online
                Travel Portal
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="get-agency-content second">
        <div class="row">
          <div class="col-md-3 col-sm-6 col-xs-12 border-right">
            <div class="get-agency-wraper padding-top-30">
              <div class="icon-div">
                <img src="assets/images/customer-analytics.svg" alt="Customer Analytics and Dashboards" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">
                Admin &amp; Central Mid office Module- </p>
                <p>
                For Complete Automation and Data
                Management. </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12 border-right">
            <div class="get-agency-wraper padding-top-30">
              <div class="icon-div">
                <img src="assets/images/booking-engine-development-with-b2b.svg" alt="Advanced Travel Technology" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">
                Best Price Guarantee- </p>
                <p>Innovative solution at guaranteed best price.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12 border-right">
            <div class="get-agency-wraper padding-top-30">
              <div class="icon-div">
                <img src="assets/images/complete-admin-central-mid-office-module.svg" alt="Advanced Travel Technology" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">Global Inventory</p>
                <p>Utilize global travel data from various vendors. Access
                800,000+ hotels and deals on 900+ airlines &amp; many more!
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="get-agency-wraper padding-top-30 ">
              <div class="icon-div">
                <span class="globe"></span>
                <img src="assets/images/global-content-and-best-proce-guarantee.svg" alt="Advanced Travel Technology" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">One Point Solution-</p>
                <p>
                Develop Advanced Travel Technology Platform From Zero.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="travelbusiness">
    <div class="container">
      <div class="sub_heading">
        <h4>Sell entire range of travel products under your Brand </h4>
      </div>
      <div class="icon-container">
        <ul class="icon_wraper">
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.05s">
            <span class="sprite sprite-flight"></span>
            <p class="name">
              Flight </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.1s">
            <span class="sprite sprite-hotel"></span>
            <p class="name">
              Hotels </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.15s">
            <span class="sprite sprite-car"></span>
            <p class="name">
              Cars </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.20s">
            <span class="sprite sprite-taxi"></span>
            <p class="name">
              Transfers </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.25s">
            <span class="sprite sprite-cycle"></span>
            <p class="name">
              Sightseeing </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.30s">
            <span class="sprite sprite-holiday"></span>
            <p class="name">
              Holiday </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.35s">
            <span class="sprite sprite-bus"></span>
            <p class="name">
              Bus </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.40s">
            <span class="sprite sprite-cruise"></span>
            <p class="name">
              Cruise </p>
          </li>

        </ul>
      </div>
    </div>
  </div>

  <div class="tech-provider">
    <div class="container">
      <div class="row">
        <div class="col-md-5">
          <div class="tech-provide-content">
            <div class="header wow fadeInLeft" ata-wow-duration="1s" data-wow-delay="0.0s">
            </div>
            <div class="content">
              <p class="wow fadeInLeft" ata-wow-duration="1s" data-wow-delay="0.1s">We have established ourselves as a leading travel technology provider. You can take
            advantage of our services. We offer APIs and a complete White Label Portal solution to
            work under your brand name. We provide advanced Booking Engines for all kinds of
            needs in travel industry. </p>
            </div>
          </div>
        </div>
        <div class="col-md-7">
          <div class="tech-provider-img">
            <img src="assets/images/lap_travel.png" class="img-lap" alt="Laptop">
          </div>
        </div>
      </div>
    </div>
  </div>

  <!---->     
  <div class="middle-carousel">
    <div class="tp-home-carousel">
      <div class="item color3">
        <div class="container">
          <div class="header main-head">
            <h2>Provide One Point Travel Solution Under Your Brand !</h2>
            <p class="sub-head">
            Flight, Hotels, Cars, Transfers, Sightseeing, Holiday, Bus, Cruise! </p>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="container">
          <div class="header">
            <h4>API Integration</h4>
            <div class="border-100">
              <div class="tp-black-border"></div>
            </div>
            <div class="clearfix">

            </div>
          </div>
          <div class="content_wraper">
            <div class="same-height-sm">
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single right">
                <div class="img-div wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.1s">
                  <img src="assets/images/api-integrations.png" class="img-responsive" alt="All device">
                </div>
              </div>
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single">
                <div class="text-div wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.1s">
                  <p class="quote">&quot; Get innovative API integration to your travel portal like Flights, Hotel,
                  Car, Transfers, and Sightseeing API according to your need&quot;</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="item img-bg" style="background-image:url('assets/images/white-lable (2).jpg');">
        <div class="container">
          <div class="header">
            <h4 class="text-white">White Label</h4>
            <div class="border-100">
              <div class="tp-white-border"></div>
            </div>
            <div class="clearfix"></div>
          </div>
          <div class="content_wraper">
            <div class="same-height-sm">
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single">
                <div class="text-div wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.1s">
                  <p class="quote">&quot;Have access to worldwide Inventory with our White Label Travel Portal&quot; </p>
                </div>
              </div>
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single right">
                <div class="img-div wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.1s">
                  <img src="assets/images/whiite-label--pc.png" class="img-responsive" alt="All device">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="container">
          <div class="header">
            <h4>Booking Engines </h4>
            <div class="border-100">
              <div class="tp-black-border"></div>
            </div>
            <div class="clearfix">

            </div>
          </div>
          <div class="content_wraper">
            <div class="same-height-sm">
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single right">
                <div class="img-div wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.1s">
                  <img src="assets/images/white/lap-trav.png" class="img-responsive" alt="All device">
                </div>
              </div>
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single">
                <div class="text-div wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.1s">
                  <p class="quote"> Next Generation Travel Booking Solutions that can go live in 3 weeks </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<!---->
  <div class="diamond more-profit">
    <div class="container">
      <div class="header">
        <h2 class="main">Maximize Your Profit By Saving Money of Your Clients</h2>
        <p class="sub"> VDtechworld provides the most affordable travel solutions along with the most
                        advanced features. It will reduce the search and booking time, boost sales, and
                        generate more profit along with customer satisfaction.</p>
      </div>
    </div>
  </div> 

  <!-- </section> -->

<?php include('footer.php'); ?>