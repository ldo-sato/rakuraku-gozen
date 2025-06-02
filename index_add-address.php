<?php
define('INDEX', 1);
define('PAGE', 'home');
include_once('function.php');

$referer_css = '';
if(!isset($_SERVER['HTTP_REFERER']) || (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'],'rakuraku-gozen') === false && strpos($_SERVER['HTTP_REFERER'],'ai-service') === false)) {
	$referer_css = ' no-referer';
}

$type_name = (isset($_GET['type']) && $_GET['type'] == 'tokuyo' ) ? '特養' : '高齢者施設';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if(isset($_GET['type']) && $_GET['type'] == 'tokuyo' ): ?>
<title>特別養護老人ホームの食事 配食・宅配サービス - 特養向け完全調理済み冷凍食材 らくらく御膳</title>
<?php elseif(isset($_GET['type']) && $_GET['type'] == 'add' ): ?>
<title>【食事加算制度対象】障がい者施設向け完全調理済み冷凍食材 らくらく御膳</title>
<?php else: ?>
<title>老人ホーム施設向け完全調理済み食材 らくらく御膳 - 高齢者施設専用 配食・宅配サービス</title>
<?php endif; ?>
<meta name="description" content="" />
<meta name="keywords" content="" />
<link rel="stylesheet" id="font-awesome-css"  href="<?php bloginfo('url'); ?>/font-awesome-4.3.0/css/font-awesome.min.css" type="text/css" media="all" />
<link href="<?php bloginfo('url'); ?>/css/style.css?ver=1.3" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="js/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="js/slick/slick-theme.css"/>
<script src="<?php bloginfo('url'); ?>/_js/ga.js" type="text/javascript"></script>
<script src="https://www.googleoptimize.com/optimize.js?id=GTM-T9KQTMS"></script>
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
<style>
.btn.btn-default {
	position: relative;
	margin-top: 25px;
	box-shadow: 0 5px 0 rgba(0,0,0,.2);
}
.btn.btn-default-none {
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
.btn.text-none.btn-default {
	margin-top: 15px;
}
.btn.text-none.btn-default:after {
	display: none;
}
</style>
</head>
<body class="page-home<?php echo $referer_css; ?>">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P3XFNG8"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div id="page">
<?php include('header.php'); ?>
<div id="featured">
	<div class="container">
		<div class="img-wrap">
			<picture>
				<source media="(max-width: 797px)" srcset="<?php bloginfo('url'); ?>/img/home/mv_8_xs.jpg?1">
				<img src="<?php bloginfo('url'); ?>/img/home/mv_14.jpg"  alt="<?php echo $type_name; ?>向け完全調理済み食材 らくらく御前" class="img-responsive center-block">
			</picture>
			<div class="btn-wrap" style="position: relative;">
				<a href="<?php bloginfo('url'); ?>/entry-sample/">
					
					<picture>
						<source media="(max-width: 797px)" srcset="<?php bloginfo('url'); ?>/img/home/mv_button_xs.png">
						<img src="<?php bloginfo('url'); ?>/img/home/mv_button_quick.png" alt="無料試食に申し込む" class="img-responsive center-block">
					</picture>
				</a>
			</div>
<?php if(0 && isset($_GET['type']) && $_GET['type'] == 'tokuyo' ): ?>
	<div class="container">
		<div class="tokuyo-banner" style="margin-top:30px;margin-bottom: 20px;">
			<a class="inner" href="about/#a-3">
				<span class="image"><img src="<?php bloginfo('url'); ?>/img/home/tokuyo.jpg" alt="柔軟な禁止食対応が可能" class="img-responsive center-block"></span>
				<span class="text">
					らくらく御膳が特別養護老人ホームに<br class="hidden-xs hidden-sm">喜ばれる理由<span class="fa fa-arrow-right"></span>
				</span>
			</a>
		</div>
	</div>
<?php endif; ?>
		</div>
	</div>	
</div>
<?php /*
<div id="estimate">
	<div class="container">
		<a href="contact/" target="_blank" class="btn btn-default-simple add-event">お見積もり・資料請求・お問い合わせ</a>
		<small>お見積もり、ご相談は無料です。お気軽にお問い合わせください。</small>
	</div>
</div>
*/ ?>
<?php if(isset($_GET['type']) && $_GET['type'] == 'add' ): ?>
<div id="belt-add" style="color:#DD2463;font-size:1.2em;font-weight:bold;text-align:center;margin:20px 0 30px 0;">
	らくらく御膳は【食事加算制度】対象です
</div>
<?php endif; ?>
<div id="menu-pdf">
	<div class="container">
		<a href="https://ai-service.jp/rakuraku-gozen/pdf/menu_rakuraku-gozen.pdf" target="_blank" class="btn add-event"><span class="fa fa-file-pdf-o"></span> 献立表をみる<br class="visible-xs">（調理写真あり）</a>
		<div class="attn">※ 献立は仕入れ、配送状況により変わる場合がございます。</div>
	</div>
</div>

<?php if(isset($_GET['type']) && $_GET['type'] == 'tokuyo' ): ?>
	<div class="container">
		<h2 class="home-heading-2">「らくらく御膳」が特養に選ばれる理由</h2>
		<div class="headline" style="text-align:center;margin-bottom:30px;">特養（特別養護老人ホーム）の食事の悩みを解決。完全調理済み食材を冷凍パックで配送する配食サービスです。<br>特養での給食受託もおこなっている弊社では、帳票類の作成や国の指導に基づいた調理など、業務内容を熟知した上で商品の開発とサポートをおこないます。</div>
	</div>
<div class="tokuyo-container content-content">
	<div class="container">
		<div class="tokuyo-section">
			<h2 class="heading-level-2">特養に喜ばれる理由１．<span>管理栄養士の徹底サポート！</span></h2>
			<div class="row">
				<div class="col-sm-5">
					<figure><img src="<?php bloginfo('url'); ?>/img/about/tokuyo_1.jpg" alt="管理栄養士の業務負担を軽減する" class="img-responsive center-block"></figure>
				</div>
				<div class="col-sm-7">
					<h3 class="heading-level-3">厨房仕事や事務仕事、特養の管理栄養士は大忙し！</h3>
					<p>特別養護老人ホームの管理栄養士は、<span class="underline">毎月の献立作成</span>、<span class="underline">発注</span>、<span class="underline">栄養計算</span>に加えて<span class="underline">帳票類の作成</span>や<span class="underline">調理</span>と業務負担が多く、利用者の栄養指導が十分にケアできない！といったお悩みが多いです。</p>
					<p>管理栄養士の負担軽減のため、らくらく御膳では以下のようなサービスを提供しています。</p>
					<ul>
						<li>献立作成</li>
						<li>監査対応の帳票提出</li>
						<li>栄養マネジメント</li>
					</ul>
					<p>これらのサービスの他、らくらく御膳では以下の内容で管理栄養士の業務負担を徹底サポートします！</p>
				</div>
			</div>
		</div>
		<div class="tokuyo-section" style="padding-top: 30px;">
			<div class="row">
				<div class="col-sm-5">
					<figure><img src="<?php bloginfo('url'); ?>/img/about/tokuyo_2.jpg" alt="定期的な給食委員会を実施" class="img-responsive center-block"></figure>
				</div>
				<div class="col-sm-7">
					<h3 class="heading-level-3">定期的な給食委員会を実施します！</h3>
					<p><strong>業者に対するこんな不満ありませんか？</strong></p>
					<ul>
						<li>施設側の意見が全く製造現場に届かない</li>
						<li>施設側の要望を聞いてくれない</li>
						<li>施設要望を聞く姿勢がない</li>
					</ul>
					<p>らくらく御膳では、月に１度ないし数ヶ月に１度は<span class="underline">給食委員会を実施</span>させて頂き、食材納品だけということではなく<span class="underline">給食受託しているようにご対応</span>します。<br>
給食受託の経験を活かし、出来ること出来ない事の対応をしっかり行い施設様をサポートしてまいります。</p>
				</div>
			</div>
		</div>
		<div class="tokuyo-section" style="padding-top: 30px;">
			<div class="row">
				<div class="col-sm-5">
					<figure><img src="<?php bloginfo('url'); ?>/img/about/tokuyo_3.jpg" alt="１施設につき1人の担当栄養士がサポート" class="img-responsive center-block"></figure>
				</div>
				<div class="col-sm-7">
					<h3 class="heading-level-3">１施設につき1人の担当栄養士がサポート！</h3>
					<p><strong>『調理責任者と直接のコンタクトを取らせてくれない』といった悩みはありませんか？</strong></p>
					<p>らくらく御膳では<span class="underline">１施設に対して１人の管理栄養士が担当</span>としてつきますのでご安心ください。<br>また現場担当者を給食委員会に参加させることも可能です。実際、給食委員会を実施させていただいている施設もございます。</p>
				</div>
			</div>
		</div>
		<div class="tokuyo-section">
			<h2 class="heading-level-2">特養に喜ばれる理由２．<span>常食と献立がリンクした、やわらか食とムース食</span></h2>
			<div class="row">
				<div class="col-sm-5">
					<figure><img src="<?php bloginfo('url'); ?>/img/about/reason_delicious.jpg" alt="管理栄養士の業務負担を軽減する" class="img-responsive center-block"></figure>
				</div>
				<div class="col-sm-7">
					<h3 class="heading-level-3">独自の調理方法により、少ない量で栄養価が取れて、しかも美味しいムース食</h3>
					<p>通常のムース食はミキサーを使うことがほとんどで、栄養価を上げると水分量が多くなり喫食量が増し、利用者の負担になります。<br>らくらく御膳のムース食は独自の調理方法により<span class="underline">少ない量で必要な栄養価が取れます</span>。</p>
					<p>定期的な給食委員会の実施により、<span class="underline">現場の声から品質を改善</span>しているため、やわらか食・ムース食でも常食と変わらない美味しさを実現しています。</p>
				</div>
			</div>
		</div>
		<div class="tokuyo-section">
			<h2 class="heading-level-2">特養に喜ばれる理由３．<span>朝食だけの利用が可能</span></h2>
			<div class="row">
				<div class="col-sm-5">
					<figure><img src="<?php bloginfo('url'); ?>/img/about/tokuyo_4.png" alt="管理栄養士の業務負担を軽減する" class="img-responsive center-block"></figure>
				</div>
				<div class="col-sm-7">
					<h3 class="heading-level-3">「提供時間が限られる朝食は、仕込みが大変」</h3>
					<p>様々な業務で時間が足らなくなる朝の時間は調理スタッフの人員確保が難しいという要望を受け、らくらく御膳では、朝食だけの利用も対応しています。</p>
				</div>
			</div>
		</div>
	</div>
</div>
<div>
	<div class="container">
	    <div class="cta-wrap opt-b">
	      <div class="image-col">
	        <figure><img src="<?php bloginfo('url'); ?>/img/cta.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block"></figure>
	      </div>
	      <div class="main-col">
	        <div class="title">今すぐ試食できます。</div>
	        <div class="title-bottom">ご希望のかたに、<br><strong>昼食献立６人分</strong>の無料サンプルをお送りします。</div>
	        <div class="title-bottom-2">この機会に、食材の調理の簡便さ、料理の味をご確認ください</div>
	        <div class="main-btn">
	          <a href="<?php bloginfo('url'); ?>/entry-sample/" class="btn btn-cta-main"><small>ご希望者には やわらか食・ムース食もお付けします！</small><span class="fa fa-caret-right"></span> 無料試食に申し込む</a>
	        </div>
	        <div class="sub-btn">
	          <a href="<?php bloginfo('url'); ?>/contact/" class="btn btn-cta-sub"><span class="fa fa-caret-right"></span> お問い合わせはこちら</a>
	        </div>
	      </div>
	    </div>
	</div>
</div>

<?php endif; ?>

<div id="home-reason" class="content-content">
	<div class="container">
		<h2 class="home-heading-2" id="「らくらく御膳」が選ばれる理由">「らくらく御膳」が選ばれる理由</h2>
		<div class="reason-row-wrap">
			<div class="reason-row reason-row--select">
				<div class="reason-col">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/14.png?1" alt="高齢者でも食べやすい管理栄養士のつくる献立" class="img-responsive center-block"></figure>
				</div>
				<div class="reason-col">
					<h3 class="reason-heading">常食の献立とリンクした<br>豊富な形態食<small>（やわらか食/ムース食/きざみ食/ミキサー食）</small></h3>
					<p>しかも、万全の禁止食対応！副菜まで対応が可能です。</p>
					<?php /*
					<h3 class="reason-heading">選択食プランもある<br>豊富で自由度のある献立プラン</h3>
					<p>基本献立に麺類や丼など追加や回数も自由に設定可能です</p>
					*/ ?>
					<ol class="reason-ol">
						<li><span class="underline">常食とリンクした豊富な形態食</span></li>
						<li><span class="underline">万全の禁止食対応</span></li>
						<li><span class="underline">選択食献立があります</span></li>
						<li><span class="underline">その他、自由度の高い献立が可能</span></li>
					</ol>
					<p class="reason-dietician"><strong><a href="./about/#a-3">管理栄養士業務を万全サポート！！</a></strong></p>
					<!--
					<ol>
						<li><strong>選択食献立があります</strong><br>主菜が選択できます。昼食でも夕食でも可能です。</li>
						<li><strong>その他、自由度の高い献立が可能</strong><br>例えば、麺を週一度で丼は月一度など指定できます</li>
						<li><strong>常食とリンクした豊富な形態食</strong><br>やわらか食／ムース食／きざみ食／ミキサー食に対応。</li>
						<li><strong>万全の禁止食対応</strong><br>主菜だけではありません、副菜まで禁止食対応が可能です。</li>
					</ol>
					-->
				</div>
			</div>
			<div class="reason-row">
				<div class="reason-col">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/03.jpg" alt="柔軟な禁止食対応が可能" class="img-responsive center-block"></figure>
				</div>
				<div class="reason-col">
					<h3 class="reason-heading">１食からでも納品可能<br>全食材に個食パックあり</h3>
				<p>「らくらく御膳」は大パック（５人分）と小パック（１人分）をご用意しております。<span class="underline">無駄のない発注でロスを出しません！</span><br>賞味期限は製造日から１年間。使い切れなかった食材は、非常食としてお使いいただけます。</p>
				</div>
			</div>
			<div class="reason-row" style="margin-top:50px; display:none;">
				<div class="reason-col">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/energy.png" alt="物価・光熱水費等の高騰を受けた今後の事業継続について" class="img-responsive center-block"></figure>
				</div>
				<div class="reason-col">
					<h3 class="reason-heading">介護施設「数年で倒産」と3割が回答<br>緊急課題の物価・光熱費対策</h3>
				<p>「現在の物価や水道光熱費の高騰を受けて、今後の事業継続についてどう感じているか」のアンケートに約３割の施設が「このまま続けば、数年で事業の廃止や倒産に至る可能性がある」と回答。<br>
これら介護業界における影響の課題対策に、らくらく御膳は最適です。<br>
<br>
らくらく御膳は、厨房での調理が必要ないため、<span class="underline">調理工程での光熱費を削減</span>。また、らくらく御膳は定額制のため<span class="underline">材料費の高騰も心配ありません</span>。</p>
				</div>
			</div>
			<div class="reason-row" style="margin: 50px 0 80px; display:none;">
				<div class="reason-col">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/menu_pilot.jpg" alt="栄養給食管理システムを簡単導入" class="img-responsive center-block"></figure>
				</div>
				<div class="reason-col">
					<h3 class="reason-heading">給食業務の負担を減らす<br>栄養給食管理システムを簡単導入</h3>
					<p>らくらく御膳を導入することで、献立ソフト「menu pilot（メニューパイロット）がご利用いただけます。<br>クラウドサービスのため、簡単に導入でき、どこからでも使えます。<br>
					<span class="underline">献立管理、栄養管理、発注管理、食事箋管理</span>など様々な給食業務に対応でき、施設の栄養給食業務の負担を軽減します。</p>
					<p><!--<a href="#" class="btn btn-cta-sub"><span class="fa fa-caret-right"></span> 詳しくはこちら</a>--></p>
				</div>
			</div>
		</div>
		<div class="reason-event-row">
			<div class="reason-col">
				<div class="top-wrap">
					<h3 class="reason-heading">多彩で豊富な行事食も<br>通常価格でご提供</h3>
					<p>利用者が食事を楽しみにしていただけるように、種類が豊富で多彩な行事食をご用意しています。<span class="underline">行事食は通常価格</span>でご提供いたします。<br>
					また施設で献立を決定できる特別食もご用意しています。</p>
				</div>
				<div class="bottom-wrap">
					<div class="slide-title"><small>＼通常価格でご提供／</small>行事食のサンプル写真</div>
					<div class="event-slide-1">
						<figure><img src="<?php bloginfo('url'); ?>/img/event/7.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
						<figure><img src="<?php bloginfo('url'); ?>/img/event/4.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
						<figure><img src="<?php bloginfo('url'); ?>/img/event/5.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
						<figure><img src="<?php bloginfo('url'); ?>/img/event/8.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
						<figure><img src="<?php bloginfo('url'); ?>/img/event/3.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
					</div>
				</div>
			</div>
			<div class="reason-col">
				<div class="top-wrap">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/special.png" alt="多彩で豊富な行事食も通常価格でご提供" class="img-responsive center-block"></figure>
				</div>
				<div class="bottom-wrap">
					<div class="slide-title"><small>＼特別な日には、さらに豪華に／</small>特別食のサンプル写真</div>
					<div class="event-slide-2">
						<figure><img src="<?php bloginfo('url'); ?>/img/event/1.jpg" alt="さらに豪華な特別食" class="img-responsive"></figure>
						<figure><img src="<?php bloginfo('url'); ?>/img/event/2.jpg" alt="さらに豪華な特別食" class="img-responsive"></figure>
						<figure><img src="<?php bloginfo('url'); ?>/img/event/6.jpg" alt="さらに豪華な特別食" class="img-responsive"></figure>
					</div>
				</div>
			</div>
		</div>
		<div class="reason-more-2col clearfix">
			<div class="reason-more-item">
				<div class="inner">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_14.jpg" alt="" class="img-responsive centerblock"></figure>
					<div class="body">
					<h3 class="reason-more-heading">朝食だけでも納品できます</h3>
						<div class="text">朝食の調理負担が減り、朝の忙しい業務の効率化が図れます。</div>
					</div>
				</div>
			</div>
			<div class="reason-more-item">
				<div class="inner">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_4.jpg" alt="" class="img-responsive centerblock"></figure>
					<div class="body">
						<h3 class="reason-more-heading">給食受託で培ったノウハウ</h3>
						<div class="text">食材納品だけではなく、給食受託しているようにご対応します。</div>
					</div>
				</div>
			</div>
			<div class="reason-more-item">
				<div class="inner">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_2.jpg" alt="" class="img-responsive centerblock"></figure>
					<div class="body">
						<h3 class="reason-more-heading">最新機器でつくる冷凍食品</h3>
						<div class="text">特殊設備で真空調理をおこなうことにより味が浸透し、柔らかく加工。</div>
					</div>
				</div>
			</div>
			<div class="reason-more-item">
				<div class="inner">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_13.jpg" alt="" class="img-responsive centerblock"></figure>
					<div class="body">
					<h3 class="reason-more-heading">新規施設の少人数体制にも</h3>
						<div class="text">個食パックだからロスがない発注運用が可能。冷凍庫無償リースあり。</div>
					</div>
				</div>
			</div>
		</div>
<?php /*
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/about/#a-2" class="btn btn-default">まだまだあります！「らくらく御膳」が選ばれる理由</a>
		</div>
*/ ?>
<?php if(!isset($_GET['type']) ): ?>
		<div class="tokuyo-banner">
			<a class="inner" href="?type=tokuyo">
				<span class="image"><img src="<?php bloginfo('url'); ?>/img/home/tokuyo.jpg" alt="柔軟な禁止食対応が可能" class="img-responsive center-block"></span>
				<span class="text">
					らくらく御膳が特別養護老人ホームに<br class="hidden-xs hidden-sm">喜ばれる理由<span class="fa fa-arrow-right"></span>
				</span>
			</a>
		</div>
<?php endif; ?>
	</div>
</div>

<div id="home-result" style="padding-top: 10px;">
	<div class="container">
		<h2 class="home-heading-2">介護施設等での導入事例</h2>
		<div class="home-result-item">
			<div class="item-title">
				<div class="image">
					<img src="img/home/result_1_0.jpg" alt="特別養護老人ホーム メゾン・二宮">
				</div>
				<div class="text">
					<div class="top">
						<h3>特別養護老人ホーム</h3>
						<p class="name">メゾン・二宮</p>
					</div>
					<div class="bottom">
						<div class="user">栄養課 木村 康隆 様／厨房スタッフ 近藤 清隆 様</div>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-7 col-sm-push-5">
				<div class="result-q">
					らくらく御膳導入前はどんなことでお悩みでしたか？
				</div>
				<div class="result-a">
					<ul>
						<li>らくらく御膳導入前は、他の食品製造業者を利用していましたが、食事形態の硬さ（軟菜・ムースなど軟らかい食事形態）や量が不安定でした。また納品ミスや連絡の遅れなど、改善を依頼してもなかなか改善されず、良い信頼関係が築けませんでした。</li>
						<!--<li>らくらく御膳導入前は、他の食品製造業者を利用していましたが、食事形態の硬さ（軟菜・ムースなど軟らかい食事形態）や量が不安定で、納品ミス等も多くなかなか改善を依頼しても直りませんでした。</li>
						<li>担当者の熱意や対応から改善への取り組み等が感じられなかった。信頼を置くことが出来なかった。</li>-->
					</ul>
				</div>
				<div class="result-q">
					らくらく御膳導入後にどのような改善が見られましたか？
				</div>
				<div class="result-a">
					<ul>
						<li>月に一度のミーティングの実施。<br>
						こちらからの要望や相談に応えようとしてくれる姿勢に感謝と信頼をしています。月に1度特別食の提供や昼食の選択食の提供、その他発注や帳票類の問い合わせや食事についての問題点等、毎月コミュニケーションが取れているので共通認識が出来ており、日々良いものにしようという意識の中で食事提供が出来ています。また任せられるという信頼から給食業務が以前より軽減し、お客様への業務（栄養ケアマネジメント、経口維持など）に重点を置いて仕事が出来るようになっています。加算や新たな取り組みなど施設サービスの質の向上も必須な中、大変助かっています。</li>
						<li>ムース食の栄養価アップ。<br>施設では、特養ということもあり、介護度が高くムース食の利用者が約3割います。以前までは、ムース食は加水し、加工して作っているため量の割に栄養価が低く、補助食品等に頼っていたが、アイサービスのムース食に変わったことで食事での栄養確保が出来るようになり、補助食品の使用を大幅に減らす事が出来ました。<br>それに伴い、お客様の栄養状態の改善に繋がっています。少ない量での栄養摂取が出来るようになったことで、褥瘡発生リスクの低下（褥瘡完治日数の短縮）、誤嚥性肺炎や尿路感染の発症低下の一つだと考えています。</li>
						<li>アイサービスの企業努力に日々助けられています。これから食材や光熱費の高騰が続いていく中で頭一つ抜けているムース食のように、栄養価の高くこちらの求めている商品の開発等これからも期待しております。<br>高齢者施設での課題は、低栄養、便秘、骨密度の低下があると思います。施設入所の多くのお客様が便秘に悩まされ、下剤などを使用し、排便コントロールをしています。<br>食事では食物繊維が便秘に効果があると考えられていますが、なかなか目標量に達することが難しく課題になっております。また骨密度も当施設で測定した際に、多くのお客様が低値であることが分かりました。食事でのカルシウムも食物繊維同様、なかなか目標量に達することが難しい栄養素です。<br>現代では、カルシウム付加の食品や食物繊維を付加できる商品等数多くありますが、施設単位での導入の際は、どうしてもコストもかかり、一部のお客様に導入する事が可能でも全食事に導入するのはなかなかハードルが高い現状になっています。<br>今後、アイサービスと連携を深めながら、どの施設でも課題になっているたんぱく質・食物繊維・カルシウムについて取り組んでいけたらと考えております。今後とも両者の目線で質の高い食事の提供を目指していきたいと思っております。
						</li>
					</ul>
				</div>
			</div>
			<div class="col-sm-5 col-sm-pull-7">
				<figure>
					<img src="<?php bloginfo('url'); ?>/img/home/result_1_1.jpg" alt="" class="img-responsive center-block">
					<figcaption>（写真左から）栄養課　木村様／厨房スタッフ　近藤様</figcaption>
				</figure>
				<figure>
					<img src="<?php bloginfo('url'); ?>/img/home/result_1_2.jpg" alt="" class="img-responsive center-block">
					<figcaption>朝昼晩3食にらくらく御膳をご利用いただいています</figcaption>
				</figure>
				<figure>
					<img src="<?php bloginfo('url'); ?>/img/home/result_1_3.jpg" alt="" class="img-responsive center-block">
				</figure>
			</div>
		</div>
	</div>
</div>

<div id="home-trauble" style="padding-top: 20px;border-top: 1px solid #ccc;">
	<div class="container">
		<h2 class="home-heading-2"><?php echo $type_name; ?>の調理に関する<br>こんなお悩みありませんか？</h2>
		<ul>
			<li><span>深刻な人手不足。調理員の確保が難しい</span></li>
			<li><span>栄養価を計算した献立づくりが大変</span></li>
			<li><span>人件費や委託費など調理経費が高騰している</span></li>
			<li><span>嚥下食の調理対応が負担</span></li>
			<li><span>献立がマンネリになりクレームがでる</span></li>
			<li><span>給食委託業者が悩みを分かってもらえない</span></li>
		</ul>
		<div class="persons">
			<div class="person"><img src="<?php bloginfo('url'); ?>/img/home/trauble_person_1.png" alt="" class="img-responsive center-block"></div>
			<div class="person"><img src="<?php bloginfo('url'); ?>/img/home/trauble_person_2.png" alt="" class="img-responsive center-block"></div>
		</div>
	</div>
</div>
<div id="home-solution" class="content-content">
	<h2 class="home-heading-2"><?php echo $type_name; ?>の調理のお悩み<br>「らくらく御膳」なら解決できます！</h2>
	<div class="solution-mv">
		<img src="<?php bloginfo('url'); ?>/img/home/solution_mv.jpg?1" alt="" class="hidden-xs img-responsive center-block">
		<img src="<?php bloginfo('url'); ?>/img/home/solution_mv_xs.jpg?1" alt="" class="visible-xs img-responsive center-block">
	</div>
	<div class="container">
		<div class="solution-row-wrap">
			<h3 class="solution-heading"><small>＼ 調理済みの冷凍食材だから ／</small>調理経験のないスタッフでもできる<br>簡単調理で人手不足の解消</h3>
			<div class="solution-row">
				<div class="solution-col">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/solution_image_1.jpg" alt="調理経験のないスタッフでもできる簡単調理で人手不足の解消" class="img-responsive center-block"></figure>
				</div>
				<div class="solution-col">
					<p>
						らくらく御膳は、冷凍食材を解凍（湯せん）して盛り付けるだけの２ステップで簡単調理。1人1時間に30～50食の準備が可能です。調理経験のないスタッフでも<span class="underline">禁止食ややわらか食にも対応</span>できます。厨房も必要ありません。
提供前の人員を最小限にでき、適温提供を実現します。
					</p>
					<div class="icons">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/solution_icons_1.svg" alt="" class="img-responsive center-block"></figure>
					</div>
				</div>
			</div>
			<h3 class="solution-heading">朝昼夕3食630円～、調理コストを大幅削減</h3>
			<div class="solution-row">
				<div class="solution-col">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/solution_image_2.png" alt="調理経験のないスタッフでもできる簡単調理で人手不足の解消" class="img-responsive center-block"></figure>
				</div>
				<div class="solution-col">
					<p>
						料金は朝昼夕3食630円～の定額制です。材料費や委託費の高騰はもう心配ありません。<br>
						厨房での調理が必要ないため、<span class="underline">光熱費や厨房設備費も削減。</span>そして、調理の手間もないため<span class="underline">人件費も削減できます。</span><br>
冷凍食材だから1年保管可能。食材の無駄がありません。
					</p>
					<div class="icons">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/solution_icons_2.svg" alt="" class="img-responsive center-block"></figure>
					</div>
				</div>
			</div>


<!-- ABテスト用に追加 -->
			<div class="solution-note-row">
				<p class="note-title">＜ 調理コストに関する気になるデータ ＞</p>
				<div class="solution-note-col">
					<h3 class="solution-note-heading">介護施設「数年で倒産」と3割が回答<br>緊急課題の物価・光熱費対策</h3>
				<p>「現在の物価や水道光熱費の高騰を受けて、今後の事業継続についてどう感じているか」のアンケートに約３割の施設が「このまま続けば、数年で事業の廃止や倒産に至る可能性がある」と回答。<br>
これら介護業界における影響の課題対策に、らくらく御膳は最適です。<br>
<br>
らくらく御膳は、厨房での調理が必要ないため、<span class="underline">調理工程での光熱費を削減</span>。また、らくらく御膳は定額制のため<span class="underline">材料費の高騰も心配ありません</span>。</p>
				</div>
				<div class="solution-note-col">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/energy.png" alt="物価・光熱水費等の高騰を受けた今後の事業継続について" class="img-responsive center-block"></figure>
				</div>
			</div>
<!-- / ABテスト用に追加 -->



			<h3 class="solution-heading">管理栄養士のつくる、毎日変わる美味しい献立</h3>
			<div class="solution-row">
				<div class="solution-col">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/solution_image_3.jpg" alt="調理経験のないスタッフでもできる簡単調理で人手不足の解消" class="img-responsive center-block"></figure>
				</div>
				<div class="solution-col">
					<p>
						毎日変わる献立と通常価格で提供する行事食で利用者を飽きさせません。さらに、<span class="underline">施設様を交えた給食会議を毎月開催</span>して献立を改善し美味しさを追求。「残食が減った」と嬉しい声をいただいています。<br>
						そして、<span class="underline">常食とリンクした多彩な食形態</span>もらくらく御膳の特徴です。
					</p>
					<div class="icons">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/solution_icons_3.svg" alt="" class="img-responsive center-block"></figure>
					</div>
				</div>
			</div>

<!-- ABテスト用に追加 -->
			<h3 class="solution-heading">給食業務の負担を減らす、栄養給食管理システムを簡単導入</h3>
			<div class="solution-row">
				<div class="solution-col">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/menu_pilot.jpg" alt="栄養給食管理システムを簡単導入" class="img-responsive center-block"></figure>
				</div>
				<div class="solution-col">
				<p>らくらく御膳を導入することで、献立ソフト「menu pilot（メニューパイロット）がご利用いただけます。<br>クラウドサービスのため、簡単に導入でき、どこからでも使えます。<br>
					<span class="underline">献立管理、栄養管理、発注管理、食事箋管理</span>など様々な給食業務に対応でき、施設の栄養給食業務の負担を軽減します。</p>
				</div>
			</div>
<!-- / ABテスト用に追加 -->


		</div>
	</div>
</div>
<div id="home-topvoice" class="content-content" style="margin-bottom:30px; display:none;">
		<h2 class="home-heading-2">高齢者施設の調理のお悩み<br>「らくらく御膳」なら解決できます！</h2>
		<div class="hidden-xs">
			<figure><img src="<?php bloginfo('url'); ?>/img/home/topvoice.jpg" alt="" class="img-responsive center-block"></figure>
		</div>
		<div class="visible-xs">
			<figure><img src="<?php bloginfo('url'); ?>/img/home/topvoice_xs1.jpg" alt="" class="img-responsive center-block"></figure>
			<figure><img src="<?php bloginfo('url'); ?>/img/home/topvoice_xs2.jpg" alt="" class="img-responsive center-block"></figure>
			<figure><img src="<?php bloginfo('url'); ?>/img/home/topvoice_xs3.jpg" alt="" class="img-responsive center-block"></figure>
		</div>
</div>

<div id="home-factory">
	<div class="container">
		<h2 class="home-heading-2">給食受託をおこなっている製造メーカーだから<br>施設の食事の課題に寄り添った対応ができる</h2>
		<div class="row">
			<div class="col-sm-5">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/10.jpg?1" alt="自社工場をもつ、製造メーカーです" class="img-responsive center-block"></figure>
			</div>
			<div class="col-sm-7">
				<h3 class="factory-heading">自社工場から自社物流網にて安心・安全・確実に<br>年間4,000万食以上の高齢者向け食材を出荷

				</h3>
				<p>献立作成から製造・発送・配送までの全てを国内で自社対応。</p>
				<p>HACCPに基づいた衛生管理の自社工場のため、徹底した管理のもとでの作業となり安心、安全をご提供。</p><p>厳選された食材を使用し、日々の品質改良により高いご満足もご提供。</p>
				<p>生産力増強のため2019年6月より新工場を稼働。より多くのニーズにお応えできます。</p>
			</div>
		</div>
		<h3 class="factory-heading-video">アイサービス株式会社　紹介動画</h3>
		<div class="video-wrapper">
			<div class="iframe-wrap">
				<iframe width="560" height="315" src="https://www.youtube.com/embed/iEPS_HC71AE" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
			</div>
		</div>
	</div>
</div>

<div>
	<div class="container">
	    <div class="cta-wrap opt-b">
	      <div class="image-col">
	        <figure><img src="<?php bloginfo('url'); ?>/img/cta.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block"></figure>
	      </div>
	      <div class="main-col">
	        <div class="title">今すぐ試食できます。</div>
	        <div class="title-bottom">ご希望のかたに、<br><strong>昼食献立６人分</strong>の無料サンプルをお送りします。</div>
	        <div class="title-bottom-2">この機会に、食材の調理の簡便さ、料理の味をご確認ください</div>
	        <div class="main-btn">
	          <a href="<?php bloginfo('url'); ?>/entry-sample/" class="btn btn-cta-main"><small>ご希望者には やわらか食・ムース食もお付けします！</small><span class="fa fa-caret-right"></span> 無料試食に申し込む</a>
	        </div>
	        <div class="sub-btn">
	          <a href="<?php bloginfo('url'); ?>/contact/" class="btn btn-cta-sub"><span class="fa fa-caret-right"></span> お問い合わせはこちら</a>
	        </div>
	      </div>
	    </div>
	</div>
</div>

<div id="home-outline">
	<div class="container">
		<h2 class="home-heading-2">調理のコストダウンと人材不足にお悩みではありませんか？</h2>
		<img src="<?php bloginfo('url'); ?>/img/home/outline3.png" alt="施設の食事のコストダウンと負担軽減に貢献します！" class="hidden-xs img-responsive center-block">
		<img src="<?php bloginfo('url'); ?>/img/home/outline_xs.png" alt="施設の食事のコストダウンと負担軽減に貢献します！" class="visible-xs img-responsive center-block">
		<div class="bottom-title">スタッフひとりで１時間に30~50食つくれます！</div>
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/about/#cook-step" class="btn btn-default">カンタン！「らくらく御膳」の調理方法</a>
		</div>
	</div>	
</div>

<div id="home-price" style="border-bottom: 5px solid #fff;">
	<div class="container">
		<h2 class="home-heading-2" id="らくらく御膳の料金について">らくらく御膳の料金について</h2>
		<div class="row">
			<div class="col-sm-8">
				<dl>
					<dt><?php echo $type_name; ?>向け完全調理済み食材　らくらく御膳</dt>
					<dd class="price">朝昼夕　３食６３０円～（税抜）<br><small>※食数、配送回数によって金額は変わります。</small></dd>
					<dd>料金につきましては、それぞれにご希望を伺い、別途お見積り提示させていただきます。<br>献立内容、配送回数等、ご希望に沿った形でカスタマイズも可能です。
					<div style="text-align: center;margin-top: 20px;">
						<a href="./contact/" class="btn btn-cta-sub" style="padding-top:15px;padding-bottom:15px;"><span class="fa fa-caret-right"></span> 見積りを問い合わせる</a>
					</div>
					</dd>
				</dl>
			</div>
			<div class="col-sm-4">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/020.jpg" alt="らくらく御膳の料金について" class="img-responsive center-block"></figure>
			</div>
		</div>
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/about/#a-1" class="btn btn-default">食事に関わるコストと悩みを解消します</a>
		</div>
	</div>
</div>

<div id="home-customer" class="customer-container">
	<div class="container">
		<h2 class="home-heading-2" id="お客様から喜びのお声が届いています！">お客様から喜びのお声が届いています！</h2>
		<div class="row">
			<div class="col-sm-6">
				<div class="item-wrap">
					<div class="image">
						<figure><img src="<?php bloginfo('url'); ?>/img/voice_11.jpg" alt="禁止食などへの素早い対応" class="img-responsive center-block"></figure>
					</div>
					<div class="talk">
						<h3 class="customer-heading">口腔ケアで残渣が全く無くて驚きました</h3>
						<small>特別養護老人ホーム／徳島県　U様</small>
						<p>きざみ食やミキサー食で嚥下対応していましたが、「らくらく御膳」に切り替えたところ、口腔内の残留物が残ってなく、時間も短縮でき喫食者、介護スタッフも助かっています。</p>
					</div>
				</div>
			</div>
			<div class="col-sm-6">
				<div class="item-wrap">
					<div class="image">
						<figure><img src="<?php bloginfo('url'); ?>/img/voice_10.jpg" alt="禁止食などへの素早い対応" class="img-responsive center-block"></figure>
					</div>
					<div class="talk">
						<h3 class="customer-heading">評判通り美味しい！残食が減りました</h3>
						<small>特別養護老人ホーム／千葉県　Ｗ様</small>
						<p>とっても優しい味で、利用者の方もとっても喜んでおられます。献立も豊富で、見た目もよく残食が極端に減りました。</p>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-6">
				<div class="item-wrap">
					<div class="image">
						<figure><img src="<?php bloginfo('url'); ?>/img/voice_4.jpg" alt="禁止食などへの素早い対応" class="img-responsive center-block"></figure>
					</div>
					<div class="talk">
						<h3 class="customer-heading">個食パックでロスが無いのがいいですね！</h3>
						<small>サービス付き高齢者向け住宅／大阪府　Ｍ様</small>
						<p>個食パックがあり、未開封のパックは冷凍保存で保管しています。賞味期限も長いので、急な食数増加などに重宝しています。</p>
					</div>
				</div>
			</div>
			<div class="col-sm-6">
				<div class="item-wrap">
					<div class="image">
						<figure><img src="<?php bloginfo('url'); ?>/img/voice_2.jpg" alt="何かあった場合の対応が迅速。" class="img-responsive center-block"></figure>
					</div>
					<div class="talk">
						<h3 class="customer-heading">バランスの取れた高齢者向けの味付けに満足</h3>
						<small>グループホーム／宮崎県　Ｋ様</small>
						<p>こちらの要望にいつも答えてくださり、大変助かっております。バランスの取れた高齢者向けの味付けに大変満足しております。</p>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-6">
				<div class="item-wrap">
					<div class="image">
						<figure><img src="<?php bloginfo('url'); ?>/img/voice_9.jpg" alt="通常価格で行事食の提供がうれしい" class="img-responsive center-block"></figure>
					</div>
					<div class="talk">
						<h3 class="customer-heading">通常価格で行事食の提供がうれしい</h3>
						<small>有料老人ホーム／神奈川県　Y様</small>
						<p>特に1月は「おせち盛り」と言う特別食が通常価格と言うことで非常に驚きました</p>
					</div>
				</div>
			</div>
			<div class="col-sm-6">
				<div class="item-wrap">
					<div class="image">
						<figure><img src="<?php bloginfo('url'); ?>/img/voice_3.jpg" alt="食べやすい大きさや、やわらかさです" class="img-responsive center-block"></figure>
					</div>
					<div class="talk">
						<h3 class="customer-heading">食べやすい大きさや、柔らかさです</h3>
						<small>サービス付き高齢者向け住宅／山口県　Ｋ様</small>
						<p>オシャレなメニューがあったり、入居者様が食べやすい大きさや、やわらかさで、有難いです。</p>
					</div>
				</div>
			</div>
		</div>
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/voice/" class="btn btn-default">お客様の声、集まってます</a>
		</div>
	</div>
</div>
<?php if(!defined('CONFIRM')): ?>
<div id="footer-cta">
	<div class="container">
    <div class="cta-wrap opt-b">
      <div class="image-col">
        <figure><img src="<?php bloginfo('url'); ?>/img/cta.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block"></figure>
      </div>
      <div class="main-col">
        <div class="title">まずは無料でお試しください。</div>
        <div class="title-bottom">ご希望のかたに、<br><strong>昼食献立６人分</strong>の無料サンプルをお送りします。</div>
        <div class="title-bottom-2">この機会に、食材の調理の簡便さ、料理の味をご確認ください</div>
        <div class="main-btn">
          <a href="<?php bloginfo('url'); ?>/entry-sample/" class="btn btn-cta-main"><small>ご希望者には やわらか食・ムース食もお付けします！</small><span class="fa fa-caret-right"></span> 無料試食に申し込む</a>
        </div>
        <div class="sub-btn">
          <a href="<?php bloginfo('url'); ?>/contact/" class="btn btn-cta-sub"><span class="fa fa-caret-right"></span> お問い合わせはこちら</a>
        </div>
      </div>
    </div>
	</div>
</div>
<div id="footer-contact">
	<div class="container">
		<div class="top">「らくらく御膳」に関するお問い合わせはこちら</div>
		<div class="tel-wrap"><span class="tel"><span class="fa fa-phone"></span> <a href="tel:0120186969">0120-18-6969<span class="ruby1">い～わ</span><span class="ruby2">らくらく</span></a></span><span class="hours">９：００～１８：００</span></div>
		<div class="staff">【担当者　森永・子迫・竹内】</div>
		<div class="note">● ご相談・お見積は無料です！<br>●ZoomやSkypeでのご相談も可能です。</div>
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/contact/" class="btn btn-footer"><span class="split"><span class="fa fa-envelope-o"></span></span>WEBフォームからお問い合わせ</a>
		</div>
		<div class="close"><p>完全調理済み食材「らくらく御膳」を導入することで、味や労務管理の不安定な食事業務の安定化をはかります。</p></div>
	</div>
</div>
<?php endif; ?>
<div id="footer">
  <div class="container">
    <div class="nav-wrap hidden-xs hidden-sm">
      <nav>
        <ul class="clearfix">
          <li><a href="<?php bloginfo('url'); ?>/about/">らくらく御膳とは</a></li>
          <li><a href="<?php bloginfo('url'); ?>/voice/">ご利用者様の声</a></li>
          <li><a href="<?php bloginfo('url'); ?>/flow/">お申込みからお届けまで</a></li>
          <li><a href="<?php bloginfo('url'); ?>/company/">企業情報</a></li>
          <li><a href="<?php bloginfo('url'); ?>/contact/">お問い合わせ</a></li>
        </ul>
      </nav>      
      <nav>
        <ul class="clearfix">
          <li><a href="<?php bloginfo('url'); ?>/entry-sample/">無料試食のお申し込み</a></li>
          <li><a href="<?php bloginfo('url'); ?>/entry/">購入のお申し込み</a></li>
          <li><a href="<?php bloginfo('url'); ?>/faq/">よくある質問</a></li>
        </ul>
      </nav>      
<?php if(isset($_GET['type']) && $_GET['type'] == 'tokuyo' ): ?>
<?php else: ?>
      <nav>
        <ul class="clearfix">
          <li><a href="<?php bloginfo('url'); ?>/?type=tokuyo">特養（特別養護老人ホーム）向け完全調理済み食材 らくらく御膳 - 施設専用 配食・宅配サービス</a></li>
        </ul>
      </nav>      
<?php endif; ?>
    </div>
    <div class="logo-wrap">
      <div class="logo">
        <a href="https://ai-service.jp/" target="_blank"><img src="<?php bloginfo('url'); ?>/img/footer_logo.jpg" alt="アイサービス株式会社"></a>
      </div>
      <div class="address">
		【本社】<br>
        〒722-0212 広島県尾道市美ノ郷町本郷1-123<br>
        TEL.0848-40-0112<br>
        FAX.0848-40-0113 <br>
        URL.<a href="https://ai-service.jp/" target="_blank">https://ai-service.jp</a><br>
		<br>
		【東日本事業所】<br>
		〒221-0056　神奈川県横浜市神奈川区金港町7‐3金港ビル7F<br>
		TEL.050-6875-7833
      </div>
    </div>
  </div>
</div>
<div id="fixed-nav">
  <div id="sp-menu-container">
    <div id="sp-menu" class="pointer"><span class="bar"></span><span class="bar"></span><span class="bar"></span></div>
  </div>
  <div class="container">
    <nav>
      <ul class="menu list-unstyled clearfix">
          <li><a href="<?php bloginfo('url'); ?>/">HOME</a></li>
          <li><a href="<?php bloginfo('url'); ?>/about/">らくらく御膳とは</a></li>
          <li><a href="<?php bloginfo('url'); ?>/voice/">ご利用者様の声</a></li>
          <li><a href="<?php bloginfo('url'); ?>/flow/">お申込みからお届けまで</a></li>
          <li><a href="<?php bloginfo('url'); ?>/company/">企業情報</a></li>
          <li><a href="<?php bloginfo('url'); ?>/contact/">お問い合わせ</a></li>
          <li><a href="<?php bloginfo('url'); ?>/entry-sample/">無料試食のお申し込み</a></li>
          <li><a href="<?php bloginfo('url'); ?>/entry/">購入のお申し込み</a></li>
        <li class="tel"><a href="tel:0120186969"><small>ご質問・お問い合わせ</small> <span class="fa fa-phone"></span> 0120-18-6969</a></li>
      </ul>
    </nav>
  </div>
</div>
<div id="fixed-mobile-cta" class="visible-xs">
  <div class="contact tel">
    <a href="tel:0120186969"><img src="<?php bloginfo('url'); ?>/img/mobile_fix_cta_tel.png" alt="電話" class="img-responsive center-block"></a>
  </div>
  <div class="sample">
    <a href="<?php bloginfo('url'); ?>/entry-sample/"><img src="<?php bloginfo('url'); ?>/img/mobile_fix_cta_sample.png" alt="無料試食" class="img-responsive center-block"></a>
  </div>
</div>
<div id="fixed-mobile-cta-view" class="visible-xs">
  <div class="wrap">
    <div class="close">
      <div class="fa fa-times"></div>
      閉じる
    </div>
    <div class="title">
      お電話でのお問い合わせ<br>無料試食のお申し込み
    </div>
    <div class="tap">
      <a href="tel:0120186969" data-gtm-click="tap-cta-tel"><span class="fa fa-phone"></span>0120-18-6969<small>（タップして電話）</small></a>
    </div>
    <div class="note">
      【受付時間】９：００～１８：００<br>【担当者】　森永・子迫・竹内
    </div>
    <div class="links">
      <a href="<?php bloginfo('url'); ?>/entry-sample/"><span class="fa fa-arrow-right"></span>フォームから無料試食のお申し込み</a>
      <a href="<?php bloginfo('url'); ?>/contact/"><span class="fa fa-arrow-right"></span>フォームからお問い合わせ</a>
    </div>
  </div>
</div>
<?php /*
<div id="fixed-popup-cta" class="hidden-xs popup-1">
  <div class="popup-wrap">
    <div class="add">
      <span class="add-inner">
        <img src="<?php bloginfo('url'); ?>/img/cta_popup_add.svg" alt="常食とリンクしたやわらか食・ムース食もお付けします！" class="img-responsive center-block">
        <span class="mark"><img src="<?php bloginfo('url'); ?>/img/cta_popup_add_mark.png" alt="今なら" class="img-responsive center-block"></span>
      </span>
    </div>
    <div class="popup-row">
      <figure><img src="<?php bloginfo('url'); ?>/img/cta_popup.png" alt="無料試食" class="img-responsive center-block"></figure>
      <div class="text">
        <div class="text-1">まずは無料試食をお試しください。</div>
        <div class="text-2"><strong>昼食献立６人分</strong>の<br>無料サンプルをお送りします。</div>
      </div>
      <div class="submit">
        <div class="micro">＼簡単！２０秒でお申し込み／</div>
        <a href="<?php bloginfo('url'); ?>/entry-sample/" class="btn btn-cta-main"><span class="fa fa-angle-right"></span> 無料試食のお申し込み</a>
      </div>
    </div>
    <div class="close">
      <div class="fa fa-times"></div>
    </div>
  </div>
</div>
*/ ?>
<div id="fixed-popup-cta" class="hidden-xs popup">
<?php /* ABテスト　右下にCTAボタン */ ?>
  <div class="popup-wrap--right">
    <a href="<?php bloginfo('url'); ?>/entry-sample/">
      <picture>
        <source media="(min-width: 1700px)" srcset="<?php bloginfo('url'); ?>/img/float_cta_right_250.jpg">
        <img src="<?php bloginfo('url'); ?>/img/float_cta_right.jpg" alt="無料試食" class="">
      </picture>
    </a>
    <div class="close">
      <div class="fa fa-times"></div>
    </div>
  </div>
<?php /* / ABテスト　右下にCTAボタン */ ?>

</div>

</div><!-- #page -->
<div id="back-top"><a href="#page"><span class="fa fa-angle-up"></span></a></div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.smoothScroll.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.scrolldepth.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.rakuraku-gozen.js?ver=0825" type="text/javascript"></script>
<?php if(!isset($_GET['type'])): ?>
<script src="//sitest.jp/tracking/sitest_js?p=5d75a01fd924d" async></script>
<?php endif; ?>
<script type="text/javascript">var Kairos3Tracker = "aiservice";</script><script type="text/javascript" charset="utf-8" src="//c.k3r.jp"></script>
<!-- rentracks tag -->
<script type="text/javascript">
(function(callback){
var script = document.createElement("script");
script.type = "text/javascript";
script.src = "https://www.rentracks.jp/js/itp/rt.track.js?t=" + (new Date()).getTime();
if ( script.readyState ) {
script.onreadystatechange = function() {
if ( script.readyState === "loaded" || script.readyState === "complete" ) {
script.onreadystatechange = null;
callback();
}
};
} else {
script.onload = function() {
callback();
};
}
document.getElementsByTagName("head")[0].appendChild(script);
}(function(){}));
</script>
<script type="text/javascript" src="js/slick/slick.min.js"></script>
<script>
$(document).ready(function(){
  $('.event-slide-1').slick({
  	autoplay: true,
  	dots: true,
  	infinite: true,
  	pauseOnHover: false,
  	slidesToShow: 2,
  	slidesToScroll: 1
  });
  $('.event-slide-2').slick({
  	autoplay: true,
  	dots: true,
  	infinite: true,
  	pauseOnHover: false,
  	slidesToShow: 2,
  	slidesToScroll: 1
  });
});
</script>
<script async src="https://s.yimg.jp/images/listing/tool/cv/ytag.js"></script>
<script>
window.yjDataLayer = window.yjDataLayer || [];
function ytag() { yjDataLayer.push(arguments); }
ytag({
  "type":"yss_retargeting",
  "config": {
    "yahoo_ss_retargeting_id": "1000115327",
    "yahoo_sstag_custom_params": {
    }
  }
});
</script>
</body>
</html>