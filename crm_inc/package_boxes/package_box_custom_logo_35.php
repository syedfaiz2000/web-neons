<div class="col-lg-3" data-package-box>
  <div class="productSku" style="display: none;"><?= $sku ?></div>
  <div class="package-box">
    <div class="packg-hdr">
      <span><?= $title ?></span>
    </div>
    <div class="packg-title-price-wrap">
      <h3 class="packg-price"><?= $currency['symbol']; ?><?= $price ?></h3>
      <span> <label>Was</label> <br> <?= $currency['symbol']; ?><?= $cross_price ?></span>
    </div>
    <div class="packg-body" data-package-scroll>
      <?= $html_description ?>
    </div>
    <div class="packg-ftr">
      <a href="javascript:void(0)" class="cred-btn dft-btn order-package" data-sku="<?= $sku ?>" data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>" data-price="<?= $price ?>" data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>" data-title="<?= $title ?>" data-package-id="<?= $id ?>">Order Now</a>
    </div>
  </div>
</div>