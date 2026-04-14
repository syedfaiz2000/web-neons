<?php
$priceArray = explode(".", Functions::twoDecimalPlaces($price));
$crossPriceArray = explode(".", Functions::twoDecimalPlaces($cross_price));
?>
<div data-package-box class="single">
    <div class="headerpkg">
        <div class="productSku" style="display: none;"><?= $sku ?></div>
        <h3><?= $title ?></h3>
        <span class="old-price"><?= $currency['symbol']; ?><?= $crossPriceArray[0] ?><small>.<?= $crossPriceArray[1] ?></small> ONLY <i class="cut"></i></span>
        <span class="price"><?= $currency['symbol']; ?><?= $priceArray[0] ?><small>.<?= $priceArray[1] ?></small> <?= $currency['code']; ?></span>
        <p><?= $short_description ?></p>
    </div>
    <a href="javascript:;" id="clone" class="clanchor">Click Here To See More
        Detail</a>
    <div class="wrap">
        <div class="wraplist">
            <div data-package-scroll>
                <?= $html_description ?>
            </div>
            <p class="text-center"><?= $technical_description ?></p>
            <div class="clearfix order-action text-center">
                <input class="btn-line-fill order-package"
                    data-sku="<?= $sku ?>"
                    data-category-type=""
                    data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                    data-price="<?= $price ?>"
                    data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
                    data-title="<?= $title ?>"
                    data-package-id="<?= $id ?>"
                    value="ORDER NOW">
            </div>
        </div>
        <div class="actions row">
            <div class="col-md-6 col-xs-6"><a class="action-no gre clearfix"> <span><small>Share your idea?</small><?= SITE_PHONE_NUMBER_TEXT ?></span></a>
            </div>
                <div class="col-md-6 col-xs-6"><a
                    onclick="$zopim.livechat.window.toggle()"
                    class="action-chat ali clearfix pull-right" tabindex="0">
                    <span><small>Want to discuss?</small> Live Chat Now</span></a>
                </div>
        </div>
    </div> <!--wrapdivend -->
    <a href="tel:+1 (877) 431 8071" class="showcall" tabindex="0"> Call
        Now</a>
</div>