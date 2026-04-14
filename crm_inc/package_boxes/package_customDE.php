<div class="single" data-package-box>
    <div class="productSku" style="display: none;"><?= $sku ?></div>
    <h6><?= $category['name'] ?></h6>
    <h3 class="category"><?= $title ?></h3>
    <!-- <p>Suitable for personal projects and startups that require a quick logo design.</p> -->
    <span class="old-price"><?= $currency['symbol'];?><?= Functions::twoDecimalPlaces($cross_price); ?> <i class="cut"></i> </span>
    <span class="price price-box"><?= $currency['symbol'];?><?= Functions::twoDecimalPlaces($price); ?></span>
    <div data-package-scroll>
        <?=$html_description?>
    </div>
    <input class="btn btn-green  order-package"
           data-sku="<?= $sku ?>"
           data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
           data-price="<?= $price ?>"
           data-price-text="<?= $currency['symbol'];?><?= Functions::twoDecimalPlaces($price); ?>"
           data-title="<?=$title?>"
           data-package-id="<?= $id ?>" type="submit" value="ORDER NOW"/>


    <div class="actions"><a class="action-no"> <i
                    class="fas fa-phone-square"></i> <?= SITE_PHONE_NUMBER_TEXT; ?> </a>
        <a class="action-chat" onclick="$zopim.livechat.window.toggle()"> <i
                    class="fas fa-comments"></i> LIVE CHAT</a></div>
</div>