<?php
$priceArray = explode(".", Functions::twoDecimalPlaces($price));
$crossPriceArray = explode(".", Functions::twoDecimalPlaces($cross_price));
?>

<div class="contest_list_item single" data-package-box>
<div class="productSku" style="display: none;"><?= $sku ?></div>
  <div class="package_inner">
        <h2><?= $title ?></h2>
        <div class="package_content">
            <span class="old-price"><del><?= $currency['symbol']; ?><?= $crossPriceArray[0] ?></del> ONLY </span>
            <span class="price"><?= $currency['symbol']; ?><?= $priceArray[0] ?> <span class="usd_pr">USD</span></span>
            
        </div>
        <div class="package_list">
        <p><?= $short_description ?></p>
              <div data-package-scroll>
                      <?= $html_description ?>
              </div>
        </div>
        <!-- <div class="packe_footer">
          <h4>Add on:</h4>
        <p><span>$500</span> for expedited services</p>
        </div> -->

        <div class="get_quotes">
                      <input class="order_now order-package" type="button"
                          data-sku="<?= $sku ?>"
                          data-category-type=""
                          data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                          data-price="<?= $price ?>"
                          data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
                          data-title="<?= $title ?>"
                          data-package-id="<?= $id ?>"
                          value="ORDER NOW">
          </div>
          </div><!-- package inner -->
          <div class="actions row justify-content-center">
            <div class="col-md-6 col-xs-6">
              <a href="tel:<?= SITE_PHONE_NUMBER ?>"> <span><small>Share your idea?</small><?= SITE_PHONE_NUMBER_TEXT ?></span></a>
            </div>
            <div class="col-md-6 col-xs-6">
                <a class="chat" href="javacript:;">
              <span class="cht_clr"><small>Want to discuss?</small> Live Chat Now</span></a>
            </div>
    </div>
</div>
