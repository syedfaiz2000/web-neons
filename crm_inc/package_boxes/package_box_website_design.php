<div data-package-box class="pricing-box  <?= $discount_label != "" ? "popular": "" ?>" data-aos="zoom-in-up">
   <div class="productSku" style="display: none;"><?= $sku ?>
    </div>
                                <div>
                                    <div class="card">
                                        <div class="card-header">
                                            <p class="bestSeller"><?= $title ?></p>
                                            <h4><?= $short_description ?></h4>
                                            <div class="price">
                                                <h2><span><?= $currency['symbol'];?></span><?= ($price); ?></h2>
                                                <h3><span><?= $currency['symbol'];?><?= ($cross_price); ?></span><?= $technical_description ?></h3>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="scroll" data-package-scroll>
                                              <?=$html_description?>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <ul class="list-center">
                                                <li>
                                                  <button class="pkg_btn pink_btn order-package"  data-sku="<?= $sku ?>"
                                                  data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                                                  data-price="<?= $price ?>"
                                                  data-price-text="<?= $currency['symbol'];?><?= ($price); ?>"
                                                  data-title="<?=$title?>"
                                                  data-package-id="<?= $id ?>">Order now</button>
                                                </li>
                                                <li><a target="_blank" href="../packages.php" class="pkg_btn dark_btn">see all packages</a></li>
                                                <li><a class="pkg-cnt" href="javascript:void(0);" class="chatt"><i class="fa fa-comment"></i> Talk To us</a></li>
                                                <li><a class="pkg-cnt" href="tel: <?= SITE_PHONE_NUMBER ?>"><i class="fa fa-phone"></i><?= SITE_PHONE_NUMBER ?></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

</div>