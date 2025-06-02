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
<link href="<?php bloginfo('url'); ?>/css/style.css?ver=20181121" rel="stylesheet" type="text/css" />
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
		<div class="el-1 hidden-xs">
			<img src="<?php bloginfo('url'); ?>/img/home/mv_1.png" alt="らくらく御膳で給食業務のコストダウンと負担軽減" class="img-responsive">
		</div>
		<div class="el-2 hidden-xs">
			<img src="<?php bloginfo('url'); ?>/img/home/mv_2.png" alt="３ステップで料理が完成" class="img-responsive">
			<div class="el-car">
				<img src="<?php bloginfo('url'); ?>/img/home/mv_car.png" alt="全国対応" class="img-responsive hidden-sm">
			</div>
		</div>
		<div class="visible-xs">
			<img src="<?php bloginfo('url'); ?>/img/home/mv_1_xs.png" alt="らくらく御膳で給食業務のコストダウンと負担軽減" class="img-responsive">
		</div>
	</div>
</div>
<div id="menu-pdf">
	<div class="container">
		<a href="pdf/menu2019-01.pdf" target="_blank" class="btn add-event"><span class="fa fa-file-pdf-o"></span> 献立表をみる（調理写真あり）</a>
		<div class="attn">※ 献立は仕入れ、配送状況により変わる場合がございます。</div>
	</div>
</div>
<div id="featured-cta">
	<div class="container">
	    <div class="cta-wrap opt-b">
	      <div class="image-col">
	        <figure><img src="<?php bloginfo('url'); ?>/img/cta.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block"></figure>
	      </div>
	      <div class="main-col">
	        <div class="title">まずは無料試食をお試しください。</div>
	        <div class="title-bottom">ご希望のかたに、<br><strong>昼食献立６人分</strong>の無料サンプルをお送りします。
	        	<?php /* ABテスト <br><span style="font-size:16px;font-weight:bold;color:#27AB39;line-height: 1.1;">（多くの職員、利用者様でご評価いただけます）</span> */ ?>
	        </div>
	        <div class="title-bottom-2">この機会に、食材の調理の簡便さ、料理の味をご確認ください</div>
	        <div class="main-btn">
	          <a href="<?php bloginfo('url'); ?>/entry-sample/" class="btn btn-cta-main"><small>らくらく御膳</small><span class="fa fa-caret-right"></span> 無料試食に申し込む</a>
	        </div>
	        <div class="sub-btn">
	          <a href="<?php bloginfo('url'); ?>/entry/" class="btn btn-cta-sub"><span class="fa fa-caret-right"></span> ご購入のお申込みはこちら</a>
	        </div>
	      </div>
	    </div>
	</div>
</div>
<div id="home-outline">
	<div class="container">
		<h2 class="home-heading-2" id="どうして、コストダウンと負担軽減ができるの？">どうして、コストダウンと負担軽減ができるの？</h2>
		<img src="<?php bloginfo('url'); ?>/img/home/outline.png" alt="施設の食事のコストダウンと負担軽減に貢献します！" class="hidden-xs img-responsive center-block" style="margin:30px 0;">
		<img src="<?php bloginfo('url'); ?>/img/home/outline_xs.png" alt="施設の食事のコストダウンと負担軽減に貢献します！" class="visible-xs img-responsive center-block" style="margin:30px 0;">
	</div>	
