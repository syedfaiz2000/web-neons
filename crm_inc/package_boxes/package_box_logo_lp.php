<div class="packg-inner-cont" data-package-box>
<div class="productSku" style="display: none;"><?= $sku ?></div>
                        <h4 class="title"><?= $title ?></h4>
                        <div class="slim-scroll" data-package-scroll>
                        <?=$html_description?>
                        </div>
                        
                        <h4 class="mb-4"><sup><?= $currency['symbol'];?></sup><?= Functions::twoDecimalPlaces($price); ?></h4>
                        <div class="packgs-btns text-center d-flex flex-row">
                           <a href="javascript:void(0)" class="order-package btn-1 text-uppercase mr-2"
                              data-sku="<?= $sku ?>"
                              data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                              data-price="<?= $price ?>"
                              data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
                              data-title="<?= $title ?>"
                              data-package-id="<?= $id ?>">Order Now</a>
                           <a href="#" class="btn-1 text-uppercase chat">Live chat</a>
                        </div>
                     </div>