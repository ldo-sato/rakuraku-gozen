<?php
include_once('../function.php');

$wpid = (isset($_POST['wpid'])) ? 1 : '';
$sended = (isset($_POST['法人名']) || isset($_POST['ご担当者様(お名前)']) || isset($_POST['ご担当者様(お名前ふりがな)']) || isset($_POST['Email']) || isset($_POST['電話番号']) || isset($_POST['郵便番号']) || isset($_POST['住所']) || isset($_POST['質問・お問い合わせ']) || isset($_POST['個人情報の取り扱いに同意'])) ? 1 : 0;
$modi = (isset($_POST['modi'])) ? 1 : '';
$company = (isset($_POST['法人名'])) ? mb_convert_kana(htmlspecialchars($_POST['法人名']), "KV", "utf-8") : '';
$name = (isset($_POST['お名前'])) ? mb_convert_kana(htmlspecialchars($_POST['お名前']), "KV", "utf-8") : '';
$yomi = (isset($_POST['ふりがな'])) ? mb_convert_kana(htmlspecialchars($_POST['ふりがな']), "KV", "utf-8") : '';
$email = (isset($_POST['Email'])) ? mb_convert_kana(htmlspecialchars($_POST['Email']), "KV", "utf-8") : '';
$tel = (isset($_POST['電話番号'])) ? mb_convert_kana(htmlspecialchars($_POST['電話番号']), "KV", "utf-8") : '';
$post = (isset($_POST['郵便番号'])) ? mb_convert_kana(htmlspecialchars($_POST['郵便番号']), "KV", "utf-8") : '';
$address = (isset($_POST['住所'])) ? mb_convert_kana(htmlspecialchars($_POST['住所']), "KV", "utf-8") : '';
$message = (isset($_POST['質問・お問い合わせ'])) ? mb_convert_kana(htmlspecialchars($_POST['質問・お問い合わせ']), "KV", "utf-8") : '';
$confirm = (isset($_POST['送信確認'])) ? 1 : '';
$cook = (isset($_POST['cook'])) ? $_POST['cook'] : '';
$facility = (isset($_POST['facility'])) ? $_POST['facility'] : '';
$season = (isset($_POST['season'])) ? htmlspecialchars($_POST['season']) : '';
$sample_page_check = 0;

