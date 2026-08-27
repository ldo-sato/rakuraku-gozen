<?php
//echo $_SERVER['HTTP_REFERER'];
//$referer_check_domain = 'ai-service.jp';
//$referer_check_domain = 'localhost';
$view_error = 0; // 1ならリダイレクト
if(!isset($_GET['wpid'])) { $view_error++; }
if(!isset($_GET['time'])) { $view_error++; }
if(isset($_GET['time']) && is_numeric($_GET['time']) && time() > strtotime( "+2 min", $_GET['time'] )) { $view_error++; }
if($view_error){ //１分以上過ぎていたら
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
<script type="text/javascript">var Kairos3Tracker = "aiservice";</script><script type="text/javascript" charset="utf-8" src="//c.k3r.jp"></script>
<!-- HM TAG -->
<script type="text/javascript">
!function(){var e="59a21381d77be53e9efff29c3872187b",t="b2c5b9fda43513a242b7cf627d7a6e17",n=Date.now().toString();if(!document.cookie.split(";").every((function(e){return-1===e.indexOf("_hmcv_59a21381d77be53e9efff29c3872187b=b2c5b9fda43513a242b7cf627d7a6e17")}))){var c=document.createElement("script");c.type="text/javascript",c.src="https://contents-lb01.hm-f.jp/cv.js?t="+n,c.async=!0,c._hmServer="https://br-a06.hm-f.jp",c._hmCmTagCode=e,c._hmCvTagCode=t,document.head.appendChild(c)}}();
</script>
<!-- HM TAG -->
</body>
</html>
