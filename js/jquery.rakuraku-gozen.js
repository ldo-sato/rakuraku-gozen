$(function(){

	// 引数 typeの追加
	var url = new URL(window.location.href);
	if( url.searchParams.get('type') ) {
		var type = url.searchParams.get('type');
		jQuery('a').each(function(e){
			var href = jQuery(this).attr('href');
			if(href.indexOf("http")==-1) {
				if(href.indexOf("?")==-1) {
					url = href + '?type=' + type;
				}else{
					url = href + '&type=' + type;
				}
				jQuery(this).attr('href', url);
			}
		});
	}

	// スクロールの計測
	var defaultWindowHeight = window.innerHeight;
	if(typeof ga == 'function') {
		ga('send','event','scrolledFirstView','scrolled','view',1000,{'nonInteraction':1});
	}
	jQuery(window).on('scroll', function(e){
		if(jQuery("#featured").length) {
			if(jQuery(window).scrollTop() > defaultWindowHeight && typeof ga == 'function') { // 1画面分スクロールしたら
				ga('send','event','scrolledFirstView','scrolled','scrolled',1000,{'nonInteraction':1});
	            jQuery(this).off(e); // このイベントを削除
			}
		}else{
			jQuery(this).off(e); // このイベントを削除
		}
    });    

	//ポップアップメニュー対応
	jQuery("#fixed-popup-cta .close").on('click',function(){
		jQuery("#fixed-popup-cta").hide();
		window.sessionStorage.setItem(['popupclose'], 1);
	});
	var popUpClose = window.sessionStorage.getItem(['popupclose']);   
	var popUpScrollFlag = 1;
	var popUpScroll = function() {
		positionTop = jQuery(window).height()*2;
		//positionTop = 2000;
		if(jQuery(window).scrollTop() > positionTop) {
			if (popUpClose == null) {
				jQuery("#fixed-popup-cta").addClass("popup-visible");
				popUpScrollFlag = 0;
			}
		}
	}
	//jQuery(window).scroll(function () {
	jQuery(window).on('scroll', function(e){
		if(popUpScrollFlag) {
			if(jQuery("#fixed-popup-cta").length) {
				popUpScroll();
			}
		}else{
			jQuery(this).off(e); // このイベントを削除
		}
	});

	// スマホメニューに閉じる追加
	//jQuery("#sp-nav ul.menu").append("<li class='nav-close'><span class='glyphicon glyphicon-remove-circle'></span> 閉じる</li>");

	// スマホナビ開閉
	jQuery("#sp-menu").click(function(e){
			e.preventDefault();
			jQuery("#sp-menu").toggleClass('active');
			jQuery("#fixed-nav").toggleClass('active');
	});
	jQuery(".nav-close").click(function(){
		jQuery("#sp-menu").removeClass('active');
		jQuery("#primary-nav").removeClass('active');
	});

	// 電話画面　開閉
	jQuery("#fixed-mobile-cta .contact a").click(function(e){
			e.preventDefault();
			jQuery("#fixed-mobile-cta-view").addClass('active');
	});
	jQuery("#fixed-mobile-cta-view .close").click(function(){
			jQuery("#fixed-mobile-cta-view").removeClass('active');
	});
	// 無料試食の電話クリックでも発火させる
	jQuery('.page-entry-sample .col-tel .tel').click(function(e){
			e.preventDefault();
			if(window.innerWidth < 768 ){
				jQuery("#fixed-mobile-cta-view").addClass('active');
			}
	});


	//トップに戻る
	jQuery("#back-top").hide();
	jQuery(window).scroll(function () {
		IE = navigator.userAgent.indexOf("MSIE");
		//100pxいったら
		if (jQuery(this).scrollTop() > 500) {
			//トップに戻るをフェードイン
			if(IE != -1) {
				jQuery('#back-top').show();
			}else{
				jQuery('#back-top').fadeIn();
			}
			//100pxいかなかったら
		} else {
			//隠す
			if(IE != -1) {
				jQuery('#back-top').hide();
			}else{
				jQuery('#back-top').fadeOut();
			}
		}
	})

	// scrollDepth
	  jQuery.scrollDepth({
	  	elements: [
	  	'#どうして、コストダウンと負担軽減ができるの？',
	  	'#「らくらく御膳」が選ばれる理由',
	  	'#こんなにかかっている食事コスト！これだけ削減できます',
	  	'#カンタン！らくらく御膳の調理方法',
	  	'#らくらく御膳の料金について',
	  	'#製造メーカーなので食材発注から製造・発送まで自社対応',
	  	'#お客様から喜びのお声が届いています！',
	  	'#よくある質問',
	  	'#footer-cta',
	  	'#footer-contact',
	  	'#footer'
	  	],
	  	gaGlobal: 'ga',
	  	pixelDepth: false
	  });

	// ボタンのコンバージョン設定
	jQuery('a.add-event').on('click',function(e){//e.preventDefault();
		ga('send','event','btn','click',jQuery(this).attr('href') ,1000,{'nonInteraction':1});
	});

	// フローティングCTAのコンバージョン設定
	jQuery('#fixed-popup-cta a').on('click',function(e){//e.preventDefault();
		ga('send','event','float-cta','click',location.href ,1000,{'nonInteraction':1});
	});

	// 電話のコンバージョン設定
	jQuery('#fixed-mobile-cta-view .tap a').on('click',function(e){//e.preventDefault();
		ga('send','event','cv','tel',location.href ,1000,{'nonInteraction':1});
	});

});
