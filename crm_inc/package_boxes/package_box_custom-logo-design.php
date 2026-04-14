    <div class="best_seller_area" data-package-box>
      <div class="productSku" style="display: none;"><?= $sku ?></div>
                  <h2> <?= $title ?></h2>
                  <h4> <?= $short_description ?></h4>
                  <div class="best_price">
                     <span> <small> <?= $currency['symbol']; ?></small><?= $price ?></span> 
                     <span><del><?= $currency['symbol']; ?><?= $cross_price  ?></del> <br><?= $discount_label ?> off!</span>
                  </div>
                   <div data-package-scroll>
                      <div class="bets_seller_list">
                        <?= $html_description ?>
                       </div>
                    </div>

                  <a href="javascript:void(0)" class="seller_order btn-order order-package"
                  data-sku="<?= $sku ?>"
                  data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                  data-price="<?= $price ?>"
                  data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
                  data-title="<?= $title ?>"
                  data-package-id="<?= $id ?>">Order Now</a>



                  <div class="tal_to_us live_chatt">
                    <a class="chat" href="javascript:;">
                      <img class="img-fluid" src="img/chat_or.png" alt="">
                        <span> Talk To Us</span>
                    </a>
                    <a href="tel:<?= SITE_PHONE_NUMBER; ?>">
                        <i class="fas fa-phone-alt"></i>
                        <span> <?= SITE_PHONE_NUMBER_TEXT; ?></span>
                    </a>
                  </div>
              </div>