$referer_check = 1;
$referer_check_domain = 'ai-service.jp';
//$referer_check_domain = 'localhost';
if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], $referer_check_domain) === false) {
  // フォームページのドメインとこのファイルのドメインが一致しません
  $referer_check = 0;
}
// 営業メールは送信しない
$spams = array(
  'example.com',
  'tapista.jp',
  'shinsei-fs.co.jp',
  'hanei-co.jp',
  'xcube.bz',
  'daybook.jp',
  'terasawa.kikaku@gmail.com',
  'doublebz.com',
  'grannet.co.jp',
  'zeroshoji.co.jp',
  'speee.jp',
  'tosho.co.jp',
  '9662.co.jp',
  'heianna.zero.llc@gmail.com',
  'frich.co.jp',
  'signity.jp',
  'swrc.co.jp',
  'okafoods.com',
  'liveknott.co.jp',
  'yatiantrade.com',
  'mind-gr.co.jp',
  'xdeli.com',
  'nexer.co.jp',
  'tomo-e.co.jp',
  'barrierfree.co.jp',
  'suprole.com',
  'my-trading-inc.com',
  'tankpub.co.jp',
  'dym.jp',
);
foreach ($spams as $spam) {
  //  if(strpos($email,'tapista.jp') !== false) {
  if (strpos($email, $spam) !== false) {
    $referer_check = 0;
  }
}
# Eメールの形式になっているかチェック
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $referer_check = 0;
}
if (
  $referer_check &&
  (
    $name && $company && $email && $tel && $confirm && $wpid
  )
) {

  mb_language("Japanese");
  mb_internal_encoding("UTF-8");

  switch (PAGE) {
    case 'contact':
      $cat = 'お問い合わせ';
      break;

    case 'entry':
      $cat = 'ご購入のお申し込み';
      break;

    case 'entry-sample':
      $cat = '無料試食のお申し込み';
      break;

    default:
      break;
  }

  //$to_mail = 'hiro4rock@yahoo.co.jp'; // 送信先メールアドレス
  $to_mail = 'kosako@ai-service.jp,morinaga@ai-service.jp,okano@ai-service.jp,h.sato@ldo.buzz'; // 送信先メールアドレス
  //$from_mail = 'info@ai-service.jp'; // 送信元メールアドレス
  $from_mail = 'kosako@ai-service.jp'; // 送信元メールアドレス

  $to      = $to_mail; // 送信先メールアドレス
  $subject = $company . ' 【' . WPNAME . '】ダウンロード';
  $mail_body = '資料がダウンロードされました' . "\r\n" . "\r\n";
  $mail_body .= 'ダウンロード資料：' . WPNAME . "\r\n";
  $mail_body .= '法人名：' . $company . "\r\n";
  $mail_body .= 'ご担当者様(お名前)：' . $name . "\r\n";
  if ($yomi) {
    $mail_body .= 'ご担当者様(お名前ふりがな)：' . $yomi . "\r\n";
  }
  if ($post) {
    $mail_body .= '郵便番号：' . $post . "\r\n";
  }
  if ($address) {
    $mail_body .= '住所：' . $address . "\r\n";
  }
  $mail_body .= 'メールアドレス：' . $email . "\r\n";
  if ($tel) {
    $mail_body .= '電話番号：' . $tel . "\r\n";
  }
  if ($cook) {
    $mail_body .= '現在の食事形態：' . implode(',', (array) $cook) . "\r\n";
  }
  if ($facility) {
    $mail_body .= '施設形態：' . implode(',', (array) $facility) . "\r\n";
  }
  if ($season) {
    $mail_body .= '導入時期：' . $season . "\r\n";
  }
  //$mail_body .= '質問・お問い合わせ：' . "\r\n" . $message . "\r\n";
  $headers = 'From: form@ai-service.jp ' . "\r\n"; // 送信元メールアドレス
  $headers .= 'Reply-To: ' . $email . "\r\n";
  //$headers .= 'Bcc: hiro4rock@yahoo.co.jp' . "\r\n"; // BCCメールアドレス
  $headers .= "MIME-Version: 1.0\r\n";
  $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
  $headers .= "Content-Transfer-Encoding: 8bit\r\n";

  $r_mail_header = '
この度は、資料ダウンロードのお申込みをいただき、
誠にありがとうございます。

「' . WPNAME . '」は下記URLよりご覧いただけます。
' . WPURL . '
資料の内容やサービス内容に関して、ご不明な点等ございましたら
お気軽にお問い合わせください。

';

  $mail_body .= "\r\n" . '（ユーザーに送信されたメール）-----'. "\r\n";
  $mail_body .= $r_mail_header . "\r\n";

  $ip   = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
  $ua   = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
  $mail_admin = "\r\n送信者IP: {$ip}\nUser-Agent: {$ua}\r\n";

  mb_send_mail($to, $subject, $mail_body . $mail_admin, $headers);

  $r_mail_footer = '

--
アイサービス株式会社
〒722-0212 広島県尾道市美ノ郷町本郷1-123
TEL.0848-40-0112
FAX.0848-40-0113

このメールは らくらく御膳 (https://ai-service.jp) のフォームから送信されました
';

  $mail_body = $r_mail_header . $r_mail_footer;
  $headers = 'From: ' . $from_mail . "\r\n"; // 送信元メールアドレス
  mb_send_mail($email, '資料ダウンロードありがとうございました', $mail_body, $headers);

  //include 'thanks.html';
  header("Location: ./wp_thanks.php?wpid=" . WPID . '&time=' . time());
  exit();
} elseif (
  $name && $company && $email && $tel && !$modi
) {
  define('CONFIRM', 1);
} else {
  define('CONFIRM', 0);
}
