<!-- <div class="single-pricing text-center" data-package-box>
    <div class="productSku" style="display: none;"><?= $sku ?></div>
    <span class="price-label category"><?= $title ?></span>
    <h3><?= $currency['symbol']; ?><span class="packgePrice"><?= Functions::twoDecimalPlaces($price); ?></span></h3>
    <div class="scroll" data-package-scroll>
        <?= $html_description ?>
    </div>
    <div class="pricing-partion">
        <ul>
            <li><a href="tel:<?= SITE_PHONE_NUMBER ?>"><p><i class="fas fa-mobile-alt"></i>
                        <span>Share your Idea? </span><br> <?= SITE_PHONE_NUMBER_TEXT ?>
                    </p></a></li>
            <li><a href="javascript:;" class="new_chatt"><p><i class="far fa-comments"></i>
                        <span>Want to Discuss  </span><br>
                        Live Chat Now</p></a></li>
        </ul>
    </div>
    <a href="javascript:void(0)" class="thm-btn yellow-bg order-package"
       data-sku="<?= $sku ?>"
       data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
       data-price="<?= $price ?>"
       data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
       data-title="<?= $title ?>"
       data-package-id="<?= $id ?>">Order Now</a>
</div>
 -->


<div class="pricing-box green" data-package-box>
  <div class="productSku" style="display: none;"><?= $sku ?></div>
  <div class="pricing-name">
    <i class="fas fa-star"></i>
    <h1 class="price-label category"><?= $title ?></h1>
  </div>
  <div class="pricing-rate">
    <ul class="list-unstyled">
      <li class="packgePrice"><?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?></li>
      <li><del><?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($cross_price); ?></del></li>
    </ul>
  </div>
  <div class="pricing-detail" data-package-scroll>
      <?= $html_description ?>
  </div>
 <!--  <div class="pricing-feature">
    <h6>Features</h6>
    <ul class="list-unstyled">
      <li>100% Satisfaction Guarantee</li>
      <li>24 x 7 Support</li>
      <li>MoneyBack Guarantee</li>
    </ul>
  </div> -->
  <div class="pricing-submit">
     <p><a href="tel:<?= SITE_PHONE_NUMBER ?>"><i class="fas fa-phone"></i> <?= SITE_PHONE_NUMBER_TEXT ?></a></p>
     <a href="javascript:void(0)" class="btn btn-orange order-package"
       data-sku="<?= $sku ?>"
       data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
       data-price="<?= $price ?>"
       data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
       data-title="<?= $title ?>"
       data-package-id="<?= $id ?>">Order Now</a>
  </div>
</div>