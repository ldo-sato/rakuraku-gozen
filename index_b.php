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
<link href="<?php bloginfo('url'); ?>/css/style.css?ver=08291" rel="stylesheet" type="text/css" />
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
<body class="page-home">
<div id="page">
<?php include('header.php'); ?>
<div id="featured">
	<div class="container">
		<div class="img-wrap">
			<picture>
				<source media="(max-width: 797px)" srcset="<?php bloginfo('url'); ?>/img/home/mv_6_xs.jpg?1">
				<img src="<?php bloginfo('url'); ?>/img/home/mv_4.jpg"  alt="らくらく御膳でコストダウンと人材不足の解消" class="img-responsive center-block">
			</picture>
			<div class="btn-wrap" style="position: relative;margin-top: 5px;">
				<a href="<?php bloginfo('url'); ?>/entry-sample/">
					
					<picture>
						<source media="(max-width: 797px)" srcset="<?php bloginfo('url'); ?>/img/home/mv_button_xs_9c.png?2">
						<img src="<?php bloginfo('url'); ?>/img/home/mv_button_9c.png" alt="無料試食に申し込む" class="img-responsive center-block">
					</picture>
				</a>
			</div>
		</div>
	</div>	
</div>
<?php if(isset($_GET['type']) && $_GET['type'] == 'tokuyo' ): ?>
	<div class="container">
		<div class="tokuyo-banner" style="margin-bottom: 20px;">
			<a class="inner" href="about/#a-3">
				<span class="image"><img src="<?php bloginfo('url'); ?>/img/home/tokuyo.jpg" alt="柔軟な禁止食対応が可能" class="img-responsive center-block"></span>
				<span class="text">
					らくらく御膳が特別養護老人ホームに<br class="hidden-xs hidden-sm">喜ばれる３つの理由<span class="fa fa-arrow-right"></span>
				</span>
			</a>
		</div>
	</div>
<?php endif; ?>
<div id="menu-pdf">
	<div class="container">
		<a href="http://ai-service.jp/rakuraku-gozen/pdf/menu_rakuraku-gozen.pdf" target="_blank" class="btn add-event"><span class="fa fa-file-pdf-o"></span> 献立表をみる<br class="visible-xs">（調理写真あり）</a>
		<div class="attn">※ 献立は仕入れ、配送状況により変わる場合がございます。</div>
	</div>
</div>
<div id="home-covid">
	<div class="container">
		<div class="flex-row">
			<div class="flex-col">
				<img src="<?php bloginfo('url'); ?>/img/home/covid.png" alt="新型コロナウイルスの感染リスク対策に調理済み食材" class="img-responsive center-block hidden-xs">	
			</div>
			<div class="flex-col">
				<p class="title">【新型コロナウイルスの感染リスク対策】として<br class="hidden-xs">冷凍の調理済み食材へのお問い合わせを多く頂いています。</p>
				<div class="toggle-wrap-xs">
					<input id="toggle-checkbox-b1" class="toggle-checkbox" type="checkbox">
					<label class="toggle-button" for="toggle-checkbox-b1"></label>
					<div class="toggle-content">
						<p class="visible-xs" style="margin-bottom: 15px;"><img src="<?php bloginfo('url'); ?>/img/home/covid.png" alt="新型コロナウイルスの感染リスク対策に調理済み食材" class="img-responsive center-block"></p>
						<p class="body">新型コロナウイルス感染症の影響で、多くの施設が<strong>感染リスク対応のため厨房における体制の見直し</strong>を検討されています。<br>
						特に厨房職員が欠員した場合、外部からの応援者はリスク増となります。したがって、<strong>現場は応援がない状態で欠員数に合わせた食事提供方法</strong>として、長期保存の可能な調理済み食材を多くの施設が検討されています。<br><strong>感染リスク管理と栄養管理の両立ができる調理済み食材</strong>の導入および運営についてお悩みの方、まずは<a href="contact/">お問い合わせ</a>下さい。</p>
					</div>

				</div>
			</div>
		</div>
	</div>
</div>
<div id="home-outline">
	<div class="container">
		<h2 class="home-heading-2">調理の人材不足にお悩みではありませんか？</h2>
		<img src="<?php bloginfo('url'); ?>/img/home/outline.png" alt="施設の食事のコストダウンと負担軽減に貢献します！" class="hidden-xs img-responsive center-block">
		<img src="<?php bloginfo('url'); ?>/img/home/outline_xs.png" alt="施設の食事のコストダウンと負担軽減に貢献します！" class="visible-xs img-responsive center-block">
		<div class="bottom-title">スタッフひとりで１時間に30~50食つくれます！</div>
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/about/#cook-step" class="btn btn-default">カンタン！「らくらく御膳」の調理方法</a>
		</div>
	</div>	
