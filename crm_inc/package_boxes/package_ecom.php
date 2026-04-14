<div class="pricing-box" data-package-box>
    <div class="productSku" style="display: none;"><?= $sku ?></div>
    <h2 class="category"><?= $title ?></h2>
    <div class="scroll" data-package-scroll>
        <?= $html_description ?>
    </div>
    <div class="price-box">
        <p>
            <sup><?= $currency['symbol']; ?></sup><?= Functions::twoDecimalPlaces($price); ?>
        </p>
    </div>
    <input class="btn btn-red order-package"
           data-sku="<?= $sku ?>"
           data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
           data-price="<?= $price ?>"
           data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
           data-title="<?= $title ?>"
           data-package-id="<?= $id ?>" type="submit" value="Order now"/>
</div>