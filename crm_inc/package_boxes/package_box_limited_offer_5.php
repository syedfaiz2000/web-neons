<div class="package"  data-package-box>
    <div class="productSku" style="display: none;"><?= $sku ?></div>
    <div class="package-head">
      <p class="title"><?= $title ?></p>
    </div>
    <div class="package-body">
      <div class="slim-scroll pricing-detail" data-package-scroll>
        <?= $html_description ?>
      </div>
    </div>
    <div class="pricing_div">
          <h1><sup class="dsign"><?= $currency['symbol']; ?></sup><span class="price packagePrice"><?= Functions::twoDecimalPlaces($price); ?></span><sub><del><?= Functions::twoDecimalPlaces($cross_price); ?></del></sub></h1>
    </div>
    <div class="package-footer">
        <!-- <a href="javascript:;" class="btn-order" data-package-id="16">ORDER NOW</a> -->
        <a href="javascript:void(0)" class="btn btn-order order-package"
       data-sku="<?= $sku ?>"
       data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
       data-price="<?= $price ?>"
       data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
       data-title="<?= $title ?>"
       data-package-id="<?= $id ?>">Order Now</a>
    </div>
</div>