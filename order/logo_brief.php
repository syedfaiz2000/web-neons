<?php include_once __DIR__ . '/../crm_inc/core/config.php'; ?>
<!DOCTYPE html>
<html>
  <head>
  <!-- Event snippet for Sign-up-updated 2021 J conversion page -->
  <script>
		gtag('event', 'conversion', {'send_to': 'AW-695446714/PYmvCMyuwfQBELrZzssC'});
		</script>
<?php
  include __DIR__ . '/include/header.php'
  ?>

  <!-- Event snippet for Sign-up-Creative Design conversion page -->
<script>
  gtag('event', 'conversion', {'send_to': 'AW-665467300/E1UeCPGJz5IDEKTzqL0C'});
</script>
<style>
    section.steps-seq ul li.first:after {
        background: linear-gradient(to right, #f70343, rgba(106, 29, 109, 0.8));
        color: #fff;
        text-align: center;
    }
</style>

<section class="page-title">
    <div class="container">
        <h1>Let's Get Started with Your Project</h1>
        <p>Please Provide the information requested below.</p>
    </div>
</section>

<section class="steps-seq">
    <div class="container">
        <ul id="progressbar">
            <li><h4>Step</h4></li>
            <li class="active"><h4>Step</h4></li>
            <li><h4>Step</h4></li>
        </ul>
    </div>
</section>


<section class="content-seq">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="row" style="display: flex;flex-wrap: wrap;">
                    <div class="col-md-12">
                        <form id="briefForm" method="post" enctype="multipart/form-data" action="javascript:void(0)">
                            <input type="hidden" class="form-control" name="orders_meta[customer_name]"
                                   value="<?= getSessionValue('name', 'user_detail') ?>">
                            <input type="hidden" class="form-control" name="orders_meta[customer_email]"
                                   value="<?= getSessionValue('email', 'user_detail') ?>">
                            <input type="hidden" class="form-control" name="orders_meta[customer_phone]"
                                   value="<?= getSessionValue('phone', 'user_detail') ?>">

                            <input type="hidden" value="logoBriefForm" name="orders_meta[form_id]">
                            <input type="hidden" value="Logo Brief" name="orders_meta[form_name]">
                            <div class="col-md-12 form-sec step-1-form logo-brief-form">
                                <h4 style="margin-bottom: 30px">Logo Brief</h4>
                                <ul>
                                    <li>
                                        <label>Nature of the business?<span class="req-field-star">*</span></label>
                                        <input type="text" name="orders_meta[logo_info]" placeholder="" class="required">
                                    </li>
                                    <!-- <li>
                                        <label>Select type(s) of how your logo should look?</label>
                                        <div class="select-logo">
                                            <input type="hidden" name="orders_meta[selected_logo]" id="logoSelect" value="">

                                            <ul class="list-inline">
                                                <li><i><img selected="0" class="bordr" src="img/breiflogo/sony-e-log.jpg"
                                                            width="151" height="151" alt=""></i>
                                                    <p>high-tech</p>
                                                </li>
                                                <li><i><img selected="0" class="bordr" src="img/breiflogo/anderoid-pic.jpg"
                                                            width="151" height="151" alt=""></i>
                                                    <p>minimalist</p>
                                                </li>
                                                <li><i><img selected="0" class="bordr" src="img/breiflogo/cola-pic.jpg"
                                                            width="151" height="151" alt=""></i>
                                                    <p>typography</p>
                                                </li>
                                                <li><i><img selected="0" class="bordr" src="img/breiflogo/mico-pic.jpg"
                                                            width="151" height="151" alt=""></i>
                                                    <p>corporate</p>
                                                </li>
                                                <li><i><img selected="0" class="bordr" src="img/breiflogo/kfc-log.jpg"
                                                            width="151" height="151" alt=""></i>
                                                    <p>illustrative</p>
                                                </li>
                                                <li><i><img selected="0" class="bordr" src="img/breiflogo/gn-lo.jpg"
                                                            width="151" height="151" alt=""></i>
                                                    <p>initials</p>
                                                </li>
                                                <li><i><img selected="0" class="bordr" src="img/breiflogo/fanta-log.jpg"
                                                            width="151" height="151" alt=""></i>
                                                    <p>fun</p>
                                                </li>
                                                <li><i><img selected="0" class="bordr" src="img/breiflogo/egale-log.jpg"
                                                            width="151" height="151" alt=""></i>
                                                    <p>sporty</p>
                                                </li>
                                                <li><i><img selected="0" class="bordr" src="img/breiflogo/porch-log.jpg"
                                                            width="151" height="151" alt=""></i>
                                                    <p>shield</p>
                                                </li>
                                            </ul>
                                        </div>
                                    </li> -->
                                    <li>
                                        <label>Name appearing on the logo ?<span class="req-field-star">*</span></label>
                                        <input type="text" placeholder="" class="required" required name="orders_meta[logo_appearance]"
                                               required="">
                                    </li>
                                    <li>
                                        <label>Any tagline or slogan?</label>
                                        <input type="text" name="orders_meta[slogan_tagline]" placeholder="">
                                    </li>
                                    <li>
                                        <label>Any ideas about your logo or you are open to some fresh ideas?</label>
                                        <input type="text" name="orders_meta[logo_ideas]" placeholder="">
                                    </li>
                                    
                                    <li>
                                        <label>Any color preferences?</label>
                                        <input type="text" name="orders_meta[color_prefrance]" placeholder="">
                                    </li>
                                    <li>
                                         <label>Upload your references if any!</label>
                                        <div class="file-upload-wrapper">
                                            <input type="file" name="resumeFile" id="resumeFile" class="big-input" data-validation="required">
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-12 form-sec ">
                                <ul>
                                    <li class="submit-btn">
                                        <div id="formResult"></div>
                                        <button type="submit" class="btn btn-red a-btn" id="briefFormBtn"
                                                >Continue
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col-lg-3 sidebar">
                <h2><span>Need</span> Assistance?</h2>
                <ul>
                    <li>
                        <a href="tal:<?= SITE_PHONE_NUMBER_TEXT ?>">
                            <i class="fa fa-phone" aria-hidden="true"></i>
                            <span>Toll Free:</span> <?= SITE_PHONE_NUMBER_TEXT ?> 
                        </a>
                    </li>
                    <li>
                        <a href="javascript:;" class="chat">
                        <i class="fa fa-comments" aria-hidden="true"></i>
                        <span>Live Chat:</span>with our design expert</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=dcb9c443-bca0-4f5b-94c0-6f44d6636841">
    </script>
    <script type="text/javascript">
        window._mfq = window._mfq || [];
        (function () {
            var mf = document.createElement("script");
            mf.type = "text/javascript";
            mf.defer = true;
            mf.src = "//cdn.mouseflow.com/projects/b5ae08a8-e993-45dd-b425-09a1107f6907.js";
            document.getElementsByTagName("head")[0].appendChild(mf);
        })();

    </script>
    <script>
        $('.chat, .live_chatt, .chatt').click(function () {
            $zopim.livechat.window.toggle();
            return false;
        });
        console.log('chat fixed')

    </script>
<?php include __DIR__ . '/include/footer.php'?>
<?php include __DIR__ . '/../crm_inc/brief-setup.php'; ?>