<div class="price-box-main pricing-box" data-package-box>
  <div class="productSku" style="display: none;"><?= $sku ?></div>
  <div class="price-title">
    <h3><?= $title ?></h3>
    <h4><span> <?= $currency['symbol']; ?><?= floor(($cross_price)); ?> </span> <?= $currency['symbol']; ?><?= ($price); ?></h4>
  </div>
  <div class="price_body mCustomScrollbar " data-package-scroll>
    <?= $html_description ?>
  </div>
  <div class="price_strip">
    <a href="tel:<?= SITE_PHONE_NUMBER ?>"><span>Speak With Us</span> <?= SITE_PHONE_NUMBER ?></a>
  </div>
  <div class="order-btn">
    <button class="price-btns order-package" data-sku="<?= $sku ?>" data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>" data-price="<?= $price ?>" data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>" data-title="<?= $title ?>" data-package-id="<?= $id ?>">
      Order now
    </button>
    <a href="javascript:;" class="price-btns pack-cht chat">Chat Now</a>
  </div>
</div>