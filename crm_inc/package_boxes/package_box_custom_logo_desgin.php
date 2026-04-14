<div class="pack_box" data-package-box>
    <div class="productSku" style="display: none;"><?= $sku ?></div>
  <div class="head">
    <h2><?= $title ?></h2>
    <h3><span>Original price <font><?= $currency['symbol'];?><?= floor(Functions::twoDecimalPlaces($cross_price)); ?></font> </span><em>$</em> <?= Functions::twoDecimalPlaces($price); ?></h3>
  </div>
  <div class="pack_content list-scroll" data-package-scroll>
     <?=$html_description?>
  </div>
  <button class="custBtn order-package" data-sku="<?= $sku ?>"
                data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>" data-price="<?= $price ?>"
                data-price-text="<?= $currency['symbol'];?><?= Functions::twoDecimalPlaces($price); ?>"
                data-title="<?=$title?>" data-package-id="<?= $id ?>">
                Order now
            </button>
  
  <a href="javascript:;" class="lvecht chat">Live Chat Now</a>
  <a href="tel:+18776710708" class="numberpack"><?= SITE_PHONE_NUMBER_TEXT ?></a>
</div>
