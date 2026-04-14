 <div class="package_box" data-package-box>
        <div class="pkg_top">
          <div class="pkg_title text-center">
             <div class="productSku" style="display: none;"><?= $sku ?></div>
            <h3><?= $title ?> Package</h3>
          </div>
          <div class="pkg_pricing_area d-flex justify-content-between align-items-center">
            <div class="sale_price">
              <h3><?= $currency['symbol'];?><?=Functions::twoDecimalPlaces ($price); ?></h3>
            </div>
            <div class="cut_price">
              <h4><span><?= $currency['symbol'];?><?=Functions::twoDecimalPlaces ($cross_price);?></span><br>Only</h4>
            </div>
          </div>
          <div class="short_desc text-center">
            <p>Best Value for Money Guaranteed!</p>
          </div>
        </div>
        <div class="pkg_details">
           <div data-package-scroll>
               <?=$html_description?>
           </div>
        </div>
        <div class="pkg_bottom d-flex justify-content-between align-items-center">
          <a href="javascript:void(0)" class="order_btn order-package btn-10"
          data-sku="<?= $sku ?>"
          data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
          data-price="<?= $price ?>"
          data-price-text="<?= $currency['symbol'];?><?= Functions::twoDecimalPlaces($price); ?>"
          data-title="<?=$title?>"
          data-package-id="<?= $id ?>">Buy Now</a>
          <a href="javascript:;" class="chat pkg_chat_btn chatt"><span>Click here to</span><br>Live Chat</a>
        </div>
      </div>