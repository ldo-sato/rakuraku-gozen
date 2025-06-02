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
<link href="<?php bloginfo('url'); ?>/css/style.css" rel="stylesheet" type="text/css" />
<script src="<?php bloginfo('url'); ?>/_js/ga.js" type="text/javascript"></script>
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
</head>
<body class="page-home">
<div id="page">
<?php include('header.php'); ?>
<div id="featured">
	<div class="container">
		<div class="el-1">
			<img src="<?php bloginfo('url'); ?>/img/home/mv_1.png" alt="らくらく御膳で給食業務のコストダウンと負担軽減" class="img-responsive">
		</div>
		<div class="el-2">
			<img src="<?php bloginfo('url'); ?>/img/home/mv_2.png" alt="３ステップで料理が完成" class="img-responsive">
		</div>
	</div>
</div>
<?php /*
<div class="entry-sample-cta">
	<div class="container">
		<div class="cta-wrap">
			<div class="image-col">
				<figure><img src="<?php bloginfo('url'); ?>/img/entry_sample_cta.jpg" alt="まずは無料試食をお試しください。" class="img-responsive center-block"></figure>
			</div>
			<div class="main-col">
				<div class="title">まずは無料試食をお試しください。</div>
				<div class="title-bottom">ご希望のかたに、調理食パックの無料サンプルをお送りします。</div>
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
*/ ?>
<div id="home-reason" class="content-content">
	<div class="container">
		<h2 class="home-heading-2">「らくらく御膳」が選ばれる理由</h2>
		<div class="row">
			<div class="col-sm-4">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/03.jpg" alt="柔軟な禁止食対応が可能" class="img-responsive center-block"></figure>
				<h3 class="reason-heading">柔軟な禁止食対応が可能</h3>
				<p>すべての食材に個食パックをご準備。<br>禁止食対応は、特定原材料７品目、特定原材料に順ずる食品が２０品目の合計２７品目に対応します。<br>その他、献立のカスタマイズにも対応します。</p>
			</div>
			<div class="col-sm-4">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/02.jpg" alt="高齢者でも食べやすい管理栄養士のつくる献立" class="img-responsive center-block"></figure>
				<h3 class="reason-heading">高齢者でも食べやすい<br>管理栄養士のつくる献立</h3>
				<p>「らくらく御膳」は、管理栄養士が献立を作成。<br>栄養士のいない施設でも、栄養バランスのとれた美味しい食事が提供できます。<br>高齢者に食べやすい、やわらか食、ムース食もあります。</p>
			</div>
			<div class="col-sm-4">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/01.jpg" alt="料金の目安は朝昼夕3食で８４０円" class="img-responsive center-block"></figure>
				<h3 class="reason-heading">料金の目安は<br>朝昼夕3食で８４０円<small>※</small></h3>
				<p>「らくらく御膳」は完全調理済み食材を冷凍パックで配送するから、温めて盛り付けるだけで料理が完成します。<br>調理師と調理施設のコストを大幅削減できます。<br><small>※食数、配送回数等、ご希望内容により別途お見積り致します。</small></p>
			</div>
		</div>
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/about/#a-2" class="btn btn-default">まだあります！「らくらく御膳」が選ばれる理由</a>
		</div>
	</div>
</div>
<div id="home-cost">
	<div class="container">
		<h2 class="home-heading-2">こんなにかかっている食事コスト！これだけ削減できます</h2>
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
				<?php /*
				<p>施設の食事コストは、食材のコストだけではありません。<br>食事をつくるためには、職員の人件費、光熱費および調理設備費など、様々なコストが発生しています。<br>完全調理済み食材「らくらく御膳」を導入すると、それらをまとめてコスト削減します。</p>
				*/ ?>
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
	</div>
