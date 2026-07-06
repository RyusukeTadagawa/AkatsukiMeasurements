<?php

		$param = array(
		    'host' => 'smtp.satoh-sangyo.co.jp',    // メールサーバのIPなど
		    'port' => 587,                  // SMTPポート（25,　587 ...）
		    'from' => 'c-eiwa122d@satoh-sangyo.co.jp',  // Return-path: に設定されるメルアド
		    'protocol' => 'SMTP_AUTH',      // 認証が必要なければ 'SMTP' でよし
		    'user' => 'c-eiwa122d@satoh-sangyo.co.jp',           // SMTP認証ユーザ
		    'pass' => 'c_eiwa2020'            // SMTP認証パスワード
		);

		$mail -> smtpServer($param);

		$mail->to($Email);    // 宛先
		$mail->from('c-eiwa122d@satoh-sangyo.co.jp','佐藤産業株式会社');              // 送信元

?>