</div>
<div id="home-reason" class="content-content">
	<div class="container">
		<h2 class="home-heading-2" id="「らくらく御膳」が選ばれる理由">「らくらく御膳」が選ばれる理由</h2>
		<div class="_tight">
			<div class="row">
				<div class="col-sm-4">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/03.jpg" alt="柔軟な禁止食対応が可能" class="img-responsive center-block"></figure>
					<h3 class="reason-heading">柔軟な禁止食対応が可能<br>全食材に個食パックあり</h3>
					<p>すべての食材に個食パックをご準備。<br>禁止食対応は、特定原材料７品目、特定原材料に準ずる食品が２０品目の<span class="underline">合計２７品目に対応</span>します。<br>その他、献立のカスタマイズにも対応します。</p>
				</div>
				<div class="col-sm-4">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/02.jpg" alt="高齢者でも食べやすい管理栄養士のつくる献立" class="img-responsive center-block"></figure>
					<h3 class="reason-heading">高齢者でも食べやすい<br>管理栄養士のつくる献立</h3>
					<p>「らくらく御膳」は、管理栄養士が献立を作成。<br>栄養士のいない施設でも、栄養バランスのとれた美味しい食事が提供できます。<br>高齢者に食べやすい、<span class="underline">やわらか食、ムース食</span>もあります。</p>
				</div>
				<div class="col-sm-4">
					<figure><img src="<?php bloginfo('url'); ?>/img/home/01.jpg" alt="料金の目安は朝昼夕3食で８４０円" class="img-responsive center-block"></figure>
					<h3 class="reason-heading">料金の目安は<br>朝昼夕3食で８４０円<small>※</small></h3>
					<p>「らくらく御膳」は完全調理済み食材を冷凍パックで配送するから、温めて盛り付けるだけで料理が完成します。<br><span class="underline">調理師と調理施設のコストを大幅削減</span>できます。<br><small>※食数、配送回数等、ご希望内容により別途お見積り致します。</small></p>
				</div>
			</div>
		</div>
		<div class="oseti-wrap">
			<div class="oseti">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/12.jpg" alt="多彩で豊富な行事食も通常価格でご提供" class="img-responsive center-block"></figure>
				<h3 class="reason-heading oseti-heading">多彩で豊富な行事食も、通常価格でご提供</h3>
				<p>利用者が食事を楽しみにしていただけるように、種類が豊富で多彩は行事食をご用意しています。<span class="underline">行事食は通常価格</span>でご提供いたします。</p>
				<div class="voice">
					<div class="voice-image"><img src="<?php bloginfo('url'); ?>/img/voice_2.jpg" alt="通常価格で行事食の提供がうれしい" class="img-responsive center-block"></div>
					<div class="voice-talk">
						<div class="talk">特に1月は「<strong>おせち盛り</strong>」と言う特別食が通常価格と言うことで非常に驚きました</div>
					</div>
				</div>
				<div style="text-align:center;"><a href="pdf/oseti-2019.pdf" class="btn btn-default text-none" target="_blank">2019年お正月献立（PDF)</a></div>
				<div class="clearfix"></div>
			</div>		
		</div>
	    <div class="cta-wrap" style="border:0;margin:20px 0;">
	      <div class="main-col">
	        <div class="main-btn">
	          <a href="<?php bloginfo('url'); ?>/entry-sample/" class="btn btn-cta-main"><small>らくらく御膳</small><span class="fa fa-caret-right"></span> 無料試食に申し込む</a>
	        </div>
	      </div>
	    </div>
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
						<div class="text">利用者が飽きないように多彩な行事食をご用意。</div>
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
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/about/#a-2" class="btn btn-default">まだあります！「らくらく御膳」が選ばれる理由</a>
		</div>
<?php /* ABテスト用
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/about/#a-2" class="btn btn-default">もっと詳しく！「らくらく御膳」が選ばれる理由</a>
		</div>

*/?>

	</div>
</div>
<div id="home-cost">
	<div class="container">
		<h2 class="home-heading-2" id="こんなにかかっている食事コスト！これだけ削減できます">こんなにかかっている食事コスト！これだけ削減できます</h2>
		<div class="row">
			<div class="col-sm-3">
				<img src="<?php bloginfo('url'); ?>/img/home/04.png" alt="把握していますか？あなたの施設の食事コスト" class="img-responsive center-block">
			</div>
			<div class="col-sm-9">
				<h3 class="cost-heading">把握していますか？あなたの施設の食事コスト</h3>
				<p>らくらく御膳を導入して、コスト削減したケースをご紹介します。<br>
				ご紹介するシミュレーションは、食材費と人件費（管理費）の削減効果です。<br>
				光熱費、厨房設備費を考慮すると、更に削減効果は高まります。
				</p>
			</div>
		</div>
		<h3 class="const-heading-case">- らくらく御膳導入シミュレーション -</h3>
		<div class="case-title">
			<dl>
				<dt><span class="fa fa-line-chart"></span> サービス付き高齢者向け住宅導入事例</dt>
				<dd>・ご利用者３０名<br>・外部給食業者に委託</dd>
			</dl>
		</div>
		<figure><img src="<?php bloginfo('url'); ?>/img/case_2.png" alt="サービス付き高齢者向け住宅導入事例" class="img-responsive center-block"></figure>
		<div class="case-result">
			削減効果　－５６６，０００円／月<br>
		</div>
		<div class="case-result-note">
			※ 食材単価は基本ベースでの算出となります。
		</div>
