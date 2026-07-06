	/*
	* 送信ボタン押下時に実行するJavaScript 関数
	*/
	function executePay() {

// テスト中　ここから
			var formElement = document.FORM_CVS;
			var hiddenElement = document.createElement("input");
			hiddenElement.type = "hidden";
			hiddenElement.name = "webcollectToken";
			hiddenElement.value = 123;
			formElement.appendChild(hiddenElement);
			// form をサブミットする
			formElement.submit();
// テスト中　ここまで

		var elements = document.querySelectorAll('input[type="text"]');
		Array.prototype.forEach.call(elements, function(element) {
			element.style.backgroundColor = "#fff";
		});

		// コールバック関数（「正常」の場合）
		var callbackSuccess = function(response) {

			var formElement = document.FORM_CVS;
			// カード情報がリクエストパラメータに含まれないようにする
			formElement.card_no.removeAttribute("name");
			formElement.card_owner.removeAttribute("name");
			formElement.exp_month.removeAttribute("name");
			formElement.exp_year.removeAttribute("name");
			formElement.security_code.removeAttribute("name");
			// form に発行したトークンを追加する
			var hiddenElement = document.createElement("input");
			hiddenElement.type = "hidden";
			hiddenElement.name = "webcollectToken";
			hiddenElement.value = response.token;
			formElement.appendChild(hiddenElement);
			// form をサブミットする
			formElement.submit();
		};

		// コールバック関数（「異常」の場合）
		var callbackFailure = function(response) {

			//エラー情報を取得
			var errorInfo = response.errorInfo;
			//errorItemの内容に応じてテキストボックスの背景色を変更する関数
			function changeColor(errorItem) {
				switch(errorItem) {
					case "cardNo":
						document.FORM_CVS.card_no.style.backgroundColor = "#fdeef1";
						break;
						case "cardOwner":
						document.FORM_CVS.card_owner.style.backgroundColor = "#fdeef1";
						break;
					case "cardExp":
						document.FORM_CVS.exp_month.style.backgroundColor = "#fdeef1";
						document.FORM_CVS.exp_year.style.backgroundColor = "#fdeef1";
						break;
					case "securityCode":
						document.FORM_CVS.security_code.style.backgroundColor = "#fdeef1";
						break;
				}
			}

			//エラーの数だけ処理を繰り返す
			for (var i = 0; i<errorInfo.length; i++) {
				if (errorInfo[i].errorItem) {
					changeColor(errorInfo[i].errorItem);
				}
				//メッセージをalert で出力
				alert(errorInfo[i].errorCode + " : " + errorInfo[i].errorMsg);
			}
		};

		// トークン発行API へ渡すパラメータ
		var createTokenInfo = {
			traderCode: "888888888", // 加盟店コード
			authDiv: "2", // 1:3Dセキュアあり、セキュリティコード認証なし／2:3Dセキュアなし、セキュリティコード認証あり／3:3D セキュアあり、セキュリティコード認証あり
			optServDiv: "00", // 固定

// memberIdとauthKeyは不要？（必要なのはお預かり登録時のみか？）
//			memberId: "XXXXXXXXXXXXXXXXX", // ユーザID
//			authKey: "XXXXXXXX", // パスワード？
//			checkSum: "XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX", // アクセスキー※3、認証区分を順番に連結し、ハッシュ化(SHA256)した値を16 進表記(小文字)で設定
			// ※３：アクセスキーは加盟店コードとパスワードと組み合わせて利用することでセキュリティを向上させるキーです。審査完了時にお渡しする『ネット総合決済サービス「クロネコｗｅｂコレクト」登録完了書』でご確認いただけます。
			// 上記を基にハッシュ化した値をセットする？

			checkSum: document.FORM_CVS.checkSum.value,
			cardNo: document.FORM_CVS.card_no.value,
			cardOwner: document.FORM_CVS.card_owner.value,
			cardExp: document.FORM_CVS.exp_month.value + document.FORM_CVS.exp_year.value,
			securityCode: document.FORM_CVS.security_code.value
		};

		// ｗｅｂコレクトが提供するJavaScript 関数を実行し、トークンを発行する。
		WebcollectTokenLib.createToken(createTokenInfo, callbackSuccess, callbackFailure);
	}
