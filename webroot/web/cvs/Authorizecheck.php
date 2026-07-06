<?php

	$SettlementNum = @$_POST["SettlementNum"];

	$serviceOptionType = @$_POST["serviceOptionType"];

	$studentid = @$_POST["studentid"];
	$schCode = @$_POST["schCode"];
	$odrid = @$_POST["odrid"];
	$EnterNendo = @$_POST["EnterNendo"];
	$ExaNum = @$_POST["ExaNum"];
	$Email = @$_POST["Email"];

	/**
	* 支払金額
	*/
	$payment_amount = @$_POST["payment_amount"];

	/**
	* 氏名1（姓）
	*/
	$name1 = @$_POST["name1"];

	/**
	* 氏名2(名)
	*/
	$name2 = @$_POST["name2"];

	/**
	* 氏名1（姓）
	*/
	$kananame1 = @$_POST["kananame1"];

	/**
	* 氏名2(名)
	*/
	$kananame2 = @$_POST["kananame2"];

	/**
	* 電話番号
	*/
	$telNo = @$_POST["telNo"];

	/**
	* 支払期限
	*/
	$payLimit = @$_POST["payLimit"];

	/**
	* 支払期限時分
	*/
	$Pay_Period = @$_POST["Pay_Period"];

	/**
	* プッシュURL
	*/
	$push_url = @$_POST["pushUrl"];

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

			<div class="lhtitle">コンビニ決済：決済請求（確認）</div>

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
							<?php
							if ("sej" == htmlspecialchars(@$_POST["serviceOptionType"]))
							{
							echo "<img src=\"../../img/CVS_SevenEleven.jpg\">";
							} else {
							echo "<img src=\"../../img/CVS_Lawson.jpg\">&nbsp;
							<img src=\"../../img/CVS_Famima.jpg\">&nbsp;
							<img src=\"../../img/CVS_Ministop.jpg\">&nbsp;
							<img src=\"../../img/CVS_Seicomart.jpg\">";
							}
							?>
						</td>
					</tr>
				    <div class="payment_button_responsive">
					<font size="5" color="red"></font>
					</div>
					<tr>
						<td class="ititle">決済金額</td>
						<td class="ivalue"><?php echo htmlspecialchars(number_format(@$_POST["payment_amount"])) ?>円</td>
					</tr>
					<tr>
						<td class="ititle">お名前</td>
						<td class="ivalue"><?php echo htmlspecialchars(@$_POST["name1"]) ?>&nbsp;<?php echo htmlspecialchars(@$_POST["name2"]) ?></td>
					</tr>
					<tr>
						<td class="ititle">お名前（カナ）</td>
						<td class="ivalue"><?php echo htmlspecialchars(@$_POST["kananame1"]) ?>&nbsp;<?php echo htmlspecialchars(@$_POST["kananame2"]) ?></td>
					</tr>
					<tr>
						<td class="ititle">電話番号</td>
						<td class="ivalue"><?php echo htmlspecialchars(@$_POST["telNo"]) ?></td>
					</tr>
					<tr>
						<td class="ititle">お支払可能期間</td>
						<td class="ivalue"><?php echo htmlspecialchars(@$_POST["Pay_Period"]) ?></td>
					</tr>
					<tr style="display: none;">
						<td class="ititle">支払期限</td>
						<td class="ivalue"><?php echo htmlspecialchars(@$_POST["payLimit"]) ?></td>
					</tr>
					<tr style="display: none;">
						<td class="ititle">支払期限時分</td>
						<td class="ivalue"><input type="text" maxlength="5" size="6" name="payLimitHhmm" value="<?php echo htmlspecialchars(@$_POST["payLimitHhmm"]) ?>">&nbsp;&nbsp;<font size="2" color="red">※形式：HH:mm or HHmm</font></td>
					</tr>
					<tr style="display: none;">
						<td class="ititle">プッシュURL</td>
						<td class="ivalue">
							<input type="text" maxlength="256" size="70" name="pushUrl" value="<?php echo htmlspecialchars(@$_POST["pushUrl"]) ?>"><br/>
							<span style="font-size: small; color: red;">※必要な場合は入力してください。</span>
						</td>
					</tr>
					<tr><td colspan="2">&nbsp;</td></tr>
					<tr>
						<td colspan="2">
						    <div class="payment_button_pc">
							<input type="submit" name="back" value="戻る" onClick="form.action='Authorize.php';return true">&nbsp;&nbsp;
							<input type="submit" name="next" value="決定" >&nbsp;&nbsp;<font size="2" color="red"></font>
							</div>

						    <div class="payment_button_responsive" id="floatButton2">
							<input type="submit" name="back" value="戻る" onClick="form.action='Authorize.php';return true" class="buttonbuy">&nbsp;&nbsp;
							<input type="submit" name="next" value="決定" class="buttonbuy">&nbsp;&nbsp;<font size="2" color="red"></font>
							</div>
						</td>
					</tr>

					<input type="hidden" name="SettlementNum" value=<?php echo htmlspecialchars($SettlementNum) ?>>
					<input type="hidden" name="serviceOptionType" value=<?php echo htmlspecialchars($serviceOptionType) ?>>
					<input type="hidden" name="payment_amount" value=<?php echo htmlspecialchars($payment_amount) ?>>
					<input type="hidden" name="name1" value=<?php echo htmlspecialchars($name1) ?>>
					<input type="hidden" name="name2" value=<?php echo htmlspecialchars($name2) ?>>
					<input type="hidden" name="kananame1" value=<?php echo htmlspecialchars($kananame1) ?>>
					<input type="hidden" name="kananame2" value=<?php echo htmlspecialchars($kananame2) ?>>
					<input type="hidden" name="telNo" value=<?php echo htmlspecialchars($telNo) ?>>
					<input type="hidden" name="Pay_Period" value=<?php echo htmlspecialchars($Pay_Period) ?>>
					<input type="hidden" name="payLimit" value=<?php echo htmlspecialchars($payLimit) ?>>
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
