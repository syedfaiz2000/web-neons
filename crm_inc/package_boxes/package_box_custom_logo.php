    <div class="best_seller_area" data-package-box>
      <div class="productSku" style="display: none;"><?= $sku ?></div>
                  <h2> <?= $title ?></h2>
                  <h4> <?= $short_description ?></h4>
                  <div class="best_price">
                     <span><?= $currency['symbol']; ?><?= $price ?></span> 
                     <span><del><?= $currency['symbol']; ?><?= $cross_price  ?></del> <br><?= $discount_label ?> off!</span>
                  </div>
                   <div data-package-scroll>
                       <?= $html_description ?>
                    </div>

                  <a href="javascript:void(0)" class="seller_order btn-order order-package"
       data-sku="<?= $sku ?>"
       data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
       data-price="<?= $price ?>"
       data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
       data-title="<?= $title ?>"
       data-package-id="<?= $id ?>">Order Now</a>



                  <div class="tal_to_us live_chatt">
                    <a href="javascript:;">
                      <i class="sprite sprite-chat"></i>
                        <span> Talk To Us</span>
                    </a>
                    <a href="tel:<?= SITE_PHONE_NUMBER; ?>">
                        <img class="img-fluid" src="img/cell.png" alt="">
                        <span> <?= SITE_PHONE_NUMBER_TEXT; ?></span>
                    </a>
                  </div>
              </div>



                <!-- <div class="best_seller_area" data-package-box>
      <div class="productSku" style="display: none;"><?= $sku ?></div>
                  <h2> <?= $title ?></h2>
                  <h4>Smart design Solution</h4>
                  <div class="best_price">
                     <span>$39</span> 
                     <span><del>$195</del> <br>80% off!</span>
                  </div>
                  <ul class="bets_seller_list">
                    <li></li>
                    <li>3 Custom Logo Design Concepts</li>
                    <li>1 Dedicated Designer</li>
                    <li>4 Revisions</li>
                    <li>Get initial sample within 48 hours</li>
                    <li>Get initial sample within 48 hours</li>
                    <li>Get initial sample within 48 hours</li>
                    <li>All Final Files Format (AI, PSD, EPS, PNG, GIF, JPG, PDF)</li>
                  </ul>
                  <a class="seller_order" href="#">oder now</a>
                  <div class="tal_to_us ">
                    <a href="#">
                        <img class="img-fluid" src="img/chat.png" alt="">
                        <span> Talk To Us</span>
                    </a>
                    <a href="#">
                        <img class="img-fluid" src="img/cell.png" alt="">
                        <span> Talk To Us</span>
                    </a>
                </div> -->