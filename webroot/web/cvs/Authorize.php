<?php

	//session_start();//セッションスタート // 2020.02.03 セッションが開始済みかのチェックを実施
	if(!isset($_SESSION)){
		session_start();
	}

	// 購入番号は前画面からポストで受け取る。
	//$_SESSION['OdrId'] = 1;
	$post_odrid = @$_POST["odrid"];

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}

	$serviceOptionType = @$_POST["serviceOptionType"];

	// DB接続用
	include_once(DBconnect);

	$sql = $pdo->prepare ( 'select * from tborder where ID=? AND UpdSts<>?' );
	$sql->execute([$post_odrid,'9']);

	foreach ( $sql->fetchAll () as $row ) {
		$odrid = $row ['Id'];
		$studentid = $row ['studentid'];
		$payment_amount = $row ['OdrSum'];
	}

	$sql = $pdo->prepare ( 'select * from tbstudent where ID=?' );
	$sql->execute([$studentid]);

	foreach ( $sql->fetchAll () as $row ) {
		$schCode = $row ['SchCode'];
		$CrsCode = $row ['CrsCode'];
		$TransferFLG = $row ['TransferFLG'];
		$EnterNendo = $row ['EnterNendo'];
		$ExaNum = $row ['ExaNum'];
		$name1 = $row ['LName'];
		$name2 = $row ['FName'];
		$kananame1 = $row ['LNameKana'];
		$kananame2 = $row ['FNameKana'];
		$Email = $row ['Email'];
		$telNo = $row ['Tel1']. '-'. $row ['Tel2']. '-'.$row ['Tel3'];
		$measDate = $row ['MeasDate'];
		$ReceiptDatetime = $row ['ReceiptDatetime'];
	}

	// 採寸日に設定している支払期限を取得
	$sql = $pdo->prepare ( 'select * from tbschoolopen where SchCode=? AND PlanDate=? AND UpdSts<>?' );
	$sql->execute([$schCode, date('Y/m/d', strtotime($ReceiptDatetime)),'9']);

	foreach ( $sql->fetchAll () as $row ) {
		$Pay_Period = $row ['Pay_Period'];
		$Pay_limit = $row ['Pay_limit'];
	}

	// 取得できない場合、支払期限を強制的に設定
	if (empty($Pay_Period)){
		$Pay_Period = '別途、ご案内致します。';
		$Pay_limit = 60;
	}

	// 申込日（本日）から60日後を設定
	// テストなので2日で期限が切れるようにしておく
	//$payLimit = date('Y/m/d', strtotime('60 day', time()));
	$payLimit = date('Y/m/d', strtotime($Pay_limit.' day', time()));

	// プロパティファイルを読んでモードを設定する。
	$prop = @parse_ini_file("../../command/tgMdk/3GPSMDK.properties", true);

	if ($prop["Service"]["DUMMY_REQUEST"] == "1") {
		//ダミーモード
		/* 決済申請番号の設定 */
		$SettlementNum = 'dummy'. sprintf('%05d', $post_odrid). '-01-'.time();
	} else {
		// 本番モード
		/* 決済申請番号の設定 */
		$SettlementNum = sprintf('%05d', $post_odrid). '-01-'.time();
	}

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tbcourse where CrsCode=?' );
	$sql->execute([$CrsCode]);

	foreach ( $sql->fetchAll () as $row ) {
		$UpperGradeFLG = $row ['UpperGradeFLG']; //高学年フラグ
	}

	$requestPara = "?SchCode=".$schCode ."&TransferFLG=" .$TransferFLG ."&UpperGradeFLG=" .$UpperGradeFLG;

?>

