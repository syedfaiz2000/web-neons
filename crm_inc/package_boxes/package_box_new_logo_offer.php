    <div class="pack-box" data-package-box>
        <h4 class="pack-name"><?= $title ?> <br>Package</h4>
        <!-- <p class="pack-text"><?= $technical_description ?></p> -->
        <div class="pack-price">
          <h2 class="actual-price"><sup><?= $currency['symbol']; ?></sup><?= ($price); ?></h2>
          <h2 class="cut-price"><?= $currency['symbol']; ?><?= $cross_price  ?></h2>
        </div>
        <div class="pack-detail" data-package-scroll>
          <?= $html_description ?>
        </div>
        <div class="moneyPack">
          <p>100% Approval Assurance</p>
        </div>
        <div class="pack-btns header-btns">
        <a href="javascript:;" class="order-package hover-defalut-btn chat-btn" data-sku="<?= $sku ?>"
            data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
            data-price="<?= $price ?>"
            data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
            data-title="<?= $title ?>"
            data-package-id="<?= $id ?>">Order Now
          </a>
          <a class="chat pack-chat-btn" href="javascript:;">
              <img class="img-fluid" src="img/pack-img.png" alt="">
          </a>
        </div>
    </div>