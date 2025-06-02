<?php
define('INDEX', 1);
define('PAGE', 'home');
include_once('function.php');

$referer_css = '';
if(!isset($_SERVER['HTTP_REFERER']) || (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'],'rakuraku-gozen') === false && strpos($_SERVER['HTTP_REFERER'],'ai-service') === false)) {
	$referer_css = ' no-referer';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>高齢者施設向け完全調理済み食材 らくらく御膳 - 施設専用 配食・宅配サービス</title>
<meta name="description" content="" />
<meta name="keywords" content="" />
<link rel="stylesheet" id="font-awesome-css"  href="<?php bloginfo('url'); ?>/font-awesome-4.3.0/css/font-awesome.min.css" type="text/css" media="all" />
<link href="<?php bloginfo('url'); ?>/css/style.css?ver=218" rel="stylesheet" type="text/css" />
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
<div id="page">
<?php include('header.php'); ?>
<div id="featured">
	<div class="container">
		<div class="img-wrap">
			<picture>
				<source media="(max-width: 797px)" srcset="<?php bloginfo('url'); ?>/img/home/mv_8_xs.jpg?1">
				<img src="<?php bloginfo('url'); ?>/img/home/mv_8.jpg?1"  alt="らくらく御膳でコストダウンと人材不足の解消" class="img-responsive center-block">
			</picture>
			<div class="btn-wrap" style="position: relative;">
				<a href="<?php bloginfo('url'); ?>/entry-sample/">
					
					<picture>
						<source media="(max-width: 797px)" srcset="<?php bloginfo('url'); ?>/img/home/mv_button_xs.png">
						<img src="<?php bloginfo('url'); ?>/img/home/mv_button.png?2" alt="無料試食に申し込む" class="img-responsive center-block">
					</picture>
				</a>
			</div>
<?php if(isset($_GET['type']) && $_GET['type'] == 'tokuyo' ): ?>
	<div class="container">
		<div class="tokuyo-banner" style="margin-top:30px;margin-bottom: 20px;">
			<a class="inner" href="about/#a-3">
				<span class="image"><img src="<?php bloginfo('url'); ?>/img/home/tokuyo.jpg" alt="柔軟な禁止食対応が可能" class="img-responsive center-block"></span>
				<span class="text">
					らくらく御膳が特別養護老人ホームに<br class="hidden-xs hidden-sm">喜ばれる３つの理由<span class="fa fa-arrow-right"></span>
				</span>
			</a>
		</div>
	</div>
<?php endif; ?>
		</div>
	</div>	
</div>
<div id="menu-pdf">
	<div class="container">
		<a href="https://ai-service.jp/rakuraku-gozen/pdf/menu_rakuraku-gozen.pdf" target="_blank" class="btn add-event"><span class="fa fa-file-pdf-o"></span> 献立表をみる<br class="visible-xs">（調理写真あり）</a>
		<div class="attn">※ 献立は仕入れ、配送状況により変わる場合がございます。</div>
	</div>
</div>
<div id="seminar">
	<div class="container">
		<div class="inner">
			<h2>高齢者施設・介護事業者様向けセミナーのご案内</h2>
<?php if(1 || isset($_GET['seminar']) && $_GET['seminar'] == 'banner' ): ?>
<style>
	#seminar {
		margin-bottom: 30px;
	}
	#seminar h2 {
		padding: 5px;
		color: #fff;
		font-size: 20px;
		text-align: center;
		background: #f34c82;
	}
	#seminar img {
		max-width:  100%;
		height: auto;
	}
	#seminar .inner {
		max-width:  800px;
		margin-left: auto;
		margin-right: auto;
		padding: 5px;
		border:  1px solid #eee;
	}
	#seminar dl {
		display: flex;
		align-items:  center;
		font-size: 17px;
	}
	#seminar dl > * {
		padding: 10px 15px;
	}
	#seminar dt {
		width: 40%;
	}
	#seminar dd {
		width: 60%;
	}
	#seminar .btn {
		margin-top: 20px;
	}
</style>
			<dl class="seminar-banner">
				<dt><img src="img/seminar.jpg" alt=""></dt>
				<dd><strong>2021年11月11日（木）開催<br>給食の「お悩み」を解決したい方のための『朝食革命』</strong><br><br>・オンライン配信あり<br>・ご参加無料（先着100名）<br><a href="#" class="btn btn-cta-sub"><span class="fa fa-caret-right"></span> 詳細はこちら</a></dd>
			</dl>
<?php else: ?>
<style>
	#seminar {
		margin-bottom: 30px;
		padding-bottom: 20px;
		border-bottom:  1px solid #eee;
	}
	#seminar h2 {
		margin-bottom: 10px;
		padding: 5px;
		color: #fff;
		font-size: 20px;
		text-align: center;
		background: #f34c82;
	}
	#seminar img {
		max-width:  100%;
		height: auto;
	}
	#seminar a {
		color: #453525;
	}
	#seminar .inner {
	}
	#seminar dl {
		display: flex;
		align-items:  center;
		font-size: 17px;
	}
	#seminar dl > * {
		padding: 10px 15px;
	}
	#seminar dt {
	}
	#seminar dd {
	}
