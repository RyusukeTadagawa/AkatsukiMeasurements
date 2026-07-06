<?php
	session_start();//セッションスタート

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}

	// 購入番号は前画面でセッションに設定してもらう想定 とりあえずここで設定しておく
	//$_SESSION['OdrId'] = 2;
	$post_odrid = @$_POST["odrid"];

	// DB接続用
	include_once(DBconnect);

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tborder where ID=?' );
	$sql->execute([$post_odrid]);

	foreach ( $sql->fetchAll () as $row ) {
		$odrid = $row ['Id'];
		$studentid = $row ['studentid'];
		$payment_amount = $row ['OdrSum'];
	}

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tbstudent where ID=?' );
	$sql->execute([$studentid]);

	foreach ( $sql->fetchAll () as $row ) {

		//$studentid = $row ['studentid'];
		$schCode = $row ['SchCode'];
		$CrsCode = $row ['CrsCode'];
		$TransferFLG = $row ['TransferFLG'];
		$EnterNendo = $row ['EnterNendo'];
		$ExaNum = $row ['ExaNum'];
		$name1 = $row ['LName'];
		$name2 = $row ['FName'];
		$kananame1 = $row ['LNameKana'];
		$kananame2 = $row ['FNameKana'];
		$telNo = $row ['Tel1']. '-'. $row ['Tel2']. '-'.$row ['Tel3'];
		$measDate = $row ['MeasDate'];
	}

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tbschoolopen where SchCode=? AND PlanDate=? AND UpdSts<>?' );
	$sql->execute([$schCode, date('Y/m/d', strtotime($measDate)),'9']);

	foreach ( $sql->fetchAll () as $row ) {
		$Pay_Period = $row ['Pay_Period'];
	}

	// プロパティファイルを読んでモードを設定する。
	$prop = @parse_ini_file("../../command/tgMdk/3GPSMDK.properties", true);

	if ($prop["Service"]["DUMMY_REQUEST"] == "1") {
		//ダミーモード
		/* 決済申請番号の設定 */
		$SettlementNum = 'dummy'. sprintf('%05d', $post_odrid). '-05-'.time();
	} else {
		// 本番モード
		/* 決済申請番号の設定 */
		$SettlementNum = sprintf('%05d', $post_odrid). '-05-'.time();
	}

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tbcourse where CrsCode=? AND UpdSts<>?' );
	$sql->execute([$CrsCode,'9']);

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
		<title>決済｜採寸ナビゲーション</title>
		<link href="../../css/style.css" rel="stylesheet" type="text/css">
	</head>
	<body>
		<div id="wrapper">
			<header>
				<div class="header_left">

				</div>
				<div class="header_right">
					<p class="header_title">採寸ナビゲーション</p>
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
			<div class="lhtitle">支払方法を選択のうえ、お支払い手続きを行ってください。</div>
			<table class="table-view-change" border="0" cellpadding="0" cellspacing="0">
				<form name="FORM_CVS" method="post" action="OtherAuthorizeExec.php">
					<tr style="display: none;">
						<td class="ititletop">決済番号</td>
						<td class="ivaluetop"><?php echo $SettlementNum ?>&nbsp;&nbsp;</td>
					</tr>
					<tr>
						<td class="ititletop">決済方法選択</td>
						<td class="ivaluetop">
							<input type="radio" name="settlementType" value="cod" checked>
							代金引換<br>
						</td>
					</tr>
					<tr><td colspan="2">&nbsp;</td></tr>
					<tr>
						<td colspan="2">
							<input type="button" onClick="location.href='../../orders/purchase-list<?php echo $requestPara ?>'" value="戻る">&nbsp;&nbsp;
							<input type="submit" value="確定">&nbsp;&nbsp;
						</td>
					</tr>
					<input type="hidden" name="SettlementNum" value=<?php echo htmlspecialchars($SettlementNum) ?>>
					<input type="hidden" name="payment_amount" value=<?php echo htmlspecialchars($payment_amount) ?>>
					<input type="hidden" name="odrid" value=<?php echo htmlspecialchars($odrid) ?>>
					<input type="hidden" name="studentid" value=<?php echo htmlspecialchars($studentid) ?>>
					<input type="hidden" name="schCode" value=<?php echo htmlspecialchars($schCode) ?>>
					<input type="hidden" name="EnterNendo" value=<?php echo htmlspecialchars($EnterNendo) ?>>
					<input type="hidden" name="ExaNum" value=<?php echo htmlspecialchars($ExaNum) ?>>
				</form>
			</table>
			<br>
			<footer>
				<div class="footer_address">
					<p class="txt_small">※当サイトではJavaScriptを使用しております。ブラウザの設定を有効にしてご利用ください。JavaScriptを無効とされている場合、メニューバーなど一部の機能が正しく機能しない、もしくは正しく表示されないことがございます。JavaScriptの項目を有効に設定、もしくは有効なブラウザにてご利用頂きますよう宜しくお願い致します。</p><br>
					アカツキ商事株式会社<br>
					〒130-8577 東京都墨田区両国２丁目1-3<br>
					<a href="/riyokiyaku.html" target="_blank" class="adef">・利用規約</a>
					<a href="/tokushoho.html" target="_blank" class="adef">・特定商取引法に基づく表示</a>
				</div>

			</footer>
		</div>
	</body>
</html>
