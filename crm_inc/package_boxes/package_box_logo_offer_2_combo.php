 <section class="mid-banner sec-padding-60 " data-package-box>
  <div class="productSku" style="display: none;"><?= $sku ?>
</div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="banner-main text-center">
                        <div class="col-lg-12">
                            <h1><?= $title ?></h1>
                            <p><?= $short_description ?></p>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-lg-12 text-left">
                            <div class="midbanner-text midbrand">
                                <div class="col-lg-12">
                                    <div class="listsss brand-listsss" data-package-scroll>
                                      <?=$html_description?>
                                    </div>
                                </div>
                                <div class="off-percent">
                                    <del><?= $currency['symbol'];?><?= floor(Functions::twoDecimalPlaces($cross_price)); ?></del>
                                    <h1><span class="dollar"><?= $currency['symbol'];?></span><?= floor(Functions::twoDecimalPlaces($price)); ?></h1>
                                    <span class="subh"><?= $discount_label != "" ? $discount_label: "" ?></span>
                                    <div class="bub-btn brandpackage">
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
                                <button class="button button--bubble largefont order-package"
                                data-sku="<?= $sku ?>"
       data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
       data-price="<?= $price ?>"
       data-price-text="<?= $currency['symbol']; ?><?= Functions::twoDecimalPlaces($price); ?>"
       data-title="<?= $title ?>"
       data-package-id="<?= $id ?>">
                                Place Your Order
                                </button>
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


 


  