<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta http-equiv="Content-Language" content="ja" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
		<link href="../../img/favicon.ico" rel="SHORTCUT ICON" />
		<title>コンビニ決済｜佐藤栄学園採寸ナビゲーション</title>
		<link href="../../css/style.css?2019112601" rel="stylesheet" type="text/css">
	</head>
	<body>
		<div id="wrapper">
			<header>
				<div class="header_left">
				<img alt='Paymentロゴ' class='logo' src='../../img/logo.png'>
				</div>
				<div class="header_right">
				<p class="header_title">佐藤栄学園採寸ナビゲーション<br class="br_sp"></p>
				</div>
				<div class="border">
				</div>
				<div id="navi">
				</div>
			</header>
			
			<?php
				if (!empty($warning)) {
				echo $warning."<br><br>";
				}
			?>

			<div class="lhtitle">コンビニ決済：決済請求</div>

			<table class="table-view-change" border="0" cellpadding="0" cellspacing="0">
				<form name="FORM_CVS" method="post" action="AuthorizeExec.php">
					<tr style="display: none;">
						<td class="ititletop">決済番号</td>
						<td class="ivaluetop"><?php echo $SettlementNum ?>&nbsp;&nbsp;</td>
					</tr>

					<tr>
						<td class="ititletop">受験番号</td>
						<td class="ivaluetop"><?php echo $ExaNum ?>&nbsp;&nbsp;</td>
					</tr>

					<tr>
						<td class="ititle">コンビニ選択</td>
						<td class="ivalue">
							<input type="radio" name="serviceOptionType" value="sej" <?php if ("econ" != htmlspecialchars($serviceOptionType)) { echo " checked"; } ?>>
							<img src="../../img/CVS_SevenEleven.jpg"/><br>
							<input type="radio" name="serviceOptionType" value="econ" <?php if ("econ" == htmlspecialchars($serviceOptionType)) { echo " checked"; } ?>>
							<img src="../../img/CVS_Lawson.jpg"/>&nbsp;
							<img src="../../img/CVS_Famima.jpg"/>&nbsp;
							<img src="../../img/CVS_Ministop.jpg"/>&nbsp;
							<img src="../../img/CVS_Seicomart.jpg"/>
						</td>
					</tr>

					<tr>
						<td class="ititle">お支払い金額</td>
						<td class="ivalue"><?php echo htmlspecialchars(number_format($payment_amount)) ?>円</td>
					</tr>
					<tr>
						<td class="ititle">お名前</td>
						<td class="ivalue"><?php echo htmlspecialchars($name1) ?>&nbsp;<?php echo htmlspecialchars($name2) ?></td>
					</tr>
					<tr>
						<td class="ititle">お名前（カナ）</td>
						<td class="ivalue"><?php echo htmlspecialchars($kananame1) ?>&nbsp;<?php echo htmlspecialchars($kananame2) ?></td>
					</tr>
					<tr>
						<td class="ititle">電話番号</td>
						<td class="ivalue"><?php echo htmlspecialchars($telNo) ?></td>
					</tr>
					<tr>
						<td class="ititle">お支払可能期間</td>
						<td class="ivalue"><?php echo htmlspecialchars($Pay_Period) ?></td>
					</tr>
					<tr style="display: none;">
						<td class="ititle">支払期限</td>
						<td class="ivalue"><?php echo htmlspecialchars($payLimit) ?></td>
					</tr>

					<tr><td colspan="2">&nbsp;</td></tr>
					<tr>
						<td colspan="2">
						    <div class="payment_button_pc">
							<input type="button" onClick="location.href='/orders/purchase-list<?php echo $requestPara ?>'" value="戻る">&nbsp;&nbsp;
							<input type="submit" value="決定">&nbsp;&nbsp;
							</div>
						    <div class="payment_button_responsive" id="floatButton2">
							<input type="button" onClick="location.href='/orders/purchase-list<?php echo $requestPara ?>'" value="戻る" class="buttonbuy">&nbsp;&nbsp;
							<input type="submit" value="決定" class="buttonbuy">&nbsp;&nbsp;
							</div>
						</td>
					</tr>

					<input type="hidden" name="SettlementNum" value=<?php echo htmlspecialchars($SettlementNum) ?>>
					<input type="hidden" name="payment_amount" value=<?php echo htmlspecialchars($payment_amount) ?>>
					<input type="hidden" name="name1" value=<?php echo htmlspecialchars($name1) ?>>
					<input type="hidden" name="name2" value=<?php echo htmlspecialchars($name2) ?>>
					<input type="hidden" name="kananame1" value=<?php echo htmlspecialchars($kananame1) ?>>
					<input type="hidden" name="kananame2" value=<?php echo htmlspecialchars($kananame2) ?>>
					<input type="hidden" name="telNo" value=<?php echo htmlspecialchars($telNo) ?>>
					<input type="hidden" name="Pay_Period" value=<?php echo htmlspecialchars($Pay_Period) ?>>
					<input type="hidden" name="payLimit" value=<?php echo htmlspecialchars($payLimit) ?>>
					<input type="hidden" name="Pay_limit" value=<?php echo htmlspecialchars($Pay_limit) ?>>

					<input type="hidden" name="odrid" value=<?php echo htmlspecialchars($odrid) ?>>
					<input type="hidden" name="studentid" value=<?php echo htmlspecialchars($studentid) ?>>
					<input type="hidden" name="schCode" value=<?php echo htmlspecialchars($schCode) ?>>
					<input type="hidden" name="EnterNendo" value=<?php echo htmlspecialchars($EnterNendo) ?>>
					<input type="hidden" name="ExaNum" value=<?php echo htmlspecialchars($ExaNum) ?>>
					<input type="hidden" name="Email" value=<?php echo htmlspecialchars($Email) ?>>

				</form>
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