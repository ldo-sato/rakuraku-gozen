<?php
function bloginfo($cmd)
{
	if ($cmd == 'url') {
		if (defined('INDEX') && INDEX == 1) {
			echo '.';
		} else {
			echo '..';
		}
	}
}
function get_wpdata()
{
	$spreadsheetId = '1S2gHZU1HWJp1TiiX0wkmfVO2s3PhWc9eCHZtiIylXjs';
	$gid = '0';
	$cacheFile = __DIR__ . '/cache/cache_sheet.csv'; // キャッシュファイルの保存先

	// CSVのURL
	$url = "https://docs.google.com/spreadsheets/d/{$spreadsheetId}/export?format=csv&gid={$gid}";

	// ===== 1. リモートから取得を試みる =====
	$csv = @file_get_contents($url); // 失敗してもWarning出さないよう @ 付き

	if ($csv !== false && $csv !== '') {
		// 取得成功 → キャッシュ更新
		file_put_contents($cacheFile, $csv);
	} else {
		// 取得失敗 → キャッシュから読み込み
		if (file_exists($cacheFile)) {
			$csv = file_get_contents($cacheFile);
		} else {
			// キャッシュもない場合
			die('スプレッドシートのデータを取得できませんでした（キャッシュもありません）');
		}
	}

	// ===== 2. CSVを配列に変換 =====
	$lines = preg_split('/\r\n|\r|\n/', trim($csv));

	$header = null;
	$rows = [];

	foreach ($lines as $line) {
		if ($line === '') continue;

		$data = str_getcsv($line);

		if ($header === null) {
			// 1行目をヘッダーとして使用
			$header = $data;
			continue;
		}

		$row = [];
		foreach ($header as $i => $key) {
			$row[$key] = $data[$i] ?? null;
		}
		$rows[] = $row;
	}

	// ===== 3. 確認用出力 =====
	// echo '<pre>';
	// print_r($rows);
	// echo '</pre>';

	return $rows;
}
