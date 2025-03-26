<?php include('links.php');?>
<?php include('bottom-header.php');?>

  <section id="pricing">
    <div class="pricing-banner lazy-loading" style="background-image:url('assets/images/pricing/pricing.png');">
      <div class="container">
        <div class="heading wow fadeInDown" data-wow-duration="1s">
          <h2 class="text-center text-white">Pricing</h2>
          <p>
            Developing Core Capabilities across various Travel Business Areas
          </p>
        </div>
      </div>
      <div class="arrow"></div>
    </div>
    <div class="white-bg-section">
      <div class="container">
        <div class="sm-show">
          <div class="sm-buttons tp-hs-btn">
            <div class="btn-group" role="group" aria-label="...">
              <button type="button" class="btn btn-default active">Basic</button>
              <button type="button" class="btn btn-default">Advanced</button>
              <button type="button" class="btn btn-default">Premium</button>
              <button type="button" class="btn btn-default">Platinum</button>
              <button type="button" class="btn btn-default">Enterprise</button>
            </div>
          </div>
        </div>
        <script>
        $(document).ready(function() {
          $(".tp-hs-btn .btn-default").click(function () {
            $(".tp-hs-btn .btn-default").removeClass('active');
            $(this).addClass('active');
            var class_n=$(this).html().toLowerCase();
            if(class_n == "basic"){
              $(".price-table-wraper table .basic").show();
              $(".price-table-wraper table .advanced").hide();
              $(".price-table-wraper table .premium").hide();
              $(".price-table-wraper table .platinum").hide();
              $(".price-table-wraper table .enterprise").hide();
            }
            else if(class_n == "advanced"){
              $(".price-table-wraper table .basic").hide();
              $(".price-table-wraper table .advanced").show();
              $(".price-table-wraper table .premium").hide();
              $(".price-table-wraper table .platinum").hide();
              $(".price-table-wraper table .enterprise").hide();
            }
            else if(class_n == "premium"){
              $(".price-table-wraper table .basic").hide();
              $(".price-table-wraper table .advanced").hide();
              $(".price-table-wraper table .premium").show();
              $(".price-table-wraper table .platinum").hide();
              $(".price-table-wraper table .enterprise").hide();
            }
            else if(class_n == "platinum"){
              $(".price-table-wraper table .basic").hide();
              $(".price-table-wraper table .advanced").hide();
              $(".price-table-wraper table .premium").hide();
              $(".price-table-wraper table .platinum").show();
              $(".price-table-wraper table .enterprise").hide();
            }
            else{
              $(".price-table-wraper table .basic").hide();
              $(".price-table-wraper table .advanced").hide();
              $(".price-table-wraper table .premium").hide();
              $(".price-table-wraper table .platinum").hide();
              $(".price-table-wraper table .enterprise").show();
            }
          });
        });
        </script>
        <div class="price-table-wraper">
            <div class="table-responsive">
          <table class="table table-bordered table-hover price-table">
            <thead>
              <tr>
                <td class="left-menu">

                </td>
                <td class="basic cmn">
                  <span class="plan">Basic</span>
                  <span class="desc">All the basics for starting a new travel business</span>
                </td>
                <td class="advanced cmn">
                  <span class="plan">Advanced</span>
                  <span class="desc">Advanced features for starting a new travel business</span>
                </td>
                <td class="premium cmn">
                  <span class="plan">Premium</span>
                  <span class="desc">Everything you need for a growing travel  business</span>
                </td>
                <td class="platinum cmn">
                  <span class="plan">Platinum</span>
                  <span class="desc">Advanced features for scaling your travel  business</span>
                </td>
                <td class="enterprise cmn">
                  <span class="plan">Enterprise</span>
                  <span class="desc">Enterprise-grade solutions for high volume merchants, and large businesses.</span>
                </td>
              </tr>
			  <tr>
                <td class="left-menu">

                </td>
                <td class="basic cmn" style="vertical-align: top;">
				  <span style="font-weight: 800;">Hotel<span>
                </td>
                <td class="advanced cmn" style="vertical-align: top;">
				  <span style="font-weight: 800;">Hotel + Flight<span>
                </td>
                <td class="premium cmn" style="vertical-align: top;">
				  <span style="font-weight: 800;">Hotel + Flight + Holiday<span>
                </td>
                <td class="platinum cmn" style="vertical-align: top;">
				  <span style="font-weight: 800;">Hotel + Flight + Holiday + Car<span>
                </td>
                <td class="enterprise cmn" style="vertical-align: top;">

				  <span style="font-weight: 800;">To meet customized portal requirements.<span>
                </td>
              </tr>
            </thead>
			            <tbody>
			              <tr>
                <td class="left-menu heading" colspan="6">
                  Features
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Hotel Booking Engine
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Flight Booking Engine
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Holiday Package CRS
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Car Booking Engine
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Secure authentication via HTTPS #
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Advertisement on B2B Dashboard
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Live Chat
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Sightseeing Booking Engine
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Transfers Booking Engine
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Hotel Extranet
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Custom Design & Development*
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <!-- ################################### -->
              <tr>
                <td class="left-menu">
                  Currency Converter Integration*
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  XML/ API Integration of Customer's Preferred Suppliers
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Custom Own Inventory Management System Module [ CRS ]*
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Custom Functionality / Module Development *
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Agents can upload their logo and details
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <!-- ############## ALL ################ -->
              <tr>
                <td class="left-menu">
                  Pre integrated GDS  & API  [ No API or GDS Required  ]
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Vdtech World Platform
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Travel Portal Development with Best Practices
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Booking Engine Development with B2C & B2B
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Admin Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  B2C User Creation
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
			  <tr>
                <td class="left-menu">
                  B2B User Creation
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Central Mid office Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Mark up Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Invoicing Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Home Page & Footer Content Management System
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Reporting Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Analytics
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Web Hosting and Server Maintenance
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  User Management Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Responsive Design and Development
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Unlimited Transactions and Users
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Complete Booking Management
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Basic Accounting Features
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Live Voucher
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Agentwise Transaction Reports,
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Web design
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  About Us, Contact Us, Disclaimer, Terms and Conditions
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Payment Gateway Integration
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  TOP Up System / Credit Management
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Booking Cancellations
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Visa Enquiry Form
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Customer Login
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  No Transaction Fee
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Highly secure encryption of Data
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  License to use the application for unlimited set of users.
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Google Map Integration
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Connect to Social Media Pages
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Real Time connectivity with GDS and Other Suppliers
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Online booking engine – Search, review, passenger details , book and confirmation
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Multiple Sales Channels
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Complete Booking Management & fulfilment
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Sub Agent Management with credit policy management
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Manage Mark ups and commission
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Multiple Filter options
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Unique Home Page layout tailored to each company’s image
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Real time inventory constantly updated
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Add unlimited agents or subagents
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Dedicated account Manager
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Personalized service
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Auto emailing to customer
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Easy tracking system
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
            </tbody>
          </table>
          </div>
        </div>
        
        

 

  




          </div>
        </div>
      </div>
    </div>

  </section>
<?php include('footer.php');?>