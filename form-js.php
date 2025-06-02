<?php /* <script src="https://yubinbango.github.io/yubinbango/yubinbango.js" type="text/javascript" charset="UTF-8"></script> */?>
<script type="text/javascript">
jQuery(function(){
  //チェックボックスをチェックすると、「入力内容を確認する」ボタンがactiveになる
    //jQuery('.sc-accept #submit').prop('disabled', true);
    jQuery('.contact-form #submit').prop('disabled', false);
    if ( ! jQuery('.contact-form #agree').is(':checked'))
           jQuery('.contact-form #submit').prop('disabled', true);


    jQuery('.contact-form #agree').on('click', function() {
        if (jQuery(this).is(':checked') == false) {
            jQuery('.contact-form #submit').prop('disabled', true);
        } else {
            jQuery('.contact-form #submit').prop('disabled', false);
        }
    });
});
</script>