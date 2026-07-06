<?php
// -------------------------------------------------------------------------
// コンビニ決済：受付情報
// -------------------------------------------------------------------------
	//session_start();//セッションスタート // 2020.02.03 セッションが開始済みかのチェックを実施
	if(!isset($_SESSION)){
		session_start();
	}

	if (!isset($_SESSION['SettlementNum'])){
		$SettlementNum = @$_POST["SettlementNum"];
	} else {
		$SettlementNum = $_SESSION['SettlementNum'];
	}

	// 2020.02.03 以下をコメント
	//session_destroy(); 

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}

	// DB接続用
	include_once(DBconnect);

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tbpaymentrequest where SettlementNum=?' );
	$sql->execute([$SettlementNum]);

	foreach ( $sql->fetchAll () as $row ) {
		$odrid = $row ['OdrId'];
		$studentid = $row ['studentid'];
		$PaymentMethod = $row ['PaymentMethod'];
		$ServiceOptionType = $row ['ServiceOptionType'];
		$ReceiptNumber = $row ['ReceiptNumber'];
		$telNo = $row ['tel'];
		$HaraikomiUrl = $row ['HaraikomiUrl'];
		$Pay_Period = $row ['Pay_Period'];
		$PayLimit = $row ['PayLimit'];
		$Amount = $row ['Amount'];
	}

	// ?の部分には後から好きな値を設定することが出来る
	$sql = $pdo->prepare ( 'select * from tborder where ID=?' );
	$sql->execute([$odrid]);

	foreach ( $sql->fetchAll () as $row ) {
		$SettlementOrdDate = $row ['SettlementOrdDate']; //決済申請日
	}

	// ?の部分には後から好きな値を設定することが出来る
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
		<title>決済申請結果｜採寸ナビゲーション</title>
		<link href="../../css/style.css?2019112601" rel="stylesheet" type="text/css">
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

			<div class="lhtitle">受付情報</div>
			<table class="table-view-change" border="0" cellpadding="0" cellspacing="0">
				購入手続きが完了致しました。ありがとうございました。<br/>
				<br/>
                <tr>
                    <td class="rititletop" colspan="2" style="text-align:center;">ご利用内容</td>
                </tr>
				<tr>
					<td class="rititle">決済番号</td>
					<td class="rivalue"><?php echo $SettlementNum ?><br/></td>
				</tr>
				<tr>
					<td class="rititle">ご注文金額</td>
					<td class="rivalue"><?php echo number_format($Amount) ?>円<br/></td>
				</tr>

				<tr><td colspan="2">&nbsp;</td></tr>
				<tr>
					<td colspan="2">
					<div class="payment_button_pc">
					<input type="button" onClick="location.href='../../orders/purchase-list<?php echo $requestPara ?>'" value="商品一覧・購入登録へ戻る">
					</div>
				    <div class="payment_button_responsive" id="floatButton2">
					<input type="button" onClick="location.href='../../orders/purchase-list<?php echo $requestPara ?>'" value="商品一覧・購入登録へ戻る" class="buttonbuy">
					</div>
					</td>
				</tr>
			</table>
			<br/>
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
