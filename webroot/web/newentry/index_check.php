<?php

	//session_start();//セッションスタート // 2020.02.03 セッションが開始済みかのチェックを実施
	if(!isset($_SESSION)){
		session_start();
	}

	$eccube_dbname = 'jgscorpec';

	$logoinid = @$_POST["logoinid"];
	$school = @$_POST["school"];
	$schoolcourse = @$_POST["schoolcourse"];
	$schoolyear = @$_POST["schoolyear"];
	$schoolclass = @$_POST["schoolclass"];

	$name01 = @$_POST["name01"];
	$name02 = @$_POST["name02"];
	$kana01 = @$_POST["kana01"];
	$kana02 = @$_POST["kana02"];

	$zip01 = @$_POST["zip01"];
	$zip02 = @$_POST["zip02"];
	$pref = @$_POST["pref"];

	$addr01 = @$_POST["addr01"];
	$addr02 = @$_POST["addr02"];

	$tel01 = @$_POST["tel01"];
	$tel02 = @$_POST["tel02"];
	$tel03 = @$_POST["tel03"];

	$mobile01 = @$_POST["mobile01"];
	$mobile02 = @$_POST["mobile02"];
	$mobile03 = @$_POST["mobile03"];

	$email_first = @$_POST["email_first"];
	$email_second = @$_POST["email_second"];

	$password_first = @$_POST["password_first"];
	$password_second = @$_POST["password_second"];

	$birth_year = @$_POST["birth_year"];
	$birth_month = @$_POST["birth_month"];
	$birth_day = @$_POST["birth_day"];
	$height = @$_POST["height"];
	$weight = @$_POST["weight"];


	$sex = @$_POST["sex"];

	if($sex == "1")
	{
	    $sexname = "男性";
	}
	else
	{
	    $sexname = "女性";
	}

	// postで受け取った値を全てSESSIONに設定する。
    $_SESSION["post"] = array(
                             "logoinid" => $logoinid, 
                             "school" => $school, 
                             "schoolcourse" => $schoolcourse, 
                             "schoolyear" => $schoolyear,
                             "schoolclass" => $schoolclass,
                             "name01" => $name01,
                             "name02" => $name02,
                             "kana01" => $kana01,
                             "kana02" => $kana02,
                             "zip01" => $zip01,
                             "zip02" => $zip02,
                             "pref" => $pref,
                             "addr01" => $addr01,
                             "addr02" => $addr02,
                             "tel01" => $tel01,
                             "tel02" => $tel02,
                             "tel03" => $tel03,
                             "mobile01" => $mobile01,
                             "mobile02" => $mobile02,
                             "mobile03" => $mobile03,
                             "email_first" => $email_first,
                             "email_second" => $email_second,
                             "password_first" => $password_first,
                             "password_second" => $password_second,
                             "birth_year" => $birth_year,
                             "birth_month" => $birth_month,
                             "birth_day" => $birth_day,
                             "height" => $height,
                             "weight" => $weight,
                             "sex" => $sex,
                             "sexname" => $sexname
                          );

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}

	// DB接続用
	include_once(DBconnect);

	$err_flg = 0;

	// 同一学校で既に存在するログインIDはエラーとする
	$sql = $pdo->prepare ( 'select count(customer_school_id) as Kensu from '. $eccube_dbname . '.plg_customer_school where school_cd =? and student_no =?' );
	$sql->execute([$school,$logoinid]);

	foreach ( $sql->fetchAll () as $row ) {
		$Kensu = $row ['Kensu'];
	}

	// ログインID重複エラー
	if($Kensu <> 0)
	{
		$_SESSION["post"]["err_message_logoinid1"] = "入力されたログインIDは既に使用されております。";
		$err_flg = 1;
	}
	else
	{
		$_SESSION["post"]["err_message_logoinid1"] = "";
	}

	if (preg_match('/^[!-~]+$/', $logoinid)) {
	    //echo "すべて半角英数である";
		$_SESSION["post"]["err_message_logoinid2"] = "";
	} else {
	    //echo "すべて半角英数ではない";
		$_SESSION["post"]["err_message_logoinid2"] = "半角英数記号で入力してください。";
		$err_flg = 1;
	}

	// 氏名カナがカタカナで入力されている事
	if(preg_match("/^[ァ-ヾ]+$/u",$kana01)){
		$_SESSION["post"]["err_message_kana01"] = "";
	}else{
		$_SESSION["post"]["err_message_kana01"] = "お名前(フリガナ)には全角カナで入力してください。";
		$err_flg = 1;
	}

	if(preg_match("/^[ァ-ヾ]+$/u",$kana02)){
		$_SESSION["post"]["err_message_kana02"] = "";
	}else{
		$_SESSION["post"]["err_message_kana02"] = "お名前(フリガナ)には全角カナで入力してください。";
		$err_flg = 1;
	}


	// 郵便番号が3桁で入力されている事
	if(mb_strlen($logoinid) >= 4 and mb_strlen($logoinid) < 10)
	{
		$_SESSION["post"]["err_message_logoinid3"] = "";
	}
	else
	{
		$_SESSION["post"]["err_message_logoinid3"] = "ログインIDは4桁以上10桁未満で入力してください。";
		$err_flg = 1;
	}


	// 郵便番号が3桁で入力されている事
	if(mb_strlen($zip01) == 3)
	{
		$_SESSION["post"]["err_message_zip01"] = "";
	}
	else
	{
		$_SESSION["post"]["err_message_zip01"] = "ちょうど3文字でなければなりません。";
		$err_flg = 1;
	}

	// 郵便番号が4桁で入力されている事
	if(mb_strlen($zip02) == 4)
	{
		$_SESSION["post"]["err_message_zip02"] = "";
	}
	else
	{
		$_SESSION["post"]["err_message_zip02"] = "ちょうど4文字でなければなりません。";
		$err_flg = 1;
	}

	// 電話番号が全て4桁以内で入力されている事
	if(mb_strlen($tel01) <= 4 and mb_strlen($tel02) <= 4 and mb_strlen($tel03) <= 4)
	{
		$_SESSION["post"]["err_message_tel1"] = "";
	}
	else
	{
		$_SESSION["post"]["err_message_tel1"] = "電話番号は各欄4桁以内で入力してください。";
		$err_flg = 1;
	}

	// 電話番号が半角数字であること
	if (preg_match('/^[0-9]+$/', $tel01) and preg_match('/^[0-9]+$/', $tel02) and preg_match('/^[0-9]+$/', $tel03)) {
	    //echo "すべて半角英数である";
		$_SESSION["post"]["err_message_tel2"] = "";
	} else {
	    //echo "すべて半角英数ではない";
		$_SESSION["post"]["err_message_tel2"] = "半角数値で入力してください。";
		$err_flg = 1;
	}

	// 日中連絡先が全て4桁以内で入力されている事
	if(mb_strlen($mobile01) <= 4 and mb_strlen($mobile02) <= 4 and mb_strlen($mobile03) <= 4)
	{
		$_SESSION["post"]["err_message_mobile1"] = "";
	}
	else
	{
		$_SESSION["post"]["err_message_mobile1"] = "日中連絡先は各欄4桁以内で入力してください。";
		$err_flg = 1;
	}

	// 日中連絡先が半角数字であること
	if (preg_match('/^[0-9]+$/', $mobile01) and preg_match('/^[0-9]+$/', $mobile02) and preg_match('/^[0-9]+$/', $mobile03)) {
	    //echo "すべて半角英数である";
		$_SESSION["post"]["err_message_mobile2"] = "";
	} else {
	    //echo "すべて半角英数ではない";
		$_SESSION["post"]["err_message_mobile2"] = "半角数値で入力してください。";
		$err_flg = 1;
	}


	// メールアドレスの入力が不一致の場合エラー
	if($email_first <> $email_second)
	{
		$_SESSION["post"]["err_message_mail"] = "同じメールアドレスを入力してください。";
		$err_flg = 1;
	}
	else
	{
		$_SESSION["post"]["err_message_mail"] = "";
	}

	// パスワードの入力が不一致の場合エラー
	if($password_first <> $password_second)
	{
		$_SESSION["post"]["err_message_password1"] = "同じパスワードを入力してください。";
		$err_flg = 1;
	}
	else
	{
		$_SESSION["post"]["err_message_password1"] = "";
	}

	// パスワード桁数のチェック
	if(mb_strlen($password_first) <= 7)
	{
		$_SESSION["post"]["err_message_password2"] = "値が短すぎます。8文字以上でなければなりません。";
		$err_flg = 1;
	}
	else
	{
		$_SESSION["post"]["err_message_password2"] = "";
	}

	if (preg_match("/^[a-zA-Z0-9]+$/", $password_first)) {
	    //echo "すべて半角英数である";
		$_SESSION["post"]["err_message_password3"] = "";
	} else {
	    //echo "すべて半角英数ではない";
		$_SESSION["post"]["err_message_password3"] = "半角英数字で入力してください。";
		$err_flg = 1;
	}

	// 身長が3桁以内で入力されている事
	if(mb_strlen($height) <= 3)
	{
		$_SESSION["post"]["err_message_height1"] = "";
	}
	else
	{
		$_SESSION["post"]["err_message_height1"] = "身長は3桁以内で入力してください。";
		$err_flg = 1;
	}

	// 身長が半角数字であること
	if (preg_match('/^[0-9]+$/', $height)) {
	    //echo "すべて半角英数である";
		$_SESSION["post"]["err_message_height2"] = "";
	} else {
	    //echo "すべて半角英数ではない";
		$_SESSION["post"]["err_message_height2"] = "半角数値で入力してください。";
		$err_flg = 1;
	}

	// 体重が3桁以内で入力されている事
	if(mb_strlen($weight) <= 3)
	{
		$_SESSION["post"]["err_message_weight1"] = "";
	}
	else
	{
		$_SESSION["post"]["err_message_weight1"] = "体重は3桁以内で入力してください。";
		$err_flg = 1;
	}

	// 体重が半角数字であること
	if (preg_match('/^[0-9]+$/', $weight)) {
	    //echo "すべて半角英数である";
		$_SESSION["post"]["err_message_weight2"] = "";
	} else {
	    //echo "すべて半角英数ではない";
		$_SESSION["post"]["err_message_weight2"] = "半角数値で入力してください。";
		$err_flg = 1;
	}


	if(checkdate($birth_month, $birth_day, $birth_year)) {
	 
		$_SESSION["post"]["err_message_birthday1"] = "";
	 
	} else {
	 
		$_SESSION["post"]["err_message_birthday1"] = "正しい日付を入力してください。";
		$err_flg = 1;
	 
	}


	// エラーが1件でもあれば入力画面にリダイレクトする
	if($err_flg == 1)
	{
    	header('Location: ../../web/newentry/index.php');
		exit;
	}


	$sql = $pdo->prepare ( 'select SchCode,SchName from tbschool where UpdSts<>? and Schcode =?' );
	$sql->execute(['9',$school]);

	foreach ( $sql->fetchAll () as $row ) {
	    $schoolname = $row ['SchName'];
	}


    $sql = $pdo->prepare ( 'SELECT tbcourse.CrsCode,tbcourse.CrsName FROM tbschoolcourse 
                            inner join tbcourse on tbschoolcourse.CrsCode = tbcourse.CrsCode WHERE tbschoolcourse.SchCode =? and tbschoolcourse.CrsCode =? and tbschoolcourse.UpdSts<>? ' );

    $sql->execute([$school,$schoolcourse,'9']);
	foreach ( $sql->fetchAll () as $row ) {
	    $schoolcoursename = $row ['CrsName'];
	}

	$sql = $pdo->prepare ( 'SELECT prefid,name FROM tbpref where prefid=? and UpdSts<>? order by rank ' );
	$sql->execute([$pref,'9']);
	foreach ( $sql->fetchAll () as $row ) {
	    $prefname = $row ['name'];
	}


	// エラーチェックの実施

?>


<!doctype html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>オンライン＠購買部 / 会員登録(入力ページ)</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="img/common/favicon.ico">
<link rel="stylesheet" href="css/style.css?v=3.0.17">
<link rel="stylesheet" href="css/slick.css?v=3.0.17">
<link rel="stylesheet" href="css/default.css?v=3.0.17">
<!-- for original theme CSS -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script>window.jQuery || document.write('<script src="js/vendor/jquery-1.11.3.min.js?v=3.0.17"><\/script>')</script>


</head>
<body id="page_entry" class="registration_page">
<div id="wrapper">
    <div id="contents" class="theme_main_only">
        <div class="container-fluid inner">
            <div id="main">
                <div id="main_middle">


				    <div id="confirm_wrap" class="container-fluid">
				        <div id="confirm_box" class="row">
				            <div id="confirm_box__body" class="col-md-10 col-md-offset-1">
				                <p id="confirm_box__message">下記の内容で送信してもよろしいでしょうか？<br/>よろしければ、一番下の「会員登録をする」ボタンをクリックしてください。</p>



					                <form method="post" action="index_done.php">
					                    <!--<input type="hidden" id="entry__token" name="entry[_token]" value="Vp84WbQGuQVJBthcdqrlUC1HplYnTpSWgHhxDKJ9D3U" />-->
					                    <div id="confirm_box__body_inner" class="dl_table">

					                        <dl id="top_box__logoinid">
					                            <dt><label class="control-label">ログインID</label></dt>
					                            <dd class="form-group input_name">
					                                <?php echo htmlspecialchars($logoinid) ?>
					                                <input type="hidden" id="logoinid" name="logoinid" value=<?php echo htmlspecialchars($logoinid) ?> />
					                            </dd>
					                        </dl>

					                        <dl id="confirm_box__school">
					                            <dt><label class="control-label">学校</label></dt>
					                            <dd class="form-group input_name">
					                                <?php echo htmlspecialchars($schoolname) ?>
					                                <input type="hidden" id="schoolname" name="schoolname" value=<?php echo htmlspecialchars($schoolname) ?> />
					                                <input type="hidden" id="school" name="school" value=<?php echo htmlspecialchars($school) ?> />
					                            </dd>
					                        </dl>

					                        <dl id="confirm_box__schoolcourse">
					                            <dt><label class="control-label">学科</label></dt>
					                            <dd class="form-group input_name">
					                                <?php echo htmlspecialchars($schoolcoursename) ?>
					                                <input type="hidden" id="schoolcoursename" name="schoolcoursename" value=<?php echo htmlspecialchars($schoolcoursename) ?> />
					                                <input type="hidden" id="schoolcourse" name="schoolcourse" value=<?php echo htmlspecialchars($schoolcourse) ?> />
					                            </dd>
					                        </dl>

					                        <dl id="confirm_box__schoolyear">
					                            <dt><label class="control-label">学年</label></dt>
					                            <dd class="form-group input_name">
					                                <?php echo htmlspecialchars($schoolyear) ?>
					                                <input type="hidden" id="schoolyearname" name="schoolyearname" value=<?php echo htmlspecialchars($schoolyear) ?> />
					                                <input type="hidden" id="schoolyear" name="schoolyear" value=<?php echo htmlspecialchars($schoolyear) ?> />
					                            </dd>
					                        </dl>

					                        <dl id="confirm_box__schoolclass">
					                            <dt><label class="control-label">組</label></dt>
					                            <dd class="form-group input_name">
					                                <?php echo htmlspecialchars($schoolclass) ?>
					                                <input type="hidden" id="schoolclass" name="schoolclass" value=<?php echo htmlspecialchars($schoolclass) ?> />
					                            </dd>
					                        </dl>

					                        <dl id="confirm_box__name">
					                            <dt><label class="control-label">お名前</label></dt>
					                            <dd class="form-group input_name">
					                                <?php echo htmlspecialchars($name01) ?>
					                                <input type="hidden" id="name01" name="name01" placeholder="姓" value=<?php echo htmlspecialchars($name01) ?> />
					                                <?php echo htmlspecialchars($name02) ?>
					                                <input type="hidden" id="name02" name="name02" placeholder="名" value=<?php echo htmlspecialchars($name02) ?> />
					                            </dd>
					                        </dl>

					                        <dl id="confirm_box__kana">
					                            <dt><label class="control-label">お名前(フリガナ)</label></dt>
					                            <dd class="form-group input_name">
					                                <?php echo htmlspecialchars($kana01) ?>
					                                <input type="hidden" id="kana01" name="kana01" placeholder="セイ" value=<?php echo htmlspecialchars($kana01) ?> />
					                                <?php echo htmlspecialchars($kana02) ?>
					                                <input type="hidden" id="kana02" name="kana02" placeholder="メイ" value=<?php echo htmlspecialchars($kana02) ?> />
					                            </dd>
					                        </dl>

					                        <dl id="confirm_box__address_detail">
					                            <dt>
					                            	<label class="control-label">住所</label>
					                            </dt>
					                            <dd>
					                                <div id="confirm_box__zip" class="form-group form-inline input_zip ">〒&nbsp;
					                                	<?php echo htmlspecialchars($zip01) ?>
					                                	<input type="hidden" id="zip01" name="zip01" value=<?php echo htmlspecialchars($zip01) ?> />&nbsp;-&nbsp;
					                                	<?php echo htmlspecialchars($zip02) ?>
					                                	<input type="hidden" id="zip02" name="zip02" value=<?php echo htmlspecialchars($zip02) ?> />
					                                </div>
					                                <div id="confirm_box__address" class="">
					                                    <div class="form-inline form-group input_zip">
					                                    	<?php echo htmlspecialchars($prefname) ?>
					                                		<input type="hidden" id="pref" name="pref" value=<?php echo htmlspecialchars($pref) ?> />
														</div>
														<?php echo htmlspecialchars($addr01) ?>
														<input type="hidden" id="addr01" name="addr01" value=<?php echo htmlspecialchars($addr01) ?> />
														<?php echo htmlspecialchars($addr02) ?>
														<input type="hidden" id="addr02" name="addr02" value=<?php echo htmlspecialchars($addr02) ?> />
					                                </div>
					                            </dd>
					                        </dl>

					                        <dl id="confirm_box__tel">
					                            <dt><label class="control-label">電話番号</label></dt>
					                            <dd>
					                                <div class="form-inline form-group input_tel">
					                                    <?php echo htmlspecialchars($tel01) ?>
					                                    <input type="hidden" id="tel01" name="tel01" style="ime-mode: disabled;" value=<?php echo htmlspecialchars($tel01) ?> />&nbsp;-&nbsp;
					                                    <?php echo htmlspecialchars($tel02) ?>
					                                    <input type="hidden" id="tel02" name="tel02" style="ime-mode: disabled;" value=<?php echo htmlspecialchars($tel02) ?> />&nbsp;-&nbsp;
					                                    <?php echo htmlspecialchars($tel03) ?>
					                                    <input type="hidden" id="tel03" name="tel03" style="ime-mode: disabled;" value=<?php echo htmlspecialchars($tel03) ?> />
					                                </div>
					                            </dd>
					                        </dl>
					                        <dl id="confirm_box__fax">
					                            <dt><label class="control-label">日中連絡先</label></dt>
					                            <dd>
					                                <div class="form-inline form-group input_tel">
					                                    <?php echo htmlspecialchars($mobile01) ?>
					                                    <input type="hidden" id="mobile01" name="mobile01" style="ime-mode: disabled;" value=<?php echo htmlspecialchars($mobile01) ?> />&nbsp;-&nbsp;
					                                    <?php echo htmlspecialchars($mobile02) ?>
					                                    <input type="hidden" id="mobile02" name="mobile02" style="ime-mode: disabled;" value=<?php echo htmlspecialchars($mobile02) ?> />&nbsp;-&nbsp;
					                                    <?php echo htmlspecialchars($mobile03) ?>
					                                    <input type="hidden" id="mobile03" name="mobile03" style="ime-mode: disabled;" value=<?php echo htmlspecialchars($mobile03) ?> />
					                                </div>
					                            </dd>
					                        </dl>
					                        <dl id="confirm_box__email">
					                            <dt><label class="control-label">メールアドレス</label></dt>
					                            <dd>
					                                <div class="form-group">
					                                    <?php echo htmlspecialchars($email_first) ?>
					                                    <input type="hidden" id="email_first" name="email_first" value=<?php echo htmlspecialchars($email_first) ?> />
					                                    <input type="hidden" id="email_second" name="email_second" value=<?php echo htmlspecialchars($email_second) ?> />
					                                </div>
					                            </dd>
					                        </dl>
					                        <dl id="confirm_box__password">
					                            <dt><label class="control-label">パスワード</label></dt>
					                            <dd>
					                                <div class="form-group">
					                                    <?php echo htmlspecialchars($password_first) ?>
					                                    <input type="hidden" id="password_first" name="password_first" value=<?php echo htmlspecialchars($password_first) ?> />
					                                    <input type="hidden" id="password_second" name="password_second" value=<?php echo htmlspecialchars($password_second) ?> />
					                                </div>
					                            </dd>
					                        </dl>
					                    </div>
					                    <div class="dl_table not_required">


					                        <dl id="confirm_box__height">
					                            <dt><label class="control-label">身長</label></dt>
					                            <dd>
					                                <div class="form-group form-inline">
					                                    <?php echo htmlspecialchars($height) ?>
					            						<input type="hidden" id="height" name="height" value=<?php echo htmlspecialchars($height) ?>  />
					                                </div>
					                            </dd>
					                        </dl>

					                        <dl id="confirm_box__weight">
					                            <dt><label class="control-label">体重</label></dt>
					                            <dd>
					                                <div class="form-group form-inline">
					                                    <?php echo htmlspecialchars($weight) ?>
					            						<input type="hidden" id="weight" name="weight" value=<?php echo htmlspecialchars($weight) ?>  />
					                                </div>
					                            </dd>
					                        </dl>


					                        <dl id="confirm_box__birth">
					                            <dt><label class="control-label">生年月日</label></dt>
					                            <dd>
					                                <div class="form-group form-inline">
					                                <?php echo htmlspecialchars($birth_year) ?>
					                                <input type="hidden" id="birth_year" name="birth_year" value=<?php echo htmlspecialchars($birth_year) ?> />/
					                                <?php echo htmlspecialchars($birth_month) ?>
					                                <input type="hidden" id="birth_month" name="birth_month" value=<?php echo htmlspecialchars($birth_month) ?> />/
					                                <?php echo htmlspecialchars($birth_day) ?>
					                                <input type="hidden" id="birth_day" name="birth_day" value=<?php echo htmlspecialchars($birth_day) ?>  />
					                                </div>
					                            </dd>
					                        </dl>
					                        <dl id="confirm_box__sex">
					                            <dt><label class="control-label">性別</label></dt>
					                            <dd>
					                                <div class="form-group form-inline">
					                                    <?php echo htmlspecialchars($sexname) ?>
					            						<input type="hidden" id="sex" name="sex" value=<?php echo htmlspecialchars($sex) ?>  />
					                                </div>
					                            </dd>
					                        </dl>
					                    </div>

					                    <div id="confirm_box__footer" class="row no-padding">
					                        <div id="confirm_box__button_menu" class="btn_group col-sm-offset-4 col-sm-4">
					                            <p id="confirm_box__insert_button">
					                                <button type="submit" class="btn btn-primary btn-block" name="mode" value="complete">
					                                    会員登録をする
					                                </button>
					                            </p>
					                            <p id="confirm_box__back_button">
					                                <button type="submit" class="btn btn-info btn-block" name="mode" value="back" onClick="form.action='index.php';return true">戻る
					                                </button>
					                            </p>
					                        </div>
					                    </div>
					                </form>
				            </div>
				            <!-- /.col -->
				        </div>
			        <!-- /.row -->
					</div>
				</div>
			</div>
        </div>
    </div>

    <div id="drawer" class="drawer sp">
    </div>
</div>

<div class="overlay"></div>

<script src="js/vendor/bootstrap.custom.min.js?v=3.0.17"></script>
<script src="js/vendor/slick.min.js?v=3.0.17"></script>
<script src="js/function.js?v=3.0.17"></script>
<script src="js/eccube.js?v=3.0.17"></script>
<script>
$(function () {
    $('#drawer').append($('.drawer_block').clone(true).children());
    $.ajax({
        url: 'img/common/svg.html',
        type: 'GET',
        dataType: 'html',
    }).done(function(data){
        $('body').prepend(data);
    }).fail(function(data){
    });
});
</script>
<script type="text/javascript">
//ページ読み込み後にページの最上部へ移動させる
onload = function(){

	if(document.getElementById('school').value == '0012') {
		document.getElementById('confirm_box__height').style.display = "none";
		document.getElementById('confirm_box__weight').style.display = "none";
	} else {
		document.getElementById('confirm_box__height').style.display = "";
		document.getElementById('confirm_box__weight').style.display = "";
	}

}
</script>
</body>
</html>
