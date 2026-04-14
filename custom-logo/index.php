<?php 
  require_once __DIR__ . '/../crm_inc/core/config.php'; 
  $packages = getPromotionPackages(CUSTOM_LOGO_PROMOTION_ID);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Custom Logo Design Service - <?= SITE_NAME_TEXT_1 ?></title>
<meta name="description" content="Custom Logo Design service by <?= SITE_NAME_TEXT_1 ?> is a top logo design service available today. Choose the option best suited for you and get your logo today" >
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="../images/favicon.png" sizes="16x16">

  <!-- Embed Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700|Poppins:300,400,500,600,700,800|Ubuntu:300,400,500,700&display=swap" rel="stylesheet">

  <!--Main CDN-->
	<link rel="stylesheet" type="text/css" href="css/style.css">
  <link rel="stylesheet" type="text/css" href="css/responsive.css">
  <link rel="stylesheet" type="text/css" href="css/fontowsome.css">
  <!--Main CDN-->

<!--Scroll Animation CDN-->
 <link rel="stylesheet" href="css/plugin.css">
 <!--Scroll Animation CDN-->

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-6LBP09FN17"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());

gtag('config', 'G-6LBP09FN17');
</script>

</head>

<body>
<!--header-->
<header class="position-top main_navigation">
  <div class="container">
    <nav class="navbar navbar-expand-lg px-0 py-3 m-auto">
    
      <a class="navbar-brand" href="javascript:;">
       <img class="img-fluid" src="../images/logo.png" alt="Logo">
       
      </a>
    
      
       <div class="main_nav ml-auto"> 
         <div class="header_detail">
          <p>
            <span>Local Number:</span>
            <br>
            <span><?= SITE_PHONE_NUMBER_TEXT; ?></span>
          </p>
           <button class="btn ml-4 live_chatt">Chat Now</button>
         </div>
       </div>
         
         
        </div> 
     </div>
    </nav>
</div>
</header>
<!--header-->

<!--Get your Custom-->
<section class="banner_area" id="get_your_custom">
  <!--<img src="img/get_custom_banner.jpg" class="img-fluid get_bg_image">-->
  <div class="container-fluid get_set p-0">
    <div class="container">
      <div class="row">
         <div class="col-xl-8 col-12 col-sm-12 col-md-12 col-lg-6 inner_get_your_custom">
          <div class="get_your_custom_area">
          <div class="get_content">
            <h1>GET YOUR CUSTOM</h1>
            <h2>LOGO DESIGN IN JUST <span>$35.</span> </h2>
            <p>Get 100% tailor made logo designs at an unbeatable price &amp;
