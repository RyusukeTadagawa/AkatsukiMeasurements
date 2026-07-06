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

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}
	
	// DB接続用
	include_once(DBconnect);

	try {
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

		if ($sql->execute(
			[
				$SettlementNum, /* SettlementNum */
				$ServiceOptionType, /* ServiceOptionType */
				$ReceiptNumber, /* ReceiptNumber */
				$RecDate, /* RecDate */
				$Amount, /* Amount */
				$dummy, /* dummy */
				'0', /* status 「0」・・・システム的な入金処理は未実施*/
				'1', /* UpdSts */
				'りそな', /* EntAct */
				'りそな'  /* UpdAct */
			] 
		))

		$pdo->commit();
	} catch (Exception $e) {
		$pdo->rollBack();
		exit;
	}
}
fclose($fp);

$logger->info("入金通知CSVファイル($file)書込終了。");
$logger->info("入金通知処理終了。ベリトランスペイメントゲートウェイへ 200 OK を応答。");

# ダミーの HTML 文を出力
print "Content-type: text/html\r\n\r\n";
print "Push data Accepted.\n";

// CSVファイル書き込み後、tbreceiptresultのstatus「0」のデータを対象にシステム側の入金登録処理を行う。
try {
	/* トランザクション開始 */
	$pdo->beginTransaction();

	$sql = $pdo->prepare ( 'select * from tbreceiptresult where status=?' );
	$sql->execute(['0']);

	foreach ( $sql->fetchAll () as $row ) {

		$SettlementNum = $row ['SettlementNum'];
		$ServiceOptionType = $row ['ServiceOptionType'];
		$ReceiptNumber = $row ['ReceiptNumber'];
		$RecDate = $row ['RecDate'];
		$Amount = $row ['Amount'];

		// 決済申請番号から生徒IDを取得
		$sql = $pdo->prepare ( 'select OdrId, studentid from tbpaymentrequest where SettlementNum=?' );
		$sql->execute([$SettlementNum]);
		foreach ( $sql->fetchAll () as $row ) {
			$OdrId = $row ['OdrId'];
			$studentid = $row ['studentid'];
		}

		// 申込番号から現在の申込金額を取得（基本は入金金額と同額だが、事務局アプリで購入内容変更していた場合、同額じゃない可能性がある為）
		$sql = $pdo->prepare ( 'select COALESCE(OdrSum,0) as OdrSum  from tborder where Id=? AND UpdSts<>?' );
		$sql->execute([$OdrId,'9']);
		foreach ( $sql->fetchAll () as $row ) {
			$OdrSum = $row ['OdrSum'];
		}

		// 入金テーブルの作成
		$sql = $pdo->prepare ( 'select Max(RecNum) as RecNum from tbreceipt where studentid=?' );
		$sql->execute([$studentid]);
		$ReceptRecNum = 1;
		foreach ( $sql->fetchAll () as $row ) {
			$ReceptRecNum = $row ['RecNum'] + 1;
		}

		// 更新対象の注文番号で現在の入金済額を取得
		$sql = $pdo->prepare ( 'select COALESCE(SUM(RecSum),0) as RecSum from tbreceipt where OdrId=? AND UpdSts<>?' );
		$sql->execute([$OdrId,'9']);
		foreach ( $sql->fetchAll () as $row ) {
			$ReceptTotal = $row ['RecSum'];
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
				$ReceptRecNum, /* RecNum */
				$studentid, /* studentid */
				$OdrId, /* OdrId */
				'1', /* RecPlanDiv */
				$RecDate, /* RecDate */
				$OdrSum, /* OdrSum */
				$ReceptTotal, /* RecTotal */
				$Amount, /* RecSum */
				'コンビニ入金自動受信', /* RecNotes */
				$ServiceOptionType, /* CnvCode */
				$ReceiptNumber, /* CnvPayNum */
				1, /* RegistSts */
				'1', /* UpdSts */
				'りそな', /* EntAct */
				'りそな'  /* UpdAct */
			] 
		));

		// タイムラインテーブルの作成
		$sql = $pdo->prepare ( 'select Max(SeqNum) as SeqNum from tbtimeline where studentid=?' );
		$sql->execute([$studentid]);
		$TimeLineSeqNum = 1;
		foreach ( $sql->fetchAll () as $row ) {
			$TimeLineSeqNum = $row ['SeqNum'] + 1;
		}

        $ChangeNote = 'コンビニで'. number_format($Amount) . '円処理しました。';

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
								?,
								?,
								?)
								' );

		if ($sql->execute(
			[
				$studentid, /* studentid */
				$TimeLineSeqNum, /* SeqNum */
				'入金', /* DataDiv */
				$ReceptRecNum, /* EveryNum */
				$RecDate, /* EveryDate */
				date("Y/m/d H:i:s"), /* TaskDate */
				'', /* ItemCode */
				'', /* ItemName */
				$ChangeNote, /* ChangeNote */
				'', /* ChangeSize */
				0, /* CangeCnt */
				'', /* ChangeDiv */
				'', /* InoNotes */
				'1', /* RegistSts */
				'1', /* UpdSts */
				'りそな', /* EntAct */
				'りそな'  /* UpdAct */
			] 
		));

		// 処理した決済申請番号のステータスを更新する。
		// 複数件Pushが来ていた際を考慮して主キーではなく、申請番号とステータスを条件に更新する
		$sql = $pdo->prepare ( 'update tbreceiptresult SET
								status = ?,
								UpdSts = ?,
								EntAct = ?,
								UpdAct = ?
								where SettlementNum = ? AND
								status = ?
								' );

		if ($sql->execute(
			[
				'1', /* status */
				'2', /* UpdSts */
				'りそな', /* EntAct */
				'りそな',  /* UpdAct */
				$SettlementNum,  /* where SettlementNum */
				'0' /* status */
			] 
		));

	}

	$pdo->commit();
} catch (Exception $e) {
	$pdo->rollBack();
	exit;
}

?>
