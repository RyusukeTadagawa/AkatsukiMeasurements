<?php

		$param = array(
		    'host' => 'smtp.alpha-prm.jp',    // メールサーバのIPなど
		    'port' => 587,                  // SMTPポート（25,　587 ...）
		    'from' => 'c-eiwa122s@as-as.co.jp',  // Return-path: に設定されるメルアド
		    'protocol' => 'SMTP_AUTH',      // 認証が必要なければ 'SMTP' でよし
		    'user' => 'c-eiwa122s%as-as.co.jp',           // SMTP認証ユーザ
		    'pass' => 'Satou*505'            // SMTP認証パスワード
		);

		$mail -> smtpServer($param);

		$mail->to($Email);    // 宛先
		$mail->from('c-eiwa122s@as-as.co.jp','アカツキ商事株式会社');              // 送信元

?>