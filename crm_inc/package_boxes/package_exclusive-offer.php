<div class="package-box single-pricing mt-lg-0" data-package-box>
    <div class="productSku"><?= $sku ?></div>
    <h4><span class="category"><?= $title ?> </span>
        <div class="float-right"><span
                    class="actual-price color-blue"><sup><?= $currency['symbol'];?></sup><span
                        class="packgePrice"><?= Functions::twoDecimalPlaces($price); ?></span></span><span
                    class="sale-price"> | <sup><?= $currency['symbol'];?></sup><strike><?= Functions::twoDecimalPlaces($cross_price); ?></strike></span></div>
    </h4>
    <div class="scroll" data-package-scroll>
        <?=$html_description?>
    </div>
    <div class="package-button" >
        <ul>
            <li><a href="javascript:;" class="text-uppercase btn btn-theme btn-red order-package"
                   data-sku="<?= $sku ?>"
                   data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                   data-price="<?= $price ?>"
                   data-price-text="<?= $currency['symbol'];?><?= Functions::twoDecimalPlaces($price); ?>"
                   data-title="<?=$title?>"
                   data-package-id="<?= $id ?>" >Order now</a>
            </li>
            <li><a href="javascript:;" class="text-uppercase btn btn-theme btn-grey chatt-action">start
                    Live Chat</a></li>
        </ul>
    </div>
</div>