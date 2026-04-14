<div class="package-ui pricing" data-package-box>
  <div class="productSku" style="display: none;"><?= $sku ?></div>
  <div class="price-title">
    <h3><?= $title ?></h3>
    <h6>Complete Branding Solution</h6>
    <h4> <span> <?= $currency['symbol']; ?><?= ($cross_price); ?></span> <?= $currency['symbol']; ?><?= ($price); ?></h4>
  </div>
  <div class="price_body mCustomScrollbar " data-package-scroll>
    <?= $html_description ?>
  </div>
  <div class="buynow">
    <a href="javascript:;" class="order-package dft-btn seller_order cred-btn" data-sku="<?= $sku ?>" data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>" data-price="<?= $price ?>" data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>" data-title="<?= $title ?>" data-package-id="<?= $id ?>">Order Now </a>
  </div>
</div>