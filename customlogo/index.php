<?php
require_once __DIR__ . '/../crm_inc/core/config.php';
$packages = getPromotionPackages(CUSTOM_LOGO_PROMO_5_PROMOTION_ID);

?>

<!DOCTYPE html>
<html>

<head>
   <meta charset="UTF-8">
   <meta content="width=device-width, initial-scale=1.0" name="viewport">
   <meta content="ie=edge" http-equiv="X-UA-Compatible">
   <title>Best Custom logo design services | <?= SITE_NAME_TEXT ?></title>
   <meta content="">
   <link rel="shortcut icon" type="image/x-icon" href="../images/favicon.png">
   <link href="css/plugin.css" rel="stylesheet">
   <link href="css/custom.css" rel="stylesheet">
   <link href="css/responsive.css" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

   <!-- Global site tag (gtag.js) - Google Analytics -->
   <script async src="https://www.googletagmanager.com/gtag/js?id=G-6LBP09FN17"></script>
   <script>
      window.dataLayer = window.dataLayer || [];

      function gtag() {
         dataLayer.push(arguments);
      }
      gtag('js', new Date());

      gtag('config', 'G-6LBP09FN17');
   </script>


</head>

<body>
   <!--form Modal Popup-->
   <div class="modal fade" id="popup_form">
      <div class="modal-dialog modal-dialog-centered">
         <div class="entry-box" data-form-type="ordernow_form">
            <form class="offr-frm leadFormWithOrder " method="post" enctype="multipart/form-data" action="javascript:void(0)">
               <!--hidden required values-->
               <input type="hidden" id="formType" name="formType">
               <input type="hidden" id="referer" name="referer">
               <input type="hidden" id="package_sku" value="<?= $packages[0]['sku'] ?>">
               <input type="hidden" id="price" value="<?= Functions::twoDecimalPlaces($packages[0]['price']); ?>">
               <input type="hidden" id="priceText" value="<?= $packages[0]['currency']['symbol']; ?><?= Functions::twoDecimalPlaces($packages[0]['price']); ?>">
               <input type="hidden" id="title" value="<?= $packages[0]['title'] ?>">
               <input type="hidden" id="package-id" value="<?= $packages[0]['id'] ?>">
               <input type="hidden" id="promotionId" value="<?= CUSTOM_LOGO_PROMO_5_PROMOTION_ID ?>">
               <div class="col-sm-12 entry-left">
                  <button type="button" class="close" data-dismiss="modal">×</button>
                  <h1>up to 70% Discount</h1>
               </div>
               <div class="col-sm-12 entry-right">
                  <div class="text">
                     <h2><span>70% off </span> till midnight</h2>
                     <p>Fill out this brief form to get your <strong>Discount reserved.</strong></p>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group">
                        <input type="text" class="form-control" name="name" placeholder="Your Name" data-validation="required">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group">
                        <input type="text" class="form-control" name="email" placeholder="Email Address" data-validation="required">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group">
                        <input type="text" class="form-control" name="phone" maxlength="10" placeholder="Phone" data-validation="required">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group">
                        <div class="g-recaptcha leadCaptcha leadCaptcha-wrap" id="mainFormCaptcha" data-sitekey=<?php echo CAPTCHA_KEY ?> data-validation="required"></div>
                        <span id="mainFormCaptchaError"></span>
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group mb-0 mt-4">
                        <div id="formResult" class="slideformResult"></div>
                        <button type="submit" class="entery-submit" id="signupBtn">
                           Place your order
                        </button>
                     </div>
                  </div>
               </div>
            </form>
         </div>
      </div>
   </div>


   <div id="js-scroll" style="background-color: #fff !important;">

      <!-- header-->
      <header class="header-sec" data-scroll-section>
         <div class="container">
            <div class="row align-items-center">
               <div class="col-lg-3 col-sm-6 col-12">
                  <div class="logo">
                     <a href="index.html"><img src="images/logo.png"></a>
                  </div>
               </div>
               <div class="col-lg-9 col-sm-6 col-12">
                  <ul class="list-inline">
                     <li>
                        <a href="javascript:;" class="chat">
                           <i class="fas fa-comments"></i>
                           <p>Live Chat</p>
                        </a>
                     </li>
                     <li>
                        <a href="tel:<?= SITE_PHONE_NUMBER; ?>">
                           <i class="fas fa-phone-volume"></i>
                           <p>Call : <?= SITE_PHONE_NUMBER; ?></p>
                        </a>
                     </li>
                     <li>
                        <a data-target="#popup_form" data-toggle="modal" href="javascript:;" class="get-btn">Get A free Quote</a>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </header>


      <section class="main-banner" data-scroll-section>
         <div class="container">
            <div class="row">
               <div class="col-lg-7">
                  <div class="banner-text-wrap">
                     <h3>Custom <span>logo design</span><br>in just<span> 24 hours</span></h3>
                     <p>Let us help you make your brand IMPACTFUL<br> with our wide range of LOGO DESIGNS </p>
                     <div class="banner_form_area" data-form-type="ordernow_form">
                        <form class="leadFormWithOrder" id="regForm" method="post" enctype="multipart/form-data" action="javascript:void(0)">
                           <!--hidden required values-->
                           <input type="hidden" id="formType" name="formType">
                           <input type="hidden" id="referer" name="referer">
                           <input type="hidden" id="package_sku" value="<?= $packages[0]['sku'] ?>">
                           <input type="hidden" id="price" value="<?= Functions::twoDecimalPlaces($packages[0]['price']); ?>">
                           <input type="hidden" id="priceText" value="<?= $packages[0]['currency']['symbol']; ?><?= Functions::twoDecimalPlaces($packages[0]['price']); ?>">
                           <input type="hidden" id="title" value="<?= $packages[0]['title'] ?>">
                           <input type="hidden" id="package-id" value="<?= $packages[0]['id'] ?>">
                           <input type="hidden" id="promotionId" value="<?= CUSTOM_LOGO_PROMO_5_PROMOTION_ID ?>">
                           <div class="row no-gutters justify-content-md-center">
                              <div class="col-md-8">
                                 <div class="form-group side-form-group tab" style="display: block;">
                                    <input type="text" class="form-control" name="name" placeholder="Enter Your Name" required>
                                 </div>
                                 <div class="form-group side-form-group tab">
                                    <input class="form-control" placeholder="Enter Your E-mail" name="email">
                                 </div>
                                 <div class="form-group side-form-group tab">
                                    <input class="form-control" placeholder="Phone no" name="phone" maxlength="11">
                                 </div>
                                 <div class="form-group side-form-group tab">
                                    <div class="g-recaptcha leadCaptcha leadCaptcha-wrap" id="mainFormCaptcha" data-sitekey=<?php echo CAPTCHA_KEY ?> data-validation="required"></div>
                                    <span id="mainFormCaptchaError"></span>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="banner_form_btn">
                                    <button class="sbt_set" type="button" id="prevBtn" onclick="nextPrev(-1)" style="display: none;">Previous</button>
                                    <button class="sbt_set" type="button" id="nextBtn" onclick="nextPrev(1)" style="display: inline;">Next</button>
                                    <button class="sbt_set" class="learn-more-tab" type="submit" id="signupBtn2" style="display: none;">Submit</button>
                                 </div>
                              </div>
                              <div id="formResult" class="popFormResult"></div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="banner-logo-wrap">

            <div class="banner-images-wrapper-1" data-scroll data-scroll-direction="vertical" data-scroll-speed="-10">
               <div class="banner-loog-img logo-img-1">
                  <img src="images/logo-img-1.png" alt="" class="img-fluid">
               </div>
               <div class="banner-loog-img logo-img-2">
                  <img src="images/logo-img-2.png" alt="" class="img-fluid">
               </div>
            </div>

            <div class="banner-images-wrapper-2" data-scroll data-scroll-direction="vertical" data-scroll-speed="10">
               <div class="banner-loog-img logo-img-3">
                  <img src="images/logo-img-3.png" alt="" class="img-fluid">
               </div>
               <div class="banner-loog-img logo-img-4">
                  <img src="images/logo-img-4.png" alt="" class="img-fluid">
               </div>
            </div>


            <div class="banner-images-wrapper-3" data-scroll data-scroll-direction="vertical" data-scroll-speed="-10">
               <div class="banner-loog-img logo-img-5">
                  <img src="images/logo-img-5.png" alt="" class="img-fluid">
               </div>
               <div class="banner-loog-img logo-img-6">
                  <img src="images/logo-img-6.png" alt="" class="img-fluid">
               </div>
            </div>


         </div>
         <div class="discount-img zoom">
            <a data-target="#popup_form" data-toggle="modal" href="javascript:;"><img src="images/discount-img.png" alt="" class="img-fluid"></a>
         </div>
      </section>


      <section class="client-sec" data-scroll-section>
         <div class="container">
            <div class="row">
               <div class="col-md-4">
                  <h3><span>Awards and Recognition</span></h3>
                  <p>Digit Designs Studio has been recognized by a litany of award-winning ventures and logos.</p>
               </div>
               <div class="col-md-8">
                  <div class="brand-slider">
                     <img src="images/brand-logo.png" alt="" class="img-fluid">
                  </div>
               </div>
            </div>
         </div>
      </section>

      <section class="main-portfolio" data-scroll-section>
         <div class="container">
            <div class="heading">
               <h2>Our Recent Work</h2>
               <h3>Have A Glimps At Our Portfolio</h3>
               <p>Our successful delivered projects</p>
            </div>
         </div>
         <div class="portfolio-wrap">
            <div class="row no-gutters responsive-slider-1">
               <div class="col-lg-3">
                  <div class="portfolio-box">
                     <span></span>
                     <span></span>
                     <span></span>
                     <span></span>
                     <img src="images/portfolio-img-1.png" alt="" class="img-fluid">
                  </div>
               </div>
               <div class="col-lg-3">
                  <div class="portfolio-box">
                     <span></span>
                     <span></span>
                     <span></span>
                     <span></span>
                     <img src="images/portfolio-img-2.png" alt="" class="img-fluid">
                  </div>
               </div>
               <div class="col-lg-3">
                  <div class="portfolio-box">
                     <span></span>
                     <span></span>
                     <span></span>
                     <span></span>
                     <img src="images/portfolio-img-4.png" alt="" class="img-fluid">
                  </div>
               </div>
               <div class="col-lg-3">
                  <div class="portfolio-box">
                     <span></span>
                     <span></span>
                     <span></span>
                     <span></span>
                     <img src="images/portfolio-img-3.png" alt="" class="img-fluid">
                  </div>
               </div>
               <div class="col-lg-3">
                  <div class="portfolio-box">
                     <span></span>
                     <span></span>
                     <span></span>
                     <span></span>
                     <img src="images/portfolio-img-5.png" alt="" class="img-fluid">
                  </div>
               </div>
               <div class="col-lg-3">
                  <div class="portfolio-box">
                     <span></span>
                     <span></span>
                     <span></span>
                     <span></span>
                     <img src="images/portfolio-img-6.png" alt="" class="img-fluid">
                  </div>
               </div>
               <div class="col-lg-3">
                  <div class="portfolio-box">
                     <span></span>
                     <span></span>
                     <span></span>
                     <span></span>
                     <img src="images/portfolio-img-7.png" alt="" class="img-fluid">
                  </div>
               </div>
               <div class="col-lg-3">
                  <div class="portfolio-box">
                     <span></span>
                     <span></span>
                     <span></span>
                     <span></span>
                     <img src="images/portfolio-img-8.png" alt="" class="img-fluid">
                  </div>
               </div>
            </div>
            <div class="btn">
               <a data-target="#popup_form" data-toggle="modal" href="javascript:;">Let’s get started</a>
            </div>
         </div>
      </section>


      <section class="main-award" data-scroll-section>
         <div class="container">
            <div class="award-text-wrap">
               <h2>Ready To Place Your Order With</h2>
               <h3>An Award-Winning Design Agency?</h3>
               <p>We bring you high quality logo design services for our customers,<br> our products are loved by thousands of businesses.</p>
               <div class="cta-btn-wrap">
                  <a href="javascript:;" class="cta-btn white-bg chat">Lets Talk</a>
                  <a data-target="#popup_form" data-toggle="modal" href="javascript:;" class="cta-btn">START PROJECT NOW <i class="fas fa-arrow-circle-right"></i></a>
                  <a href="tel:<?= SITE_PHONE_NUMBER_TEXT ?>" class="cta-btn white-bg"><i class="fas fa-phone"></i> <?= SITE_PHONE_NUMBER_TEXT ?></a>
               </div>
            </div>
         </div>
      </section>

      <section class="main-package" data-scroll-section>
         <div class="container">
            <div class="heading">
               <h2>Exceptional Logo Design</h2>
               <h3>Services At Affordable Rates</h3>
               <p>We offer high quality logo design services at affordable rates. <br>We never overchagre our customers with hidden prcies. </p>
            </div>
            <div class="package-slider owl-carousel owl-theme ">
               <?php
               $packages = getPromotionPackages(CUSTOM_LOGO_PROMO_5_PROMOTION_ID);

               $advancePackages = [];
               if (count($packages)) { ?>
                  <?php foreach ($packages as $package) {
                     $package['promotion_id'] = CUSTOM_LOGO_PROMO_5_PROMOTION_ID;
                     if ($package['is_advance']) {
                        $advancePackages[] = $package;
                     } else { ?>
                        <div class="item">
                           <?php echo generatePackageBox('package_box_limited_offer_5', $package); ?>
                        </div>
                     <?php } ?>
                  <?php } ?>
               <?php } ?>
            </div>
         </div>
      </section>

      <section class="testimonial sec_padding2" data-scroll-section>
         <div class="container">
            <div class="heading">
               <h2>Our Valued Clients</h2>
               <h3>Are Our Asset</h3>
               <p>Our relationship with clients are more than just about the work that we do, they are a hue part of who we are.<br>At <?= SITE_NAME_TEXT ?>, we consider the success of our clients as a barometer of how successful we are. Have a look at<br>some of our customer reviews below.</p>
            </div>
            <div class="row">
               <div class="col-lg-12 col-sm-12 col-12">
                  <div class="testi-slider">
                     <div>
                        <div class="client_area">
                           <div class="client_content">
                              <div class="clin_img"><img alt="" src="images/client1.png"></div>
                              <p>The team at <?= SITE_NAME_TEXT ?> is really marvelous, they have helped me improve my online business and my only contribution was to contact them. Thanks to <?= SITE_NAME_TEXT ?> Team and Good Luck for future.</p>
                              <h4>Sarah Parker</h4>
                           </div>
                        </div>
                     </div>
                     <div>
                        <div class="client_area">
                           <div class="client_content">
                              <div class="clin_img"><img alt="" src="images/client2.png"></div>
                              <p>I’m impressed by <?= SITE_NAME_TEXT ?> Design service and the designs they delivered to me. As it was my first experience with them, I did not know about their service at that time but now I recommend them to everyone.</p>
                              <h4>Mark Andrews</h4>
                           </div>
                        </div>
                     </div>
                     <div>
                        <div class="client_area">
                           <div class="client_content">
                              <div class="clin_img"><img alt="" src="images/client3.png"></div>
                              <p>The designers at <?= SITE_NAME_TEXT_1 ?> produced a strong and unique identity for my business. The logo fulfills all the business objectives and I am confident that it will help my business to be identified. Highly recommended! </p>
                              <h4>Robert Peterson</h4>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>


      <footer data-scroll-section>
         <div class="footer-top">
            <div class="container">
               <h3>Ready To Give Your Business</h3>
               <h2>The PerfecT Direction?</h2>
               <div class="row justify-content-between">
                  <div class="col-lg-7 col-md-7 col-sm-7 contact-form" data-form-type="ordernow_form">
                     <form class="jform leadFormWithOrder" method="post" enctype="multipart/form-data" action="javascript:void(0)">
                        <!--hidden required values-->
                        <input type="hidden" id="formType" name="formType">
                        <input type="hidden" id="referer" name="referer">
                        <input type="hidden" id="package_sku" value="<?= $packages[0]['sku'] ?>">
                        <input type="hidden" id="price" value="<?= Functions::twoDecimalPlaces($packages[0]['price']); ?>">
                        <input type="hidden" id="priceText" value="<?= $packages[0]['currency']['symbol']; ?><?= Functions::twoDecimalPlaces($packages[0]['price']); ?>">
                        <input type="hidden" id="title" value="<?= $packages[0]['title'] ?>">
                        <input type="hidden" id="package-id" value="<?= $packages[0]['id'] ?>">
                        <input type="hidden" id="promotionId" value="<?= CUSTOM_LOGO_PROMO_5_PROMOTION_ID ?>">
                        <p>Grab Our Hands And Witness Us Strive To Boost Your Work.</p>
                        <div class="row">
                           <div class="col-lg-6">
                              <div class="name">
                                 <input type="text" name="name" placeholder="Name" class="iecn alphanumeric contact-field" data-validation="required">
                              </div>
                           </div>
                           <div class="col-lg-6">
                              <div class="email">
                                 <input type="email" name="email" placeholder="Email" class="email contact-field" data-validation="required">
                              </div>
                           </div>
                           <div class="col-lg-6">
                              <div class="phone">
                                 <input type="text" name="phone" minlength="7" placeholder="Phone" class="number contact-field" data-validation="required">
                              </div>
                           </div>
                           <div class="col-lg-6">
                              <div class="mxg field">
                                 <textarea name="custom_meta['message']" class="iemsg contact-field" rows="4" placeholder="message"></textarea>
                              </div>
                           </div>
                        </div>
                        <div class="mxg field">
                           <div class="g-recaptcha leadCaptcha" id="mainFormCaptcha" data-sitekey="<?php echo CAPTCHA_KEY ?>" data-validation="required"></div>
                           <span id="mainFormCaptchaError"></span>
                        </div>
                        <div>
                           <button class="btn-validate btn-orangedark" type="submit" name="signupForm" id="signupBtn">Get Started</button>
                        </div>
                        <div id="formResult" class="footerformResult"></div>
                     </form>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-3 contact-right">

                     <div class="social-icons footer-phone">
                        <h4>Online Customer Service</h4>
                        <a href="tel:<?= SITE_PHONE_NUMBER; ?>" class="footer-btn"><?= SITE_PHONE_NUMBER ?></a>
                     </div>
                     <div class="payment">
                        <h4>Easy Payment</h4>
                        <img class="img-fluid" src="images/payment.png" alt="Payment">
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="footer-bottom">
            <div class="container">
               <div class="row">
                  <p>© Copyright <?php echo date('Y'); ?> <?= SITE_NAME_TEXT_1 ?>. All Rights Reserved | <a href="../order/policy.php">Privacy Policy</a> | <a href="../order/terms.php">Terms & Conditions</a> </p>
                  <p>Disclaimer:<br>
                     Logo, portfolio, images and content are sole property of <?= SITE_NAME_TEXT_1 ?>. All third party company names, brand names, trademarks displayed on this website are the property of their respective owners. Furthermore, <?= SITE_NAME_TEXT_1 ?> has no influence over the third party material that is being displayed on the website. Therefore, we are also not responsible for any resemblance with any other material on the web. These portfolios and case studies are actual but exemplary (for better understanding); the actual names, designs, functionality, content and stats/facts may differ from the actual projects. This is due to the strict NDA policy that <?= SITE_NAME_TEXT_1 ?> adheres to.
                  </p>
               </div>
            </div>
         </div>
      </footer>

   </div>





   <script src="js/plugin.js" type="text/javascript"></script>

   <script src="js/locomotive-cust.js"></script>

   <script src="js/custom.js" type="text/javascript"></script>
   <!--Main Js-->
   <?php include_once __DIR__ . "/../crm_inc/assets.php"; ?>
   <?php include_once __DIR__ . '/../crm_inc/lead-setup.php'; ?>
   <?php include_once __DIR__ . '/../crm_inc/pricing-setup.php'; ?>
</body>

</html>