distinguish your brand from the competition</p>
            </div>
            <div class="get_cus_list">
              <ul>
                <li> 4 Original Logo Concepts</li>
                <li> 2 Dedicated Logo Designer</li>
              </ul>
              <ul>
                <li> 4 Revisions </li>
                <li> With Grey Scale Format </li>
              </ul>
            
           </div>
            <div class="get_btn_set">
              <a href="#">Design my logo on a 70% discount</a>
              <a href="">Limited time offer! </a>
            </div>
            <h4 class="feat_head">Our Featured Clients:</h4>
            <div class="our_feature_client d-flex">
               <a href="#"><img class="img-fluid" src="img/feature_logo1.jpg"></a>
               <a class="ml-3" href="#"><img class="img-fluid" src="img/feature_logo2.jpg" alt=""></a>
               <a class="ml-3" href="#"><img class="img-fluid" src="img/feature_logo3.jpg" alt=""></a>
               <a class="ml-3" href="#"><img class="img-fluid" src="img/feature_logo4.jpg" alt=""></a>
               <a class="ml-3" href="#"><img class="img-fluid" src="img/feature_logo5.jpg" alt=""></a>
            </div>
          </div>
         </div>
         <div class="col-xl-4 col-12 col-sm-12 col-md-12 col-lg-6 form_bg mt-0">
          <div class="form_main_area">
            <div class="form_area" data-form-type="ordernow_form">
                 <h2><span>Signup</span> now to get your logo 
                 designed on a <span>70% discount </span></h2>
                         <form class="sign_up_form leadFormWithOrder" method="post" enctype="multipart/form-data" action="javascript:void(0)">
                            <!--hidden required values-->
                            <input type="hidden" id="formType" name="formType">
                            <input type="hidden" id="referer" name="referer">
                            <input type="hidden" id="package_sku" value="<?= $packages[0]['sku'] ?>">
                            <input type="hidden" id="price" value="<?= Functions::twoDecimalPlaces($packages[0]['price']); ?>">
                            <input type="hidden" id="priceText" value="<?= $packages[0]['currency']['symbol']; ?><?= Functions::twoDecimalPlaces($packages[0]['price']); ?>">
                            <input type="hidden" id="title" value="<?= $packages[0]['title'] ?>">
                            <input type="hidden" id="package-id" value="<?= $packages[0]['id'] ?>">
                            <input type="hidden" id="promotionId" value="<?= CUSTOM_LOGO_PROMOTION_ID ?>">
                              <div class="form-group">
                                <input type="text" class="form-control" name="name" placeholder="Full Name" data-validation="required">
                              </div>
                              <div class="form-group">
                                <input type="email" class="form-control" name="email" placeholder="Email Address"  data-validation="required">
                              </div>
                              <div class="form-group">
                                <input type="text" class="form-control" name="phone" placeholder="Phone Number"  data-validation="required">
                              </div>
                              <div class="form-group">
                                <div class="g-recaptcha leadCaptcha" id="mainFormCaptcha" data-sitekey=<?php echo CAPTCHA_KEY ?> data-validation="required"></div>
                                  <span id="mainFormCaptchaError"></span>
                              </div>
                              <div class="form-group">                          
                                 <div id="formResult"></div>
                              <div class="clearfix"></div>
                                <button type="submit" class="btn_signup btn-validate btn-orangedark">GRAB THIS OFFER</button>
                              </div>

                         </form>
                 <p class="pl-4 regist_anch"><a href="#">Register Now</a> - It's a Limited Time Offer</p>
            </div>
             <div class="our_feature_client d-flex">
               <a href="#"><img class="img-fluid" src="img/form_logo1.png"></a>
               <a class="ml-3" href="#"><img class="img-fluid" src="img/form_logo2.png" alt=""></a>
               <a class="ml-3" href="#"><img class="img-fluid" src="img/form_logo3.png" alt=""></a>
            </div>
          </div>
         </div>
      </div><!--row-->
    </div><!--container-->
  </div><!--container-fluid-->
</section>
<!--Get your Custom-->

<!--Create Logos-->
<section id="create_logos">
  <div class="container">
    <div class="row">
      <div class="col-xl-4 col-12 col-sm-12 col-md-12 col-lg-4">
         <div class="creates_champion">
          <div class="rel_sec">
           <img class="img-fluid" src="img/champions.jpg" alt="">
           <h3>3d Logos </h3>
         </div>
         </div>
      </div>

      <div class="col-xl-8 col-12 col-sm-12 col-md-12 col-lg-8">
        <div class="brand_logos_area">
         <div class="sucess_brands">
           <h2>We create logos that<br>
become successful brands worldover. </h2>
            <p>work with our award-winning designers to create yourself a logo that
becomes the identity of your business for years to come. </p>
           
         </div>
         <div class="logo_list">
            <div class="immac_design">
              <i class="sprite sprite-brand1"></i>
               <h4>Immaculate Design</h4>
            </div>
             <div class="immac_design">
              <i class="sprite sprite-brand2"></i>
              <h4>Award Winning Designers</h4>
            </div>
             <div class="immac_design">
               <img class="img-fluid" src="img/brand3.png" alt="">
               <h4>Guaranteed Satisfaction</h4>
             </div>
            </div><!-- brand_logos_area-->
         </div>
      </div>
      </div><!--row-->
  </div><!--container-->
</section>
<!--Create Logos-->

