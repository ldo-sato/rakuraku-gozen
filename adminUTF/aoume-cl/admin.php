<?php
$pageTitle ='総合管理画面';
header('Content-Type:text/html; charset=euc-jp');
?>

<html>
<title><?php echo $pageTitle; ?></title>
<meta http-equiv="Content-Type" content="text/html; charset=euc-jp" />
<link href="../admin.css" rel="stylesheet" type="text/css" />
<body>
<div class="pageTitle"><?php echo $pageTitle; ?></div>
<br>
<a href="../news.php?tar_id=aoume-cl<?php echo (( isset($_REQUEST['tag']) && $_REQUEST['tag'] == "yes")) ? '&amp;tag=yes' : ''; ?>">「お知らせ」の変更</a><br>
<br>

</body>
</html>