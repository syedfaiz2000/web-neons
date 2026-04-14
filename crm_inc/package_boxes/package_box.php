<div data-package-box class="pricing-box">
    <div class="productSku" style="display: none;"><?= $sku ?>
    </div>
    <div class="singlePackage">
        <div class="package">
            <h4><?= $title ?></h4>
            <div class="scroll" data-package-scroll>
                    <?=$html_description?>
            </div>
            <h3>
                <sup><?= $currency['symbol'];?></sup>
                <?= Functions::twoDecimalPlaces($price); ?>
            </h3>
            <button class="btn btn-round btn-red order-package" 
                data-sku="<?= $sku ?>"
                data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>" 
                data-price="<?= $price ?>"
                data-price-text="<?= $currency['symbol'];?><?= Functions::twoDecimalPlaces($price); ?>"
                data-title="<?=$title?>" data-package-id="<?= $id ?>">
                Order now
            </button>
        </div>
    </div>
</div>