</div>
<div id="home-reason" class="content-content">
	<div class="container">
		<h2 class="home-heading-2" id="「らくらく御膳」が選ばれる理由">「らくらく御膳」が選ばれる理由</h2>
		<div class="row">
			<div class="col-sm-4">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/13.jpg" alt="料金の目安は朝昼夕3食で８４０円" class="img-responsive center-block"></figure>
				<h3 class="reason-heading">常食とリンクした<br>やわらか食・ムース食</h3>
				<p>「らくらく御膳」が<span class="underline">他社商品と違う大きな特徴</span>が、常食とリンクしたやわらか食・ムース食です。利用者の皆さまが同じ献立で食事ができると喜ばれます。食後は<span class="underline">口腔内の残留物が少なく口腔ケアも容易</span>と介護スタッフにも高評価です。</p>
			</div>
			<div class="col-sm-4">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/02.jpg" alt="高齢者でも食べやすい管理栄養士のつくる献立" class="img-responsive center-block"></figure>
				<h3 class="reason-heading">高齢者でも食べやすい<br>管理栄養士のつくる献立</h3>
				<p>「らくらく御膳」は、管理栄養士が献立を作成。<br>栄養士のいない施設でも、栄養バランスのとれた美味しい食事が提供できます。また、施設の管理栄養士には、<span class="underline">毎月の献立作成や帳票類の提示</span>など業務を徹底サポートします。</p>
			</div>
			<div class="col-sm-4">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/03.jpg" alt="柔軟な禁止食対応が可能" class="img-responsive center-block"></figure>
				<h3 class="reason-heading">全食材に個食パックあり<br>１食分からでも追加ＯＫ</h3>
				<p>「らくらく御膳」は大パック（５人分）と小パック（１人分）をご用意しております。<span class="underline">無駄のない発注でロスを出しません！</span><br>賞味期限は製造日から１年間。使い切れなかった食材は、非常食としてお使いいただけます。</p>
			</div>
		</div>


<?php /* 選ばれる8つの理由
		<div class="reason-more clearfix">
			<div class="reason-more-item">
				<div class="inner">
					<small>安心の理由１．</small>
					<h3 class="reason-more-heading">国内工場をもつ、製造メーカー</h3>
					<div class="body">
						<figure><img src="<?php bloginfo('url'); ?>/img/home/reason_more_1.jpg" alt="" class="img-responsive centerblock"></figure>
						<div class="text">国内の自社工場だから安全で安心です。HACCPに基づいた衛生管理。</div>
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
*/ ?>

		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/about/#a-2" class="btn btn-default">まだまだあります！「らくらく御膳」が選ばれる理由</a>
		</div>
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
<?php include('menu_wrap.php'); ?>
	</div>
</div>
<div id="home-price">
	<div class="container">
		<h2 class="home-heading-2" id="らくらく御膳の料金について">らくらく御膳の料金について</h2>
		<div class="row">
			<div class="col-sm-8">
				<dl>
					<dt>高齢者施設向け完全調理済み食材　らくらく御膳</dt>
					<dd class="price">朝昼夕　３食８４０円（税抜）<br><small>※食数、配送回数によって金額は変わります。</small></dd>
					<dd>料金につきましては、それぞれにご希望を伺い、別途お見積り提示させていただきます。<br>献立内容、配送回数等、ご希望に沿った形でカスタマイズも可能です。</dd>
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
<?php /* キャンペーン前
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
*/ ?>
<div>
	<div class="container">
	    <div class="cta-wrap opt-b">
	      <div class="image-col">
	        <figure><img src="<?php bloginfo('url'); ?>/img/cta_9c.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block"></figure>
	      </div>
	      <div class="main-col">
	        <div class="title">まずは無料試食をお試しください。</div>
	        <div class="title-bottom">ご希望のかたに、<br><strong>昼食献立１０人分</strong>の無料サンプルをお送りします。</div>
	        <div class="title-bottom-2"><span class="underline">※サンプル食数10人分は9月30日までのキャンペーンです。</span></div>
	        <div class="title-bottom-2" style="max-width: 560px;margin:20px auto;"><figure><img src="<?php bloginfo('url'); ?>/img/cta_9c_image.png" alt="キャンペーン内容" class="img-responsive center-block hidden-xs"><img src="<?php bloginfo('url'); ?>/img/cta_9c_image_xs.png" alt="キャンペーン内容" class="img-responsive center-block visible-xs"></figure></div>
	        <div class="title-bottom-2">この機会に、食材の調理の簡便さ、料理の味をご確認ください</div>
	        <div class="main-btn">
	          <a href="<?php bloginfo('url'); ?>/entry-sample/" class="btn btn-cta-main"><span class="fa fa-caret-right"></span> 無料試食に申し込む</a>
	        </div>
	        <div class="sub-btn">
	          <a href="<?php bloginfo('url'); ?>/contact/" class="btn btn-cta-sub"><span class="fa fa-caret-right"></span> お問い合わせはこちら</a>
	        </div>
	      </div>
	    </div>
	</div>
</div>
<div id="home-factory">
	<div class="container">
		<h2 class="home-heading-2" id="製造メーカーなので食材発注から製造・発送まで自社対応">日本国内の自社製造メーカーです</h2>
		<div class="row">
			<div class="col-sm-5">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/10.jpg" alt="自社工場をもつ、製造メーカーです" class="img-responsive center-block"></figure>
			</div>
			<div class="col-sm-7">
				<h3 class="factory-heading">広島・岡山の自社工場から月間330万食を出荷。<br>献立作成から製造・発送まで全て自社対応。
				</h3>
				<p>献立作成→食材発注→製造→梱包→発送までの全てを国内で自社対応。</p>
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
						<h3 class="customer-heading">正直美味しいです！</h3>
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
<script src="<?php bloginfo('url'); ?>/js/jquery.min.js"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.smoothScroll.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.scrolldepth.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.rakuraku-gozen.js?ver=0829" type="text/javascript"></script>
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
</body>
</html>