<div class="col-lg-4" data-package-box>
  <div class="productSku" style="display: none;"><?= $sku ?></div>
  <div class="package-box">
    <div class="packg-hdr">
      <div class="packg-title-price-wrap">
        <span><?= $title ?></span>
        <h4> <?= $short_description ?></h4>
        <span><?= $currency['symbol']; ?><?= $cross_price ?></span>
      </div>
      <div class="final">
        <h3 class="ult-cut-prc cut-pac"><span class="inner"><?= $currency['symbol']; ?><?= ($cross_price); ?></span></h3>
      </div>
      <h3 class="packg-price"><?= $currency['symbol']; ?><?= $price ?></h3>
      <!--  <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p> -->
    </div>
    <div class="packg-body" data-package-scroll>
      <?= $html_description ?>
    </div>
    <div class="packg-ftr">
      <a href="javascript:void(0)" class="cred-btn order-package" data-sku="<?= $sku ?>" data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>" data-price="<?= $price ?>" data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>" data-title="<?= $title ?>" data-package-id="<?= $id ?>">Order Now</a>
    </div>
  </div>
</div>