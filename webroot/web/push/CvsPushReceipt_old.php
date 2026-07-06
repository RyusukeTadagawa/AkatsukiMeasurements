<?php

/*
 * コンビニ決済入金通知データ受取用サンプル
 */

# MDK配置ディレクトリ
define('MDK_DIR', '../../command/tgMdk/');

# ファイル出力時のセパレータ定義
define('SEPARATOR', ",");
define('QUOTATION', "\"");

require_once(MDK_DIR."3GPSMDK.php");

# プッシュデータ保存ディレクトリ
$SAVE_PATH = '/tmp/';


# ログ出力オブジェクトを作成
$logger = TGMDK_Logger::getInstance();
$logger->info("コンビニ決済入金通知データ受取開始。");

# ベリトランスペイメントゲートウェイからの入金通知電文を取得
$headers = apache_request_headers();
foreach ($headers as $header => $value) {
   $logger->debug("$header: $value");
}

if($headers{'Content-Length'} <= 0){
    # 読み込めないので 500 を応答
    header("HTTP/1.0 500 Internal Server Error\r\n");
    header("Content-Type: text/html\r\n\r\n");
    exit;
}

$body = "";
$fp = fopen("php://input", "r");
if ($fp == FALSE) {
    $logger->error('入金通知データの受信に失敗しました。');
    # 読み込めないので 500 を応答
    header("HTTP/1.0 500 Internal Server Error\r\n");
    header("Content-Type: text/html\r\n\r\n");
    #echo ("<html><head><title>Input failed.</title></head>");
    #echo ("<body>Input failed.</body></html>");
    exit;
}

while (!feof($fp)) {
    $body .= fgets($fp);
}
fclose($fp);
$logger->debug("Body: $body");

# Content-HMAC を利用して電文の改竄チェックを行う
$hmac = $headers{'content-hmac'};
$logger->info("content-hmac: $hmac");
if (strlen($hmac) <= 0) {
    # Content-HMACがありません
    $logger->error('content-hmacがありません。');
    header("HTTP/1.0 500 Internal Server Error\r\n");
    header("Content-Type: text/html\r\n\r\n");
    exit;
}
if (!TGMDK_MerchantUtility::checkMessage($body, $hmac)) {
    $logger->error('入金通知データの検証に失敗しました。');
    # 改竄の疑いあり 500 を応答
    header("HTTP/1.0 500 Internal Server Error\r\n");
    header("Content-Type: text/html\r\n\r\n");
    #echo ("<html><head><title>HMAC failed.</title></head>");
    #echo ("<body>HMAC failed.</body></html>");
    exit;
}
$logger->info('入金通知データの検証に成功しました。');

# データを保存するファイル名を決定する
$file = $SAVE_PATH;
if (substr($file, -1, 1) != '/') $file .= '/';
$pushtime = $_POST['pushTime'];
$pushid = $_POST['pushId'];
$file .= 'Cvs' . '-' . $pushtime . '-' . $pushid . '.csv';

# ファイルを開く
$fp = fopen($file, "a+");
if ($fp == FALSE) {
    $logger->error("$file が開けませんでした。");
    # ファイルが開けなかったので 500 を返す.
    header("HTTP/1.0 500 Internal Server Error\r\n");
    header("Content-Type: text/html\r\n\r\n");
    exit;
}

# CSV ファイルに書き込む
$number_of_notify = $_POST['numberOfNotify'];
$logger->info("入金通知CSVファイル($file)へ書込開始。");

