<?php include_once __DIR__ . '/../crm_inc/core/config.php'; ?>
<!DOCTYPE html>
<html>
  <head>

<?php include __DIR__ . '/include/header.php'?>

<section class="page-title">
    <div class="container">
        <h1>Thank You</h1>      
    </div>
</section>

<section class="content-seq">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="row" style="display: flex;flex-wrap: wrap;">
                    <div class="col-md-12 form-pay pt ">
                        <div class="row col-xs-offset-2">
                            <div class="col-md-6">
                                <h4>Customer ID:</h4>
                            </div>
                            <div class="col-md-6">
                                <h4><?= getSessionValue('id', 'user_detail') ?></h4>
                            </div>
                        </div>
                        <div class="row col-xs-offset-2">
                            <div class="col-md-6">
                                <h4>Name:</h4>
                            </div>
                            <div class="col-md-6">
                                <h4> <?= getSessionValue('name', 'user_detail') ?></h4>
                            </div>
                        </div>
                        <div class="row col-xs-offset-2">
                            <div class="col-md-6">
                                <h4>Price:</h4>
                            </div>
                            <div class="col-md-6">
                                <h4><?= getSessionValue('priceText', 'package_detail') ?></h4>
                            </div>
                        </div>
                        <div class="row col-xs-offset-2">
                            <div class="col-md-6">
                                <h4>Package Name:</h4>
                            </div>
                            <div class="col-md-6">
                                <h4><?= getSessionValue('title', 'package_detail') ?></h4>
                            </div>
                        </div>
                        <p class="text-center"><b>*You will shortly receive a call from our creative manager for a quick review of your order.</b>   </p>
                    </div>
                   
                </div>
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

<?php
session_destroy();
?>