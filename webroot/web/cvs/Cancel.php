<?php
# Copyright © VeriTrans Inc. All rights reserved.

// -------------------------------------------------------------------------
// コンビニ決済取消入力画面のサンプル
// -------------------------------------------------------------------------

	session_start();//セッションスタート
	//$_SESSION['OdrId'] = 1;
	$post_odrid = @$_POST["odrid"];

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}

	$serviceOptionType ='';

	// DB接続用
	include_once(DBconnect);

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select Id,studentid,ExaNum,SettlementNum from tborder where ID=?' );
	$sql->execute([$post_odrid]);

	foreach ( $sql->fetchAll () as $row ) {
		$odrid = $row ['Id'];
		$studentid = $row ['studentid'];
		$ExaNum = $row ['ExaNum'];
		$SettlementNum = $row ['SettlementNum'];
	}

	$sql = $pdo->prepare ( 'select * from tbpaymentrequest where SettlementNum=?' );
	$sql->execute([$SettlementNum]);

	foreach ( $sql->fetchAll () as $row ) {
		$serviceOptionType = $row ['ServiceOptionType'];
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
		<title>コンビニ決済キャンセル｜佐藤栄学園採寸ナビゲーション</title>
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
			<div class="system-message">
			</div>
			<?php
				if (!empty($warning)) {
					echo $warning."<br><br>";
				}
			?>
			<div class="lhtitle">コンビニ決済：取消請求</div>
			<table class="table-view-change" border="0" cellpadding="0" cellspacing="0">
				<form name="FORM_CVS" method="post" action="CancelExec.php">
				    <div class="payment_button_responsive">
					<font size="5" color="red"></font>
					</div>
					<tr>
						<td class="ititletop">受験番号</td>
						<td class="ivaluetop"><?php echo htmlspecialchars($ExaNum) ?></td>
					</tr>
					<tr>
						<td class="ititle">決済番号</td>
						<td class="ivalue"><?php echo htmlspecialchars($SettlementNum) ?></td>
					</tr>
					<tr>
						<td class="ititle">コンビニ選択</td>
						<td class="ivalue">
							<?php
							if (!empty($serviceOptionType)) {
								if ("sej" == htmlspecialchars($serviceOptionType)) {
									echo "<img src=\"../../img/CVS_SevenEleven.jpg\">";
								} else {
									echo "<img src=\"../../img/CVS_Lawson.jpg\">&nbsp;
									<img src=\"../../img/CVS_Famima.jpg\">&nbsp;
									<img src=\"../../img/CVS_Ministop.jpg\">&nbsp;
									<img src=\"../../img/CVS_Seicomart.jpg\">";
								}
							}
							?>
						</td>
					</tr>
					<tr><td colspan="2">&nbsp;</td></tr>
					<tr>
						<td colspan="2">
						    <div class="payment_button_pc">
							<input type="button" onClick="location.href='../../orders/purchase-list<?php echo $requestPara ?>'" value="戻る">&nbsp;&nbsp;
							<input type="submit" value="キャンセル確定">&nbsp;&nbsp;<font size="2" color="red"></font>
							</div>

						    <div class="payment_button_responsive" id="floatButton2">
							<input type="button" onClick="location.href='../../orders/purchase-list<?php echo $requestPara ?>'" value="戻る" class="buttonbuy">&nbsp;&nbsp;
							<input type="submit" value="キャンセル確定" class="buttonbuy">&nbsp;&nbsp;<font size="2" color="red"></font>
							</div>
						</td>
					</tr>
					<input type="hidden" name="SettlementNum" value=<?php echo htmlspecialchars($SettlementNum) ?>>
					<input type="hidden" name="serviceOptionType" value=<?php echo htmlspecialchars($serviceOptionType) ?>>
					<input type="hidden" name="odrid" value=<?php echo htmlspecialchars($odrid) ?>>
					<input type="hidden" name="ExaNum" value=<?php echo htmlspecialchars($ExaNum) ?>>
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
