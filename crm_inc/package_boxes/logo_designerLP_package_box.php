<div class="item">
    <div class="pack-box-wrapper" data-package-box>
        <div class="productSku" style="display: none;"><?= $sku ?></div>
        <div class="pack-box">
            <h4 class="pack-name"><?= $title ?></h4>
            <div class="pack-detail" data-package-scroll>
              <?= $html_description ?>
            </div>
            <div class="pack-price">
                <h2><sup><?= $currency['symbol']; ?></sup><?= ($price); ?></h2>
                    <h3><del><?= $currency['symbol']; ?>
                    <?= ($price); ?></del></h3>
            </div>
            <div class="pack-btns">
                <a class="green-btn order-package" href="javascript:;" data-sku="<?= $sku ?>"
                data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                data-price="<?= ($price); ?>"
                data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
                data-title="<?= $title ?>"
                data-package-id="<?= $id ?>">Order Now</a>
                <a class="black-btn chat" href="javascript:;"> Live Chat</a>
            </div>
        </div>
    </div>
</div>