</style>
			<dl class="seminar-text">
				<dt>2021年11月11日（木）開催</dt>
				<dd><a href="#"><span class="fa fa-caret-right"></span> <strong>給食の「お悩み」を解決したい方のための『朝食革命』</strong> [オンライン配信あり]</a></dd>
			</dl>
<?php endif; ?>		
		</div>
	</div>
</div>
<div id="home-trauble">
	<div class="container">
		<h2 class="home-heading-2">高齢者施設の調理に関する<br>こんなお悩みありませんか？</h2>
		<ul>
			<li><span>深刻な人手不足。スタッフも疲弊している</span></li>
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
	<h2 class="home-heading-2">高齢者施設の調理のお悩み<br>「らくらく御膳」なら解決できます！</h2>
	<div class="solution-mv">
		<img src="<?php bloginfo('url'); ?>/img/home/solution_mv.jpg" alt="" class="hidden-xs img-responsive center-block">
		<img src="<?php bloginfo('url'); ?>/img/home/solution_mv_xs.jpg" alt="" class="visible-xs img-responsive center-block">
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
<div id="home-reason" class="content-content">
	<div class="container">
		<h2 class="home-heading-2" id="「らくらく御膳」が選ばれる理由">「らくらく御膳」が選ばれる理由</h2>
		<div class="reason-row-wrap">
			<div class="reason-row reason-row--select">
				<div class="reason-col">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/14.png" alt="高齢者でも食べやすい管理栄養士のつくる献立" class="img-responsive center-block"></figure>
				</div>
				<div class="reason-col">
					<h3 class="reason-heading">選択食プランもある<br>豊富で自由度のある献立プラン</h3>
					<p>基本献立に麺類や丼など追加や回数も自由に設定可能です</p>
					<ol class="reason-ol">
						<li><span class="underline">選択食献立があります</span></li>
						<li><span class="underline">その他、自由度の高い献立が可能</span></li>
						<li><span class="underline">常食とリンクした豊富な形態食</span></li>
						<li><span class="underline">万全の禁止食対応</span></li>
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
			<?php /*
			<div class="reason-row">
				<div class="reason-col">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/special.png" alt="多彩で豊富な行事食も通常価格でご提供" class="img-responsive center-block"></figure>
				</div>
				<div class="reason-col">
					<h3 class="reason-heading">多彩で豊富な行事食も<br>通常価格でご提供</h3>
					<p>利用者が食事を楽しみにしていただけるように、種類が豊富で多彩な行事食をご用意しています。<span class="underline">行事食は通常価格</span>でご提供いたします。<br>
					また施設で献立を決定できる特別食もご用意しています。</p>
				</div>
			</div>
								<div class="event-slide">
					<figure><img src="<?php bloginfo('url'); ?>/img/event/1.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
					<figure><img src="<?php bloginfo('url'); ?>/img/event/2.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
					<figure><img src="<?php bloginfo('url'); ?>/img/event/3.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
					<figure><img src="<?php bloginfo('url'); ?>/img/event/4.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
					<figure><img src="<?php bloginfo('url'); ?>/img/event/5.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
					<figure><img src="<?php bloginfo('url'); ?>/img/event/6.jpg" alt="多彩で豊富な行事食" class="img-responsive"></figure>
					</div>
					*/ ?>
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
			<a class="inner" href="about/#a-3">
				<span class="image"><img src="<?php bloginfo('url'); ?>/img/home/tokuyo.jpg" alt="柔軟な禁止食対応が可能" class="img-responsive center-block"></span>
				<span class="text">
					らくらく御膳が特別養護老人ホームに<br class="hidden-xs hidden-sm">喜ばれる３つの理由<span class="fa fa-arrow-right"></span>
				</span>
			</a>
		</div>
<?php endif; ?>
	</div>
</div>

<div id="home-factory">
	<div class="container">
		<h2 class="home-heading-2">給食受託をおこなっている製造メーカーだから<br>施設の食事の課題に寄り添った対応ができる</h2>
		<div class="row">
			<div class="col-sm-5">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/10.jpg?2" alt="自社工場をもつ、製造メーカーです" class="img-responsive center-block"></figure>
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
	        <div class="title">まずは無料試食をお試しください。</div>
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
					<dt>高齢者施設向け完全調理済み食材　らくらく御膳</dt>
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
<?php include('footer-popup.php'); ?>
</div><!-- #page -->
<div id="back-top"><a href="#page"><span class="fa fa-angle-up"></span></a></div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.smoothScroll.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.scrolldepth.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.rakuraku-gozen.js?ver=0825" type="text/javascript"></script>
<!-- Yahoo Code for your Target List -->
<script type="text/javascript" language="javascript">
/* <![CDATA[ */
var yahoo_retargeting_id = 'LC92O2KP3O';
var yahoo_retargeting_label = '';
var yahoo_retargeting_page_type = '';
var yahoo_retargeting_items = [{item_id: '', category_id: '', price: '', quantity: ''}];
/* ]]> */
</script>
<script type="text/javascript" language="javascript" src="https://b92.yahoo.co.jp/js/s_retargeting.js"></script>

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
<script src="//sitest.jp/tracking/sitest_js?p=5d75a01fd924d" async></script>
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
</body>
</html>