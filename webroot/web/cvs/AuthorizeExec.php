<?php

	session_start();//セッションスタート

	define('MDK_DIR', '../../command/tgMdk/');

	define('INPUT_PAGE', 'Authorize.php');

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}

	if (!defined('Qdmail')) {
	    define('Qdmail', '../mail/qdmail.php');
	}

	if (!defined('Qdsmtp')) {
	    define('Qdsmtp', '../mail/qdsmtp.php');
	}

	if (!defined('Mailsetting')) {
	    define('Mailsetting', '../mail/mailsetting.php');
	}

	define('TXN_FAILURE_CODE', 'failure');
	define('TXN_PENDING_CODE', 'pending');
	define('TXN_SUCCESS_CODE', 'success');
	define('TRUE_FLAG_CODE', 'true');
	define('FALSE_FLAG_CODE', 'false');
	define('ERROR_PAGE_TITLE', 'System Error');
	define('NORMAL_PAGE_TITLE', '取引結果');

	// 変数の初期化
	$orderId = "";
	$txn_status = "";
	$txn_result_code = "";
	$error_message = "";
	$receipt_number = "";

	/**
	* コンビニ区分定義
	*/
	define('SEVEN_ELEVEN_CODE', 'sej');
	define('E_CONTEXT_CODE', 'econ');
	define('WELL_NET_CODE', 'other');

	require_once(MDK_DIR."3GPSMDK.php");

	/**
	* コンビニタイプ
	*/
	$service_option_type = @$_POST["serviceOptionType"];
	$studentid = @$_POST["studentid"];
	$schCode = @$_POST["schCode"];
	$EnterNendo = @$_POST["EnterNendo"];
	$ExaNum = @$_POST["ExaNum"];
	$odrid = @$_POST["odrid"];
	$Email = @$_POST["Email"];

	/**
	* 取引ID
	*/
	$SettlementNum = @$_POST["SettlementNum"];

	$_SESSION['SettlementNum'] = $SettlementNum;//セッション変数に登録

	/**
	* 支払金額
	*/
	$payment_amount = @$_POST["payment_amount"];

	/**
	* 氏名1（姓）
	*/
	$last_name = @$_POST["name1"];

	/**
	* 氏名2(名)
	*/
	$first_name = @$_POST["name2"];

	/**
	* 電話番号
	*/
	$tel_number = @$_POST["telNo"];

	/**
	* 支払期限
	*/
	$payment_limit = @$_POST["payLimit"];
	
	/**
	* 支払有効期限
	*/
	$Pay_limit = @$_POST["Pay_limit"];


	/**
	* 支払期限時分
	*/
	$payment_limit_hhmm = @$_POST["payLimitHhmm"];

	/**
	* プッシュURL
	*/
	//$push_url = @$_POST["pushUrl"];
	$push_url = 'https://saisun.jgscorp.com/web/push/CvsPushReceipt.php';

	$Pay_Period = @$_POST["Pay_Period"];

	// タイムゾーンの指定
	date_default_timezone_set('Asia/Tokyo');

	// DB接続用
	include_once(DBconnect);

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

	$sql = $pdo->prepare ( 'select * from tbstudent where ID=?' );
	$sql->execute([$order_studentid]);

	foreach ( $sql->fetchAll () as $row ) {
		$student_UpdSts = $row ['UpdSts'];
	}


	if ($student_UpdSts == 9){
		$warning =  "<font color='#ff0000'><b>生徒情報が取消されております。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	/**
	* 必須パラメータ値チェック（サイトのデータ形式にあわせてバリデートして下さい）
	*/
	//サーバ内部指定
	if (empty($SettlementNum)){
		$warning =  "<font color='#ff0000'><b>必須項目：決済番号が指定されていません</b></font>";
		include_once(INPUT_PAGE);
		exit;
	//サーバ内部指定
	} else if (empty($payment_amount)) {
		$warning =  "<font color='#ff0000'><b>必須項目：金額が指定されていません</b></font>";
		include_once(INPUT_PAGE);
		exit;
	//サーバ内部指定
	} else if ($payment_amount>=300000) {
		$warning =  "<font color='#ff0000'><b>30万円以上の為、コンビニ支払が行えません。係りの者までお問い合わせ下さい。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	//消費者指定
	} else if (empty($last_name)) {
		$warning =  "<font color='#ff0000'><b>必須項目：姓が指定されていません</b></font>";
		include_once(INPUT_PAGE);
		exit;
	} else if (empty($first_name)) {
		$warning =  "<font color='#ff0000'><b>必須項目：名が指定されていません</b></font>";
		include_once(INPUT_PAGE);
		exit;
	} else if (empty($tel_number)) {
		$warning =  "<font color='#ff0000'><b>必須項目：電話番号が指定されていません</b></font>";
		include_once(INPUT_PAGE);
		exit;
	} else if (empty($payment_limit)) {
		$warning =  "<font color='#ff0000'><b>必須項目：支払期限が指定されていません</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	/**
	* 要求電文パラメータ値の指定
	*/
	$request_data = new CvsAuthorizeRequestDto();
	$request_data->setServiceOptionType($service_option_type);
	$request_data->setOrderId($SettlementNum);
	$request_data->setAmount($payment_amount);
	$request_data->setName1($last_name);
	$request_data->setName2($first_name);
	$request_data->setTelNo($tel_number);
	//$request_data->setPayLimit($payment_limit);
	// 決済サーバには60日固定で申請する
	$payLimit = date('Y/m/d', strtotime('60 day', time()));
	$request_data->setPayLimit($payLimit);
	$request_data->setPayLimitHhmm($payment_limit_hhmm);
	$request_data->setPushUrl($push_url);
	$request_data->setPaymentType("0");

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

			$sql = $pdo->prepare ( 'insert into tbpaymentrequest (
									SettlementNum,
									OdrId,
									studentid,
									SchCode,
									EnterNendo,
									ExaNum,
									PaymentMethod,
									ServiceOptionType,
									ReceiptNumber,
									tel,
									HaraikomiUrl,
									Pay_Period,
									PayLimit,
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
						'コンビニ決済', /* PaymentMethod */
						$service_option_type, /* ServiceOptionType */
						$response_data->getReceiptNo(), /* ReceiptNumber */
						$tel_number, /* tel */
						$response_data->getHaraikomiUrl(), /* HaraikomiUrl */
						$Pay_Period, /* Pay_Period */
						$payment_limit, /* PayLimit */
						$payment_amount, /* Amount */
						1, /* UpdSts */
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
					'コンビニ決済', /* PaymentMethod */
					$SettlementNum, /* SettlementNum */
					date("Y/m/d"), /* SettlementOrdDate */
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
					'3', /* MeasSts 完了に変更 */ 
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

		// 申請完了メールを送信
		require_once(Qdmail);
		require_once(Qdsmtp);

		$mail = new Qdmail();

		$mail -> errorDisplay( false );
		$mail -> smtp( true );

		// メール設定の読込　※最終的に本番用に変更する必要有り
		require_once(Mailsetting);

		$mail->subject('決済申請を受付けました');           // 件名

		// メール出力情報を取得
		$sql = $pdo->prepare ( 'select * from tborder where Id=?' );
		$sql->execute([$odrid]);

		foreach ( $sql->fetchAll () as $row ) {
			$SettlementOrdDate = $row ['SettlementOrdDate'];
		}

		// メール出力情報を取得
		$sql = $pdo->prepare ( 'select * from tbpaymentrequest where SettlementNum=?' );
		$sql->execute([$SettlementNum]);

		foreach ( $sql->fetchAll () as $row ) {
			$ServiceOptionType = $row ['ServiceOptionType'];
			$ReceiptNumber = $row ['ReceiptNumber'];
			$tel = $row ['tel'];
			$HaraikomiUrl = $row ['HaraikomiUrl'];
			$Pay_Period = $row ['Pay_Period'];
			$PayLimit = $row ['PayLimit'];
			$Amount = $row ['Amount'];
			$EntTimestamp = $row ['EntTimestamp'];
		}

		// メールテンプレートの取得
		if($ServiceOptionType === 'sej') {
			$TemplateTitle = '決済申請完了（セブンイレブン）';
			$ServiceOptionName = 'セブンイレブン';
		} else {
			$TemplateTitle = '決済申請完了（その他）';
			$ServiceOptionName = 'ローソン、ファミリーマート等';
		}

		$sql = $pdo->prepare ( 'select * from tbmailtemplate where TemplateTitle=?' );
		$sql->execute([$TemplateTitle]);

		foreach ( $sql->fetchAll () as $row ) {
			$mailbody = $row ['TemplateText'];
		}

		// 本文の文字列置き換え
		$mailbody = str_replace ("%苗字%", $last_name, $mailbody);
		$mailbody = str_replace ("%名前%", $first_name, $mailbody);
		$mailbody = str_replace ("%決済申請完了日%", $EntTimestamp, $mailbody);
		$mailbody = str_replace ("%申込番号%", $odrid, $mailbody);
		$mailbody = str_replace ("%決済番号%", $SettlementNum, $mailbody);
		$mailbody = str_replace ("%お支払額%", number_format($Amount), $mailbody);
		$mailbody = str_replace ("%お支払い先ストア%", $ServiceOptionName, $mailbody);
		$mailbody = str_replace ("%払込票番号%", $ReceiptNumber, $mailbody);
		$mailbody = str_replace ("%電話番号%", $tel, $mailbody);
		$mailbody = str_replace ("%払込票URL%", $HaraikomiUrl, $mailbody);
		$mailbody = str_replace ("%お支払い期限%", date('Y/m/d', strtotime($PayLimit)), $mailbody);
		$mailbody = str_replace ("%お支払い手続日%", date('Y/m/d', strtotime($SettlementOrdDate)), $mailbody);
		$mailbody = str_replace ("%お支払い可能期間%", $Pay_Period, $mailbody);

		$mailbody = mb_convert_encoding ($mailbody, "iso-2022-jp", "UTF-8");

		$mail ->text($mailbody);
		$mail->send();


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

	$SettlementNum = $response_data->getOrderId();
	$receipt_number = $response_data->getReceiptNo();
	$haraikomi_url = $response_data->getHaraikomiUrl();

	header('Location: ../../web/cvs/ResultScreen.php');
	exit;

?>