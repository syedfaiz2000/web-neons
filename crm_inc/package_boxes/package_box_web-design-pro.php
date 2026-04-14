
 
    <div class="pack-col" data-package-box>
        <div class="productSku" style="display: none;"><?= $sku ?></div>
        <h2><?= $title ?></h2>
        <div class="packg-list pl-0 mb-0" data-package-scroll>
              <?= $html_description ?>

                        <h3><sup><?= $currency['symbol']; ?></sup> <?= Functions::twoDecimalPlaces($price); ?></h3>
                        <h3><del><?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($cross_price); ?></del></h3>
                        
                        <a href="javascript:void(0)" class="btn-2 order-package"
                            data-sku="<?= $sku ?>"
                            data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                            data-price="<?= $price ?>"
                            data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
                            data-title="<?= $title ?>"
                            data-package-id="<?= $id ?>">ORDER NOW</a>

        </div>
    </div>  

                     
