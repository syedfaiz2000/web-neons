<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 price-box-main pricing-box" data-package-box>
  <div class="productSku" style="display: none;"><?= $sku ?></div>
  <ul class="pakslid">
    <li>
      <div class="pack-wrap platinum <?= $discount_label != "" ? "red": "" ?>">
        <div class="hdarea">
          <h4><?= $title ?></h4>
          <h3><?= $short_description ?></h3>
        </div>
        <div class="bdarea">
          <div data-package-scroll>
            <?=$html_description?>
          </div>
        </div>
        <div class="ftarea ftarea4">
          <div class="left-whole">
            <p><del><?= $currency['symbol'];?><?= floor(Functions::twoDecimalPlaces($cross_price)); ?></del></p>
            <h4><strong><?= $currency['symbol'];?></strong><?= floor(Functions::twoDecimalPlaces($price)); ?></h4>
            <p><span class="blac"><?= $technical_description ?></span></p>
          </div>
        </div>
      </div>
      <div class="pkbtn">
        <div class="bub-btn">
          <svg xmlns="http://www.w3.org/2000/svg" version="1.1" class="goo">
            <defs>
              <filter id="goo">
                <feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur" />
                <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="goo" />
                <feComposite in="SourceGraphic" in2="goo"/>
              </filter>
            </defs>
          </svg>
          <span class="button--bubble__container">
          <button class="button button--bubble order-package"
            data-sku="<?= $sku ?>"
            data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
            data-price="<?= $price ?>"
            data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
            data-title="<?= $title ?>"
            data-package-id="<?= $id ?>">Place Order</button>
          <span class="button--bubble__effect-container">
          <span class="circle top-left"></span>
          <span class="circle top-left"></span>
          <span class="circle top-left"></span>
          <span class="button effect-button"></span>
          <span class="circle bottom-right"></span>
          <span class="circle bottom-right"></span>
          <span class="circle bottom-right"></span>
          </span>
          </span>
        </div>
      </div>
    </li>
  </ul>
</div>