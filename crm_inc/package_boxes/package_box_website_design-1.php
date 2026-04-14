<div data-package-box class="pricing-box  <?= $discount_label != "" ? "popular": "" ?>">
   <div class="productSku" style="display: none;"><?= $sku ?>
    </div>
                                <div class="h-100">
                                    <div class="card">
                                        <div class="card-header">
                                            <p class="bestSeller"><?= $title ?></p>
                                            <h4><?= $short_description ?></h4>
                                            <div class="price">
                                                <h2><span><?= $currency['symbol'];?></span><?= ($price); ?></h2>
                                                <h3><span class="line-thr"><?= $currency['symbol'];?><?= ($cross_price); ?></span><br>
                                                <?= $technical_description ?></h3>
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
                                                  <button class="btn-1 btnc order-package"  data-sku="<?= $sku ?>"
                                                  data-promotion-id="<?= isset($promotion_id) ? $promotion_id : 0 ?>"
                                                  data-price="<?= $price ?>"
                                                  data-price-text="<?= $currency['symbol'];?><?= ($price); ?>"
                                                  data-title="<?=$title?>"
                                                  data-package-id="<?= $id ?>">Order now</button>
                                                </li>
                                                <li><button href="./packages.php" class="btnc btn-2 pkg_btn pkg_btn_bg">see all packages</button></li>
                                                <li><a href="javascript:void(0);" class="chatt pkg_cnt"><i class="call-1 sprite-pkg_chat"></i> Talk To us</a></li>
                                                <li><a class="pkg_cnt" href="tel: <?= SITE_PHONE_NUMBER ?>"><i class="call-2 sprite-pkg_phn"></i><?= SITE_PHONE_NUMBER_TEXT ?></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

</div>