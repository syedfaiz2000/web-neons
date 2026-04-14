<footer>
  <div class="footer-bottom-text">
    <h2>Website Design</h2>
  </div>
  <div class="container">
    <!-- ════ MAIN WHITE FOOTER ════ -->
    <div class="ft-main">

      <!-- TOP ROW -->
      <div class="ft-top d-flex align-items-start justify-content-between flex-wrap gap-3">

        <!-- Subscribe -->
        <div class="d-flex">
          <div class="">
            <p class="ft-subscribe__label">Subscribe to the cookbook</p>
            <p class="ft-subscribe__sub">We'll send creative recipes and product updates your way.</p>
            <div class="ft-subscribe__form">
              <input class="ft-subscribe__input" type="email" placeholder="Business email" />
              <button class="ft-subscribe__btn">
                <img src="/images/arrow.png" alt="">
              </button>
            </div>


            <!-- Badges -->

          </div>


          <div class="ft-badges">
            <!-- Badge 1 -->
            <img src="/images/b-1.png" alt="">
            <!-- Badge 2 -->
            <img src="/images/b-2.png" alt="">
            <img src="/images/b-3.png" alt="">

          </div>
        </div>



        <!-- Social -->
        <div>
          <p class="ft-social__label">Follow us</p>
          <div class="ft-social__icons">
            <a href="#" class="ft-social__icon ft-social__icon--fb">
              <img src="/images/i-1.png" alt="">

            </a>
            <a href="#" class="ft-social__icon ft-social__icon--x">
              <img src="/images/i-2.png" alt="">
            </a>
            <a href="#" class="ft-social__icon ft-social__icon--in">
              <img src="/images/i-3.png" alt="">
            </a>
            <a href="#" class="ft-social__icon ft-social__icon--ig">
              <img src="/images/i-4.png" alt="">
            </a>
            <a href="#" class="ft-social__icon ft-social__icon--yt">
              <img src="/images/i-5.png" alt="">
            </a>
            <a href="#" class="ft-social__icon ft-social__icon--tt">
              <img src="/images/i-6.png" alt="">
            </a>
          </div>
        </div>

      </div>

      <!-- LINKS GRID -->
      <div class="ft-links row g-4">

        <!-- Col 1: Solutions & Services -->
        <div class="col-lg col-md-4 col-6">
          <h6 class="ft-col__heading">Solutions &amp; Services</h6>
          <ul class="ft-col__list">
            <li><a href="/web-portal.php">Web Portal</a></li>
            <li><a href="/mobile-app.php">Mobile App Development</a></li>
            <li><a href="/ecommerce.php">E-commerce &amp; Advertising</a></li>
            <li><a href="/logo-design.php">Logo Design</a></li>
            <li><a href="/creative-copywriting.php">Creative Copywriting</a></li>
            <li><a href="/marketing-collateral.php">Marketing Collateral</a></li>
          </ul>
        </div>

        <!-- Col 2: Platform & Pricing -->
        <div class="col-lg col-md-4 col-6">
          <h6 class="ft-col__heading">MORE SERVICES</h6>
          <ul class="ft-col__list">
            <li><a href="/video-animation.php">Video Animation</a></li>
            <li><a href="/digital-marketing.php">Digital Marketing</a></li>
            <li><a href="/seo.php">SEO</a></li>
            <!-- <li><a href="/domain">Domain & Hosting</a></li> -->
          </ul>
        </div>

        <!-- Col 3: Resources -->
        <div class="col-lg col-md-4 col-6">
          <h6 class="ft-col__heading">QUICK LINKS</h6>
          <ul class="ft-col__list">
            <li><a href="/index.php">Home</a></li>
            <li><a href="/about-us.php">About us</a></li>
            <li><a href="#">Solution & Services</a></li>
            <li><a href="/packages.php">Packages</a></li>
            <li><a href="/portfolio.php">Portfolio</a></li>
            <li><a href="/contact-us.php">Contact us</a></li>
          </ul>
        </div>



        <!-- Col 5: Need Help -->
        <div class="col-lg col-md-4 col-6">
          <h6 class="ft-col__heading">Need Help</h6>
          <ul class="ft-col__list">
            <li>
              <a href="mailto:<?= SITE_INFO_EMAIL ?>">
                <span class="ft-contact-icon ft-contact-icon--email"><img src="/images/p-1.png" alt="">
                </span>
                <?= SITE_INFO_EMAIL ?>
              </a>
            </li>
            <li>
              <a href="tel:<?= SITE_PHONE_NUMBER ?>">
                <span class="ft-contact-icon ft-contact-icon--phone"><img src="/images/p-2.png" alt=""></span>
                <?= SITE_PHONE_NUMBER ?>
              </a>
            </li>
            <li>
              <a href="#">
                <span class="ft-contact-icon ft-contact-icon--help"><img src="/images/p-3.png" alt=""></span>
                24/5 Live Chat
              </a>
            </li>
            <li>
              <a href="#">
                <span class="ft-contact-icon ft-contact-icon--help"><img src="/images/p-4.png" alt=""></span>
                Help Center
              </a>
            </li>
            <li>
              <a href="#">
                <span class="ft-contact-icon ft-contact-icon--status"><img src="/images/p-5.png" alt=""></span>
                System Status
              </a>
            </li>
          </ul>
        </div>

      </div>
      <!-- /links grid -->

    </div>
    <!-- /ft-main -->

    <!-- ════ YELLOW BOTTOM BAR ════ -->

    <!-- /ft-bottom -->
  </div>
  <div class="ft-bottom">

    <div class="container">
      <!-- Left: Logo + AI pill -->
      <div class=" sdimve">
        <div class="d-flex align-items-center">
          <a href="#" class="ft-logo me-3">
            <div>
              <div class="ft-logo__text">
                <img src="{{ asset('assets/images/new/enftr.png') }}" alt="">
              </div>
            </div>
          </a>
          <!-- <button class="ft-ai-pill">
          <span class="ft-ai-pill__star"><img src="{{ asset('assets/images/new/b-1.png') }}" alt=""></span>
          AI Summary
          <img src="{{ asset('assets/images/new/v-2.png') }}" alt="">
        </button> -->
        </div>

        <!-- Right: Legal links -->
        <div class="ft-bottom-links">
          <a href="order/terms-and-conditions">2026. Webneons.</a>
          <!-- <a href="order/privacy-policy">Privacy Policy</a>
        <a href="#">API Docs</a> -->
        </div>
      </div>
    </div>
  </div>

  <div class="footer-shape"></div>

</footer>
<!-- <script src="/js/lib.js"></script> -->
<!-- <script src="/js/functions.js"></script> -->

<?php include_once __DIR__ . "/../crm_inc/assets.php" ?>
<?php include_once __DIR__ . '/../crm_inc/lead-setup.php'; ?>
<?php include_once __DIR__ . '/../crm_inc/pricing-setup.php'; ?>



<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.prod.website-files.com/gsap/3.14.2/gsap.min.js" type="text/javascript"></script>
<script src="https://cdn.prod.website-files.com/gsap/3.14.2/ScrollTrigger.min.js" type="text/javascript"></script>
<script src="https://cdn.prod.website-files.com/gsap/3.14.2/SplitText.min.js" type="text/javascript"></script>
<script src="https://cdn.prod.website-files.com/gsap/3.14.2/DrawSVGPlugin.min.js" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/TextPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/EasePack.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/split-type@0.3.4/umd/index.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/locomotive-scroll@beta/bundled/locomotive-scroll.min.js"></script>

<script src="/js/custom.min.js"></script>
<script>
  
</script>


</body>
<!-- <script src="https://testv13.demowebsitelinks.com/ada_plugin/" defer></script> -->

</html>