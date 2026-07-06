<?php
# Copyright © VeriTrans Inc. All rights reserved.

// -------------------------------------------------------------------------
// コンビニ決済取消実行および結果画面のサンプル
// -------------------------------------------------------------------------

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}
	

	define('MDK_DIR', '../../command/tgMdk/');

	define('INPUT_PAGE', 'Cancel.php');

	define('TXN_FAILURE_CODE', 'failure');
	define('TXN_PENDING_CODE', 'pending');
	define('TXN_SUCCESS_CODE', 'success');
	define('TRUE_FLAG_CODE', 'true');
	define('FALSE_FLAG_CODE', 'false');
	define('ERROR_PAGE_TITLE', 'System Error');
	define('NORMAL_PAGE_TITLE', '取引結果');

	require_once(MDK_DIR."3GPSMDK.php");

	// 変数の初期化
	$orderId = "";
	$txn_status = "";
	$txn_result_code = "";
	$error_message = "";

	/**
	 * 決済サービスオプション
	 */
	$service_option_type = @$_POST["serviceOptionType"];

	/**
	 * 取引ID
	 */
	$SettlementNum = @$_POST["SettlementNum"];

	/**
	 * 申込ＩＤ
	 */
	$odrid = @$_POST["odrid"];

	/**
	 * 受験番号
	 */
	$ExaNum = @$_POST["ExaNum"];

	// タイムゾーンの指定
	date_default_timezone_set('Asia/Tokyo');

	/**
	 * 必須パラメータ値チェック
	 */
	if (empty($service_option_type)){
		$warning =  "<font color='#ff0000'><b>必須項目：決済サービスオプションが指定されていません</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	if (empty($SettlementNum)){
		$warning =  "<font color='#ff0000'><b>必須項目：取引IDが指定されていません</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	// DB接続用
	include_once(DBconnect);

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select studentid,SettlementNum,UpdSts from tborder where ID=?' );
	$sql->execute([$odrid]);

	foreach ( $sql->fetchAll () as $row ) {
		$order_SettlementNum = $row ['SettlementNum'];
		$order_UpdSts = $row ['UpdSts'];
		$order_studentid = $row ['studentid'];
	}


	if (empty($order_SettlementNum)){
		$warning =  "<font color='#ff0000'><b>決済申請が行われておりません。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	if ($order_UpdSts == 9){
		$warning =  "<font color='#ff0000'><b>申込情報が取消されております。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tbstudent where ID=?' );
	$sql->execute([$order_studentid]);

	foreach ( $sql->fetchAll () as $row ) {
		$schCode = $row ['SchCode'];
		$CrsCode = $row ['CrsCode'];
		$TransferFLG = $row ['TransferFLG'];
		$student_UpdSts = $row ['UpdSts'];
		$measDate = $row ['MeasDate'];
		$ReceiptDatetime = $row ['ReceiptDatetime'];
	}


	if ($student_UpdSts == 9){
		$warning =  "<font color='#ff0000'><b>生徒情報が取消されております。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tbcourse where CrsCode=? AND UpdSts<>?' );
	$sql->execute([$CrsCode,'9']);

	foreach ( $sql->fetchAll () as $row ) {
		$UpperGradeFLG = $row ['UpperGradeFLG']; //高学年フラグ
	}

	$requestPara = "?SchCode=".$schCode ."&TransferFLG=" .$TransferFLG ."&UpperGradeFLG=" .$UpperGradeFLG;

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tbschoolopen where SchCode=? AND PlanDate=? AND UpdSts<>?' );
	$sql->execute([$schCode, date('Y/m/d', strtotime($ReceiptDatetime)),'9']);

	foreach ( $sql->fetchAll () as $row ) {
		$Cancel_Deadline = $row ['Cancel_Deadline'];
	}

	// ダミー生徒は期限関係なく処理できるようにする
	if (substr($ExaNum,0,3)!='999') {
		// Cancel_Deadlineが取得できない場合は採寸アプリ側からのキャンセルは不可としておく
		if (empty($Cancel_Deadline)){
			$warning =  "<font color='#ff0000'><b>キャンセル可能期限を過ぎている為、キャンセル処理は行えません。</b></font>";
			include_once(INPUT_PAGE);
			exit;
		}

		if (date('Y/m/d H:i:s', strtotime($Cancel_Deadline)) < date("Y/m/d H:i:s")){
			$warning =  "<font color='#ff0000'><b>キャンセル可能期限を過ぎている為、キャンセル処理は行えません。</b></font>";
			include_once(INPUT_PAGE);
			exit;
		}
	}

	/**
	* 要求電文パラメータ値の指定
	*/
	$request_data = new CvsCancelRequestDto();

	$request_data->setServiceOptionType($service_option_type);
	$request_data->setOrderId($SettlementNum);

	/**
	* 実施
	*/
	$transaction = new TGMDK_Transaction();
	$response_data = $transaction->execute($request_data);

	//予期しない例外
	if (!isset($response_data)) {
	$page_title = ERROR_PAGE_TITLE;
	//想定応答の取得
	} else {
	// 取引ID
	$orderId = $response_data->getOrderId();

	$page_title = NORMAL_PAGE_TITLE;

	/**
	* 結果コード取得
	*/
	$txn_status = $response_data->getMStatus();
	/**
	* 詳細コード取得
	*/
	$txn_result_code = $response_data->getVResultCode();
	/**
	* エラーメッセージ取得
	*/
	$error_message = $response_data->getMerrMsg();

	// 成功
	if (TXN_SUCCESS_CODE === $txn_status) {

		try {
			/* トランザクション開始 */
			$pdo->beginTransaction();

			$sql = $pdo->prepare ( 'select * from tborder where ID=?' );
			$sql->execute([$odrid]);

			foreach ( $sql->fetchAll () as $row ) {
				$studentid = $row ['studentid'];
			}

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
					$SeqNum, /* SeqNum */
					'決済', /* DataDiv */
					$odrid, /* EveryNum */
					date("Y/m/d"), /* EveryDate */
					date("Y/m/d H:i:s"), /* TaskDate */
					'', /* ItemCode */
					'', /* ItemName */
					'決済申請キャンセルを行いました。', /* ChangeNote */
					'', /* ChangeSize */
					0, /* CangeCnt */
					'', /* ChangeDiv */
					'', /* InoNotes */
					'1', /* RegistSts */
					'1', /* UpdSts */
					$ExaNum, /* EntAct */
					$ExaNum  /* UpdAct */
				] 
			))

			$sql = $pdo->prepare ( 'update tborder SET
									PaymentMethod = ?,
									SettlementNum = ?,
									SettlementOrdDate = ?,
									UpdSts = ?,
									EntAct = ?,
									UpdAct = ?
									where Id = ?
									' );

			if ($sql->execute(
				[
					null, /* PaymentMethod */
					null, /* SettlementNum */
					null,
					'2', /* UpdSts */
					$ExaNum, /* EntAct */
					$ExaNum, /* UpdAct */
					$odrid  /* where ID */
				] 
			))

			$sql = $pdo->prepare ( 'update tbpaymentrequest SET
									UpdSts = ?,
									EntAct = ?,
									UpdAct = ?
									where SettlementNum = ?
									' );

			if ($sql->execute(
				[
					'9', /* UpdSts(取消) */
					$ExaNum, /* EntAct */
					$ExaNum, /* UpdAct */
					$SettlementNum  /* where ID */
				] 
			))

			$sql = $pdo->prepare ( 'update tbstudent SET
									MeasSts = ?,
									UpdSts = ?,
									EntAct = ?,
									UpdAct = ?
									where Id = ?
									' );

			if ($sql->execute(
				[
					'2', /* MeasSts 受付済に変更 */ 
					'2', /* UpdSts */
					$ExaNum, /* EntAct */
					$ExaNum, /* UpdAct */
					$studentid  /* where ID */
				] 
			))

			$pdo->commit();
		} catch (Exception $e) {
			$pdo->rollBack();
			$warning =  "<font color='#ff0000'><b>".$error_message . "お手数ですが購入状況一覧へ戻り、再度お手続をお願いいたします。</b></font>";
			include_once(INPUT_PAGE);
			exit;
		}

	} else if (TXN_PENDING_CODE === $txn_status) {
		$warning =  "<font color='#ff0000'><b>".$error_message . "お手数ですが購入状況一覧へ戻り、再度お手続をお願いいたします。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	// 失敗
	} else if (TXN_FAILURE_CODE === $txn_status) {
		$warning =  "<font color='#ff0000'><b>".$error_message . "お手数ですが購入状況一覧へ戻り、再度お手続をお願いいたします。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	} else {
		$page_title = ERROR_PAGE_TITLE;
		$warning =  "<font color='#ff0000'><b>".$error_message . "お手数ですが購入状況一覧へ戻り、再度お手続をお願いいたします。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}
	}
?>

<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta http-equiv="Content-Language" content="ja" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
		<link href="../../img/favicon.ico" rel="SHORTCUT ICON" />
		<title>コンビニ決済キャンセル｜採寸ナビゲーション</title>
		<link href="../../css/style.css?2019112601" rel="stylesheet" type="text/css">
	</head>
	<body>
		<div id="wrapper">
			<header>
				<div class="header_left">
					<img alt='Paymentロゴ' class='logo' src='../../img/logo.png'>
				</div>
				<div class="header_right">
					<p class="header_title">採寸ナビゲーション<br class="br_sp"></p>
				</div>
				<div class="border">
				</div>
				<div id="navi">
				</div>
			</header>
			<div class="system-message">
			</div>
			<div class="lhtitle">コンビニ決済取消：取引結果</div>
			<table class="table-view-change" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td class="rititletop">決済番号</td>
					<td class="rivaluetop"><?php echo $SettlementNum ?><br/></td>
				</tr>
				<tr style="display: none;">
					<td class="rititle">取引ステータス</td>
					<td class="rivalue"><?php echo $txn_status ?><br/></td>
				</tr>
				<tr style="display: none;">
					<td class="rititle">結果コード</td>
					<td class="rivalue"><?php echo $txn_result_code ?><br/></td>
				</tr>
				<tr>
					<td class="rititle">結果メッセージ</td>
					<td class="rivalue"><?php echo $error_message ?><br/></td>
				</tr>
				<tr><td colspan="2">&nbsp;</td></tr>
				<tr>
					<td colspan="2">
				    <div class="payment_button_pc">
					<input type="button" onClick="location.href='../../orders/purchase-list<?php echo $requestPara ?>'" value="商品一覧・購入登録へ戻る">&nbsp;&nbsp;
					</div>
				    <div class="payment_button_responsive" id="floatButton2">
					<input type="button" onClick="location.href='../../orders/purchase-list<?php echo $requestPara ?>'" value="商品一覧・購入登録へ戻る" class="buttonbuy">&nbsp;&nbsp;
					</div>
					</td>
				</tr>
			</table>
			<br>
    <div class="header_info">
	    お問い合わせ：JGS株式会社 048-871-6206（平日9:00～17:00）
    </div>
			<footer>
				<div class="footer_address">
					<p class="txt_small">※当サイトではJavaScriptを使用しております。ブラウザの設定を有効にしてご利用ください。JavaScriptを無効とされている場合、メニューバーなど一部の機能が正しく機能しない、もしくは正しく表示されないことがございます。JavaScriptの項目を有効に設定、もしくは有効なブラウザにてご利用頂きますよう宜しくお願い致します。</p><br>
					ＪＧＳ株式会社<br>
					〒330-0855 埼玉県さいたま市大宮区上小町481<br>
					TEL048-642-3540(代) FAX048-648-5659<br>
					<a href="https://saisun.jgscorp.com/riyokiyaku.html" target="_blank" class="adef">・利用規約</a>
					<a href="https://saisun.jgscorp.com/tokushoho.html" target="_blank" class="adef">・特定商取引法に基づく表示</a>
				</div>
				<div class="footer_copyright">
					copyright &copy; JGS Corporation. All rights Reserved.
				</div>
			</footer>
		</div>

	</body>
</html>
