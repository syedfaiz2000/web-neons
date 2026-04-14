
            <div class="package-box" data-package-box>
              <div class="productSku" style="display: none;"><?= $sku ?></div>
              <div class="pkg-pricing">
                <div class="pkg-top">
                  <div class="row">
                    <div class="col-md-6 col-sm-4 col-4">
                      <div class="price-area">
                        <div class="sale-price">
                          <h4>50% OFF <span class="cross-price"><?= $currency['symbol']; ?><?= $cross_price ?></span></h4>
                        </div>
                        <div class="discount-price">
                          <h3><?= $currency['symbol']; ?><?= $price ?></h3>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-sm-8 col-8">
                      <div class="pkg-hd">
                        <div class="pkg-title">
                          <h3><?= $title ?><br> Package</h3>
                        </div>
                        <div class="offer-txt">
                          <h5><span>50% Off</span> Limited Time Offer</h5>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="pkg-bottom">
                <div class="pkg-detail" data-package-scroll>
                  <?= $html_description ?>
                </div>
                <div class="pricing-btns">
                  <div class="pkg-btn">
                    <button href="javascript:void(0)" class="order-package"
                       data-sku="<?= $sku ?>"
                       data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                       data-price="<?= $price ?>"
                       data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
                       data-title="<?= $title ?>"
                       data-package-id="<?= $id ?>">Order Now</button>
                  </div>
                  <div class="chat-btn">
                    <a href="javascript:;" class="chatt">
                      <h4>Click here to <i class="fa fa-comment"></i><span>Live Chat</span></h4>
                    </a>
                  </div>
                </div>
              </div>
            </div>