<style>
.page-home #home-cost .btn-wrap {
    margin: 30px 0 30px;
    text-align: center;
}
.page-home #home-cost .btn-wrap .btn {
    font-size: 23px;
}
</style>

		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/about/#a-1" class="btn btn-default">食事に関わるコストと悩みを解消します</a>
		</div>
	</div>
</div>
<div id="home-step">
	<div class="container">
		<h2 class="home-heading-2" id="カンタン！らくらく御膳の調理方法">カンタン！らくらく御膳の調理方法</h2>
		<div class="row">
			<div class="col-sm-3">
				<img src="<?php bloginfo('url'); ?>/img/home/05.png" alt="わずか、３ステップで料理が完成します" class="img-responsive center-block">
			</div>
			<div class="col-sm-9">
				<h3 class="step-heading">わずか、３ステップで料理が完成します</h3>
				<p>温めて、盛り付けるだけで料理が完成。<br>管理栄養士のつくった献立が、出来立ての美味しさそのままに提供できます。<br>調理経験のないスタッフや、調理資格のないスタッフでも、料理の提供が可能になります。</p>
				<p class="time">
					完全調理済み食材を冷凍パックで配送します。<br>そのため、1人1時間の作業で約３０食の提供可能です。
				</p>
			</div>
		</div>
		<div class="spacer spacer-20"></div>
		<div class="row">
			<div class="col-sm-4">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/07.jpg" alt="１．湯煎（解凍）" class="img-responsive center-block"></figure>
				<div class="flow-heading">１．湯煎（解凍）</div>
			</div>
			<div class="col-sm-4">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/08.jpg" alt="２．バットに移す" class="img-responsive center-block"></figure>
				<div class="flow-heading">２．バットに移す</div>
			</div>
			<div class="col-sm-4">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/09.jpg" alt="３．盛り付けて完成！" class="img-responsive center-block"></figure>
				<div class="flow-heading">３．盛り付けて完成！</div>
			</div>
		</div>
<div class="video-wrapper">
<div class="iframe-wrap">
<iframe width="640" height="360" src="https://www.youtube.com/embed/ziQPjMkN9_M?rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
</div>
</div>
<!--
		<div class="video-wrapper">
		<video controls poster="<?php bloginfo('url'); ?>/img/home/video.jpg" preload><source src="<?php bloginfo('url'); ?>/rakurakugozen_2.mp4" type="video/mp4" ></video>
		</div>
-->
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
	          <a href="<?php bloginfo('url'); ?>/entry-sample/" class="btn btn-cta-main"><small>らくらく御膳</small><span class="fa fa-caret-right"></span> 無料試食に申し込む</a>
	        </div>
	        <div class="sub-btn">
	          <a href="<?php bloginfo('url'); ?>/entry/" class="btn btn-cta-sub"><span class="fa fa-caret-right"></span> ご購入のお申込みはこちら</a>
	        </div>
	      </div>
	    </div>
	</div>
