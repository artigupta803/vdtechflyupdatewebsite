
<footer class="footer ">
  <div class="footer-bg lazy-loading">
    <div class="container">
      <div class="row">
        <div class="col-lg-3 col-md-3 col-sm-6">
          <div class="footer-logo">
            <div class="f-logo">
              <img src="assets/images/vdt-logo-png.png" class="" alt="vdTech world Footer Logo">
            </div>
            <div class="footer-decript">
              <p>
                <?= $website_name  ?> is an International Travel Technology and Travel Software Development Company and we partner with our Clients to provide strong online distribution capabilities.
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6">
          <div class="footer-link-wraper">
            <div class="link-heading">
              <h4>About <?= $website_name  ?></h4>
            </div>
            <ul class="footer-link">
              <li> <a href="about-us">About Us</a> </li>
              <li> <a href="contact-us">Contact Us</a> </li>
            </ul>
          </div>
        </div>
        
        <div class="col-lg-3 col-md-2 col-sm-6">
          <div class="footer-link-wraper">
            <div class="link-heading">
              <h4>Legal</h4>
            </div>
            <ul class="footer-link">
              <li> <a href="terms-use">Terms and Conditions</a> </li>              
            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-md-2 col-sm-6">
          <div class="footer-link-wraper">
            <div class="link-heading">
              <h4>Contact</h4>
            </div>
            <ul class="footer-link">
              <li> <a href="mailto:<?= $contact_email?>"><?php echo $contact_email?></a> </li>
               <li> <a href="tel:1234567890"><?php echo $contact_phone ?></a> </li>
              <li> <a><?php echo  $website_address ?></a> </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
   <div class="copy-right">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
      
    <p> copyright  © <?php echo date("Y"); $website_name?>. All rights reserved.</p>


         
        </div>
        
      </div>
    </div>
  </div> 
</footer>

<a href="#" id="toTop"><i class="fa fa-angle-up"></i></a>
<!--Start of Tawk.to Script-->
<script type="text/javascript" src="assets/js/lozad.min.js"></script>
<!-- SLIDER SCRIPTS  -->
  <script src="assets/js/slider/owl.carousel.min.js"></script>
  <script type="text/javascript" src="assets/js/slider/jquery.event.move.js"></script>
  <script type="text/javascript" src="assets/js/slider/responsive-slider.min.js"></script>
  <script>
    $(function(){
     var shrinkHeader = 100;
      $(window).scroll(function() {
        var scroll = getCurrentScroll();
          if ( scroll >= shrinkHeader ) {
               $('.navbar-travelopro').addClass('shrink');
            }
            else {
                $('.navbar-travelopro').removeClass('shrink');
            }
      });
    function getCurrentScroll() {
        return window.pageYOffset || document.documentElement.scrollTop;
        }
    });
  </script>
 
</body>
</html>
