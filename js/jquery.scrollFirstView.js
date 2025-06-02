$(function(){
	// スクロールの計測
	var defaultWindowHeight = window.innerHeight;
	if(typeof ga == 'function') {
		ga('send','event','scrolledFirstView','scrolled','view',1000,{'nonInteraction':1});
	}
	jQuery(window).on('scroll', function(e){
		if(jQuery(window).scrollTop() > defaultWindowHeight && typeof ga == 'function') { // 1画面分スクロールしたら
			ga('send','event','scrolledFirstView','scrolled','scrolled',1000,{'nonInteraction':1});
            jQuery(this).off(e); // このイベントを削除
		}
    });
});