</div>
<div id="home-factory">
	<div class="container">
		<h2 class="home-heading-2" id="製造メーカーなので食材発注から製造・発送まで自社対応">製造メーカーなので食材発注から製造・発送まで自社対応</h2>
		<div class="row">
			<div class="col-sm-5">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/10.jpg" alt="自社工場をもつ、製造メーカーです" class="img-responsive center-block"></figure>
			</div>
			<div class="col-sm-7">
				<h3 class="factory-heading">国内に自社工場をもつ、製造メーカー。<br>だから、安心してご利用いただいています。</h3>
				<p>献立作成→食材発注→製造→梱包→発送までの全てを自社対応。</p>
				<p>HACCP認定の自社工場のため、徹底した管理のもとでの作業となり安心、安全をご提供。</p><p>厳選された食材を使用し、日々の品質改良により高いご満足もご提供。</p>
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
						<figure><img src="<?php bloginfo('url'); ?>/img/voice_1.jpg" alt="やわらか食と禁止食対応" class="img-responsive center-block"></figure>
					</div>
					<div class="talk">
						<h3 class="customer-heading">やわらか食と禁止食対応</h3>
						<small>特別養護老人ホーム／東京都　Ｔ様</small>
						<p>コスト削減ができる上に、やわらか食が大変好評ですし、禁止食対応にも大変満足しております。</p>
					</div>
				</div>
			</div>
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
		</div>
		<div class="row">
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
						<figure><img src="<?php bloginfo('url'); ?>/img/voice_9.jpg" alt="食べやすい大きさや、やわらかさです" class="img-responsive center-block"></figure>
					</div>
					<div class="talk">
						<h3 class="customer-heading">通常価格で行事食の提供がうれしい</h3>
						<small>特別養護老人ホーム／神奈川県　Y様</small>
						<p>特に1月は「おせち盛り」と言う特別食が通常価格と言うことで非常に驚きました</p>
					</div>
				</div>
			</div>
			<div class="col-sm-6">
				<div class="item-wrap">
					<div class="image">
						<figure><img src="<?php bloginfo('url'); ?>/img/voice_6.jpg" alt="何かあった場合の対応が迅速。" class="img-responsive center-block"></figure>
					</div>
					<div class="talk">
						<h3 class="customer-heading">手作りの食事にも負けてないです！</h3>
						<small>サービス付き高齢者向け住宅／東京都　Ｓ様</small>
						<p>以前の職場では毎日手作りで料理を出していました。「らくらく御膳」は盛り付けるだけで、手作りにも負けない 料理が出せるのでありがたいです。</p>
					</div>
				</div>
			</div>
		</div>
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/voice/" class="btn btn-default">お客様の声、集まってます</a>
		</div>
	</div>
</div>
<div id="home-faq">
	<div class="container">
		<h2 class="home-heading-2" id="よくある質問">よくある質問</h2>
		<div class="row">
			<div class="col-sm-6">
				<div class="faq-item">
					<dl>
						<dt>禁止食の差し替えはできますか？</dt>
						<dd>はい。個々の喫食者に対応できます。</dd>
					</dl>
				</div>
			</div>
			<div class="col-sm-6">
				<div class="faq-item">
					<dl>
						<dt>キザミ食、ミキサー食はありますか？</dt>
						<dd>キザミ食のかわりにやわらか食がございます。<br>形を残したままやわらかく製造していますのでキザミ食のかわりになります。<br>ミキサー食はムース食がございます。</dd>
					</dl>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-6">
				<div class="faq-item">
					<dl>
						<dt>半端な数の注文でも大丈夫ですか？</dt>
						<dd>全ての献立に個食パック（一人前）がございますので必要な数量での、ご注文をお受けしております。</dd>
					</dl>
				</div>
			</div>
			<div class="col-sm-6">
				<div class="faq-item">
					<dl>
						<dt>人員の確保が難しいのですが、らくらく御膳の使用は可能ですか？</dt>
						<dd>らくらく御膳は完全調理済食材です。　しかも滅菌もおこなっていますので施設様では湯煎で温めていただく（流水解凍の物もあり）のみとなり少人数での食事提供が可能です。</dd>
					</dl>
				</div>
			</div>
		</div>
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/faq/" class="btn btn-default">その他のよくある質問</a>
		</div>
	</div>
</div>
<?php include('footer.php'); ?>
</div><!-- #page -->
<div id="back-top"><a href="#page"><span class="fa fa-angle-up"></span></a></div>
<script src="<?php bloginfo('url'); ?>/js/jquery.min.js"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.smoothScroll.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.scrolldepth.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.rakuraku-gozen.js" type="text/javascript"></script>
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
</body>
</html>