<?php

	//session_start();//セッションスタート // 2020.02.03 セッションが開始済みかのチェックを実施
	if(!isset($_SESSION)){
		session_start();
	}

	if (!isset($_SESSION["post"]["logoinid"])){
		$logoinid = @$_POST["logoinid"];
	} else {
		$logoinid = $_SESSION["post"]["logoinid"];
	}

	if (!isset($_SESSION["post"]["school"])){
		$schoolcode = @$_POST["school"];
	} else {
		$schoolcode = $_SESSION["post"]["school"];
	}

	if (!isset($_SESSION["post"]["schoolcourse"])){
		$schoolcourse = @$_POST["schoolcourse"];
	} else {
		$schoolcourse = $_SESSION["post"]["schoolcourse"];
	}

	if (!isset($_SESSION["post"]["schoolyear"])){
		$schoolyear = @$_POST["schoolyear"];
	} else {
		$schoolyear = $_SESSION["post"]["schoolyear"];
	}

	if (!isset($_SESSION["post"]["schoolclass"])){
		$schoolclass = @$_POST["schoolclass"];
	} else {
		$schoolclass = $_SESSION["post"]["schoolclass"];
	}

	if (!isset($_SESSION["post"]["name01"])){
		$name01 = @$_POST["name01"];
	} else {
		$name01 = $_SESSION["post"]["name01"];
	}

	if (!isset($_SESSION["post"]["name02"])){
		$name02 = @$_POST["name02"];
	} else {
		$name02 = $_SESSION["post"]["name02"];
	}

	if (!isset($_SESSION["post"]["kana01"])){
		$kana01 = @$_POST["kana01"];
	} else {
		$kana01 = $_SESSION["post"]["kana01"];
	}

	if (!isset($_SESSION["post"]["kana02"])){
		$kana02 = @$_POST["kana02"];
	} else {
		$kana02 = $_SESSION["post"]["kana02"];
	}

	if (!isset($_SESSION["post"]["zip01"])){
		$zip01 = @$_POST["zip01"];
	} else {
		$zip01 = $_SESSION["post"]["zip01"];
	}

	if (!isset($_SESSION["post"]["zip02"])){
		$zip02 = @$_POST["zip02"];
	} else {
		$zip02 = $_SESSION["post"]["zip02"];
	}

	if (!isset($_SESSION["post"]["pref"])){
		$prefid = @$_POST["pref"];
	} else {
		$prefid = $_SESSION["post"]["pref"];
	}

	if (!isset($_SESSION["post"]["addr01"])){
		$addr01 = @$_POST["addr01"];
	} else {
		$addr01 = $_SESSION["post"]["addr01"];
	}

	if (!isset($_SESSION["post"]["addr02"])){
		$addr02 = @$_POST["addr02"];
	} else {
		$addr02 = $_SESSION["post"]["addr02"];
	}

	if (!isset($_SESSION["post"]["tel01"])){
		$tel01 = @$_POST["tel01"];
	} else {
		$tel01 = $_SESSION["post"]["tel01"];
	}

	if (!isset($_SESSION["post"]["tel02"])){
		$tel02 = @$_POST["tel02"];
	} else {
		$tel02 = $_SESSION["post"]["tel02"];
	}

	if (!isset($_SESSION["post"]["tel03"])){
		$tel03 = @$_POST["tel03"];
	} else {
		$tel03 = $_SESSION["post"]["tel03"];
	}

	if (!isset($_SESSION["post"]["mobile01"])){
		$mobile01 = @$_POST["mobile01"];
	} else {
		$mobile01 = $_SESSION["post"]["mobile01"];
	}

	if (!isset($_SESSION["post"]["mobile02"])){
		$mobile02 = @$_POST["mobile02"];
	} else {
		$mobile02 = $_SESSION["post"]["mobile02"];
	}

	if (!isset($_SESSION["post"]["mobile03"])){
		$mobile03 = @$_POST["mobile03"];
	} else {
		$mobile03 = $_SESSION["post"]["mobile03"];
	}

	if (!isset($_SESSION["post"]["email_first"])){
		$email_first = @$_POST["email_first"];
	} else {
		$email_first = $_SESSION["post"]["email_first"];
	}

	if (!isset($_SESSION["post"]["email_second"])){
		$email_second = @$_POST["email_second"];
	} else {
		$email_second = $_SESSION["post"]["email_second"];
	}

	if (!isset($_SESSION["post"]["password_first"])){
		$password_first = @$_POST["password_first"];
	} else {
		$password_first = $_SESSION["post"]["password_first"];
	}

	if (!isset($_SESSION["post"]["password_second"])){
		$password_second = @$_POST["password_second"];
	} else {
		$password_second = $_SESSION["post"]["password_second"];
	}

	if (!isset($_SESSION["post"]["sex"])){
		$sex = @$_POST["sex"];
	} else {
		$sex = $_SESSION["post"]["sex"];
	}
	if(empty($sex))
	{
		$sex = "1";
	}

	if (!isset($_SESSION["post"]["birth_year"])){
		$birth_year = @$_POST["birth_year"];
	} else {
		$birth_year = $_SESSION["post"]["birth_year"];
	}

	if (!isset($_SESSION["post"]["birth_month"])){
		$birth_month = @$_POST["birth_month"];
	} else {
		$birth_month = $_SESSION["post"]["birth_month"];
	}

	if (!isset($_SESSION["post"]["birth_day"])){
		$birth_day = @$_POST["birth_day"];
	} else {
		$birth_day = $_SESSION["post"]["birth_day"];
	}

	if (!isset($_SESSION["post"]["height"])){
		$height = @$_POST["height"];
	} else {
		$height = $_SESSION["post"]["height"];
	}

	if (!isset($_SESSION["post"]["weight"])){
		$weight = @$_POST["weight"];
	} else {
		$weight = $_SESSION["post"]["weight"];
	}

	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}

	// DB接続用
	include_once(DBconnect);

	$sql = $pdo->prepare ( 'select SchCode,SchName from tbschool where UpdSts<>? and Schcode < 1000 order by DispOdr' );
	$sql->execute(['9']);

	$school = "";
    $school .= "<option value='". "";
    $school .= "' >". "選択して下さい". "</option>";

	foreach ( $sql->fetchAll () as $row ) {
	    $school .= "<option value='". $row ['SchCode'];

		if($schoolcode == $row ['SchCode']){
	    	$school .= "' selected>". $row ['SchName']. "</option>";
		}
		else
		{
	    	$school .= "'>". $row ['SchName']. "</option>";
		}

	}

	$sql = $pdo->prepare ( 'SELECT prefid,name FROM tbpref where UpdSts<>? order by rank ' );
	$sql->execute(['9']);

	$pref = "";
    $pref .= "<option value='". "";
    $pref .= "'>". "都道府県を選択". "</option>";

	foreach ( $sql->fetchAll () as $row ) {

	    $pref .= "<option value='". $row ['prefid'];

		if($prefid == $row ['prefid']){
	    	$pref .= "' selected>". $row ['name']. "</option>";
		}
		else
		{
	    	$pref .= "'>". $row ['name']. "</option>";
		}
	}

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

