<div class="boxpackages" data-package-box>
   <div class="packheads">
         <h3 class="montfont"><?= $title ?></h3>
         <p style="display: none;">Ideal for beginners and start-ups</p>
   </div>
   <div class="packdetails">
      <div class="packtitles">
         <div class="fleft">
            <h3 class="opensansfont"><?= $currency['symbol'];?><?= $price; ?>
               <sub class="">60% off</sub>
            </h3>
         </div>
         <div class="fright">
            <h4>WAS
               <b>
               <span class="cutprice"><?= $currency['symbol'];?><?= $cross_price; ?></span>
               </b>
            </h4>
         </div>
      </div>
      <div class="scroll listpacks" data-package-scroll>
         <?=$html_description?>
      </div>
      <div class="botarea-pack">
         <div class="fleft">
            <a class="montfont btn-orders order-package" href="javascript:;" data-sku="<?= $sku ?>"
               data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>" 
               data-price="<?= $price ?>"
               data-price-text="<?= $currency['symbol'];?><?= Functions::twoDecimalPlaces($price); ?>"
               data-title="<?=$title?>" data-package-id="<?= $id ?>">Order Now</a>
         </div>
         <div class="fright">
            <div class="liovechats-bx">
               <a href="javascript:;" title="" onclick="setButtonURL();">
                  <span>Click here to</span>
                  <h5 class="montfont" onclick="setButtonURL();">Live Chat</h5>
               </a>
            </div>
         </div>
      </div>
   </div>
</div>