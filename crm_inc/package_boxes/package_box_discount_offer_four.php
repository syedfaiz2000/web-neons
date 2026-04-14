<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 price-box-main pricing-box <?= $discount_label != "" ? "popular": "" ?>" data-package-box>
    <div class="productSku" style="display: none;"><?= $sku ?>
    </div>
    <div class="price-title">
      <img src="images/most-popular.png" style="    position: absolute;
        width: 121px;
        height: auto;
        top: 0;" alt=""/>
      <h3><?= $title ?></h3>
      <h4><span><?= $currency['symbol'];?><?= floor(Functions::twoDecimalPlaces($cross_price)); ?></span> <?= $currency['symbol'];?><?= floor(Functions::twoDecimalPlaces($price)); ?></h4>
    </div>
    <div data-package-scroll>
        <?=$html_description?>
    </div>
    <ul class="order-btn">
      <li class="price-btns"><a href="tel:<?= SITE_PHONE_NUMBER; ?>"><i class="fa fa-phone" aria-hidden="true"></i> <?= SITE_PHONE_NUMBER_TEXT_NEW; ?></a></li>
      <li class="price-btns chat"><a onclick="setButtonURL();" target="_self" href="javascript:;" class="chat"><i class="fa fa-comments" aria-hidden="true"></i> Chat Now</a></li>
    </ul>
    <div class="order-button"> 
        <button class="order-btn order-package"
            data-sku="<?= $sku ?>"
            data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
            data-price="<?= $price ?>"
            data-price-text="<?= $currency['symbol'];?><?= Functions::twoDecimalPlaces($price); ?>"
            data-title="<?=$title?>"
            data-package-id="<?= $id ?>"
    >Order now</button>

    </div>
</div>