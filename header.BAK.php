<?php
$type_name = (isset($_GET['type']) && $_GET['type'] == 'tokuyo' ) ? '特養' : '高齢者介護施設';
?>
<div id="header">
  <div class="container">
<?php if(INDEX == 1): ?>
  <?php if(isset($_GET['type']) && $_GET['type'] == 'tokuyo' ): ?>
    <h1 class="description">特養（特別養護老人ホーム）向け完全調理済み食材</h1>
  <?php elseif(isset($_GET['type']) && $_GET['type'] == 'add' ): ?>
    <h1 class="description">【食事加算制度対象】障がい者施設向け向け完全調理済み食材</h1>
  <?php else: ?>
    <h1 class="description">老人ホーム/サ高住/特養/グループホーム/介護施設 - 高齢者施設向け完全調理済み食材／給食110番！</h1>
  <?php endif; ?>
<?php else: ?>
    <div class="description"><ul><li>老人ホーム</li><li>サ高住</li><li>特養</li><li>グループホーム</li><li>介護施設</li></ul> - 高齢者施設向け完全調理済み食材</div>
<?php endif; ?>
    <div class="header-inner">
      <div class="logo-wrap">
  <?php if(INDEX == 1): ?>
        <div class="logo"><img src="<?php bloginfo('url'); ?>/img/logo.png" alt="<?php echo $type_name; ?>向け完全調理済み食材 らくらく御膳" /></div>
  <?php else: ?>
        <div class="logo"><a href="<?php echo bloginfo('url'); ?>"><img src="<?php bloginfo('url'); ?>/img/logo.png" alt="<?php echo $type_name; ?>向け完全調理済み食材 らくらく御膳" /></a></div>
  <?php endif; ?>
      </div>
      <div class="pull-right hidden-xs hidden-xs-block hidden-sm">
        <div class="tel-wrap">
          <img src="<?php bloginfo('url'); ?>/img/header_contact_tel.png" alt="ご連絡先" class="visible-lg">
          <img src="<?php bloginfo('url'); ?>/img/header_contact_tel_md.png" alt="ご連絡先" class="visible-md">
        </div>
        <div class="entry-sample-wrap">
          <div class="entry-sample-note">
            <img src="<?php bloginfo('url'); ?>/img/header_entry_sample_note.png" alt="まずは無料試食をお試しください">
          </div>
          <div class="entry-sample">
            <a href="<?php bloginfo('url'); ?>/entry-sample/" class="btn btn-entry-sample">無料試食のお申し込み</a>
          </div>
          <!--
          <div class="wpdl">
            <a href="<?php bloginfo('url'); ?>/wp/" class="btn btn-entry-sample">お役立ち資料ダウンロード</a>
          </div>
  -->
        </div>
        <div class="entry-wrap">
          <div class="entry">
            <a href="<?php bloginfo('url'); ?>/contact/" class="btn btn-entry">お問い合わせ・資料請求</a><br>
            <a href="<?php bloginfo('url'); ?>/entry/" class="btn btn-entry">ご購入のお申し込み</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="clearfix"></div>
</div>
<div id="primary-nav" class="hidden-xs hidden-sm">
  <div class="container">
      <nav>
        <ul>
          <li<?php if(PAGE == 'home'){ echo ' class="current"'; } ?>><a href="<?php bloginfo('url'); ?>/">HOME</a></li>
          <li<?php if(PAGE == 'about'){ echo ' class="current"'; } ?>><a href="<?php bloginfo('url'); ?>/about/">らくらく御膳とは</a></li>
          <li<?php if(PAGE == 'voice'){ echo ' class="current"'; } ?>><a href="<?php bloginfo('url'); ?>/voice/">ご利用者様の声</a></li>
          <li<?php if(PAGE == 'flow'){ echo ' class="current"'; } ?>><a href="<?php bloginfo('url'); ?>/flow/">お申込みからお届けまで</a></li>
          <li<?php if(PAGE == 'contact'){ echo ' class="current"'; } ?>><a href="<?php bloginfo('url'); ?>/faq/">よくある質問</a></li>
          <li<?php if(PAGE == 'company'){ echo ' class="current"'; } ?>><a href="<?php bloginfo('url'); ?>/company/">企業情報</a></li>
          <!--<li<?php if(PAGE == 'wp'){ echo ' class="current"'; } ?>><a href="<?php bloginfo('url'); ?>/wp/">お役立ち資料</a></li>-->
        </ul>
      </nav>
  </div>
</div>