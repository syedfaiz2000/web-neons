
<div class="item">
    <div class="productSku" style="display: none;"><?= $sku ?></div>
    <div class="bg-secondary" data-package-box>
        
        <div class="row">
            <div class="col-md-8">
                <h2> <?= $title ?></h2>
                <div class="combo-list-style" data-package-scroll>
                    <?= $html_description ?>
                </div>
            </div>
            <div class="col-md-4 has-pad">
                <div class="final">
                    <h3 class="ult-cut-prc"><span class="inner"><?= $currency['symbol'];?><?= ($cross_price); ?></span></h3>
                    <h1><?= $currency['symbol'];?><?= ($price); ?></h1>
                    <a href="javascript:;" class="order-package green-btn"
                        data-sku="<?= $sku ?>"
                        data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                        data-price="<?= $price ?>"
                        data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
                        data-title="<?= $title ?>"
                        data-package-id="<?= $id ?>">
                        Order Now</a>
                </div>
                <figure>
                    <img class="m-auto img-fluid" src="images/awards.webp" alt="">
                </figure>
            </div>
        </div>
    </div>
</div>