</div>
<div id="home-step">
	<div class="container">
		<h2 class="home-heading-2">カンタン！らくらく御膳の調理方法</h2>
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
		<h2 class="home-heading-2">らくらく御膳の料金について</h2>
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
<div id="home-factory">
	<div class="container">
		<h2 class="home-heading-2">製造メーカーなので食材発注から製造・発送まで自社対応</h2>
		<div class="row">
			<div class="col-sm-5">
				<figure><img src="<?php bloginfo('url'); ?>/img/home/10.jpg" alt="自社工場をもつ、製造メーカーです" class="img-responsive center-block"></figure>
			</div>
			<div class="col-sm-7">
				<h3 class="factory-heading">自社工場をもつ、製造メーカーです</h3>
				<p>献立作成→食材発注→製造→梱包→発送までの全てを自社対応。</p>
				<p>HACCP認定の自社工場のため、徹底した管理のもとでの作業となり安心、安全をご提供。</p><p>厳選された食材を使用し、日々の品質改良により高いご満足もご提供。</p>
			</div>
		</div>
	</div>
</div>
<div id="home-customer" class="customer-container">
	<div class="container">
		<h2 class="home-heading-2">お客様から喜びのお声が届いています！</h2>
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
		<div class="btn-wrap">
			<a href="<?php bloginfo('url'); ?>/voice/" class="btn btn-default">お客様の声、集まってます</a>
		</div>
	</div>
</div>
<div id="home-faq">
	<div class="container">
		<h2 class="home-heading-2">よくある質問</h2>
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
<?php if(!defined('CONFIRM')): ?>
<div id="footer-cta">
	<div class="container">
		<div class="cta-wrap">
			<div class="image-col">
				<figure><img src="<?php bloginfo('url'); ?>/img/cta.png" alt="まずは無料試食をお試しください。" class="img-responsive center-block"></figure>
			</div>
			<div class="main-col">
				<div class="title">コストダウンに成功した５つのストーリー</div>
				<div class="title-bottom">らくらく御膳を利用して効果がでた施設について、詳しくメールでお届けします。</div>
				<div class="main-btn">
					<a href="<?php bloginfo('url'); ?>/entry-sample/" class="btn btn-cta-main"><small>５日間の無料メルマガ</small><span class="fa fa-caret-right"></span> ご登録はこちらから（無料）</a>
				</div>
				<div class="sub-btn">
					<a href="<?php bloginfo('url'); ?>/entry/" class="btn btn-cta-sub"><span class="fa fa-caret-right"></span> ご購入のお申込みはこちら</a>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="footer-contact">
	<div class="container">
		<div class="top">「らくらく御膳」に関するお問い合わせはこちら</div>
		<div class="tel-wrap"><span class="tel"><span class="fa fa-phone"></span> <a href="tel:0848400112">0848-40-0112</a></span><span class="hours">月～土 ９：００～１７：３０</span></div>
		<div class="staff">【担当者　子迫（こさこ）・花田】</div>
		<div class="note">● ご相談・お見積は無料です！</div>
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
    </div>
    <div class="logo-wrap">
      <div class="logo">
        <a href="http://ai-service.jp/" target="_blank"><img src="<?php bloginfo('url'); ?>/img/footer_logo.jpg" alt="アイサービス株式会社"></a>
      </div>
      <div class="address">
        〒722-0212 広島県尾道市美ノ郷町本郷1-123<br>
        TEL.0848-40-0112<br>
        FAX.0848-40-0113 <br>
        URL.<a href="http://ai-service.jp/" target="_blank">http://ai-service.jp</a>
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
        <li class="tel"><a href="tel:0848400112"><small>ご予約・お問い合わせ</small> <span class="fa fa-phone"></span> 0848-40-0112</a></li>
      </ul>
    </nav>
  </div>
</div></div><!-- #page -->
<div id="back-top"><a href="#page"><span class="fa fa-angle-up"></span></a></div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.smoothScroll.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.scrolldepth.min.js" type="text/javascript"></script>
<script src="<?php bloginfo('url'); ?>/js/jquery.rakuraku-gozen.js" type="text/javascript"></script>
</body>
</html>