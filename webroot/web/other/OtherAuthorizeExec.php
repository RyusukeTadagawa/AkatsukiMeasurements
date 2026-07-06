<?php

	session_start();//セッションスタート

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}

	// エラー時の遷移先
	define('INPUT_PAGE', 'OtherAuthorize.php');

	// タイムゾーンの指定
	date_default_timezone_set('Asia/Tokyo');

	/**
	 * 申込番号
	 */
	$odrid = @$_POST["odrid"];

	$studentid = @$_POST["studentid"];
	$schCode = @$_POST["schCode"];
	$EnterNendo = @$_POST["EnterNendo"];
	$ExaNum = @$_POST["ExaNum"];

	/**
	 * 決済方法
	 */
	$settlementType = @$_POST["settlementType"];

	if ($settlementType == 'cod'){
		$settlementTypeName = '代金引換';
	}

	/**
	 * 取引ID
	 */
	$SettlementNum = @$_POST["SettlementNum"];

	/**
	 * 支払金額
	 */
	$payment_amount = @$_POST["payment_amount"];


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

	if (!empty($order_SettlementNum)){
		$warning =  "<font color='#ff0000'><b>既に決済が実行されております。</b></font>";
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

	/**
	* 必須パラメータ値チェック（サイトのデータ形式にあわせてバリデートして下さい）
	*/
	//サーバ内部指定
	if (empty($SettlementNum)){
		$warning =  "<font color='#ff0000'><b>必須項目：決済番号が指定されていません</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	try {
		/* トランザクション開始 */
		$pdo->beginTransaction();

		$sql = $pdo->prepare ( 'insert into tbpaymentrequest (
								SettlementNum,
								OdrId,
								studentid,
								SchCode,
								EnterNendo,
								ExaNum,
								PaymentMethod,
								Amount,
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
								?)
							' );

		if ($sql->execute(
			[
				$SettlementNum, /* SettlementNum */
				$odrid, /* OdrId */
				$studentid, /* studentid */
				$schCode, /* SchCode */
				$EnterNendo, /* EnterNendo */
				$ExaNum, /* ExaNum */
				$settlementTypeName, /* PaymentMethod */
				$payment_amount, /* Amount */
				'1', /* UpdSts */
				$ExaNum, /* EntAct */
				$ExaNum  /* UpdAct */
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
				'決済申請を行いました。', /* ChangeNote */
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
				$settlementTypeName, /* PaymentMethod */
				$SettlementNum, /* SettlementNum */
				date("Y/m/d"),
				'2', /* UpdSts */
				$ExaNum, /* UpdAct */
				$odrid  /* where ID */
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
				'3', /* MeasSts */
				'2', /* UpdSts */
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

	$_SESSION['SettlementNum'] = $SettlementNum;//セッション変数に登録

	header('Location: ../../web/other/ResultScreen.php');
//	header('Location: ../../orders/purchase-list'.$requestPara);
	exit;

?>