<!--Custom Logos-->
<section id="custom_logos">
   <div class="container">
    <h2 class="area_heading">Take a look at some of the custom logos that we have made for our clients</h2>
    <p class="area_para">Our Award Winning Logo Designs have proven to be the most unique & professional way to portray your brands worldwide.</p>
      <div class="row take_a_look">
         <div class="col-md-4 col-lg-3 custom_img_area"> 
            <img class="img-fluid" src="img/custom_logo1.jpg" alt="">
         </div>
         <div class="col-md-4 col-lg-3 custom_img_area">
            <img class="img-fluid" src="img/custom_logo2.jpg" alt="">
         </div>
         <div class="col-md-4 col-lg-3 custom_img_area">
           <img class="img-fluid" src="img/custom_logo3.jpg" alt="">
         </div>
         <div class="col-md-4 col-lg-3 custom_img_area">
            <img class="img-fluid" src="img/custom_logo4.jpg" alt="">
         </div>
         <div class="col-md-4 col-lg-3 custom_img_area">
            <img class="img-fluid" src="img/custom_logo5.jpg" alt="">
         </div>
         <div class="col-md-4 col-lg-3 custom_img_area">
            <img class="img-fluid" src="img/custom_logo6.jpg" alt="">
         </div>
         <div class="col-md-4 col-lg-3 custom_img_area">
           <img class="img-fluid" src="img/custom_logo7.jpg" alt="">
         </div>
         <div class="col-md-4 col-lg-3 custom_img_area">
           <img class="img-fluid" src="img/custom_logo8.jpg" alt="">
         </div>
      </div>
   </div>
</section>
<!--Custom Logos-->




<!--Best Seller-->
    <section id="Best_Seller_Cerousel">
      <h2 class="cer_heading area_heading">Award-winning logo design services in affordable pricing </h2>
      <p class="cer_para area_para">Unlike other logo designs agencies, we don’t over-charge our customers with hidden prices. We make sure that our customers understand our logo design process along with our hourly rates so that there is no confusion.</p>
      <div class="container">
        <div class="">
          <div id="owl-demo" class="owl-carousel owl-theme">
             <?php
                $packages = getPromotionPackages(CUSTOM_LOGO_PROMOTION_ID);
              
                $advancePackages = [];
                if (count($packages)) { ?>
                    <?php foreach ($packages as $package) {
                        $package['promotion_id'] = CUSTOM_LOGO_PROMOTION_ID;
                        if ($package['is_advance']) {
                            $advancePackages[] = $package;
                        } else { ?>
                            <div class="item">
                                <?php echo generatePackageBox('package_box_custom_logo', $package); ?>
                            </div>
                        <?php } ?>
                    <?php } ?>
                <?php } ?>
              
          </div><!--owl-carousel-->
        </div><!--Row-->
      </div><!--Container-->
    </section><!--Cerousel-->
<!--Best Seller-->
<!--Process-->

<!-- packages section start -->
    <section class="packages-section" id="packages-sec">
      <div class="container">
        <div class="package-slider owl-carousel owl-theme wow bounceInUp ">          
         <?php
            $packages = getPromotionPackages(LIMMITED_OFFER_PROMOTION_ID);
          
            $advancePackages = [];
            if (count($packages)) { ?>
                <?php foreach ($packages as $package) {
                    $package['promotion_id'] = LIMMITED_OFFER_PROMOTION_ID;
                    if ($package['is_advance']) {
                        $advancePackages[] = $package;
                    } else { ?>
                        <div class="item">
                            <?php echo generatePackageBox('package_box_limited_offer', $package); ?>
                        </div>
                    <?php } ?>
                <?php } ?>
            <?php } ?>
          
          </div>
        </div>
      </div>
    </section>
      <!-- packages section end -->




 <div class="our-process-container mob-hide">
      <div class="section-title">
        <h4 class="area_heading">Have a look at our simple logo creation process</h4>
      </div>
      <div class="process-container container responsive-slider2">
        <span class='connect0 wow fadeIn' data-wow-delay="0s"></span>
        <div class="single-process wow fadeIn"  data-wow-delay="0s">
          <div class="process-thumb"><img width="200" height="200" src="img/process1.png" class="attachment-post-thumbnail size-post-thumbnail colorbox-130  wp-post-image" alt="process1" /></div>
          <h6>Design Brief</h6>
          <div class="process-desc">
            <p>Client chooses one of the logo design packages available. Then the client explains the details and concept of a project. Client will be asked about his industry, his ideas, theme and key colors to be used. </p>
          </div>
        </div>
        <span class='connect1 wow fadeIn' data-wow-delay="1s"></span>
        <div class="single-process wow fadeIn"  data-wow-delay="0.5s">
          <div class="process-thumb"><img width="200" height="200" src="img/process2.png" class="attachment-post-thumbnail size-post-thumbnail colorbox-132  wp-post-image" alt="process2" /></div>
          <h6>Conceptualization</h6>
          <div class="process-desc">
            <p>Brainstorming sessions and research is conducted to come up with unique concepts. Multiple concepts according to the selected package are made at this point.</p>
          </div>
        </div>
        <span class='connect2 wow fadeIn' data-wow-delay="2s"></span>
        <div class="single-process wow fadeIn"  data-wow-delay="1s">
          <div class="process-thumb"><img width="200" height="200" src="img/process3.png" class="attachment-post-thumbnail size-post-thumbnail colorbox-134  wp-post-image" alt="process3" /></div>
          <h6>First Draft &#038; Revision</h6>
          <div class="process-desc">
            <p>The initial concepts are created and shared with the client for review. The client selects a design and/or provides feedback.</p>
          </div>
        </div>
        <span class='connect3 wow fadeIn' data-wow-delay="3s"></span>
        <div class="single-process wow fadeIn"  data-wow-delay="1.5s">
          <div class="process-thumb"><img width="200" height="200" src="img/process4.png" class="attachment-post-thumbnail size-post-thumbnail colorbox-136  wp-post-image" alt="process4" /></div>
          <h6>Final Delivery</h6>
          <div class="process-desc">
            <p>After going through all the stages and feedbacks, the design is finally launched and/or delivered as per the requirement.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  
