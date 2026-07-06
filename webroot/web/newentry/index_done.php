<?php

	if(!isset($_SESSION)){
		session_start();
	}

	$eccube_dbname = 'jgscorpec';

	$logoinid = @$_POST["logoinid"];
	$school = @$_POST["school"];
	$schoolcourse = @$_POST["schoolcourse"];
	$schoolyear = @$_POST["schoolyear"];

	$schoolname = @$_POST["schoolname"];
	$schoolcoursename = @$_POST["schoolcoursename"];
	$schoolyearname = @$_POST["schoolyearname"];

	$schoolyearList = explode("年",$schoolyearname);
	$schoolyearname = $schoolyearList[0];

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


	if (!defined('DBconnect')) {
	    define('DBconnect', '../DBcommon/DBconnect.php');
	}

	if (!defined('Qdmail')) {
	    define('Qdmail', '../mail/qdmail.php');
	}

	if (!defined('Qdsmtp')) {
	    define('Qdsmtp', '../mail/qdsmtp.php');
	}

	if (!defined('MailsettingEc')) {
	    define('MailsettingEc', '../mail/mailsettingEc.php');
	}

	// タイムゾーンの指定
	date_default_timezone_set('Asia/Tokyo');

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

	// エラーが1件でもあれば入力画面にリダイレクトする
	if($err_flg == 1)
	{
    	header('Location: ../../web/newentry/index.php');
		exit;
	}




	

	try {
		/* トランザクション開始 */
		$pdo->beginTransaction();

		// 学校コード、学科、氏名カナ、メールアドレスで採寸DB側に一致する未移行生徒がいるか確認する
		// ※同一人物が複数新規登録した際は2回目以降は移行しない
		$sql = $pdo->prepare ( 'select count(Id) as Kensu, id, SendDiv,DrmCode,SendZip,Sendprefid,SendCity,SendAddr1,SendAddr2,SendSamakata,SendTel1,SendTel2,SendTel3
		  from tbstudent where UpdSts<>? and Schcode =? and CrsCode =? and LNameKana =? and FNameKana =? and Email =? and MigrationFLG = 0' );
		$sql->execute(['9',$school,$schoolcourse,$kana01,$kana02,$email_first]);

		foreach ( $sql->fetchAll () as $row ) {
			$Kensu = $row ['Kensu'];
			$studentid = $row ['id'];
			$sendDiv = $row ['SendDiv'];

			$drmcode = $row ['DrmCode'];
			$shipping_pref = $row ['Sendprefid'];
			$shipping_tel01 = $row ['SendTel1'];
			$shipping_tel02 = $row ['SendTel2'];
			$shipping_tel03 = $row ['SendTel3'];
			$shipping_zip01 = substr($row ['SendZip'],0,3);
			$shipping_zip02 = substr($row ['SendZip'],4,4);
			$shipping_zipcode = $row ['SendZip'];
			$shipping_addr01 = $row ['SendCity'] . $row ['SendAddr1'];
			$shipping_addr02 = $row ['SendAddr2']. $row ['SendSamakata'];
		}

		// パスワードを変換する
		// ソルトキー生成
		$str = array_merge(range('a', 'z'), range('0', '9'));
		$randomSalt = null;
		for ($i = 0; $i < 10; $i++) {
			$randomSalt .= $str[rand(0, count($str) - 1)];
		}
		$salt = $randomSalt;

		$AUTH_MAGIC = "SdJdqrdxBBqMLz6XTKLHBRjHbZTT0D5c";

		//パスワード暗号化
		$password = $password_first;
		$password = hash_hmac('sha256', $password.":".$AUTH_MAGIC, $salt);

		$str = array_merge(range('a', 'z'), range('0', '9'), range('A', 'Z'));
		$randomsecret_key = null;
		for ($i = 0; $i < 32; $i++) {
			$randomsecret_key .= $str[rand(0, count($str)-1)];
		}
		$secret_key = $randomsecret_key;

		// 該当データがない為、tbstudent（採寸）、dtb_customer（購買）、dtb_customer_address（購買）、plg_customer_school（購買）を作成する
		if($Kensu == 0) {
// まだ未更新項目がよあるので要注意（入学年度）
			//tbstudent（採寸）テーブルINSERT
			$sql = $pdo->prepare ( 'insert into tbstudent (
									SchCode,
									EnterNendo,
									ExaNum,
									StuNo,
									CrsCode,
									LNameKana,
									FNameKana,
									LName,
									FName,
									Gaiji,
									Zip,
									prefid,
									City,
									Addr1,
									Addr2,
									Tel1,
									Tel2,
									Tel3,
									Mobile1,
									Mobile2,
									Mobile3,
									SendDiv,
									DrmCode,
									SendZip,
									Sendprefid,
									SendCity,
									SendAddr1,
									SendAddr2,
									SendSamakata,
									SendTel1,
									SendTel2,
									SendTel3,
									Email,
									Sex,
									Tall,
									Weight,
									BirthDay,
									UnifrmName,
									Notes,
									AtndTime,
									MeasSts,
									MeasDate,
									ReceiptDatetime,
									password,
									salt,
									secret_key,
									TransferFLG,
									MigrationFLG,
									MeasuringMethod,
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
									?,
									?,
									?,
									?)
									' );

			if ($sql->execute(
					[
									$school,
									2020,
									'',
									$logoinid,
									$schoolcourse,
									$kana01,
									$kana02,
									$name01,
									$name02,
									'0',
									$zip01 . '-' . $zip02, /* Zip */
									$pref,
									$addr01,
									$addr02,
									'',
									$tel01,
									$tel02,
									$tel03,
									$mobile01,
									$mobile02,
									$mobile03,
									0,
									NULL,
									NULL,
									NULL,
									NULL,
									NULL,
									NULL,
									NULL,
									NULL,
									NULL,
									NULL,
									$email_first,
									$sex ,
									$height,
									$weight,
									$birth_year . '/' . $birth_month . '/' . $birth_day,
									NULL,
									NULL,
									NULL,
									'1',
									NULL,
									NULL,
									$password, /* password */
									$salt, /* salt */
									$secret_key, /* secret_key */
									0, /* TransferFLG */
									1, /* MigrationFLG */
									'0', /* MeasuringMethod */
									'1', /*  */
									$logoinid,
									$logoinid
					] 
			));
		}
		else
		{
			//tbstudent（採寸）テーブルUPDATE
			$sql = $pdo->prepare ( 'update tbstudent SET
									SchCode = ?,
									StuNo = ?,
									CrsCode = ?,
									LNameKana = ?,
									FNameKana = ?,
									LName = ?,
									FName = ?,
									Zip = ?,
									prefid = ?,
									City = ?,
									Addr1 = ?,
									Addr2 = ?,
									Tel1 = ?,
									Tel2 = ?,
									Tel3 = ?,
									Mobile1 = ?,
									Mobile2 = ?,
									Mobile3 = ?,
									Email = ?,
									Sex = ?,
									Tall = ?,
									Weight = ?,
									BirthDay = ?,
									UnifrmName = ?,
									password = ?,
									salt = ?,
									secret_key = ?,
									MigrationFLG = ?,
									UpdSts = ?,
									EntAct = ?,
									UpdAct = ?
									where Id = ?
									' );

			if ($sql->execute(
				[
					$school,
					$logoinid,
					$schoolcourse,
					$kana01,
					$kana02,
					$name01,
					$name02,
					$zip01 . '-' . $zip02, /* Zip */
					$pref, /* prefid */
					$addr01, /* City */
					$addr02, /* Addr1 */
					'', /* Addr2 */
					$tel01,
					$tel02,
					$tel03,
					$mobile01,
					$mobile02,
					$mobile03,
					$email_first,
					$sex,
					0,
					0,
					$birth_year . '/' . $birth_month . '/' . $birth_day,
					NULL,
					$password, /* password */
					$salt, /* salt */
					$secret_key, /* secret_key */
					1, /* MigrationFLG */
					'1', /* UpdSts */
					$logoinid,
					$logoinid,
					$studentid  /* where ID */
				] 
			));
		}

		//dtb_customer（購買）テーブルINSERT
		$sql = $pdo->prepare ( 'insert into '. $eccube_dbname . '.dtb_customer (
								status,
								sex,
								job,
								country_id,
								pref,
								name01,
								name02,
								kana01,
								kana02,
								company_name,
								zip01,
								zip02,
								zipcode,
								addr01,
								addr02,
								email,
								tel01,
								tel02,
								tel03,
								fax01,
								fax02,
								fax03,
								birth,
								password,
								salt,
								secret_key,
								first_buy_date,
								last_buy_date,
								buy_times,
								buy_total,
								note,
								reset_key,
								reset_expire,
								create_date,
								update_date,
								del_flg) values(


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
								?,
								?,
								?,
								?)
								' );

		if ($sql->execute(
				[
								2,
								$sex,
								NULL,
								NULL,
								$pref,
								$name01,
								$name02,
								$kana01,
								$kana02,
								NULL,
								$zip01,
								$zip02,
								NULL,
								$addr01,
								$addr02,
								$email_first,
								$tel01,
								$tel02,
								$tel03,
								$mobile01,
								$mobile02,
								$mobile03,
								$birth_year . '/' . $birth_month . '/' . $birth_day,
								$password,
								$salt,
								$secret_key,
								NULL,
								NULL,
								0,
								0,
								'',
								NULL,
								NULL,
								date("Y/m/d H:i:s"),
								date("Y/m/d H:i:s"),
								0
				] 
		));

		// INSERTされたデータのIDを取得
		$customer_id = $pdo->lastInsertId('customer_id');

		// dtb_customer_address（購買）テーブルINSERT
		$sql = $pdo->prepare ( 'insert into '. $eccube_dbname . '.dtb_customer_address (
								customer_id,
								country_id,
								pref,
								name01,
								name02,
								kana01,
								kana02,
								company_name,
								zip01,
								zip02,
								zipcode,
								addr01,
								addr02,
								tel01,
								tel02,
								tel03,
								fax01,
								fax02,
								fax03,
								create_date,
								update_date,
								del_flg) values(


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
								?,
								?,
								?,
								?,
								?,
								?)
								' );

		if ($sql->execute(
				[
								$customer_id,
								NULL,
								$pref,
								$name01,
								$name02,
								$kana01,
								$kana02,
								NULL,
								$zip01,
								$zip02,
								NULL,
								$addr01,
								$addr02,
								$tel01,
								$tel02,
								$tel03,
								$mobile01,
								$mobile02,
								$mobile03,
								date("Y/m/d H:i:s"),
								date("Y/m/d H:i:s"),
								0
				] 
		));

		// plg_schoolテーブルから「school_id」を取得
		$sql = $pdo->prepare ( 'select school_id from '. $eccube_dbname . '.plg_school where del_flg<>? and school_cd =?' );
		$sql->execute(['1',$school]);

		foreach ( $sql->fetchAll () as $row ) {
			$school_id = $row ['school_id'];
		}

// まだ未更新項目がよあるので要注意
		// plg_customer_school（購買）テーブルINSERT
		$sql = $pdo->prepare ( 'insert into '. $eccube_dbname . '.plg_customer_school (
								customer_id,
								student_no,
								school_cd,
								school_id,
								student_unifrm,
								height,
								weight,
								crscode,
								schoolyear,
								class) values(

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
								$customer_id,
								$logoinid,
								$school,
								$school_id, /* school_id */
								'', /* student_unifrm */
								$height, /* height */
								$weight, /* weight */
								$schoolcoursename,
								$schoolyearname,
								$schoolclass
				] 
		));


		// 該当生徒が採寸側で購入していた場合、購入情報をEC-CUBE側へ移行する
		// 既に移行済みの生徒であれば以下は実施しない
		if($Kensu <> 0) 
		{
			// 移行対象（未移行）の注文データの存在を確認
			$sql = $pdo->prepare ( 'select count(Id) as OrderKensu, id, OrdDate, OdrSum, PaymentMethod from tborder where UpdSts<>? and studentid =?  and MigrationFLG = 0' );
			$sql->execute(['9',$studentid]);

			foreach ( $sql->fetchAll () as $row ) {
				$OrderKensu = $row ['OrderKensu'];
				$meas_orderid = $row ['id'];
				$OrdDate = $row ['OrdDate'];
				$OdrSum = $row ['OdrSum'];
				$PaymentMethod = $row ['PaymentMethod'];
			}

			// 採寸側に該当生徒の注文データが存在する場合は移行する
			if($OrderKensu <> 0) 
			{
				// dtb_order（購買）テーブルINSERT
				$sql = $pdo->prepare ( 'insert into '. $eccube_dbname . '.dtb_order (
										customer_id,
										order_country_id,
										order_pref,
										order_sex,
										order_job,
										payment_id,
										device_type_id,
										pre_order_id,
										message,
										order_name01,
										order_name02,
										order_kana01,
										order_kana02,
										order_company_name,
										order_email,
										order_tel01,
										order_tel02,
										order_tel03,
										order_fax01,
										order_fax02,
										order_fax03,
										order_zip01,
										order_zip02,
										order_zipcode,
										order_addr01,
										order_addr02,
										order_birth,
										subtotal,
										discount,
										delivery_fee_total,
										charge,
										tax,
										total,
										payment_total,
										payment_method,
										note,
										create_date,
										update_date,
										order_date,
										commit_date,
										payment_date,
										del_flg,
										status) values(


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
										$customer_id,
										NULL,
										$pref,
										$sex,
										NULL,
										6, /* payment_id（dtb_paymentのコンビニ決済のID） */
										10, /* device_type_id */
										NULL,
										NULL,
										$name01,
										$name02,
										$kana01,
										$kana02,
										NULL,
										$email_first,
										$tel01,
										$tel02,
										$tel03,
										$mobile01,
										$mobile02,
										$mobile03,
										$zip01,
										$zip02,
										$zip01 . $zip02,
										$addr01,
										$addr02,
										$birth_year . '/' . $birth_month . '/' . $birth_day,
										$OdrSum,
										0,
										0,
										0,
										0,
										$OdrSum,
										$OdrSum,
										$PaymentMethod,
										NULL,
										date("Y/m/d H:i:s"),
										date("Y/m/d H:i:s"),
										$OrdDate,
										NULL, /* commit_date */
										NULL, /* payment_date */
										0,
										5
						] 
				));

				// INSERTされたデータのIDを取得
				$order_id = $pdo->lastInsertId('order_id');

				if ($sendDiv <> 0)
				{
					// 配送先が寮の場合、寮の住所情報を設定
					$sql = $pdo->prepare ( 'select DrmName,Zip,prefid,City,Addr1,Addr2,Tel1,Tel2,Tel3 from tbdorm where UpdSts<>? and DrmCode =?' );
					$sql->execute(['9',$drmcode]);
					foreach ( $sql->fetchAll () as $row ) {
						$shipping_pref = $row ['prefid'];
						$shipping_tel01 = $row ['Tel1'];
						$shipping_tel02 = $row ['Tel2'];
						$shipping_tel03 = $row ['Tel3'];
						$shipping_zip01 = substr($row ['Zip'],0,3);
						$shipping_zip02 = substr($row ['Zip'],4,4);
						$shipping_zipcode = $row ['Zip'];
						$shipping_addr01 = $row ['City'] . $row ['Addr1'];
						$shipping_addr02 = $row ['Addr2']. $row ['DrmName'];
					}
				}
				else
				{
					// 配送先が自宅の為、自宅住所を設定
					$shipping_pref = $pref;
					$shipping_tel01 = $tel01;
					$shipping_tel02 = $tel02;
					$shipping_tel03 = $tel03;
					$shipping_zip01 = $zip01;
					$shipping_zip02 = $zip02;
					$shipping_zipcode = $zip01 . $zip02;
					$shipping_addr01 = $addr01;
					$shipping_addr02 = $addr02;
				}


				// dtb_shipping（購買）テーブルINSERT
				$sql = $pdo->prepare ( 'insert into '. $eccube_dbname . '.dtb_shipping (
										shipping_country_id,
										shipping_pref,
										order_id,
										delivery_id,
										time_id,
										fee_id,
										shipping_name01,
										shipping_name02,
										shipping_kana01,
										shipping_kana02,
										shipping_company_name,
										shipping_tel01,
										shipping_tel02,
										shipping_tel03,
										shipping_fax01,
										shipping_fax02,
										shipping_fax03,
										shipping_zip01,
										shipping_zip02,
										shipping_zipcode,
										shipping_addr01,
										shipping_addr02,
										shipping_delivery_name,
										shipping_delivery_time,
										shipping_delivery_date,
										shipping_delivery_fee,
										shipping_commit_date,
										rank,
										create_date,
										update_date,
										del_flg) values(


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
										NULL,
										$shipping_pref,
										$order_id,
										2, /* delivery_id ※2がヤマト運輸（dtb_delivery） */
										NULL,
										NULL,
										$name01,
										$name02,
										$kana01,
										$kana02,
										NULL,
										$shipping_tel01,
										$shipping_tel02,
										$shipping_tel03,
										$mobile01,
										$mobile02,
										$mobile03,
										$shipping_zip01,
										$shipping_zip02,
										$shipping_zipcode,
										$shipping_addr01,
										$shipping_addr02,
										'ヤマト運輸',
										NULL,
										NULL,
										0,
										NULL,
										NULL,
										date("Y/m/d H:i:s"),
										date("Y/m/d H:i:s"),
										0
						] 
				));


				// dtb_orderdetailsにINSERTするデータを抽出
				$sql = $pdo->prepare ( 'select * from v_orderdetails where OdrId =?' );
				$sql->execute([$meas_orderid]);

				foreach ( $sql->fetchAll () as $row ) {

					$product_id = $row ['Id'];
					$product_class_id = $row ['product_class_id'];
					$product_name = $row ['ItemName'];
					$product_code = $row ['ItemCode'];


					if(empty($row ['MeasSize1']))
					{
						$class_name1 = NULL;
					}
					else
					{
						$class_name1 = 'サイズ1';
					}

					if(empty($row ['MeasSize2']))
					{
						// 股下無しの場合
						if($row ['RegDiv'] == 0)
						{
							$class_name2 = NULL;
						}
						else
						{
							$class_name2 = 'サイズ2';
						}
					}
					else
					{
						// 股下無しの場合
						if($row ['MeasLeg'] == 0)
						{
							$class_name2 = NULL;
						}
						else
						{
							$class_name2 = 'サイズ2';
						}
					}

					if(empty($row ['MeasSize1']))
					{
						$class_category_name1 = NULL;
					}
					else
					{
						// 股下無しの場合
						if($row ['MeasLeg'] == 0)
						{
							$class_category_name1 = $row ['MeasSize1'] .$row ['Separated'] .$row ['MeasSize2'];
						}
						else
						{
							$class_category_name1 = $row ['MeasSize1'];
						}
					}

					if(empty($row ['MeasSize2']))
					{
						// 股下有りの場合
						if($row ['MeasLeg'] <> 0)
						{
							$class_category_name2 = 0;
						}
						else
						{
							$class_category_name2 = NULL;
						}
					}
					else
					{
						// 股下有りの場合
						if($row ['MeasLeg'] <> 0)
						{
							$class_category_name2 = $row ['MeasSize2'];

						}
						else
						{
							$class_category_name2 = NULL;
						}
					}

					$price = $row ['SellTaxPrice'];
					$quantity = $row ['OdrCnt'];

					// dtb_orderdetails（購買）テーブルINSERT
					$sql = $pdo->prepare ( 'insert into '. $eccube_dbname . '.dtb_order_detail (
											order_id,
											product_id,
											product_class_id,
											product_name,
											product_code,
											class_name1,
											class_name2,
											class_category_name1,
											class_category_name2,
											price,
											quantity,
											tax_rate,
											tax_rule) values(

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
								$order_id,
								$product_id,
								$product_class_id,
								$product_name,
								$product_code,
								$class_name1,
								$class_name2,
								$class_category_name1,
								$class_category_name2,
								$price ,
								$quantity,
								0,
								1
							] 
					));

					// INSERTされたデータのIDを取得
					$order_detail_id = $pdo->lastInsertId('order_detail_id');


					// EOがある場合、EO備考の登録を行う
					if($row ['MeasSize1'] == 'EO')
					{
						

						$eoList = explode("/",$row ['EoNotes']);

						foreach ($eoList as $value){

							$eo_inputList = explode(":",$value);

						    $selection_item_text_name = $eo_inputList[0];
						    $value = $eo_inputList[1];

							$sql = $pdo->prepare ( 'SELECT selection_item_text_id,rank FROM  '. $eccube_dbname . '.plg_selection_item_text where del_flg<>? and display_name=?  limit 1' );
							$sql->execute(['1', $selection_item_text_name]);
							foreach ( $sql->fetchAll () as $row ) {
							    $selection_item_text_id = $row ['selection_item_text_id'];
							    $selection_item_text_rank = $row ['rank'];
							}

							// plg_selection_item_text_order_detail（購買）テーブルINSERT
							$sql = $pdo->prepare ( 'insert into '. $eccube_dbname . '.plg_selection_item_text_order_detail (

													order_detail_id,
													product_class_id,
													selection_item_text_id,
													selection_item_text_name,
													value,
													create_date,
													update_date,
													product_id,
													selection_item_text_rank) values(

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
										$order_detail_id,
										$product_class_id,
										$selection_item_text_id,
										$selection_item_text_name,
										$value,
										date("Y/m/d H:i:s"),
										date("Y/m/d H:i:s"),
										$product_id,
										$selection_item_text_rank
									] 
							));

						}
					}
				}

				// dtb_migration_order（購買）テーブルINSERT
				$sql = $pdo->prepare ( 'insert into '. $eccube_dbname . '.dtb_migration_order (
										order_id,
										meas_order_Id,
										MigrationFLG) values(

										?,
										?,
										?)
										' );

				if ($sql->execute(
						[
										$order_id,
										$meas_orderid,
										1
						] 
				));


				// tborder（採寸）テーブルUPDATE ※移行フラグをセット
				$sql = $pdo->prepare ( 'update tborder SET
										MigrationFLG = ?,
										UpdSts = ?,
										EntAct = ?,
										UpdAct = ?
										where Id = ?
										' );

				if ($sql->execute(
					[
						true, /* MigrationFLG */
						'2', /* UpdSts */
						$logoinid,
						$logoinid,
						$meas_orderid  /* where ID */
					] 
				));
			}
		}


		$pdo->commit();
	} catch (Exception $e) {
		$pdo->rollBack();
		$warning =  "<font color='#ff0000'><b>".$error_message . "お手数ですが再度お手続をお願いいたします。</b></font>";
		include_once(INPUT_PAGE);
		exit;
	}

	// 新規登録完了メールの送信
	require_once(Qdmail);
	require_once(Qdsmtp);

	$mail = new Qdmail();

	$mail -> errorDisplay( false );
	$mail -> smtp( true );

	// メール設定の読込　※最終的に本番用に変更する必要有り
	$Email = $email_first;
	require_once(MailsettingEc);

	$mail->subject('会員登録が完了しました');           // 件名

	// メールテンプレートの取得
	$TemplateTitle = '会員登録が完了しました';

	$sql = $pdo->prepare ( 'select * from tbmailtemplate where TemplateTitle=?' );
	$sql->execute([$TemplateTitle]);

	foreach ( $sql->fetchAll () as $row ) {
		$mailbody = $row ['TemplateText'];
	}

	// 本文の文字列置き換え
	$mailbody = str_replace ("%苗字%", $name01, $mailbody);
	$mailbody = str_replace ("%名前%", $name02, $mailbody);

	$mailbody = mb_convert_encoding ($mailbody, "iso-2022-jp", "UTF-8");

	$mail ->text($mailbody);
	$mail->send();



	// 新規登録及び採寸データ存在時の移行完了
	header('Location: ../../web/newentry/index_fin.php');
	exit;
?>
