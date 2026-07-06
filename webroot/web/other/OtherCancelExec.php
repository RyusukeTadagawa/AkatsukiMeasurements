<?php
# Copyright © VeriTrans Inc. All rights reserved.

// -------------------------------------------------------------------------
// コンビニ決済取消実行および結果画面のサンプル
// -------------------------------------------------------------------------

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}

	define('MDK_DIR', '../../command/tgMdk/');

	define('INPUT_PAGE', 'OtherCancel.php');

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
	 * 取引ID
	 */
	$SettlementNum = @$_POST["SettlementNum"];

	/**
	 * 申込ＩＤ
	 */
	$odrid = @$_POST["odrid"];

	/**
	 * 必須パラメータ値チェック
	 */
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
		$ExaNum = $row ['ExaNum'];
	}


	if ($student_UpdSts == 9){
		$warning =  "<font color='#ff0000'><b>生徒情報が取消されております。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	// 現在の購入履歴の最新連番を取得
	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select Max(SeqNum) as SeqNum from tbtimeline where studentid=?' );
	$sql->execute([$order_studentid]);

	foreach ( $sql->fetchAll () as $row ) {
		$SeqNum = $row ['SeqNum'] + 1;
	}

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tbcourse where CrsCode=? AND UpdSts<>?' );
	$sql->execute([$CrsCode,'9']);

	foreach ( $sql->fetchAll () as $row ) {
		$UpperGradeFLG = $row ['UpperGradeFLG']; //高学年フラグ
	}

	$requestPara = "?SchCode=".$schCode ."&TransferFLG=" .$TransferFLG ."&UpperGradeFLG=" .$UpperGradeFLG;

	try {
		/* トランザクション開始 */
		$pdo->beginTransaction();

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
				$order_studentid, /* studentid */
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
								UpdAct = ?
								where Id = ?
							' );

		if ($sql->execute(
			[
				null, /* PaymentMethod */
				null, /* SettlementNum */
				null,
				'2', /* UpdSts */
				$ExaNum, /* UpdAct */
				$odrid  /* where ID */
			] 
		))

		$sql = $pdo->prepare ( 'update tbpaymentrequest SET
								UpdSts = ?,
								UpdAct = ?
								where SettlementNum = ?
							' );

		if ($sql->execute(
			[
				'9', /* UpdSts(取消) */
				$ExaNum, /* UpdAct */
				$SettlementNum  /* where ID */
			] 
		))

		$sql = $pdo->prepare ( 'update tbstudent SET
								MeasSts = ?,
								UpdSts = ?,
								UpdAct = ?
								where Id = ?
							' );

		if ($sql->execute(
			[
				'2', /* MeasSts 受付済に変更 */ 
				'2', /* UpdSts */
				$ExaNum, /* UpdAct */
				$order_studentid  /* where ID */
			] 
		))

		$pdo->commit();
	} catch (Exception $e) {
		$pdo->rollBack();
		$warning =  "<font color='#ff0000'><b>".$error_message . "お手数ですが購入状況一覧へ戻り、再度お手続をお願いいたします。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	// 購入状況画面へ遷移する。
	header('Location: ../../orders/purchase-list'.$requestPara);
	exit;

?>