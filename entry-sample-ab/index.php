<?php
define('INDEX', 0);
define('PAGE', 'entry-sample');
include_once('../function.php');
include_once('../form-header.php');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>無料試食のお申し込み - 高齢者施設向け完全調理済み食材 らくらく御膳</title>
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
</script>
<script id="_bownow_ts">
var _bownow_ts = document.createElement('script');
_bownow_ts.charset = 'utf-8';
_bownow_ts.src = 'https://contents.bownow.jp/js/UTC_c0176441e52b46395bb8/trace.js';
document.getElementsByTagName('head')[0].appendChild(_bownow_ts);
</script>
<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body class="page-entry-sample">
<div id="page">
<?php include('../header.php'); ?>
<div id="content-header" style="background-image: url(../img/page_title/entry-sample.jpg);">
	<div class="container">
		<h1 class="heading">無料試食のお申し込み</h1>
	</div>
</div>
<div class="form-container content-content">
	<div class="container">
<?php if(CONFIRM == 0): ?>
		<div class="contact-header">
			<div class="sample-lead">
				<div class="sample-lead-image">
					<img src="<?php bloginfo('url'); ?>/img/cta2.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block" />
				</div>
				<div class="sample-lead-text">
					<div class="h2 heading-level-2">らくらく御膳の「調理の簡便さ」、「料理の味」をお試しください！</div>
					<p>お申し込み頂ければ、サンプルとして<strong>昼食献立６人分</strong>の実際の冷凍パックを全国に配送いたします。<br>
					らくらく御膳の調理の簡便さ、料理の味を是非ご確認ください。<br>
					無料試食のお申し込みは常時受け付けておりますので、どうぞお気軽にお申し込み下さい。 </br>
					※お問い合わせいただいて、２営業日以内に発送いたします。
					</p>
				</div>
			</div>
		</div>
		<div class="contact-benefit">
			<div class="row">
				<div class="col-sm-4">
					<img src="<?php bloginfo('url'); ?>/img/home/07.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block" />
					<p style="margin-top:10px;line-height: 1.2;">３ステップで料理が完成！<br>らくらく調理が体験できます。</p>
				</div>
				<div class="col-sm-4">
					<img src="<?php bloginfo('url'); ?>/img/home/09.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block" />
					<p style="margin-top:10px;line-height: 1.2;">味に絶対の自信あり！<br>その美味しさを確認できます。</p>
				</div>
				<div class="col-sm-4">
					<img src="<?php bloginfo('url'); ?>/img/image/7097416.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block" />
					<p style="margin-top:10px;line-height: 1.2;">利用者を交えて試食会ができます！<br>6人分の献立で貴重な意見交換。</p>
				</div>
			</div>
			<div class="foods-wrap">
				<div class="title">
					お届けするのは人気の３品を６人分！
				</div>
				<div class="row">
					<div class="col-sm-4">
						<img src="<?php bloginfo('url'); ?>/img/entry_sample_f1.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block" />
						<p style="margin-top:10px;line-height: 1.2;"><small>減塩だけど、しっかり味つき</small>サバの煮付け</p>
					</div>
					<div class="col-sm-4">
						<img src="<?php bloginfo('url'); ?>/img/entry_sample_f2.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block" />
						<p style="margin-top:10px;line-height: 1.2;"><small>ふっくらとダシの旨味を閉じ込めた</small>かんもの含め煮</p>
					</div>
					<div class="col-sm-4">
						<img src="<?php bloginfo('url'); ?>/img/entry_sample_f3.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block" />
						<p style="margin-top:10px;line-height: 1.2;"><small>食欲そそる豊かな彩り</small>三色和え</p>
					</div>
				</div>				
			</div>		
	      <div class="voice-wrap">
	      	<div class="voice-title">無料試食でたくさんの嬉しい声をいただいています。</div>
      		<ul>
      			<li>「サバの味噌煮が美味だった。実際に湯煎の作業確認などができた。簡単でした。」</li>
      			<li>「がんも含め煮や三食和え、冷凍とは思えない味や色でした。」</li>
      			<li>「どの料理も味がしっかり感じられました。」</li>
      		</ul>
      		<div class="image"><img src="<?php bloginfo('url'); ?>/img/cta_voice_paper.png" alt="お客様の声" class="img-responsive center-block"></div>
      		<div class="clearfix"></div>
	      </div>
			<div class="result">
				1日７万食、月に２００万食を全国に供給中！
				<small>＜令和元年、岡山県に新工場を開設。供給量アップでより多くの皆さまにご提供できます＞</small>
			</div>
		</div>
		<div class="h2 heading-level-2">お電話でのお申し込み</div>
	<?php include('../contact-tel.php'); ?>
		<div class="h2 heading-level-2">フォームでのお申し込み</div>
<?php endif; ?>
<?php include('../form.php'); ?>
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
<!-- Yahoo Code for your Conversion Page -->
<script type="text/javascript">
    /* <![CDATA[ */
    var yahoo_conversion_id = 1000115327;
    var yahoo_conversion_label = "8hLSCMbyq3MQ6saszQM";
    var yahoo_conversion_value = 500;
    /* ]]> */
</script>
<script type="text/javascript" src="//s.yimg.jp/images/listing/tool/cv/conversion.js">
</script>
<noscript>
    <div style="display:inline;">
        <img height="1" width="1" style="border-style:none;" alt="" src="//b91.yahoo.co.jp/pagead/conversion/1000115327/?value=500&label=8hLSCMbyq3MQ6saszQM&guid=ON&script=0&disvt=true"/>
    </div>
</noscript>
</body>
</html>
