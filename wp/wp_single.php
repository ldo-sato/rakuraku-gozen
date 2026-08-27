<?php
if(!(isset($_REQUEST['wpid']))) {
	header('Location: https://ai-service.jp/rakuraku-gozen/wp/');
    exit();
}
define('INDEX', 0);
define('PAGE', 'wp_menu');
define('ACTION', 'wp_single.php');
include_once('../function.php');
$rows = get_wpdata();
$row = array();
$empty = 1;
foreach($rows as $row){
	if($row['id'] == $_REQUEST['wpid']) {
		$empty = 0;
		break;
	}
}
if($empty) {
	header('Location: https://ai-service.jp/rakuraku-gozen/wp/');
    exit();
}
define('WPID', $row['id']);
define('WPNAME', $row['タイトル']);
define('WPURL', $row['ダウンロードURL']);
include_once('./wp_form-header.php');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>お役立ち資料【<?php echo WPNAME; ?>】ダウンロード - 高齢者施設向け完全調理済み食材 らくらく御膳</title>
<meta name="description" content="" />
<meta name="keywords" content="" />
<link rel="stylesheet" id="font-awesome-css"  href="<?php bloginfo('url'); ?>/font-awesome-4.3.0/css/font-awesome.min.css" type="text/css" media="all" />
<link href="<?php bloginfo('url'); ?>/css/style.css?1102" rel="stylesheet" type="text/css" />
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
<body class="page-entry-sample">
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
<div class="form-container content-content">
	<div class="container">
		<div class="h2 heading-level-2" id="anchor-form"><?php echo WPNAME; ?>ダウンロード</div>
			<div class="row">
				<div class="col-sm-4">
					<figure>
						<img src="<?php echo $row['画像URL']; ?>" alt="<?php echo WPNAME; ?>" class="img-responsive center-block">
					</figure>
					<p style="margin-top:.8em;"><?php echo $row['内容']; ?></p>
				</div>
<?php if(CONFIRM == 0): ?>
		<?php if(isset($_POST['modi'])): ?><script>location.hash='anchor-form';</script><?php endif; ?>
<?php endif; ?>
				<div class="col-sm-8">
<?php include('./wp_form.php'); ?>
				</div>
			</div>
	</div>
</div>
<?php include('../footer.php'); ?>
</div><!-- #page -->
<div id="back-top"><a href="#page"><span class="fa fa-angle-up"></span></a></div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.smoothScroll.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.scrolldepth.min.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.rakuraku-gozen.js" type="text/javascript"></script>
<?php include('../form-js.php'); ?>
<script src="//sitest.jp/tracking/sitest_js?p=5d75a01fd924d" async></script>
<script type="text/javascript">var Kairos3Tracker = "aiservice";</script><script type="text/javascript" charset="utf-8" src="//c.k3r.jp"></script>
<!-- HM TAG -->
<script type="text/javascript">
!function(){var t=Date.now().toString();if(/[?&]hm_ct=59a21381d77be53e9efff29c3872187b/.test(location.search)){var e=document.createElement("script");e.type="text/javascript",e.src="https://contents-lb01.hm-f.jp/common_tag.js?t="+t,e.async=!0,document.head.appendChild(e)}}();</script>
<script type="module">
import haihaiInquiryPopupClient from 'https://form-gw.hm-f.jp/js/haihai.inquiry_popup.client.js';haihaiInquiryPopupClient.create({baseUrl:"https://form-gw.hm-f.jp", commonTagCode:"59a21381d77be53e9efff29c3872187b"});</script>
<!-- HM TAG -->
 <!-- HM TAG -->
<script type="text/javascript">
!function(t){var e="59a21381d77be53e9efff29c3872187b";if(t.cookie.split(";").some((function(t){var r=t.trim().split("=");return"_hmcc_"===r[0].substring(0,6)&&r[1]===e}))){var r=t.createElement("script");r.type="text/javascript",r.src="https://contents-lb01.hm-f.jp/pv.js?t="+Date.now(),r.async=!0,r._hmPvTagInfo={server:"https://br-a06.hm-f.jp",cm:e,pv:"932838617690a992ff2cc71.04345167"},t.head.appendChild(r)}}(document);</script>
<!-- HM TAG -->
</body>
</html>
