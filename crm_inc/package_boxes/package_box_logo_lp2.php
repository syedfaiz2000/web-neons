
<div class="item" data-package-box>
   <div class="productSku" style="display: none;"><?= $sku ?></div>
   <div class="package-box text-center">
     <div class="pkg-image"></div>
     <h2><?= $title ?></h2>
      <div class="slim-scroll package-content" data-package-scroll>
         <?=$html_description?>
      </div>
     <div class="package-price">
       <h3>
         <sup><?= $currency['symbol'];?></sup><?= Functions::twoDecimalPlaces($price); ?>
       </h3>
     </div>
      <a href="javascript:void(0)" class="defalut-btn order-package"
         data-sku="<?= $sku ?>"
         data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
         data-price="<?= $price ?>"
         data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
         data-title="<?= $title ?>"
         data-package-id="<?= $id ?>">Order Now
      </a>
   </div>
</div>