for ($i = 0 ; $i < $number_of_notify ; $i++) {
    $index = sprintf("%04s", $i);

    # レコード文字列を生成
    $buf = "";

    # オーダーID
    $key = 'orderId' . $index;
    $value = $_POST[$key];
    $buf .= QUOTATION . $value . QUOTATION;
    $buf .= SEPARATOR;

$SettlementNum = $value; /* SettlementNum */

    # CVSタイプ
    $key = 'cvsType' . $index;
    $value = $_POST[$key];
    $buf .= QUOTATION . $value . QUOTATION;
    $buf .= SEPARATOR;

$ServiceOptionType = $value; /* ServiceOptionType */

    # 受付番号
    $key = 'receiptNo' . $index;
    $value = $_POST[$key];
    $buf .= QUOTATION . $value . QUOTATION;
    $buf .= SEPARATOR;

$ReceiptNumber = $value; /* ReceiptNumber */

    # 入金日時
    $key = 'receiptDate' . $index;
    $value = $_POST[$key];
    $buf .= QUOTATION . $value . QUOTATION;
    $buf .= SEPARATOR;

$RecDate = $value; /* RecDate */

    # 入金金額
    $key = 'rcvAmount' . $index;
    $value = $_POST[$key];
    $buf .= QUOTATION . $value . QUOTATION;
    $buf .= SEPARATOR;

$Amount = $value; /* Amount */

    # ダミー決済フラグ
    $key = 'dummy' . $index;
    $value = $_POST[$key];
    $buf .= QUOTATION . $value . QUOTATION;

$dummy = $value; /* dummy */

    $buf .= "\n";

    # レコードを書き込む
    fwrite($fp, $buf);

// 1行書き込んだらDB更新処理を行う。
// tbreceipt、tbreceiptresult、tbtimelineを作成する
	define('DBconnect', 'DBconnect.php');

	/* トランザクション開始 */
	$pdo->beginTransaction();

	$sql = $pdo->prepare ( 'insert into tbreceiptresult (
							SettlementNum,
							ServiceOptionType,
							ReceiptNumber,
							RecDate,
							Amount,
							dummy,
							status,
							UpdSts,
							EntAct,
							UpdAct) values(

							?,
							?,
							?,
							?,
							?,
							?,
							?,
							?,
							?,
							?)
						' );

	$err = array ();

	$EnterNendo=1;
	$status = 1;

	if (count ( $err ) >= 1) {
	    if (isset ( $err ['name'] )) {
	        echo $err ['name'].'</br>';
	    }
	    if (isset ( $err ['price'] )) {
	        echo $err ['price'];
	    }
	}else
	if ($sql->execute(
		[
			$SettlementNum, /* SettlementNum */
			$ServiceOptionType, /* ServiceOptionType */
			$ReceiptNumber, /* ReceiptNumber */
			$RecDate, /* RecDate */
			$Amount, /* Amount */
			$dummy, /* dummy */
			$status, /* status */
			$EnterNendo, /* UpdSts */
			'りそな', /* EntAct */
			'りそな'  /* UpdAct */
		] 
	))

			// 現在の購入履歴の最新連番を取得

			// ?の部分には後から好きな値を設定することが出来る
			$sql = $pdo->prepare ( 'select Max(SeqNum) as SeqNum from tbtimeline where studentid=?' );
			$sql->execute([$studentid]);

			foreach ( $sql->fetchAll () as $row ) {
				$SeqNum = $row ['SeqNum'] + 1;
			}

			$sql = $pdo->prepare ( 'insert into tbtimeline (
									studentid,
									SeqNum,
									DataDiv,
									EveryNum,
									EveryDate,
									TaskDate,
									ItemCode,
									ItemName,
									ChangeNote,
									ChangeSize,
									CangeCnt,
									ChangeDiv,
									InoNotes,
									UpdSts,
									EntAct,
									UpdAct) values(

									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?)
									' );

				if ($sql->execute(
					[
						$studentid, /* studentid */
						$SeqNum, /* SeqNum */
						'決済', /* DataDiv */
						$odrid, /* EveryNum */
						date("Y/m/d"), /* EveryDate */
						date("Y/m/d H:i:s"), /* TaskDate */
						'', /* ItemCode */
						'', /* ItemName */
						'決済申請を行いました。', /* ChangeNote */
						'', /* ChangeSize */
						0, /* CangeCnt */
						'', /* ChangeDiv */
						'', /* InoNotes */
						'1', /* UpdSts */
						$ExaNum, /* EntAct */
						$ExaNum  /* UpdAct */
					] 
				))


			// 現在の入金の最新連番を取得

			// ?の部分には後から好きな値を設定することが出来る
			$sql = $pdo->prepare ( 'select Max(RecNum) as RecNum from tbreceipt where studentid=?' );
			$sql->execute([$studentid]);

			foreach ( $sql->fetchAll () as $row ) {
				$RecNum = $row ['RecNum'] + 1;
			}

			$sql = $pdo->prepare ( 'insert into tbreceipt (
									RecNum,
									studentid,
									OdrId,
									RecPlanDiv,
									RecDate,
									OdrSum,
									RecTotal,
									RecSum,
									RecNotes,
									CnvCode,
									CnvPayNum,
									RegistSts,
									UpdSts,
									EntAct,
									UpdAct) values(

									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?,
									?)
									' );

				if ($sql->execute(
					[
						$RecNum, /* RecNum */
						$studentid, /* studentid */
						'入金', /* OdrId */
						$odrid, /* RecPlanDiv */
						date("Y/m/d"), /* RecDate */
						date("Y/m/d H:i:s"), /* OdrSum */
						'', /* RecTotal */
						'', /* RecSum */
						'決済申請を行いました。', /* RecNotes */
						'', /* CnvCode */
						0, /* CnvPayNum */
						'', /* RegistSts */
						'1', /* UpdSts */
						$ExaNum, /* EntAct */
						$ExaNum  /* UpdAct */
					] 
				))


	{
	    echo '追加に成功しました。';
		echo '<br>';

		/* エラー無し：コミット */
		$pdo->commit();

	} else {
	    echo '追加に失敗しました。';
		echo '<br>';

		/* エラー発生時：ロールバック */
		$pdo->rollBack();
	}
}
fclose($fp);

$logger->info("入金通知CSVファイル($file)書込終了。");
$logger->info("入金通知処理終了。ベリトランスペイメントゲートウェイへ 200 OK を応答。");

# ダミーの HTML 文を出力
print "Content-type: text/html\r\n\r\n";
print "Push data Accepted.\n";

?>
