  <div class="pack-box-wrapper" data-package-box>
        <div class="pack-img">
          <?= $technical_description ?>
        </div>
        <div class="pack-title">
          <h3><?= $title ?></h3>
        </div>
        <div class="pack-price">
          <h2><sup><?= $currency['symbol']; ?></sup><?= ($price); ?></h2>
          <h3><del><?= $currency['symbol']; ?><?= $cross_price  ?></del></h3>
        </div>
        <!-- <div class="pack-cprice">
          
        </div> -->
        <div class="slim-scroll pack-detail" data-package-scroll>
          <?= $html_description ?>
        </div>
        <div class="pack-btn">
          <a href="javascript:;" class=" chat-btn order-package" data-sku="<?= $sku ?>"
            data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
            data-price="<?= $price ?>"
            data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
            data-title="<?= $title ?>"
            data-package-id="<?= $id ?>">Order Now
          </a>
        </div>
    </div>