<!--Process-->

<!--Most innovative-->
<section id="innovatives_area">
 <div class="container">
   <div class="row">
      <div class="col-xl-6 col-12 col-sm-12 col-md-12 col-lg-6 innovative_content">
        <h3>Thousands of the world’s most innovative Businesses have chosen Crafted tocreate their Brand Identity.</h3>
        <p>Completed my project with the logo design experts Corporation. They delivered quality-rich product within the deadlines. I’m extremely delighted with their approach in developing and designing my product. They are equipped with good listening and project handling skills. Highly satisfied with their approach in delivering the product.</p>
        <a class="innovative_order live_chatt" href="javascript:;">Let's Chat</a>
      </div>
      <div class="col-xl-6 col-12 col-sm-12 col-md-12 col-lg-6">
         <img class="img-fluid" src="img/innovative.png" alt="">
      </div>
   </div>
 </div>
</section>
<!--Most innovative-->


<footer>
  <div class="copy_main">
     <div class="container">
      <div class="row">
        <div class="col-xl-12 col-12 col-sm-12 col-md-12 col-lg-12 copy_sec">
          <div class="copyright">
            <p>Copyright <?php echo date('Y'); ?> <?= SITE_NAME_TEXT_1 ?> | All Rights Reserved.   </p>
          </div>
          <div class="copy_right_img">
             <img class="img-fluid" src="img/visa.png" alt="">
          </div>
        </div>
      </div><!--row-->
  </div><!--container-->
  </div><!--copy_main-->
<div class="copy_content_area">
  <div class="container">
   <div class="row">
    <div class="col-xl-12 col-12 col-sm-12 col-md-12 col-lg-12 disclaimer_content">
            <p><strong>Disclaimer:</strong> The logo, name and graphics of <?= SITE_NAME_TEXT_1 ?> and its products & services are the trademarks of <?= SITE_NAME_TEXT_1 ?>. All other company names, brand names, trademarks and logos mentioned on this website are the property of their respective owners and do not constitute or imply endorsement, sponsorship or recommendation thereof by <?= SITE_NAME_TEXT_1 ?> and do not constitute or imply endorsement, sponsorship or recommendation of <?= SITE_NAME_TEXT_1 ?> by the respective trademark owner.</p>
    </div>
    </div><!--row-->
  </div><!--container-->
 </div><!--copy_content_area-->
</footer>

  <script src="js/plugin.js"></script>

  <!--Main Js-->
   <script  src="js/main.js"></script> 
   <script  src="js/jquery.validate.min.js"></script> 
  <!--Main Js-->
   <?php include_once __DIR__.'/../crm_inc/assets.php'; ?>
<?php include_once __DIR__ . '/../crm_inc/lead-setup.php'; ?>
<?php include_once __DIR__ . '/../crm_inc/pricing-setup.php'; ?>
</body>
</html>