<script type="text/javascript">
<!--
function checkForm($this)
{
    var str=$this.value;
    while(str.match(/[^A-Z^a-z\d\-!"#$%&'()=~|<>?_`{+*}"@;:]/))
    {
        str=str.replace(/[^A-Z^a-z\d\-!"#$%&'()=~|<>?_`{+*}@;:]/,"");
    }
    $this.value=str;
}
//-->
</script>

<script type="text/javascript">
  $(function(){

	window.onload = function() {

	  var school_val = $('#school').val();
	  //school_val を select.php へ渡す
	  $.ajax({
	    url: "schoolCourse.php",
	    type: "POST",
	    dataType: 'json',
	    data: {
	      school_id: school_val
	    }
	  })
	  .done(function(data){
	    //selectタグ（子） の option値 を一旦削除
	    $('#schoolcourse option').remove();
	    //select.php から戻って来た data の値をそれそれ optionタグ として生成し、
	    // .schoolcourse に optionタグ を追加する
	    $.each(data, function(id, name){
	      if(id == $('#schoolcourseval').val()) {
	      	$('#schoolcourse').append($('<option selected>').text(name).attr('value', id));
	      }
	      else
	      {
			$('#schoolcourse').append($('<option>').text(name).attr('value', id));
	      }
	    });
	  })
	  .fail(function(){
	    console.log("失敗");
	  });

	  // 選択された学校に応じて学年を表示する
	  //school_val を select.php へ渡す
	  $.ajax({
	    url: "schoolyear.php",
	    type: "POST",
	    dataType: 'json',
	    data: {
	      school_id: school_val
	    }
	  })
	  .done(function(data){
	    //selectタグ（子） の option値 を一旦削除
	    $('#schoolyear option').remove();
	    //select.php から戻って来た data の値をそれそれ optionタグ として生成し、
	    // .schoolyear に optionタグ を追加する
	    $.each(data, function(id, name){
	      if(id == $('#schoolyearval').val()) {
	      	$('#schoolyear').append($('<option selected>').text(name).attr('value', id));
	      }
	      else
	      {
			$('#schoolyear').append($('<option>').text(name).attr('value', id));
	      }
	    });
	  })
	  .fail(function(){
	    console.log("失敗");
	  });

	  $('#birth_year').val($('#birth_yearval').val());
	  $('#birth_month').val($('#birth_monthval').val());
	  $('#birth_day').val($('#birth_dayval').val());
	  $('input[name=sex]').val([$('#sexval').val()]);

		if(document.getElementById('school').value == '0012') {
			document.getElementById('detail_box__height').style.display = "none";
			document.getElementById('detail_box__weight').style.display = "none";
			document.getElementById('height').value = "0";
			document.getElementById('weight').value = "0";
		} else {
			document.getElementById('detail_box__height').style.display = "";
			document.getElementById('detail_box__weight').style.display = "";
		}


	};


    //selectタグ（親） が変更された場合
    $('#school').on('change', function(){
      var school_val = $(this).val();
      //school_val を select.php へ渡す
      $.ajax({
        url: "schoolCourse.php",
        type: "POST",
        dataType: 'json',
        data: {
          school_id: school_val
        }
      })
      .done(function(data){
        //selectタグ（子） の option値 を一旦削除
        $('#schoolcourse option').remove();
        //select.php から戻って来た data の値をそれそれ optionタグ として生成し、
        // .schoolcourse に optionタグ を追加する
        $.each(data, function(id, name){
          $('#schoolcourse').append($('<option>').text(name).attr('value', id));
        });
      })
      .fail(function(){
        console.log("失敗");
      });

      // 選択された学校に応じて学年を表示する
      //school_val を select.php へ渡す
      $.ajax({
        url: "schoolyear.php",
        type: "POST",
        dataType: 'json',
        data: {
          school_id: school_val
        }
      })
      .done(function(data){
        //selectタグ（子） の option値 を一旦削除
        $('#schoolyear option').remove();
        //select.php から戻って来た data の値をそれそれ optionタグ として生成し、
        // .schoolyear に optionタグ を追加する
        $.each(data, function(id, name){
          $('#schoolyear').append($('<option>').text(name).attr('value', id));
        });
      })
      .fail(function(){
        console.log("失敗");
      });
    });
  });
</script>

<script type="text/javascript">
	function entryChange(){

		if(document.getElementById('school').value == '0012') {
			document.getElementById('detail_box__height').style.display = "none";
			document.getElementById('detail_box__weight').style.display = "none";
			document.getElementById('height').value = "0";
			document.getElementById('weight').value = "0";
		} else {
			document.getElementById('detail_box__height').style.display = "";
			document.getElementById('detail_box__weight').style.display = "";
			document.getElementById('height').value = "";
			document.getElementById('weight').value = "";
		}
	}

	window.onload = entryChange;
</script>

</head>
<body id="page_entry" class="registration_page">
<div id="wrapper">
    <div id="contents" class="theme_main_only">
        <div class="container-fluid inner">
            <div id="main">
                <div id="main_middle">
					<div id="top_wrap" class="container-fluid">
					    <div id="top_box" class="row">
					        <div id="top_box__body" class="col-md-10 col-md-offset-1">
					        	
								<span style="color: #ff0000 ; background-color: transparent">
					            <?php 
						            if (isset($_SESSION["post"]["err_message"] )) {
						            	echo $_SESSION["post"]["err_message"] ;
						            }
					            ?>
					        	</span>
					            <form method="post" action="index_check.php">
					                <!--<input type="hidden" id="entry__token" name="entry[_token]" value="TeIV2j0avrCawHXzii0rDp2cn0S0c7fI8hR137_ySEg" />-->
					                <div id="top_box__body_inner" class="dl_table">

					                    <dl id="top_box__logoinid">
					                        <dt><label class="control-label required">ログインID</label><span class="required">必須</span></dt>
					                        <dd class="form-group input_logoinid">
					                            <input type="text" id="logoinid" name="logoinid" required="required" placeholder="任意の半角英数字記号4～9文字" class="form-control" class="form-control" / value=<?php echo htmlspecialchars($logoinid) ?>>
									            <?php 
										            if (isset($_SESSION["post"]["err_message_logoinid1"] )) {
									            ?>
										             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_logoinid1"] ?></p>
									            <?php 
										            }
									            ?>
									            <?php 
										            if (isset($_SESSION["post"]["err_message_logoinid2"] )) {
									            ?>
										             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_logoinid2"] ?></p>
									            <?php 
										            }
									            ?>
									            <?php 
										            if (isset($_SESSION["post"]["err_message_logoinid3"] )) {
									            ?>
										             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_logoinid3"] ?></p>
									            <?php 
										            }
									            ?>
					                        </dd>
					                    </dl>
					                    
										<dl id="top_box__school">
											<dt><label class="control-label required">学校</label><span class="required">必須</span></dt>
											<dd>
												<select required name='school' id="school" class="form-control" onchange="entryChange();">
												<?php // ③optionタグを出力
												echo $school; ?>
												</select>
											</dd>
										</dl>

										<dl id="top_box__schoolcourse">
											<dt><label class="control-label required">学科</label><span class="required">必須</span></dt>
											<dd>
												<select required name='schoolcourse' id="schoolcourse" class="form-control">
          											<option value="">選択して下さい</option>
												</select>
											</dd>
										</dl>

										<dl id="top_box__schoolyear">
											<dt><label class="control-label required">学年</label><span class="required">必須</span></dt>
											<dd>
												<select required name='schoolyear' id="schoolyear" class="form-control">
          											<option value="">選択して下さい</option>
												</select>
											</dd>
										</dl>

					                    <dl id="top_box__schoolclass">
					                        <dt><label class="control-label required">組</label><span class="required">必須</span></dt>
					                        <dd class="form-group input_name">
					                            <input type="text" id="schoolclass" name="schoolclass" required="required" placeholder="クラス（例：3組" class="form-control" / value=<?php echo htmlspecialchars($schoolclass) ?>>
					                        </dd>
					                    </dl>

					                    <dl id="top_box__name">
					                        <dt><label class="control-label required">お名前</label><span class="required">必須</span></dt>
					                        <dd class="form-group input_name">
					                            <input type="text" id="name01" name="name01" required="required" placeholder="姓" class="form-control" / value=<?php echo htmlspecialchars($name01) ?>>
					                            <input type="text" id="name02" name="name02" required="required" placeholder="名" class="form-control" / value=<?php echo htmlspecialchars($name02) ?>>
					                        </dd>
					                    </dl>
					                    <dl id="top_box__kana">
					                        <dt><label class="control-label required">お名前(フリガナ)</label><span class="required">必須</span></dt>
					                        <dd class="form-group input_name">
					                            <input type="text" id="kana01" name="kana01" required="required" placeholder="セイ" class="form-control" / value=<?php echo htmlspecialchars($kana01) ?>>
					                            <input type="text" id="kana02" name="kana02" required="required" placeholder="メイ" class="form-control" / value=<?php echo htmlspecialchars($kana02) ?>>
									            <?php 
										            if (isset($_SESSION["post"]["err_message_kana01"] )) {
									            ?>
										             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_kana01"] ?></p>
									            <?php 
										            }
									            ?>
									            <?php 
										            if (isset($_SESSION["post"]["err_message_kana02"] )) {
									            ?>
										             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_kana02"] ?></p>
									            <?php 
										            }
									            ?>
					                        </dd>
					                    </dl>

					                    <dl id="top_box__address_detail">
					                        <dt><label class="control-label required">住所</label><span class="required">必須</span></dt>
					                        <dd>
					                            <div id="top_box__zip" class="form-group form-inline input_zip ">〒
					                            	<input type="text" id="zip01" name="zip01" required="required" style="ime-mode: disabled;" pattern="\d*" class="form-control" / value=<?php echo htmlspecialchars($zip01) ?>>-
					                            	<input type="text" id="zip02" name="zip02" required="required" style="ime-mode: disabled;" pattern="\d*" class="form-control" / value=<?php echo htmlspecialchars($zip02) ?>> 
										            <?php 
											            if (isset($_SESSION["post"]["err_message_zip01"] )) {
										            ?>
											             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_zip01"] ?></p>
										            <?php 
											            }
										            ?>
										            <?php 
											            if (isset($_SESSION["post"]["err_message_zip02"] )) {
										            ?>
											             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_zip02"] ?></p>
										            <?php 
											            }
										            ?>
					                            	<span class="question-circle"><svg class="cb cb-question">
					                            		<use xlink:href="#cb-question" /></svg>
					                            	</span> <a href="http://www.post.japanpost.jp/zipcode/" target="_blank">郵便番号検索</a><div class="zip-search">
					                            	<button type="button" id="zip-search" class="btn btn-default btn-sm">郵便番号から自動入力</button></div></div>
					                            <div id="top_box__address" class="">
					                                <div class="form-inline form-group input_zip">
					                                	<select id="pref" name="pref" required="required" class="form-control">
															<?php 
															echo $pref; ?>
					                                	</select>
					                                </div>
					                                <div class="form-group">
					                                	<input type="text" id="addr01" name="addr01" required="required" style="ime-mode: active;" placeholder="市区町村名 (例：千代田区神田神保町)" class="form-control" / value=<?php echo htmlspecialchars($addr01) ?>><br />
											        </div>
											        <div class="form-group">
											        	<input type="text" id="addr02" name="addr02" required="required" style="ime-mode: active;" placeholder="番地・ビル名 (例：1-3-5)" class="form-control" / value=<?php echo htmlspecialchars($addr02) ?>><br />
											        </div>
					                            </div>
					                        </dd>
					                    </dl>

					                    <dl id="top_box__tel">
					                        <dt><label class="control-label required">電話番号</label><span class="required">必須</span></dt>
					                        <dd>
					                            <div class="form-inline form-group input_tel">
					                                <input type="tel" id="tel01" name="tel01" required="required" style="ime-mode: disabled;" class="form-control" / value=<?php echo htmlspecialchars($tel01) ?>>&nbsp;-&nbsp;
					                                <input type="tel" id="tel02" name="tel02" required="required" style="ime-mode: disabled;" class="form-control" / value=<?php echo htmlspecialchars($tel02) ?>>&nbsp;-&nbsp;
					                                <input type="tel" id="tel03" name="tel03" required="required" style="ime-mode: disabled;" class="form-control" / value=<?php echo htmlspecialchars($tel03) ?>>
										            <?php 
											            if (isset($_SESSION["post"]["err_message_tel1"] )) {
										            ?>
											             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_tel1"] ?></p>
										            <?php 
											            }
										            ?>
										            <?php 
											            if (isset($_SESSION["post"]["err_message_tel2"] )) {
										            ?>
											             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_tel2"] ?></p>
										            <?php 
											            }
										            ?>
					                            </div>
					                        </dd>
					                    </dl>
					                    <dl id="top_box__fax">
					                        <dt><label class="control-label required">日中連絡先</label><span class="required">必須</span></dt>
					                        <dd>
					                            <div class="form-inline form-group input_tel">
					                                <input type="tel" id="mobile01" name="mobile01" required="required" style="ime-mode: disabled;" class="form-control" / value=<?php echo htmlspecialchars($mobile01) ?>>&nbsp;-&nbsp;
					                                <input type="tel" id="mobile02" name="mobile02" required="required" style="ime-mode: disabled;" class="form-control" / value=<?php echo htmlspecialchars($mobile02) ?>>&nbsp;-&nbsp;
					                                <input type="tel" id="mobile03" name="mobile03" required="required" style="ime-mode: disabled;" class="form-control" / value=<?php echo htmlspecialchars($mobile03) ?>>
										            <?php 
											            if (isset($_SESSION["post"]["err_message_mobile1"] )) {
										            ?>
											             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_mobile1"] ?></p>
										            <?php 
											            }
										            ?>
										            <?php 
											            if (isset($_SESSION["post"]["err_message_mobile2"] )) {
										            ?>
											             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_mobile2"] ?></p>
										            <?php 
											            }
										            ?>
					                            </div>
					                        </dd>
					                    </dl>
					                    <dl id="top_box__email">
					                        <dt><label class="control-label required">メールアドレス</label><span class="required">必須</span></dt>
					                        <dd>
					                            <div class="form-group ">
					                                <input type="email" id="email_first" name="email_first" required="required" class="form-control" / value=<?php echo htmlspecialchars($email_first) ?>>
										            <?php 
											            if (isset($_SESSION["post"]["err_message_mail"] )) {
										            ?>
											             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_mail"] ?></p>
										            <?php 
											            }
										            ?>
					                            </div>
                                                <div class="form-group ">
					                                <input type="email" id="email_second" name="email_second" required="required" placeholder="確認のためもう一度入力してください" class="form-control" / value=<?php echo htmlspecialchars($email_second) ?>>
					                            </div>
                                           </dd>
					                    </dl>
					                    <dl id="top_box__password">
					                        <dt><label class="control-label required">パスワード</label><span class="required">必須</span></dt>
					                        <dd>
                                                <div class="form-group ">
					                                <input type="password" id="password_first" name="password_first" required="required" placeholder="半角英数字記号8～32文字" class="form-control" / value=<?php echo htmlspecialchars($password_first) ?>>
										            <?php 
											            if (isset($_SESSION["post"]["err_message_password1"] )) {
										            ?>
											             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_password1"] ?></p>
										            <?php 
											            }
										            ?>
										            <?php 
											            if (isset($_SESSION["post"]["err_message_password2"] )) {
										            ?>
											             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_password2"] ?></p>
										            <?php 
											            }
										            ?>
										            <?php 
											            if (isset($_SESSION["post"]["err_message_password3"] )) {
										            ?>
											             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_password3"] ?></p>
										            <?php 
											            }
										            ?>
					                            </div>
                                                <div class="form-group ">
					                                <input type="password" id="password_second" name="password_second" required="required" placeholder="確認のためもう一度入力してください" class="form-control" / value=<?php echo htmlspecialchars($password_second) ?>>
					                            </div>
                                            </dd>
					                    </dl>
					                </div>
					                <div id="top_box__birth" class="dl_table not_required">

										<dl id="detail_box__height">
											<dt><label class="control-label required">身長</label><span class="required">必須</span></dt>
											<dd>
					                            			<div class="form-group form-inline">
												<input type="text" name="height" required="required" class="form-control" id="height" / value=<?php echo htmlspecialchars($height) ?>>
											            <?php 
												            if (isset($_SESSION["post"]["err_message_height1"] )) {
											            ?>
												             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_height1"] ?></p>
											            <?php 
												            }
											            ?>
											            <?php 
												            if (isset($_SESSION["post"]["err_message_height2"] )) {
											            ?>
												             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_height2"] ?></p>
											            <?php 
												            }
											            ?>
											</div>
											</dd>

										</dl>
										<dl id="detail_box__weight">
											<dt><label class="control-label required">体重</label><span class="required">必須</span></dt>
											<dd>
					                            			<div class="form-group form-inline">
												<input type="text" name="weight" required="required" class="form-control" id="weight" / value=<?php echo htmlspecialchars($weight) ?>>
												<?php 
													if (isset($_SESSION["post"]["err_message_weight1"] )) {
												?>
												<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_weight1"] ?></p>
												<?php 
													}
												?>
												<?php 
													if (isset($_SESSION["post"]["err_message_weight2"] )) {
												?>
													<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_weight2"] ?></p>
												<?php 
													}
												?>
											</div>
											</dd>

										</dl>

					                    <dl>
					                        <dt><label class="control-label">生年月日</label></dt>
					                        <dd>
					                            <div class="form-group form-inline">
					                                <div id="birth" class="form-inline"><select id="birth_year" name="birth_year" class="form-control" required><option value="">----</option><option value="2020">2020</option><option value="2019">2019</option><option value="2018">2018</option><option value="2017">2017</option><option value="2016">2016</option><option value="2015">2015</option><option value="2014">2014</option><option value="2013">2013</option><option value="2012">2012</option><option value="2011">2011</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option><option value="2001">2001</option><option value="2000">2000</option><option value="1999">1999</option><option value="1998">1998</option><option value="1997">1997</option><option value="1996">1996</option><option value="1995">1995</option><option value="1994">1994</option><option value="1993">1993</option><option value="1992">1992</option></select>/<select id="birth_month" name="birth_month" class="form-control" required><option value="">--</option><option value="1">01</option><option value="2">02</option><option value="3">03</option><option value="4">04</option><option value="5">05</option><option value="6">06</option><option value="7">07</option><option value="8">08</option><option value="9">09</option><option value="10">10</option><option value="11">11</option><option value="12">12</option></select>/<select id="birth_day" name="birth_day" class="form-control" required><option value="">--</option><option value="1">01</option><option value="2">02</option><option value="3">03</option><option value="4">04</option><option value="5">05</option><option value="6">06</option><option value="7">07</option><option value="8">08</option><option value="9">09</option><option value="10">10</option><option value="11">11</option><option value="12">12</option><option value="13">13</option><option value="14">14</option><option value="15">15</option><option value="16">16</option><option value="17">17</option><option value="18">18</option><option value="19">19</option><option value="20">20</option><option value="21">21</option><option value="22">22</option><option value="23">23</option><option value="24">24</option><option value="25">25</option><option value="26">26</option><option value="27">27</option><option value="28">28</option><option value="29">29</option><option value="30">30</option><option value="31">31</option></select></div>
								            <?php 
									            if (isset($_SESSION["post"]["err_message_birthday1"] )) {
								            ?>
									             	<p class="errormsg text-danger"><?php echo $_SESSION["post"]["err_message_birthday1"] ?></p>
								            <?php 
									            }
								            ?>
					                            </div>
					                        </dd>
					                    </dl>

										<dl>
											<dt id="top_box__sex"><label class="control-label">性別</label><span class="required">必須</span></dt>
											<dd>
												<div class="form-group form-inline">
													<div id="entry_sex"><div class="radio">
			                                        	<label class=""><input type="radio" id="sex_1" name="sex" value="1" /> 男性</label>
													</div>
													<div class="radio">
			                                        	<label class=""><input type="radio" id="sex_2" name="sex" value="2" /> 女性</label>
													</div>
												</div>

												</div>
											</dd>
										</dl>

					                </div>
									<input id="top_box__hidden_mode" type="hidden" name="mode" value="confirm">
					                <p id="top_box__agreement" class="form_terms_link"><a href="https://koubai.jgscorp.com/help/agreement" target="_blank">利用規約</a>に同意してお進みください
					                </p>

					                <div id="top_box__footer" class="row no-padding">
					                    <div id="top_box__button_menu" class="btn_group col-sm-offset-4 col-sm-4">
					                        <p>
					                            <button type="submit" class="btn btn-primary btn-block">同意する</button>
					                        </p>
					                        <p><a href="https://koubai.jgscorp.com/" class="btn btn-info btn-block" onclick="window_open()">同意しない</a></p>
					                    </div>
					                </div>


									<input type="hidden" id="schoolcourseval" name="schoolcourseval" value=<?php echo htmlspecialchars($schoolcourse) ?>>
									<input type="hidden" id="schoolyearval" name="schoolyearval" value=<?php echo htmlspecialchars($schoolyear) ?>>
									<input type="hidden" id="birth_yearval" name="birth_yearval" value=<?php echo htmlspecialchars($birth_year) ?>>
									<input type="hidden" id="birth_monthval" name="birth_monthval" value=<?php echo htmlspecialchars($birth_month) ?>>
									<input type="hidden" id="birth_dayval" name="birth_dayval" value=<?php echo htmlspecialchars($birth_day) ?>>
									<input type="hidden" id="sexval" name="sexval" value=<?php echo htmlspecialchars($sex) ?>>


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

	function window_open() {
	    window.open("https://koubai.jgscorp.com/",'_parent');
	}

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
<script src="//ajaxzip3.github.io/ajaxzip3.js" charset="UTF-8"></script>
<script>
    $(function() {
        $('#zip-search').click(function() {
            AjaxZip3.zip2addr('zip01', 'zip02', 'pref', 'addr01');
        });
    });
</script>
</body>
</html>
