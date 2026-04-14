<?php include_once __DIR__ . '/../crm_inc/core/config.php'; ?>
<!DOCTYPE html>
<html>
  <head>
<!-- Facebook Pixel Code -->
		<script>
		!function(f,b,e,v,n,t,s)
		{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
		n.callMethod.apply(n,arguments):n.queue.push(arguments)};
		if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
		n.queue=[];t=b.createElement(e);t.async=!0;
		t.src=v;s=b.getElementsByTagName(e)[0];
		s.parentNode.insertBefore(t,s)}(window, document,'script',
		'https://connect.facebook.net/en_US/fbevents.js');
		fbq('init', '525975047910416');
		fbq('track', 'PageView');
		</script>
		<noscript><img height="1" width="1" style="display:none"
		src="https://www.facebook.com/tr?id=525975047910416&ev=PageView&noscript=1"
		/></noscript>
		<!-- End Facebook Pixel Code --> 
		<script>
		fbq('track', 'Lead');
		</script>
		<!-- Global site tag (gtag.js) - Google Analytics -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=G-CT33601H02"></script>
		<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'G-CT33601H02');
		</script>


<?php
  include __DIR__ . '/include/header.php'
  ?>
    <section class="thankyou_sec">
		<div class="container">
			<div class="main-thankyou">
					<div class="site-header">
						<h1 class="site-header__title" data-lead-id="site-header-title">THANK YOU!</h1>
					</div>

					<div class="row justify-content-center">
						<div class="col-md-12 col-lg-8">
							<div class="main-content">
								<i class="fa fa-check main-content__checkmark" id="checkmark"></i>
								<p class="main-content__body" data-lead-id="main-content-body">Thank you for filling in your information. You have been successfully connected with us. We look forward to doing business with you. One of our account managers will get back to you shortly.</p>
								<p class="main-content__body">Feel free to get in touch with us at any time.</p>
								<p><a href="javascript:;"  class="start_live_chat chat"><i class="chat-icon for-sprite"></i> Start Live Chat</a></p>
							</div>
						</div>
					</div>
			</div>
		</div>
	</section>
	
	 
          <?php
    include __DIR__ . '/include/footer.php'
    ?>