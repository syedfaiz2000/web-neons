      <section class="det-packages">
         <div class="container">
            <div class="sechead">
               <h3 class="montfont">Affordable Packages Crafted As Per The Needs Of Your Business</h3>
               <p><?= SITE_NAME_TEXT_1 ?> helps you with design solutions, branding solutions, social media solutions and a whole host of creative
                  design ideas. 
               </p>
            </div>
            <div class="packages-wrapper">
               <?php
                    $categoriesPackages = getCategoriesPackages();
                    if (count($categoriesPackages)) { ?>
                        <ul class="nav nav-tabs">
                            <?php foreach ($categoriesPackages as $index => $categoryPackage) { ?>
                            <li class="<?= $index == 0 ? 'active' : '' ?>">
                                <a data-toggle="tab"  href="#pack<?= $index?>"><?= $categoryPackage['name'] ?></a>
                            </li>
                            <?php } ?>
                        </ul>
             
               <div class="tab-content">
               <?php foreach ($categoriesPackages as $index => $categoryPackage) { ?>
                  <div id="pack<?= $index?>" class="fade tab-pane <?= $index == 0 ? 'active in' : '' ?>" >
                  <div class="row responsive-slider">
                  <?php if (count($categoryPackage['packages'])) { ?>
                     <?php foreach ($categoryPackage['packages'] as $package) { ?>
                           <?php if (!$package['is_advance']) { ?>
                              <div class="col-lg-3">
                                 <?= generatePackageBox('package_box_revamp',$package) ?>
                              </div>
                           <?php } ?>
                     <?php } ?>
                  <?php } ?>
                  </div>
                     
                     
                  </div>
                  <?php } ?>
               </div>
               <?php } ?>              
               <div class="row packagesall">
                  <div class="col-md-12 portfolio-mmbx">
                     <div class="leftcont-ban">
                        <a class="montfont" href="packages.php" title="">View All Packages
                        <i class="sprite btnarow"></i>
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>