<!-- <div class="single-pricing text-center" data-package-box>
    <div class="productSku" style="display: none;"><?= $sku ?></div>
    <span class="price-label category"><?= $title ?></span>
    <h3><?= $currency['symbol']; ?><span class="packgePrice"><?= Functions::twoDecimalPlaces($price); ?></span></h3>
    <div class="scroll" data-package-scroll>
        <?= $html_description ?>
    </div>
    <div class="pricing-partion">
        <ul>
            <li><a href="tel:<?= SITE_PHONE_NUMBER ?>"><p><i class="fas fa-mobile-alt"></i>
                        <span>Share your Idea? </span><br> <?= SITE_PHONE_NUMBER_TEXT ?>
                    </p></a></li>
            <li><a href="javascript:;" class="new_chatt"><p><i class="far fa-comments"></i>
                        <span>Want to Discuss  </span><br>
                        Live Chat Now</p></a></li>
        </ul>
    </div>
    <a href="javascript:void(0)" class="thm-btn yellow-bg order-package"
       data-sku="<?= $sku ?>"
       data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
       data-price="<?= $price ?>"
       data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
       data-title="<?= $title ?>"
       data-package-id="<?= $id ?>">Order Now</a>
</div> -->

<div data-package-box>
    <div class="productSku" style="display: none;"><?= $sku ?></div>
              <h2><?= $title ?></h2>
              <span class="price"><?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?> <b class="ct-price"><?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($cross_price); ?></b></span>
              <div class="scroll" data-package-scroll>
                  <?= $html_description ?>
              </div>
              

              <a href="javascript:void(0)" class="various order_button order-package"
       data-sku="<?= $sku ?>"
       data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
       data-price="<?= $price ?>"
       data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
       data-title="<?= $title ?>"
       data-package-id="<?= $id ?>">Place Order</a>
              <!-- <a href="#?orgPrice=500" onclick="get_pkg('249', 'Starter Website', 'web-brief');" name="for $299" data-id="13" title="Starter WEBSITE $299" class="various order_button">Place Order</a>  -->
            </div>