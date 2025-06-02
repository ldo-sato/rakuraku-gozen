<?php
header('Content-Type:text/html; charset=euc-jp');

if ( !isset($_REQUEST['tar_id']) ){ die('IDが指定されていません');}

//設定
$pageTitle='更新管理';	//このページのタイトル
$encode='EUC-JP';	//表示用JavaScriptファイルのエンコード(SJIS/EUC-JP)
$dataFile='news.dat';	//データ保存用ファイル(パーミッションは666に)
$dataDir=$_REQUEST['tar_id'];	//上記2つの格納ディレクトリ

if ( !file_exists("$dataDir/$dataFile") ){ die('ファイルが存在しません'); }

include("$dataDir/password.php");
include("login.php");

//$scriptName=$_SERVER['SCRIPT_NAME'];
$scriptName= 'news.php';

$mode = '';
if ( isset($_REQUEST['mode']) ){ $mode = $_REQUEST['mode']; }


switch($mode){
case'regist';	//ファイル書き込み

	$j = 0; $line = "";
	for ( $i=0; $i < count($_REQUEST['news']); $i+=2){
		$line .= $_REQUEST['news'][$i]."\t";
		$naiyo = nl2br(htmlspecialchars(trim($_REQUEST['news'][$i+1]),ENT_COMPAT,'EUC-JP'));
		$naiyo = stripslashes($naiyo); //不要なバックスラッシュを除去する
		$line .= str_replace("\r\n",'',$naiyo)."\t"."\n";	//windows用処理
		
		if ( isset($_REQUEST['tag']) && $_REQUEST['tag'] == "yes" ){ //タグの処理
			$html = nl2br(trim($_REQUEST['news'][$i+1]));
		}else{
			$html = nl2br(htmlspecialchars(trim($_REQUEST['news'][$i+1]),ENT_COMPAT,'EUC-JP'));
		}
		$html = str_replace("\r\n",'',$html);	//windows用処理

		$file2 = fopen("$dataDir/news".$i.'.txt',"w"); //テキストファイルへ書き出し
		flock($file2,LOCK_EX);
		fputs($file2,mb_convert_encoding($html,'UTF-8','EUC-JP'));
		flock($file2,LOCK_UN);

		$html = "var news = '".$html."';document.write(news);";
		$file = fopen("$dataDir/news".$i.'.js',"w"); //JavaScript用データへ書き出し
		flock($file,LOCK_EX);
		fputs($file,mb_convert_encoding($html,'UTF-8','EUC-JP'));
		flock($file,LOCK_UN);

	}

	$file = fopen("$dataDir/$dataFile","w");
	flock($file,LOCK_EX);
	fputs($file,$line);
	flock($file,LOCK_UN);

header("Expires: Thu, 01 Dec 1994 16:00:00 GMT");
header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");
header("Cache-Control: no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
//ここからHTML（登録終了）
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=euc-jp" />
<meta name="robots" content="noindex,nofellow" />
<title><?php echo $pageTitle; ?></title>
<link href="admin.css" rel="stylesheet" type="text/css" />
</head>
<body>
<div id="room_admin">
<div class="pageTitle"><?php echo $pageTitle; ?></div>
<br>
登録完了しました。<br>
<br>
<a href="<?php echo $dataDir; ?>/admin.php<?php echo (( isset($_REQUEST['tag']) && $_REQUEST['tag'] == "yes")) ? '?tag=yes' : ''; ?>">総合管理画面へ</a><br>
</div>
</body>
</html>

<?php	

	exit();
	break;
}

header("Expires: Thu, 01 Dec 1994 16:00:00 GMT");
header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");
header("Cache-Control: no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
//ここからHTML

if ( isset($_REQUEST['tag']) && $_REQUEST['tag'] == "yes"){
	$tag = "yes";
}else{
	$tag = "";
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=euc-jp" />
<meta name="robots" content="noindex,nofellow" />
<title><?=$pageTitle?></title>
<link href="admin.css" rel="stylesheet" type="text/css" />
</head>
<body>
<div id="room_admin">
<div class="pageTitle"><?=$pageTitle?></div>
<form action="<?php echo $scriptName; ?>" method="post">
<table>
<tr><td class="c0">項目</td><td class="c0">内容</td></tr>
<?php
$file = fopen("$dataDir/$dataFile","r");
while( $row=fgets($file,100000)){
	$datum=explode("\t",$row);

	echo '<tr><td class="c1">'.$datum[0].'<input type="hidden" name="news[]" value="'.$datum[0].'"></td>';
	echo '<td><textarea name="news[]" cols=120 rows=25>'.str_replace('<br />',"\r",$datum[1]).'</textarea></td></tr>';
}
fclose($file);
?>
</table>
<input type="hidden" name="mode" value="regist">
<input type="hidden" name="tar_id" value="<?php echo $_REQUEST['tar_id']; ?>">
<input type="hidden" name="tag" value="<?php echo $tag?>">
<input type="submit" value=" 登 録 ">
</form>
<br>
<a href="<?=$dataDir?>/admin.php<?php echo ($tag) ? '?tag=yes' : ''; ?>">総合管理画面へ</a><br>
</div>
</body>
</html>
