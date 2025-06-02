<?php
define('INDEX', 1);
define('PAGE', 'home');
include_once('function.php');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>高齢者施設向け完全調理済み食材 らくらく御膳</title>
<meta name="description" content="" />
<meta name="keywords" content="" />
<link rel="stylesheet" id="font-awesome-css"  href="<?php bloginfo('url'); ?>/font-awesome-4.3.0/css/font-awesome.min.css" type="text/css" media="all" />
<link href="<?php bloginfo('url'); ?>/css/style.css?ver=20171124" rel="stylesheet" type="text/css" />
<script src="<?php bloginfo('url'); ?>/_js/ga.js" type="text/javascript"></script>

<!-- Global site tag (gtag.js) - Google AdWords: 973663232 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-973663232"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-973663232');
</script>

<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
<?php if(!isset($_SERVER['HTTP_REFERER']) || (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'],'rakuraku-gozen') === false && strpos($_SERVER['HTTP_REFERER'],'ai-service') === false)): ?>
<style>
	#primary-nav { display: none; }
</style>
<?php endif; ?>
<style>
.btn.btn-default {
	position: relative;
	margin-top: 25px;
	box-shadow: 0 5px 0 rgba(0,0,0,.2);
}
.btn.btn-default:after {
	position: absolute;
	top: -25px;
	left: 0;
	width: 100%;
	text-align: center;
	font-size: 15px;
	content: "＼ クリック ／";
	color: #F34C83;
	letter-spacing: 2px;
	font-weight: bold;
}
</style>
</head>
<body class="page-home">
<div id="page">
<div id="home-reason" class="content-content" style="border-bottom:0;">
	<div class="container" style="min-width: 1170px;">
		<div class="reason-more clearfix">
			<div class="reason-more-item">
				<div class="inner">
					<small>安心の理由１．</small>
					<h3 class="reason-more-heading">国内工場をもつ、製造メーカー</h3>
					<div class="body">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_1.jpg" alt="" class="img-responsive centerblock"></figure>
						<div class="text">国内の自社工場だから安全で安心です。HACCP認定。</div>
					</div>
				</div>
			</div>
			<div class="reason-more-item">
				<div class="inner">
					<small>安心の理由２．</small>
					<h3 class="reason-more-heading">最新機器でつくる冷凍食品</h3>
					<div class="body">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_2.jpg" alt="" class="img-responsive centerblock"></figure>
						<div class="text">特殊設備で真空調理をおこなうことにより味が浸透し、柔らかく加工。</div>
					</div>
				</div>
			</div>
			<div class="reason-more-item">
				<div class="inner">
					<small>安心の理由３．</small>
					<h3 class="reason-more-heading">真空調理で理想的な調理を</h3>
					<div class="body">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_3.jpg" alt="" class="img-responsive centerblock"></figure>
						<div class="text">真空調理で、現場調理と比較して、塩分約20～40％減。</div>
					</div>
				</div>
			</div>
			<div class="reason-more-item">
				<div class="inner">
					<small>安心の理由４．</small>
					<h3 class="reason-more-heading">病院施設で培ったノウハウ</h3>
					<div class="body">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_4.jpg" alt="" class="img-responsive centerblock"></figure>
						<div class="text">病院施設における食事サービス業務で培った独自のノウハウを導入。</div>
					</div>
				</div>
			</div>
			<div class="reason-more-item">
				<div class="inner">
					<small>サービス１．</small>
					<h3 class="reason-more-heading">冷凍庫無償リース</h3>
					<div class="body">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_10.jpg" alt="" class="img-responsive centerblock"></figure>
						<div class="text">冷凍庫の所有なし、小さなものしか無い場合にご利用ください。</div>
					</div>
				</div>
			</div>
			<div class="reason-more-item">
				<div class="inner">
					<small>サービス２．</small>
					<h3 class="reason-more-heading">トッピングと汁具材もあります</h3>
					<div class="body">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_11.jpg" alt="" class="img-responsive centerblock"></figure>
						<div class="text">具材を使うことで、料理のバリエーションが多彩に。</div>
					</div>
				</div>
			</div>
			<div class="reason-more-item">
				<div class="inner">
					<small>サービス３．</small>
					<h3 class="reason-more-heading">多彩な行事食とOEM製造</h3>
					<div class="body">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_12.jpg" alt="" class="img-responsive centerblock"></figure>
						<div class="text">利用者に飽きないように多彩な行事食をご用意。</div>
					</div>
				</div>
			</div>
			<div class="reason-more-item">
				<div class="inner">
					<small>サービス４．</small>
					<h3 class="reason-more-heading">献立のカスタマイズも可能</h3>
					<div class="body">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_9.jpg" alt="" class="img-responsive centerblock"></figure>
						<div class="text">製造メーカーならではの、ご対応を致します。</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
</div><!-- #page -->
<div id="back-top"><a href="#page"><span class="fa fa-angle-up"></span></a></div>
<script src="<?php bloginfo('url'); ?>/js/jquery.min.js"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.smoothScroll.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.scrolldepth.ldo.min.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.rakuraku-gozen.js" type="text/javascript"></script>
<!-- Yahoo Code for your Target List -->
<script type="text/javascript">
/* <![CDATA[ */
var yahoo_ss_retargeting_id = 1000115327;
var yahoo_sstag_custom_params = window.yahoo_sstag_params;
var yahoo_ss_retargeting = true;
/* ]]> */
</script>
<script type="text/javascript" src="https://s.yimg.jp/images/listing/tool/cv/conversion.js">
</script>
<noscript>
<div style="display:inline;">
<img height="1" width="1" style="border-style:none;" alt="" src="https://b97.yahoo.co.jp/pagead/conversion/1000115327/?guid=ON&script=0&disvt=false"/>
</div>
</noscript>
</body>
</html>