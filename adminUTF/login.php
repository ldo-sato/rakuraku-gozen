<?php

//ログインチェック
session_start();
if(isset($_SESSION['login']) && $_SESSION['login']==$password){}
elseif(!isset($_POST['login']) || $_POST['login']!=$password){
	echo <<<EOD
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=euc-jp" />
<title>{$pageTitle} - ログイン</title>
<style type="text/css">
<!--
div#LOGIN table {
	border: 1px solid #ccc;
	margin-top: 20px;
}
div#LOGIN td, div#LOGIN th {
	font-size: 12px;
	line-height: 150%;
	padding: 4px;
	border: 1px solid #fff;
	text-align: center;
}
div#LOGIN th {
	background: #eee;
}
-->
</style>
</head>
<body>
<div id="LOGIN">
    <form id="form1" name="form1" method="post" action="">
        <table align="center" cellpadding="0" cellspacing="0">
            <tr>
                <th colspan="2">パスワードを入力してください</th>
            </tr>
            <tr>
                <td><input name="login" type="password" id="login" /></td>
                <td><input type="submit" value="ログイン" /></td>
            </tr>
        </table>
    </form>
</div>
</body>
</html>
EOD;
	exit;
}

//メイン
$_SESSION['login']=$password;

?>
