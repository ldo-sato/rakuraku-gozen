<?php
//echo $_SERVER['HTTP_REFERER'];
//$referer_check_domain = 'ai-service.jp';
//$referer_check_domain = 'localhost';
if( isset($_GET['page']) && isset($_GET['time']) && is_numeric($_GET['time']) && time() > strtotime( "+2 min", $_GET['time'] ) ){ //１分以上過ぎていたら
//if(!isset($_SERVER['HTTP_REFERER']) || strpos($_SERVER['HTTP_REFERER'],$referer_check_domain) === false){ //リファラがない、またはリファラにai-service.jpが含まれない場合
    // フォームページのドメインとこのファイルのドメインが一致しません
    header('Location: https://ai-service.jp/rakuraku-gozen/');
    exit();
}
define('INDEX', 0);
define('PAGE', 'contact');
define('CONFIRM', 0);
include_once('../function.php');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ダウンロードありがとうございました。 - 高齢者施設向け完全調理済み食材 らくらく御膳</title>
<meta name="description" content="" />
<meta name="keywords" content="" />
<link rel="stylesheet" id="font-awesome-css"  href="<?php bloginfo('url'); ?>/font-awesome-4.3.0/css/font-awesome.min.css" type="text/css" media="all" />
<link href="<?php bloginfo('url'); ?>/css/style.css" rel="stylesheet" type="text/css" />
<script src="<?php bloginfo('url'); ?>/_js/ga.js" type="text/javascript"></script>
<!-- Global site tag (gtag.js) - Google AdWords: 973663232 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-973663232"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-973663232');
  gtag('config', 'G-3TEGFSNK31');
</script>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-P3XFNG8');</script>
<!-- End Google Tag Manager -->
<script async src="https://s.yimg.jp/images/listing/tool/cv/ytag.js"></script>
<script>
window.yjDataLayer = window.yjDataLayer || [];
function ytag() { yjDataLayer.push(arguments); }
ytag({"type":"ycl_cookie", "config":{"ycl_use_non_cookie_storage":true}});
</script>
<?php if(isset($_GET['page']) && $_GET['page'] == 'entry-sample' && isset($_GET['time'])): ?>
<!-- Event snippet for 無料試食の申込submit (らくらく御膳) conversion page -->
<script>
  gtag('event', 'conversion', {'send_to': 'AW-973663232/aLCRCJ_Lq3oQgNij0AM'});
</script>
<!-- Yahoo Code for your Conversion Page -->
<script async>
ytag({
  "type": "yss_conversion",
  "config": {
    "yahoo_conversion_id": "1000115327",
    "yahoo_conversion_label": "satTCMnWr34Q6saszQM",
    "yahoo_conversion_value": "50000"
  }
});
</script>
<?php endif; ?>
<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body class="page-home">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P3XFNG8"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div id="page">
<?php include('../header.php'); ?>
<div id="content-header" style="background-image: url(../img/page_title/wp.jpg);">
	<div class="container">
		<h1 class="heading">お役立ち資料ダウンロード</h1>
	</div>
</div>
<div class="thanks-container content-content">
	<div class="container">
		<h2 class="heading-level-2">ダウンロードありがとうございました。</h2>
		<p>ご入力いただいたメールアドレス宛に、資料ダウンロードのURLを送付しております。<br>ご確認くださいますようお願いいたします。</p>
	</div>
</div>
<?php include('../footer.php'); ?>
</div><!-- #page -->
<div id="back-top"><a href="#page"><span class="fa fa-angle-up"></span></a></div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.smoothScroll.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.scrolldepth.min.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.rakuraku-gozen.js" type="text/javascript"></script>
<script src="//sitest.jp/tracking/sitest_js?p=5d75a01fd924d" async></script>
<script type="text/javascript">var Kairos3Tracker = "aiservice";</script><script type="text/javascript" charset="utf-8" src="//c.k3r.jp"></script>
<?php if(isset($_GET['page']) && $_GET['page'] == 'entry-sample'): ?>
<!-- rentracks tag -->
<script type="text/javascript">
(function(){
function loadScriptRTCV(callback){
var script = document.createElement('script');
script.type = 'text/javascript';
script.src = 'https://www.rentracks.jp/js/itp/rt.track.js?t=' + (new Date()).getTime();
if ( script.readyState ) {
script.onreadystatechange = function() {
if ( script.readyState === 'loaded' || script.readyState === 'complete' ) {
script.onreadystatechange = null;
callback();
};
};
} else {
script.onload = function() {
callback();
};
};
document.getElementsByTagName('head')[0].appendChild(script);
}

loadScriptRTCV(function(){
_rt.sid = 6243;
_rt.pid = 8988;
_rt.price = 0;
_rt.reward = -1;
_rt.cname = '';
_rt.ctel = '';
_rt.cemail = '';
_rt.cinfo = 'lp';
rt_tracktag();
});
}(function(){}));
</script>
<?php endif; ?>
<!-- HM TAG -->
<script type="text/javascript">
!function(){var t=Date.now().toString();if(/[?&]hm_ct=59a21381d77be53e9efff29c3872187b/.test(location.search)){var e=document.createElement("script");e.type="text/javascript",e.src="https://contents-lb01.hm-f.jp/common_tag.js?t="+t,e.async=!0,document.head.appendChild(e)}}();</script>
<script type="module">
import haihaiInquiryPopupClient from 'https://form-gw.hm-f.jp/js/haihai.inquiry_popup.client.js';haihaiInquiryPopupClient.create({baseUrl:"https://form-gw.hm-f.jp", commonTagCode:"59a21381d77be53e9efff29c3872187b"});</script>
<!-- HM TAG -->
</body>
</html>
