<div class="col-lg-4 wow slideInUp" data-wow-duration="2s" data-wow-delay="0.3s" data-package-box>
  <div class="productSku" style="display: none;"><?= $sku ?></div>
  <div class="packg-bx">
    <div class="packg-hdr">
      <div class="pack-head">
        <h2><?= $currency['symbol']; ?><?= $price ?> <span><?= $currency['symbol']; ?><?= $cross_price ?></span></h2>
        <h5><?= $title ?></h5>
        <span></span>
      </div>

    </div>
    <div class="packg-body" data-package-scroll>
      <?= $html_description ?>
    </div>
    <div class="packg-ftr">
      <a href="javascript:void(0)" class="order-package pakg-btn" data-sku="<?= $sku ?>" data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>" data-price="<?= $price ?>" data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>" data-title="<?= $title ?>" data-package-id="<?= $id ?>">ORDER NOW</a>
    </div>
    <div class="pack-bt">
                            <a href="tel:+18667263004">Get an Advice! <span>+1 (866) 726 3004</span></a>
                            <a href="javascirpt:;" class="chatt">We are here 24/7 <span>Live Chat Now</span></a>
                        </div>
  </div>
</div>