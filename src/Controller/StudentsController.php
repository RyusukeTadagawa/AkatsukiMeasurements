<?php
namespace App\Controller;

use App\Controller\AppController;
use App\Form\ReservationForm;
use App\Form\ReservationSendForm;
use App\Form\PasswordForm;
use Cake\Event\Event;
use Cake\ORM\TableRegistry;
use Cake\Core\Configure;
use Cake\Mailer\Email;
use Cake\Utility\Hash;
use Cake\Routing\Router;

class StudentsController extends AppController
{
    /* ページネーション設定 */
    public $paginate = [
        'limit' => 7,
    ];

    /* 共通処理 */
    public function beforeFilter(Event $event) {
        // 未ログイン時アクセス許可
        $this->Auth->allow();

        // ■変数
        // 入学年度関数
        $this->year = $this->School->enter_nendo();
        $this->set('year', $this->year);
        // 曜日関数
        $week = $this->Student->week();
        $this->set(compact('week'));
        // 学科選択肢
        $select_course = $this->Student->course();
        $this->set(compact('select_course'));
        // 都道府県選択肢
        $select_pref = $this->Student->pref();
        $this->set(compact('select_pref'));
        // 寮選択肢
        $select_dormitory = $this->Student->dormitory();
        $this->set(compact('select_dormitory'));
        // 学科名表示
        $reserv_course = $this->Student->reserv_course();
        $this->set(compact('reserv_course'));
        // 都道府県名表示
        $reserv_pref = $this->Student->reserv_pref();
        $this->set(compact('reserv_pref'));
        // 寮名表示
        $reserv_dorm = $this->Student->reserv_dorm();
        $this->set(compact('reserv_dorm'));
        // 届先都道府県名表示
        $reserv_sendpref = $this->Student->reserv_sendpref();
        $this->set(compact('reserv_sendpref'));
        // 入学年度一致確認
        $this->nendoCheck = $this->Student->nendo_check();
        // 入学年度一致確認-高学年
        $this->nendoCheckUpper = $this->Student->nendo_check_upper();
        // 重複チェック-佐藤栄学園
        $this->sameCheckSatoe = $this->Student->sameCheckSatoe();
        // 重複チェック-スクールスター
        $this->sameCheckSchoolstar = $this->Student->sameCheckSchoolstar();
        // 各種パラメータ取得
        $this->param = $this->Common->param();
        // ランダムパスワード発行
        $this->randomPassword = $this->Password->randomPassword();
        //パスワード再発行メールテンプレート
        $this->mailTemplate = $this->Email->passwordRemind();
        // 遷移元URL取得
        $this->referer = $this->referer();
        // カレンダー画面のURL取得
        $this->calenderUrl = Router::URL([
'_ssl' => true, 
            'controller' => 'Students',
            'action' => 'calender',
        ], true);
        // 採寸予約・確認画面のURL取得
        $this->reservConfUrl = Router::URL([
'_ssl' => true, 
            'controller' => 'Students',
            'action' => 'reservationConfirm',
        ], true);
    }

    /* 採寸予約・入力 */
    public function reservation()
    {
        // ■タイトル
        $title = PAGE_TITLE['RESERVATION'];
        $this->set(compact('title'));

		// 2020.01.30 タイトルに学校名も表示するため、学校名を画面に渡す
		$current_school = $this->School->current_school();
		$title_schname = $current_school['SchName'];

		if($current_school['UpperFLG'] == COMMON_FLG['TRUE']) {
			if ($this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
				$title_schname = $title_schname . '(' .ITEM['FRESHMAN'] .')';
			} else {
				$title_schname = $title_schname . '(' .ITEM['UPPERGRADE'] .')';
			}
		}

        $this->set(compact('title_schname'));

        // ■遷移元確認処理
        $chkReferer = false;
        // 遷移元がカレンダー画面の場合
        if (strpos($this->referer, $this->calenderUrl) !== false) {
            $chkReferer = true;
        }
        // 遷移元が採寸予約・確認画面の場合
        if (strpos($this->referer, $this->reservConfUrl) !== false) {
            $chkReferer = true;
        }
        // 遷移元が上記2つ以外の場合、セッションを削除する
        if ($chkReferer == false) {
            $this->session->delete('Student');
        }

        // add 20220815 採寸予約枠を男女で分ける
        // ■カレンダーを開くボタン押下
        if ($this->request->getData('calenderBtnh') == 1 || $this->request->getData('calenderBtnh') == 2)
        {
            //セッションに保存
            $this->session->write('Student', $this->request->getData());
            //ページ数
            $measDateSearch = $this->PlanDate->measDateSearch();
            //リダイレクト
            return $this->redirect(['action' => 'calender',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG'),
                'Sex' => $this->request->getData('calenderBtnh'),
                'ReseveType' => $current_school['ReseveType'],
                'page' => $measDateSearch
            ]);
        }
        // add 20220815 採寸予約枠を男女で分ける




        // add 20220815 採寸予約枠を男女で分ける
        /*
		// 小学校の特殊処理（カレンダーを使用しないパターン）
// 2020.03.02 さとえ学園はカレンダー選択なし（コロナ暫定対応）ここから
//		// 2019.12.19 小学校低学年と同様に花咲、栄北もカレンダーを使用しない
//		if (($this->request->getQuery('SchCode') == '0011' && $this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) || ($this->request->getQuery('SchCode') == '0005') || ($this->request->getQuery('SchCode') == '0008')) {
        if ($current_school->EcFlg == COMMON_FLG['TRUE'] && $this->request->getQuery('SchCode') != '0828') {
// 2020.03.02 さとえ学園はカレンダー選択なし（コロナ暫定対応）ここまで
	        $this->measdate_freshman = $this->School->schoolopendetail_freshman();
	        $this->set('measdate_freshman', $this->measdate_freshman);

			// 低学年の場合は、ここで固定文言を返却する（低学年、高学年が同日なので苦肉の策）
			if ($this->request->getQuery('SchCode') == '0011' && $this->request->getQuery('UpperGradeFLG') == UPPERGRADE_PRM['OTHER']) {
		        $this->set('atndTime_freshman', '新入生予備日　1月25日（土）');
			} else {
		        $this->atndTime_freshman = $this->School->schoolopen_freshman();
		        $this->set('atndTime_freshman', $this->atndTime_freshman);
			}
		}
		else {
	        $this->set('measdate_freshman', '');
	        $this->set('atndTime_freshman', '');
		}
        */
        
	    $this->set('measdate_freshman', '');
	    $this->set('atndTime_freshman', '');
        // add 20220815 採寸予約枠を男女で分ける





        // 確認ボタン押下の判定方法変更
        // ■POSTがあった場合
        //if ($this->request->is('post')) {
        if ($this->request->getData('confBtn') == 1) {
            // ・各フォーム入力値取得
            // 届先区分
            $sendDiv = $this->request->getData('SendDiv');
            // 寮選択
            $drmCode = $this->request->getData('DrmCode');
            // 届先郵便番号
            $sendZip1 = $this->request->getData('SendZip1');
            $sendZip2 = $this->request->getData('SendZip2');
            // 届先都道府県
            $sendPref = $this->request->getData('Sendprefid');
            // 届先市区町村
            $sendCity = $this->request->getData('SendCity');
            // 届先町域番地
            $sendAddr1 = $this->request->getData('SendAddr1');
            // 届先様方
            $sendSamakata = $this->request->getData('SendSamakata');
            // 届先電話番号
            $sendTel1 = $this->request->getData('SendTel1');
            $sendTel2 = $this->request->getData('SendTel2');
            $sendTel3 = $this->request->getData('SendTel3');

            // ・セッションに保存
            $this->session->write('Student', $this->request->getData());

            // バリデーションエラーチェック
            $chkError = false;

            // ・各フォームバリデーションチェック
            $formEntity = new ReservationForm();
            if (!$formEntity->execute($this->request->getData())) {
                // 受渡(お届け先入力値)
                $this->set('senddiv', $sendDiv);
                // 受渡(寮コード入力値)
                $this->set('drm', $drmCode);
                // 受渡(フォーム再セット)
                $this->set('formEntity', $formEntity );
                $chkError = true;
            }



			// 2020.03.02 採寸方法
            $measuringMethod = $this->request->getData('MeasuringMethod');
            $atndTime = $this->request->getData('AtndTime');

			// 来場日時バリデーション
			// 採寸方法が自宅採寸以外の場合
            if ($measuringMethod != "1") {
                // add 20220815 採寸予約枠を男女で分ける
                // カレンダー不使用
                if($current_school['CalendarType'] == 2) {
                    $this->measdate_freshman = $this->School->schoolopendetail_freshman();
                    $this->atndTime_freshman = $this->School->schoolopen_freshman();
                    // ・セッションに保存
                    $this->session->write('Student.AtndTime', $this->atndTime_freshman);
                    $this->session->write('Student.MeasDate', $this->measdate_freshman);
                }
                // add 20220815 採寸予約枠を男女で分ける
                elseif (empty($atndTime)) {
                    $this->Flash->error(ITEM['ATND_TIME'].MSG['MSG_COMMON_0024'], ['key' => 'atndTime']);
                    $chkError = true;
                }
			} else {
		        $this->measdate_freshman = $this->School->schoolopendetail_freshman();
		        $this->atndTime_freshman = $this->School->schoolopen_freshman();
	            // ・セッションに保存
	            $this->session->write('Student.AtndTime', $this->atndTime_freshman);
	            $this->session->write('Student.MeasDate', $this->measdate_freshman);
			}



            // ・届先各フォームバリデーション
            if ($sendDiv == DIV_SEND['CHANGE'] && empty($drmCode)) {
                // ・届先郵便番号
                if (empty($sendZip1) || empty($sendZip2)) {
                    $this->Flash->error(ITEM['ZIP'].MSG['MSG_COMMON_0013'], ['key' => 'sendZip']);
                    $chkError = true;
                }
                else if ($this->Common->chkNumeric($sendZip1) == false || $this->Common->chkNumeric($sendZip2) == false) {
                    $this->Flash->error(MSG['MSG_COMMON_0037'], ['key' => 'sendZip']);
                    $chkError = true;
                }
                // ・届先都道府県
                if (empty($sendPref)) {
                    $this->Flash->error(ITEM['PREF'].MSG['MSG_COMMON_0013'], ['key' => 'sendPref']);
                    $chkError = true;
                }
                // ・届先市区町村
                if (empty($sendCity)) {
                    $this->Flash->error(ITEM['CITY'].MSG['MSG_COMMON_0013'], ['key' => 'sendCity']);
                    $chkError = true;
                }
                // ・届先町域番地
                if (empty($sendAddr1)) {
                    $this->Flash->error(ITEM['ADDR1'].MSG['MSG_COMMON_0013'], ['key' => 'sendAddr1']);
                    $chkError = true;
                }
                // ・届先様方
                if (empty($sendSamakata)) {
                    $this->Flash->error(ITEM['SAMAKATA'].MSG['MSG_COMMON_0013'], ['key' => 'sendSamakata']);
                    $chkError = true;
                }
                // ・届先電話番号
                // 電話番号の桁数を取得
                $sendTelLen = mb_strlen($sendTel1) + mb_strlen($sendTel2) + mb_strlen($sendTel3);
                if (empty($sendTel1) || empty($sendTel2) || empty($sendTel3)) {
                    $this->Flash->error(ITEM['SEND_TEL'].MSG['MSG_COMMON_0013'], ['key' => 'sendTel']);
                    $chkError = true;
                }
                else if ($this->Common->chkNumeric($sendTel1) == false || $this->Common->chkNumeric($sendTel2) == false || $this->Common->chkNumeric($sendTel3) == false) {
                    $this->Flash->error(MSG['MSG_COMMON_0037'], ['key' => 'sendTel']);
                    $chkError = true;
                }
                else if ($this->Common->chkTel($sendTelLen) == false) {
                    $this->Flash->error(MSG['MSG_COMMON_0016'], ['key' => 'sendTel']);
                    $chkError = true;
                }
            }

            // ・体操着刺繍型チェック
            // 体操着刺繍文字区分が漢字の場合
            if ($this->currentSchool->LangDiv == DIV_LANG['KANJI']) {
                // 体操着刺繍型チェック
                if (preg_match("/(?:\xEF\xBD[\xA1-\xBF]|\xEF\xBE[\x80-\x9F])|[\x20-\x7E]/", $this->request->getData('UnifrmName'))) {
                    // エラーメッセージ表示
                    $this->Flash->error($this->MSG['MSG_COMMON_0051'], ['key' => 'UnifrmName']);
                    // 受渡(お届け先入力値)
                    $this->set('senddiv', $sendDiv);
                    // 受渡(寮コード入力値)
                    $this->set('drm', $drmCode);
                    $chkError = true;
                }
            }
            // 体操着刺繍文字区分がローマ字の場合
            if ($this->currentSchool->LangDiv == DIV_LANG['ROMAJI']) {
                // 体操着刺繍型チェック
                if (!preg_match("/^[a-zA-Z.]+$/", $this->request->getData('UnifrmName'))) {
                    // エラーメッセージ表示
                    $this->Flash->error($this->MSG['MSG_COMMON_0016'], ['key' => 'UnifrmName']);
                    // 受渡(お届け先入力値)
                    $this->set('senddiv', $sendDiv);
                    // 受渡(寮コード入力値)
                    $this->set('drm', $drmCode);
                    $chkError = true;
                }
            }

            // バリデーションエラーが一つでもあれば処理中止
            if ($chkError == true) {
                return;
            }

            // ・重複チェック
            // 未ログイン時
            if (empty($this->loginStudent)) {
                // 電子購買部有無区分がなしの場合
                if ($this->currentSchool->EcFlg == COMMON_FLG['FALSE']) {
                    // 重複チェック
                    if (!empty($this->sameCheckSchoolstar)) {
                        // エラーメッセージ表示
                        $this->Flash->error("この".$this->MSG_item['memberId'].$this->MSG['MSG_COMMON_0018'], ['key' => 'memberId']);
                        // 受渡(お届け先入力値)
                        $this->set('senddiv', $sendDiv);
                        // 受渡(寮コード入力値)
                        $this->set('drm', $drmCode);
                        return;
                    }
                }
                // 電子購買部有無区分がありの場合
                if ($this->currentSchool->EcFlg == COMMON_FLG['TRUE']) {
                    // 重複チェック
                    if (!empty($this->sameCheckSatoe)) {
                        // エラーメッセージ表示
                        $this->Flash->error("この".$this->MSG_item['ExaNum'].$this->MSG['MSG_COMMON_0018'], ['key' => 'ExaNum']);
                        // 受渡(お届け先入力値)
                        $this->set('senddiv', $sendDiv);
                        // 受渡(寮コード入力値)
                        $this->set('drm', $drmCode);
                        return;
                    }
                }
            }

            // ・リダイレクト
            return $this->redirect(['action' => 'reservationConfirm',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }
    }

    /* 郵便番号検索 */
    public function zipSearch()
    {
        // ■Ajaxによる通信があった場合
        if($this->request->is('ajax')) {
            // 郵便番号に該当する住所を取得
            $this->Postals = TableRegistry::get('Postals');
            $postals = $this->Postals->find()
            ->where([
                'Zip' => $_POST['zip']
            ]);

            if (isset($postals)) {
                //配列受渡
                foreach ($postals as $postal):
                    echo $postal->prefid.",".$postal->City.",".$postal->Addr1.",";
                endforeach;
            } else {
                echo $postal;
            }
        }
    }

    /* 採寸予約・確認 */
    public function reservationConfirm()
    {
        // ■タイトル
        $title = PAGE_TITLE['RESERVATION_CONF'];
        $this->set(compact('title'));

		// 2020.01.30 タイトルに学校名も表示するため、学校名を画面に渡す
		$current_school = $this->School->current_school();
		$title_schname = $current_school['SchName'];

		if($current_school['UpperFLG'] == COMMON_FLG['TRUE']) {
			if ($this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
				$title_schname = $title_schname . '(' .ITEM['FRESHMAN'] .')';
			} else {
				$title_schname = $title_schname . '(' .ITEM['UPPERGRADE'] .')';
			}
		}

        $this->set(compact('title_schname'));

        // ■戻るボタン押下時
        if ($this->request->getData('backBtn') == 1) {
            //リダイレクト
            return $this->redirect([
                'action' => 'reservation',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }

        // ■送信ボタン押下時
        if ($this->request->getData('submitBtn') == 1) {
            // ログイン時・未ログイン時でアクションを分岐
            $action = (isset($this->loginStudent)) ? 'update' : 'insert';
            //リダイレクト
            return $this->redirect([
                'action' => $action,
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }
    }

    /* 生徒情報登録 */
    public function insert()
    {
        //定義(重複チェック-佐藤栄学園)
        $sameCheckConfirmSatoe = $this->Student->sameCheckConfirmSatoe();
        //定義(重複チェック-スクールスター)
        $sameCheckConfirmSchoolstar = $this->Student->sameCheckConfirmSchoolstar();
        //定義(暗号化キー)
        $secret_key = $this->Student->secret_key();
        //受渡(選択中の学校)
        $current_school = $this->School->current_school();
        $this->set(compact('current_school'));
        //受渡(学科名表示)
        $reserv_course = $this->Student->reserv_course();
        $this->set(compact('reserv_course'));
        //受渡(都道府県名表示)
        $reserv_pref = $this->Student->reserv_pref();
        $this->set(compact('reserv_pref'));
        //受渡(寮名表示)
        $reserv_dorm = $this->Student->reserv_dorm();
        $this->set(compact('reserv_dorm'));
        //受渡(都道府県名表示)
        $reserv_sendpref = $this->Student->reserv_sendpref();
        $this->set(compact('reserv_sendpref'));
        //パラメータ
        $param = $this->Common->param();
        //採寸予約完了メールテンプレート
        $mailTemplate = $this->Email->reservation();

        //ソルトキー生成
        $salt = $this->Password->randomSalt();
        $this->session->write(['Student.salt' => $salt]);
        //パスワード暗号化
        $password = $this->session->read('Student.password');
        $password = hash_hmac('sha256', $password.":".AUTH_MAGIC, $salt);
        $this->session->write(['Student.password' => $password]);

        //採寸日フォーマット
        $this->session->write([
            'Student.MeasDate' => date('Y-m-d H:i:s', strtotime($this->session->read('Student.MeasDate')))
        ]);
        //郵便番号フォーマット
        $this->session->write([
            'Student.Zip' => $this->session->read('Student.Zip1')."-".$this->session->read('Student.Zip2')
        ]);
        //会員IDフォーマット(入力値があれば)
        if (!empty($this->session->read('Student.memberId'))) {
            $this->session->write([
                'Student.ExaNum' => $this->session->read('Student.memberId')
            ]);
        }
        //届先郵便番号フォーマット(入力値があれば)
        if (!empty($this->session->read('Student.SendZip1'))) {
        $this->session->write([
            'Student.SendZip' => $this->session->read('Student.SendZip1')."-".$this->session->read('Student.SendZip2')
        ]);
        }
        //更新区分セット
        $this->session->write([
            'Student.UpdSts' => 1,
        ]);
        //登録者IDセット
        $this->session->write([
            'Student.EntAct' => $this->session->read('Student.ExaNum'),
        ]);
        //更新者IDセット
        $this->session->write([
            'Student.UpdAct' => $this->session->read('Student.ExaNum'),
        ]);

        //佐藤栄学園の場合
        if ($current_school->EcFlg == COMMON_FLG['TRUE']) {
            //重複チェック
            if (empty($sameCheckConfirmSatoe)) {
                //生年月日フォーマット
                $this->session->write([
                'Student.BirthDay' => date('Y-m-d', strtotime($this->session->read('Student.BirthDay'))),
                ]);
                //暗号化キー作成
                $this->session->write([
                'Student.secret_key' => $secret_key
                ]);
                //セッション情報をDBに保存
                $new_student = $this->Students->newEntity();
                $new_student = $this->Students->patchEntity($new_student, $this->session->read('Student'));

                //保存に成功した場合
                if ($this->Students->save($new_student)) {

                    //転入生フラグチェック
                    if ($this->request->getQuery('TransferFLG') == COMMON_FLG['TRUE']) {
                        $this->Students = TableRegistry::get('Students');
                        $this->Students = TableRegistry::getTableLocator()->get('Students');
                        $student = $this->Students->get($new_student->Id);
                        $student->TransferFLG = COMMON_FLG['TRUE'];
                        $this->Students->save($student);
                    }

                    //メール本文文字列置き換え
                    $replacement = [
                        "{受験番号：受験番号}" => "受験番号：".$new_student->ExaNum,
                        PHP_EOL."{会員ID：会員ID}" => ''
                    ];
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $mailTemplate->TemplateText);
                    //外字
                    if ($new_student->Gaiji == 0) {
                        $replacement = [
                            "{氏名に外字を使用しない}" => "氏名に外字を使用しない",
                            "{氏名に外字を使用する}" => ""
                        ];
                    } else {
                        $replacement = [
                            "{氏名に外字を使用しない}" => "",
                            "{氏名に外字を使用する}" => "氏名に外字を使用する"
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //性別
                    if ($new_student->Sex == 1) {
                        $replacement = [
                            "{男}" => "男",
                            "{女}" => ""
                        ];
                    } else {
                        $replacement = [
                            "{男}" => "",
                            "{女}" => "女"
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //ビル・マンション名
                    if ($new_student->Addr2) {
                        $replacement = [
                            "{ビル・マンション名：ビル・マンション名}" => "ビル・マンション名：".$new_student->Addr2,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{ビル・マンション名：ビル・マンション名}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先
                    if ($new_student->SendDiv == 0) {
                        $replacement = [
                            "{上記と同じ}" => "上記と同じ",
                            "{お届け先変更}" => ""
                        ];
                    } else {
                        $replacement = [
                            "{上記と同じ}" => "",
                            "{お届け先変更}" => "お届け先変更"
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //寮選択
                    if ($new_student->DrmCode) {
                        $replacement = [
                            "{寮選択：寮選択}" => "寮選択：".$reserv_dorm,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{寮選択：寮選択}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先郵便番号
                    if ($new_student->SendZip) {
                        $replacement = [
                            "{お届け先郵便番号：お届け先郵便番号}" => "お届け先郵便番号：".$new_student->SendZip,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先郵便番号：お届け先郵便番号}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先都道府県
                    if ($new_student->Sendprefid) {
                        $replacement = [
                            "{お届け先都道府県：お届け先都道府県}" => "お届け先都道府県：".$reserv_sendpref,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先都道府県：お届け先都道府県}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先市区町村
                    if ($new_student->SendCity) {
                        $replacement = [
                            "{お届け先市区町村：お届け先市区町村}" => "お届け先市区町村：".$new_student->SendCity,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先市区町村：お届け先市区町村}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先町域番地
                    if ($new_student->SendAddr1) {
                        $replacement = [
                            "{お届け先町域番地：お届け先町域番地}" => "お届け先町域番地：".$new_student->SendAddr1,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先町域番地：お届け先町域番地}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先ビル・マンション名
                    if ($new_student->SendAddr2) {
                        $replacement = [
                            "{お届け先ビル・マンション名：お届け先ビル・マンション名}" => "お届け先ビル・マンション名：".$new_student->SendAddr2,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先ビル・マンション名：お届け先ビル・マンション名}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先様方
                    if ($new_student->SendSamakata) {
                        $replacement = [
                            "{お届け先様方：お届け先様方}" => "お届け先様方：".$new_student->SendSamakata." 様方",
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先様方：お届け先様方}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先TEL
                    if ($new_student->SendTel1) {
                        $replacement = [
                            "{お届け先TEL：お届け先TEL}" => "お届け先TEL：".$new_student->SendTel1."-".$new_student->SendTel2."-".$new_student->SendTel3,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先TEL：お届け先TEL}" =>''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //体操着刺繍
                    if ($new_student->UnifrmName) {
                        $replacement = [
                            "{体操着刺繍：体操着刺繍}" => "体操着刺繍：".$new_student->UnifrmName,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{体操着刺繍：体操着刺繍}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //備考
                    if ($new_student->Notes) {
                        $replacement = [
                            "{備考：備考}" => "備考：".$new_student->Notes,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{備考：備考}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);



	                if ($this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
	                    //ログイン案内
	                    $replacement = [
	                        "{ご予約時にご入力いただいた、受験番号、パスワードにて以下のＵＲＬよりログインが行えます。}" => "ご予約時にご入力いただいた、受験番号、パスワードにて以下のＵＲＬよりログインが行えます。",
	                        PHP_EOL."{ご予約時にご入力いただいた、会員ID、パスワードにて以下のURLよりログインが行えます。}" => ''
	                    ];
					} else {
	                    //ログイン案内
	                    $replacement = [
	                        "{ご予約時にご入力いただいた、受験番号、パスワードにて以下のＵＲＬよりログインが行えます。}" => "ご予約時にご入力いただいた、学年・クラス・出席番号、パスワードにて以下のＵＲＬよりログインが行えます。",
	                        PHP_EOL."{ご予約時にご入力いただいた、会員ID、パスワードにて以下のURLよりログインが行えます。}" => ''
	                    ];
					}



                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);

					// 2020.03.02 会場コードの取得 ここから
			        $this->receptionKey = $this->PlanDate->receptionKey();
                    if ($new_student->MeasuringMethod == "1") {
                        $replacement = [
                            "{会場コード：会場コード}" => "会場コード：".$this->receptionKey->ReceptionKey,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{会場コード：会場コード}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
					// 2020.03.02 会場コードの取得 ここまで

					// 2020.03.03 サイズ表リンクの追加 ここから
                    if ($new_student->MeasuringMethod == "1") {
                        $replacement = [
                            "{採寸の方法について：採寸の方法}" => "採寸の方法について：https://c-eiwa122s.ss-school.com/pdf/".$this->request->getQuery('SchCode') . "_" .$new_student->Sex . ".pdf" ,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{採寸の方法について：採寸の方法}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
					// 2020.03.03 サイズ表リンクの追加 ここまで

					// 2020.03.03 来場予定の分岐 ここから
                    if ($new_student->MeasuringMethod == "1") {
                        $replacement = [
                            "%来場予定%" => "自宅注文" ,
                        ];
                    } else {
                        $replacement = [
//2021.01.14 MOD ST Fujiwara カレンダー使用しない暫定対応
//                            "%来場予定%" => $new_student->AtndTime,
                            "%来場予定%" => "採寸会場" ,
//2021.01.14 MOD ED Fujiwara カレンダー使用しない暫定対応
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
					// 2020.03.03 来場予定の分岐 ここまで


                    $replacement = [
                        "%苗字%" => $new_student->LName,
                        "%名前%" => $new_student->FName,
                        "%採寸予約受付日時%" => date('Y年m月d日 H:i'),

                        "%入学年度%" => $new_student->EnterNendo,
                        "%科%" => $reserv_course,
                        "%フリガナ%" => $new_student->LNameKana." ".$new_student->FNameKana,
                        "%氏名%" => $new_student->LName." ".$new_student->FName,
                        "%郵便番号%" => $new_student->Zip,
                        "%都道府県%" => $reserv_pref,
                        "%市区町村%" => $new_student->City,
                        "%町域番地%" => $new_student->Addr1,
                        "%TEL%" => $new_student->Tel1."-".$new_student->Tel2."-".$new_student->Tel3,
                        "%緊急連絡先%" => $new_student->Mobile1."-".$new_student->Mobile2."-".$new_student->Mobile3,
                        "%メールアドレス%" => $new_student->Email,
                        "%身長%" => $new_student->Tall."cm",
                        "%体重%" => $new_student->Weight."kg",
                        "%生年月日%" => date('Y/m/d', strtotime($new_student->BirthDay)),
                        "%ログインURL%" => Router::URL('/', true)."students/login".$param
                    ];
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    $TemplateText = trim($TemplateText);

                    //メール送信
                    $to = $new_student->Email;
                    $subject = $mailTemplate->TemplateTitle;
                    $body = $TemplateText;

                    $email = $this->Email->sendEmail($to, $subject, $body);

                    //メール送信エラー有無確認
                    if ($email === true) {
                        $ret = 0;
                    } else {
                        $ret =1;
                    }

                    if ($ret == 0 || $ret == 1) {
                        //セッション削除
                        $this->session->delete('Student');
                        //リダイレクト
                        return $this->redirect(['action' => 'reservationDone',
                            'SchCode' => $this->request->getQuery('SchCode'),
                            'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                            'TransferFLG' => $this->request->getQuery('TransferFLG')
                        ]);
                    }
                }
            //重複チェックエラー
            } else {
                //リダイレクト
                 $this->session->write([
                    'error.ExaNum' => '※この受験番号は既に登録済みです。<br><br>'
                ]);
                return $this->redirect(['action' => 'reservationConfirm',
                    'SchCode' => $this->request->getQuery('SchCode'),
                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                    'TransferFLG' => $this->request->getQuery('TransferFLG')
                ]);
            }
        }

        //スクールスターの場合
        if ($current_school->EcFlg == COMMON_FLG['FALSE']) {
            //重複チェック
            if (empty($sameCheckConfirmSchoolstar)) {
                //生年月日フォーマット
                $this->session->write([
                'Student.BirthDay' => date('Y-m-d', strtotime($this->session->read('Student.BirthDay'))),
                ]);
                //暗号化キー作成
                $this->session->write([
                'Student.secret_key' => $secret_key
                ]);
                //セッション情報をDBに保存
                $new_student = $this->Students->newEntity();
                $new_student = $this->Students->patchEntity($new_student, $this->session->read('Student'));
                //保存に成功した場合
                if ($this->Students->save($new_student)) {

                    //転入生フラグチェック
                    if ($this->request->getQuery('TransferFLG') == COMMON_FLG['TRUE']) {
                        $this->Students = TableRegistry::get('Students');
                        $this->Students = TableRegistry::getTableLocator()->get('Students');
                        $student = $this->Students->get($new_student->Id);
                        $student->TransferFLG = COMMON_FLG['TRUE'];
                        $this->Students->save($student);
                    }

                    //メール本文文字列置き換え
                    $replacement = [
                        PHP_EOL."{受験番号：受験番号}" => '',
                        "{会員ID：会員ID}" => "会員ID：".$new_student->ExaNum
                    ];
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $mailTemplate->TemplateText);
                    //外字
                    if ($new_student->Gaiji == 0) {
                        $replacement = [
                            "{氏名に外字を使用しない}" => "氏名に外字を使用しない",
                            "{氏名に外字を使用する}" => ""
                        ];
                    } else {
                        $replacement = [
                            "{氏名に外字を使用しない}" => "",
                            "{氏名に外字を使用する}" => "氏名に外字を使用する"
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //性別
                    if ($new_student->Sex == 1) {
                        $replacement = [
                            "{男}" => "男",
                            "{女}" => ""
                        ];
                    } else {
                        $replacement = [
                            "{男}" => "",
                            "{女}" => "女"
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //ビル・マンション名
                    if ($new_student->Addr2) {
                        $replacement = [
                            "{ビル・マンション名：ビル・マンション名}" => "ビル・マンション名：".$new_student->Addr2,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{ビル・マンション名：ビル・マンション名}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先
                    if ($new_student->SendDiv == 0) {
                        $replacement = [
                            "{上記と同じ}" => "上記と同じ",
                            "{お届け先変更}" => ""
                        ];
                    } else {
                        $replacement = [
                            "{上記と同じ}" => "",
                            "{お届け先変更}" => "お届け先変更"
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //寮選択
                    if ($new_student->DrmCode) {
                        $replacement = [
                            "{寮選択：寮選択}" => "寮選択：".$reserv_dorm,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{寮選択：寮選択}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先郵便番号
                    if ($new_student->SendZip) {
                        $replacement = [
                            "{お届け先郵便番号：お届け先郵便番号}" => "お届け先郵便番号：".$new_student->SendZip,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先郵便番号：お届け先郵便番号}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先都道府県
                    if ($new_student->Sendprefid) {
                        $replacement = [
                            "{お届け先都道府県：お届け先都道府県}" => "お届け先都道府県：".$reserv_sendpref,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先都道府県：お届け先都道府県}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先市区町村
                    if ($new_student->SendCity) {
                        $replacement = [
                            "{お届け先市区町村：お届け先市区町村}" => "お届け先市区町村：".$new_student->SendCity,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先市区町村：お届け先市区町村}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先町域番地
                    if ($new_student->SendAddr1) {
                        $replacement = [
                            "{お届け先町域番地：お届け先町域番地}" => "お届け先町域番地：".$new_student->SendAddr1,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先町域番地：お届け先町域番地}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先ビル・マンション名
                    if ($new_student->SendAddr2) {
                        $replacement = [
                            "{お届け先ビル・マンション名：お届け先ビル・マンション名}" => "お届け先ビル・マンション名：".$new_student->SendAddr2,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先ビル・マンション名：お届け先ビル・マンション名}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先様方
                    if ($new_student->SendSamakata) {
                        $replacement = [
                            "{お届け先様方：お届け先様方}" => "お届け先様方：".$new_student->SendSamakata." 様方",
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先様方：お届け先様方}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //お届け先TEL
                    if ($new_student->SendTel1) {
                        $replacement = [
                            "{お届け先TEL：お届け先TEL}" => "お届け先TEL：".$new_student->SendTel1."-".$new_student->SendTel2."-".$new_student->SendTel3,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{お届け先TEL：お届け先TEL}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //体操着刺繍
                    if ($new_student->UnifrmName) {
                        $replacement = [
                            "{体操着刺繍：体操着刺繍}" => "体操着刺繍：".$new_student->UnifrmName,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{体操着刺繍：体操着刺繍}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //備考
                    if ($new_student->Notes) {
                        $replacement = [
                            "{備考：備考}" => "備考：".$new_student->Notes,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{備考：備考}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    //ログイン案内
                    $replacement = [
                        PHP_EOL."{ご予約時にご入力いただいた、受験番号、パスワードにて以下のＵＲＬよりログインが行えます。}" => '',
                        "{ご予約時にご入力いただいた、会員ID、パスワードにて以下のURLよりログインが行えます。}" => "ご予約時にご入力いただいた、会員ID、パスワードにて以下のURLよりログインが行えます。"
                    ];
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);


					// 2020.03.02 会場コードの取得 ここから
			        $this->receptionKey = $this->PlanDate->receptionKey();
                    if ($new_student->MeasuringMethod == "1") {
                        $replacement = [
                            "{会場コード：会場コード}" => "会場コード：".$this->receptionKey->ReceptionKey,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{会場コード：会場コード}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
					// 2020.03.02 会場コードの取得 ここまで

					// 2020.03.03 サイズ表リンクの追加 ここから
                    if ($new_student->MeasuringMethod == "1") {
                        $replacement = [
                            "{採寸の方法について：採寸の方法}" => "採寸の方法について：https://c-eiwa122s.ss-school.com/pdf/".$this->request->getQuery('SchCode') . "_" .$new_student->Sex . ".pdf" ,
                        ];
                    } else {
                        $replacement = [
                            PHP_EOL."{採寸の方法について：採寸の方法}" => ''
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
					// 2020.03.03 サイズ表リンクの追加 ここまで

					// 2020.03.03 来場予定の分岐 ここから
                    if ($new_student->MeasuringMethod == "1") {
                        $replacement = [
                            "%来場予定%" => "自宅注文" ,
                        ];
                    } else {
                        $replacement = [
//2021.01.14 MOD ST Fujiwara カレンダー使用しない暫定対応
//                            "%来場予定%" => $new_student->AtndTime,
                            "%来場予定%" => "採寸会場" ,
//2021.01.14 MOD ED Fujiwara カレンダー使用しない暫定対応
                        ];
                    }
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
					// 2020.03.03 来場予定の分岐 ここまで


                    $replacement = [
                        "%苗字%" => $new_student->LName,
                        "%名前%" => $new_student->FName,
                        "%採寸予約受付日時%" => date('Y年m月d日 H:i'),
//2021.01.14 DEL ST Fujiwara カレンダー使用しない暫定対応
//                        "%来場予定%" => $new_student->AtndTime,
//2021.01.14 DEL ED Fujiwara カレンダー使用しない暫定対応
                        "%入学年度%" => $new_student->EnterNendo,
                        "%科%" => $reserv_course,
                        "%フリガナ%" => $new_student->LNameKana." ".$new_student->FNameKana,
                        "%氏名%" => $new_student->LName." ".$new_student->FName,
                        "%郵便番号%" => $new_student->Zip,
                        "%都道府県%" => $reserv_pref,
                        "%市区町村%" => $new_student->City,
                        "%町域番地%" => $new_student->Addr1,
                        "%TEL%" => $new_student->Tel1."-".$new_student->Tel2."-".$new_student->Tel3,
                        "%緊急連絡先%" => $new_student->Mobile1."-".$new_student->Mobile2."-".$new_student->Mobile3,
                        "%メールアドレス%" => $new_student->Email,
                        "%身長%" => $new_student->Tall."cm",
                        "%体重%" => $new_student->Weight."kg",
                        "%生年月日%" => date('Y/m/d', strtotime($new_student->BirthDay)),
                        "%ログインURL%" => Router::URL('/', true)."students/login".$param
                    ];
                    $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                    $TemplateText = trim($TemplateText);
                    //メール送信
                    $to = $new_student->Email;
                    $subject = $mailTemplate->TemplateTitle;
                    $body = $TemplateText;

                    $email = $this->Email->sendEmail($to, $subject, $body);

                    //メール送信エラー有無確認
                    if ($email === TRUE) {
                        $ret = 0;
                    } else {
                        $ret =1;
                    }

                    if ($ret == 0 || $ret == 1) {
                        //セッション削除
                        $this->session->delete('Student');
                        //リダイレクト
                        return $this->redirect(['action' => 'reservationDone',
                            'SchCode' => $this->request->getQuery('SchCode'),
                            'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                            'TransferFLG' => $this->request->getQuery('TransferFLG')
                        ]);
                    }
                } 
            //重複チェックエラー
            } else {
                //リダイレクト
                 $this->session->write([
                    'error.memberId' => '※この会員IDは既に登録済みです。<br><br>'
                ]);
                return $this->redirect(['action' => 'reservationConfirm',
                    'SchCode' => $this->request->getQuery('SchCode'),
                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                    'TransferFLG' => $this->request->getQuery('TransferFLG')
                ]);
            }
        }
    }

    /* 生徒情報更新 */
    public function update()
    {
        //定義(ログイン中の生徒)
        $login_student = $this->Student->login_student();
        //受渡(選択中の学校)
        $current_school = $this->School->current_school();
        $this->set(compact('current_school'));
        //受渡(学科名表示)
        $reserv_course = $this->Student->reserv_course();
        $this->set(compact('reserv_course'));
        //受渡(都道府県名表示)
        $reserv_pref = $this->Student->reserv_pref();
        $this->set(compact('reserv_pref'));
        //受渡(寮名表示)
        $reserv_dorm = $this->Student->reserv_dorm();
        $this->set(compact('reserv_dorm'));
        //受渡(都道府県名表示)
        $reserv_sendpref = $this->Student->reserv_sendpref();
        $this->set(compact('reserv_sendpref'));
        //パラメータ
        $param = $this->Common->param();
        //採寸予約変更メールテンプレート
        $mailTemplate = $this->Email->reservationChange();
		
//2019.09.11 NISHI 障害No.18対応 START
		//採寸日フォーマット
		$this->session->write([
            'Student.MeasDate' => date('Y-m-d H:i:s', strtotime($this->session->read('Student.MeasDate')))
        ]);
//2019.09.11 NISHI 障害No.18対応 END
		
        //郵便番号フォーマット
        $this->session->write([
            'Student.Zip' => $this->session->read('Student.Zip1')."-".$this->session->read('Student.Zip2')
        ]);
        //会員IDフォーマット(入力値があれば)
        if (!empty($this->session->read('Student.memberId'))) {
            $this->session->write([
                'Student.ExaNum' => $this->session->read('Student.memberId')
            ]);
        }
        //届先郵便番号フォーマット(入力値があれば)
        if (!empty($this->session->read('Student.SendZip1'))) {
        $this->session->write([
            'Student.SendZip' => $this->session->read('Student.SendZip1')."-".$this->session->read('Student.SendZip2')
        ]);
        }
        //更新区分
        $this->session->write([
            'Student.UpdSts' => 2,
        ]);
        //更新者ID
        $this->session->write([
            'Student.UpdAct' => $this->session->read('Student.ExaNum'),
        ]);

        //排他チェック
        if ($login_student->UpdTimestamp <= $this->session->read('Student.UpdTimestamp')) {
            //生年月日フォーマット
            $this->session->write([
            'Student.BirthDay' => date('Y-m-d', strtotime($this->session->read('Student.BirthDay'))),
            ]);
            //セッション情報をDBに保存
            $studentsTable = TableRegistry::get('Students');
            $studentsTable = TableRegistry::getTableLocator()->get('Students');
            $student = $studentsTable->get($login_student->Id);
            //フィールド設定
            $student->AtndTime = $this->session->read('Student.AtndTime');
            $student->EnterNendo = $this->session->read('Student.EnterNendo');
            $student->ExaNum = $this->session->read('Student.ExaNum');
            $student->CrsCode = $this->session->read('Student.CrsCode');
            $student->LNameKana = $this->session->read('Student.LNameKana');
            $student->FNameKana = $this->session->read('Student.FNameKana');
            $student->LName = $this->session->read('Student.LName');
            $student->FName = $this->session->read('Student.FName');
            $student->Gaiji = $this->session->read('Student.Gaiji');
            $student->Sex = $this->session->read('Student.Sex');
            $student->Zip = $this->session->read('Student.Zip');
            $student->prefid = $this->session->read('Student.prefid');
            $student->City = $this->session->read('Student.City');
            $student->Addr1 = $this->session->read('Student.Addr1');
            $student->Addr2 = $this->session->read('Student.Addr2');
            $student->Tel1 = $this->session->read('Student.Tel1');
            $student->Tel2 = $this->session->read('Student.Tel2');
            $student->Tel3 = $this->session->read('Student.Tel3');
            $student->Mobile1 = $this->session->read('Student.Mobile1');
            $student->Mobile2 = $this->session->read('Student.Mobile2');
            $student->Mobile3 = $this->session->read('Student.Mobile3');
            $student->Email = $this->session->read('Student.Email');
            $student->SendDiv = $this->session->read('Student.SendDiv');
            $student->DrmCode = $this->session->read('Student.DrmCode');
            $student->SendZip = $this->session->read('Student.SendZip');
            $student->Sendprefid = $this->session->read('Student.Sendprefid');
            $student->SendCity = $this->session->read('Student.SendCity');
            $student->SendAddr1 = $this->session->read('Student.SendAddr1');
            $student->SendAddr2 = $this->session->read('Student.SendAddr2');
            $student->SendSamakata = $this->session->read('Student.SendSamakata');
            $student->SendTel1 = $this->session->read('Student.SendTel1');
            $student->SendTel2 = $this->session->read('Student.SendTel2');
            $student->SendTel3 = $this->session->read('Student.SendTel3');
            $student->Tall = $this->session->read('Student.Tall');
            $student->Weight = $this->session->read('Student.Weight');
            $student->BirthDay = $this->session->read('Student.BirthDay');
            $student->UnifrmName = $this->session->read('Student.UnifrmName');
            $student->Notes = $this->session->read('Student.Notes');
            $student->MeasDate = $this->session->read('Student.MeasDate');
			// 2020.03.02 ADD 採寸方法を追加
            $student->MeasuringMethod = $this->session->read('Student.MeasuringMethod');

            $student->UpdSts = $this->session->read('Student.UpdSts');
            $student->UpdAct = $this->session->read('Student.UpdAct');
            $studentsTable->save($student);
            //保存に成功した場合
            if ($this->Students->save($student)) {

                //メール本文文字列置き換え
                if ($current_school->EcFlg == COMMON_FLG['TRUE']) {
                    $replacement = [
                        "{受験番号：受験番号}" => "受験番号：".$student->ExaNum,
                        PHP_EOL."{会員ID：会員ID}" => ''
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{受験番号：受験番号}" => '',
                        "{会員ID：会員ID}" => "会員ID：".$student->ExaNum
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $mailTemplate->TemplateText);
                //外字
                if ($student->Gaiji == 0) {
                    $replacement = [
                        "{氏名に外字を使用しない}" => "氏名に外字を使用しない",
                        "{氏名に外字を使用する}" => ""
                    ];
                } else {
                    $replacement = [
                        "{氏名に外字を使用しない}" => "",
                        "{氏名に外字を使用する}" => "氏名に外字を使用する"
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //性別
                if ($student->Sex == 1) {
                    $replacement = [
                        "{男}" => "男",
                        "{女}" => ""
                    ];
                } else {
                    $replacement = [
                        "{男}" => "",
                        "{女}" => "女"
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //ビル・マンション名
                if ($student->Addr2) {
                    $replacement = [
                        "{ビル・マンション名：ビル・マンション名}" => "ビル・マンション名：".$student->Addr2,
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{ビル・マンション名：ビル・マンション名}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //お届け先
                if ($student->SendDiv == 0) {
                    $replacement = [
                        "{上記と同じ}" => "上記と同じ",
                        "{お届け先変更}" => ""
                    ];
                } else {
                    $replacement = [
                        "{上記と同じ}" => "",
                        "{お届け先変更}" => "お届け先変更"
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //寮選択
                if ($student->DrmCode) {
                    $replacement = [
                        "{寮選択：寮選択}" => "寮選択：".$reserv_dorm,
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{寮選択：寮選択}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //お届け先郵便番号
                if ($student->SendZip) {
                    $replacement = [
                        "{お届け先郵便番号：お届け先郵便番号}" => "お届け先郵便番号：".$student->SendZip,
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{お届け先郵便番号：お届け先郵便番号}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //お届け先都道府県
                if ($student->Sendprefid) {
                    $replacement = [
                        "{お届け先都道府県：お届け先都道府県}" => "お届け先都道府県：".$reserv_sendpref,
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{お届け先都道府県：お届け先都道府県}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //お届け先市区町村
                if ($student->SendCity) {
                    $replacement = [
                        "{お届け先市区町村：お届け先市区町村}" => "お届け先市区町村：".$student->SendCity,
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{お届け先市区町村：お届け先市区町村}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //お届け先町域番地
                if ($student->SendAddr1) {
                    $replacement = [
                        "{お届け先町域番地：お届け先町域番地}" => "お届け先町域番地：".$student->SendAddr1,
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{お届け先町域番地：お届け先町域番地}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //お届け先ビル・マンション名
                if ($student->SendAddr2) {
                    $replacement = [
                        "{お届け先ビル・マンション名：お届け先ビル・マンション名}" => "お届け先ビル・マンション名：".$student->SendAddr2,
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{お届け先ビル・マンション名：お届け先ビル・マンション名}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //お届け先様方
                if ($student->SendSamakata) {
                    $replacement = [
                        "{お届け先様方：お届け先様方}" => "お届け先様方：".$student->SendSamakata." 様方",
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{お届け先様方：お届け先様方}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //お届け先TEL
                if ($student->SendTel1) {
                    $replacement = [
                        "{お届け先TEL：お届け先TEL}" => "お届け先TEL：".$student->SendTel1."-".$student->SendTel2."-".$student->SendTel3,
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{お届け先TEL：お届け先TEL}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //体操着刺繍
                if ($student->UnifrmName) {
                    $replacement = [
                        "{体操着刺繍：体操着刺繍}" => "体操着刺繍：".$student->UnifrmName,
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{体操着刺繍：体操着刺繍}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //備考
                if ($student->Notes) {
                    $replacement = [
                        "{備考：備考}" => "備考：".$student->Notes,
                    ];
                } else {
                    $replacement = [
                        PHP_EOL."{備考：備考}" => ''
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //ログイン案内
                if ($current_school->EcFlg == COMMON_FLG['TRUE']) {


	                if ($this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
	                    $replacement = [
	                        "{ご予約時にご入力いただいた、受験番号、パスワードにて以下のＵＲＬよりログインが行えます。}" => "ご予約時にご入力いただいた、受験番号、パスワードにて以下のＵＲＬよりログインが行えます。",
	                        "\r\n"."{ご予約時にご入力いただいた、会員ID、パスワードにて以下のURLよりログインが行えます。}" => '',
							"\n"."{ご予約時にご入力いただいた、会員ID、パスワードにて以下のURLよりログインが行えます。}" => ''
	                    ];
					} else {
	                    $replacement = [
	                        "{ご予約時にご入力いただいた、受験番号、パスワードにて以下のＵＲＬよりログインが行えます。}" => "ご予約時にご入力いただいた、学年・クラス・出席番号、パスワードにて以下のＵＲＬよりログインが行えます。",
	                        "\r\n"."{ご予約時にご入力いただいた、会員ID、パスワードにて以下のURLよりログインが行えます。}" => '',
							"\n"."{ご予約時にご入力いただいた、会員ID、パスワードにて以下のURLよりログインが行えます。}" => ''
	                    ];
					}




                } else {
                    $replacement = [
                        "\r\n"."{ご予約時にご入力いただいた、受験番号、パスワードにて以下のＵＲＬよりログインが行えます。}" => '',
                        "\n"."{ご予約時にご入力いただいた、受験番号、パスワードにて以下のＵＲＬよりログインが行えます。}" => '',
                        "{ご予約時にご入力いただいた、会員ID、パスワードにて以下のURLよりログインが行えます。}" => "ご予約時にご入力いただいた、会員ID、パスワードにて以下のURLよりログインが行えます。"
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);


		        // 2020.03.02 さとえ学園の場合
		        if ($current_school->EcFlg == COMMON_FLG['TRUE']) {
					// 会場コードの取得
			        $this->receptionKey = $this->PlanDate->receptionKey();
	                if ($student->MeasuringMethod == "1") {
	                    $replacement = [
	                        "{会場コード：会場コード}" => "会場コード：".$this->receptionKey->ReceptionKey,
	                    ];
	                } else {
	                    $replacement = [
	                        PHP_EOL."{会場コード：会場コード}" => ''
	                    ];
	                }
		        //スクールスターの場合
				} else {
                    $replacement = [
                        PHP_EOL."{会場コード：会場コード}" => ''
                    ];
				}

		        $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);


				// 2020.03.03 サイズ表リンクの追加 ここから
	            if ($student->MeasuringMethod == "1") {
	                $replacement = [
	                    "{採寸の方法について：採寸の方法}" => "採寸の方法について：https://c-eiwa122s.ss-school.com/pdf/".$this->request->getQuery('SchCode') . "_" .$student->Sex . ".pdf" ,
	                ];
	            } else {
	                $replacement = [
	                    PHP_EOL."{採寸の方法について：採寸の方法}" => ''
	                ];
	            }
	            $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
				// 2020.03.03 サイズ表リンクの追加 ここまで


				// 2020.03.03 来場予定の分岐 ここから
                if ($student->MeasuringMethod == "1") {
                    $replacement = [
                        "%来場予定%" => "自宅注文" ,
                    ];
                } else {
                    $replacement = [
//2021.01.14 MOD ST Fujiwara カレンダー使用しない暫定対応
//                        "%来場予定%" => $student->AtndTime
                        "%来場予定%" => "採寸会場" ,
//2021.01.14 MOD ED Fujiwara カレンダー使用しない暫定対応
                    ];
                }
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
				// 2020.03.03 来場予定の分岐 ここまで





                $TemplateText = trim($TemplateText);

                $replacement = [
                    "%苗字%" => $student->LName,
                    "%名前%" => $student->FName,
                    "%採寸予約受付日時%" => date('Y年m月d日 H:i'),

                    "%入学年度%" => $student->EnterNendo,
                    "%科%" => $reserv_course,
                    "%フリガナ%" => $student->LNameKana." ".$student->FNameKana,
                    "%氏名%" => $student->LName." ".$student->FName,
                    "%郵便番号%" => $student->Zip,
                    "%都道府県%" => $reserv_pref,
                    "%市区町村%" => $student->City,
                    "%町域番地%" => $student->Addr1,
                    "%TEL%" => $student->Tel1."-".$student->Tel2."-".$student->Tel3,
                    "%緊急連絡先%" => $student->Mobile1."-".$student->Mobile2."-".$student->Mobile3,
                    "%メールアドレス%" => $student->Email,
                    "%身長%" => $student->Tall."cm",
                    "%体重%" => $student->Weight."kg",
                    "%生年月日%" => date('Y/m/d', strtotime($student->BirthDay)),
                    "%ログインURL%" => Router::URL('/', true)."students/login".$param
                ];
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $TemplateText);
                //メール送信
                $to = $student->Email;
                $subject = $mailTemplate->TemplateTitle;
                $body = $TemplateText;

                $email = $this->Email->sendEmail($to, $subject, $body);

                //メール送信エラー有無確認
                if ($email === TRUE) {
                    $ret = 0;
                } else {
                    $ret =1;
                }

                if ($ret == 0 || $ret == 1) {
                    //セッション削除
                    $this->session->delete('Student');
                    //リダイレクト
                    return $this->redirect(['action' => 'reservationDone',
                        'SchCode' => $this->request->getQuery('SchCode'),
                        'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                        'TransferFLG' => $this->request->getQuery('TransferFLG')
                    ]);
                }
            }
        //排他チェックエラー
        } else {
            //リダイレクト
             $this->session->write([
                'error.exclusive' => '※他ユーザにより、生徒情報が変更されています。<br>画面を開きなおしてください。<br><br>'
            ]);
            return $this->redirect(['action' => 'reservationConfirm',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }
    }

    /* 採寸予約・完了画面 */
    public function reservationDone()
    {
        // ■タイトル
        $title = PAGE_TITLE['RESERVATION_DONE'];
        $this->set(compact('title'));

		// 2020.01.30 タイトルに学校名も表示するため、学校名を画面に渡す
		$current_school = $this->School->current_school();
		$title_schname = $current_school['SchName'];

		if($current_school['UpperFLG'] == COMMON_FLG['TRUE']) {
			if ($this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
				$title_schname = $title_schname . '(' .ITEM['FRESHMAN'] .')';
			} else {
				$title_schname = $title_schname . '(' .ITEM['UPPERGRADE'] .')';
			}
		}

        $this->set(compact('title_schname'));
    }

    /* ログイン画面 */
    public function login()
    {
        // ■タイトル
        $title = PAGE_TITLE['LOGIN'];
        $this->set(compact('title'));

		// 2020.01.30 タイトルに学校名も表示するため、学校名を画面に渡す
		$current_school = $this->School->current_school();
		$title_schname = $current_school['SchName'];

		if($current_school['UpperFLG'] == COMMON_FLG['TRUE']) {
			if ($this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
				$title_schname = $title_schname . '(' .ITEM['FRESHMAN'] .')';
			} else {
				$title_schname = $title_schname . '(' .ITEM['UPPERGRADE'] .')';
			}
		}

        $this->set(compact('title_schname'));

        // ■ログイン中だった場合ログアウトしてリロード
        if (!$this->request->is('post') && $this->session->read('Auth.User')) {
            $this->session->delete('Auth.User');
            return $this->redirect([
                'action' => 'login',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }

        // ■ログインボタン押下時
        if ($this->request->is('post')) {
            // ・バリデーションチェック
            $error = false;

            // 電子購買部有無区分がありの場合
            if ($this->currentSchool->EcFlg == COMMON_FLG['TRUE'] && $this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
                // 受験番号
                if (empty($this->request->getData('ExaNum'))) {
                    $this->Flash->error('受験番号を入力してください。', ['key' => 'exanum']);
                    $error = false;
                } else if (!preg_match("/^[0-9]+$/", $this->request->getData('ExaNum'))) {
                    $this->Flash->error('半角数値で入力してください。', ['key' => 'exanum']);
                    $error = false;
                }
            }

            // 電子購買部有無区分がなしの場合
            if ($this->currentSchool->EcFlg == COMMON_FLG['FALSE'] && $this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
                // 会員ID
                if (empty($this->request->getData('ExaNum'))) {
                    $this->Flash->error('会員IDを入力してください。', ['key' => 'exanum_2']);
                    $error = true;
                } else if (!preg_match("/^[!-~]+$/", $this->request->getData('ExaNum'))) {
                    $this->Flash->error('半角英数記号で入力してください。', ['key' => 'exanum_2']);
                    $error = true;
                } else if (!preg_match("/^.{8,12}$/", $this->request->getData('ExaNum'))) {
                    $this->Flash->error('8～12文字以内で入力してください。', ['key' => 'exanum_2']);
                    $error = true;
                }
            }

            // 高学年の場合
            if ($this->UpperGradeFLG == UPPERGRADE_PRM['UPPER']) {
                // 学籍番号
                if (empty($this->request->getData('ExaNum'))) {
                    //$this->Flash->error('学籍番号または受験番号を入力してください。', ['key' => 'stuno']);
                    $this->Flash->error('学年・クラス・出席番号を入力してください。', ['key' => 'stuno']);
                    $error = true;
                } else if (!preg_match("/^[a-zA-Z0-9]+$/", $this->request->getData('ExaNum'))) {
                    $this->Flash->error('半角英数字で入力してください。', ['key' => 'stuno']);
                    $error = true;
                }
            }

            // パスワード
            if (empty($this->request->getData('password'))) {
                $this->Flash->error('パスワードを入力してください。', ['key' => 'password']);
                $error = true;
            } else if (!preg_match("/^[!-~]+$/", $this->request->getData('password'))) {
                $this->Flash->error('半角英数記号で入力してください。', ['key' => 'password']);
                $error = true;
            } else if (!preg_match("/^.{8,12}$/", $this->request->getData('password'))) {
                $this->Flash->error('8～12文字以内で入力してください。', ['key' => 'password']);
                $error = true;
            }

            // バリデーションエラーが一つでもあれば処理中止
            if ($error == true) {
                return;
            }

            // ・ログイン処理
            // 電子購買部有無区分がありの場合
            if ($this->currentSchool->EcFlg == COMMON_FLG['TRUE'] && $this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
                // ログイン生徒取得
                $loginStudent = $this->Login->loginSatoe();
                // 該当生徒がいなかった場合
                if (!$loginStudent) {
                    $this->Flash->error(MSG['MSG_COMMON_0008'], ['key' => 'password']);
                    $this->Flash->error(ITEM['SCH_GRADE'].'または'.ITEM['EXANUM'].'または'.ITEM['PASSWORD'].MSG['MSG_COMMON_0008_1'], ['key' => 'password']);
                    return;
                }
                // リダイレクト先設定
                $controller = LOGIN_DIV['ORDERS'];
                $action = LOGIN_DIV['PURCHASE_LIST'];
            }

            // 電子購買部有無区分がなしの場合
            if ($this->currentSchool->EcFlg == COMMON_FLG['FALSE'] && $this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
                // ログイン生徒取得
                $loginStudent = $this->Login->loginSchoolstar();
                // 該当生徒がいなかった場合
                if (!$loginStudent) {
                    $this->Flash->error(MSG['MSG_COMMON_0008'], ['key' => 'password']);
                    $this->Flash->error(ITEM['MEMBER_ID'].'または'.ITEM['PASSWORD'].MSG['MSG_COMMON_0008_1'], ['key' => 'password']);
                    return;
                }
                // リダイレクト先設定
                $controller = LOGIN_DIV['STUDENTS'];
                $action = LOGIN_DIV['RESERVATION'];
            }

            // 高学年の場合
            if ($this->UpperGradeFLG == UPPERGRADE_PRM['UPPER']) {
                // ・ログイン生徒取得処理
                // 受験番号で一致しなかった場合
                if (!$this->nendoCheck) {
                    // 学籍番号で一致しなかった場合
                    if (!$this->nendoCheckUpper) {
                        $this->Flash->error(MSG['MSG_COMMON_0008'], ['key' => 'password']);
                        //$this->Flash->error(ITEM['STU_NO']."または".ITEM['EXANUM']."、または".ITEM['PASSWORD'].MSG['MSG_COMMON_0008_1'], ['key' => 'password']);
                        $this->Flash->error(ITEM['EXANUM_UP']."または".ITEM['PASSWORD'].MSG['MSG_COMMON_0008_1'], ['key' => 'password']);
                        return;
                    }
                }
                 // ログイン生徒情報取得
                $loginStudent = $this->Login->loginUpperGrade();
                // 該当生徒がいなかった場合
                if (!$loginStudent) {
                    $this->Flash->error(MSG['MSG_COMMON_0008'], ['key' => 'password']);
                    //$this->Flash->error(ITEM['STU_NO']."または".ITEM['EXANUM']."、または".ITEM['PASSWORD'].MSG['MSG_COMMON_0008_1'], ['key' => 'password']);
                    $this->Flash->error(ITEM['EXANUM_UP']."または".ITEM['PASSWORD'].MSG['MSG_COMMON_0008_1'], ['key' => 'password']);
                    return;
                }
                // リダイレクト先設定
                $controller = LOGIN_DIV['ORDERS'];
                $action = LOGIN_DIV['PURCHASE_LIST'];
            }

            // ログインユーザーをセット
            $this->Auth->setUser($loginStudent);

            // フラグ初期値
            $upperGradePrm = DIV_COMMON['OFF'];
            $transferPrm = DIV_COMMON['OFF'];
            // ログイン生徒の高学年・転入生チェック
            // ログイン生徒・高学年確認
            $studentUpperGrade = $this->Student->studentUpperGrade();
            // 転入生フラグ = 1
            if ($this->session->read('Auth.User.TransferFLG') == COMMON_FLG['TRUE'] && $studentUpperGrade == false) {
                $upperGradePrm = DIV_COMMON['OFF'];
                $transferPrm = DIV_COMMON['ON'];
            }
            // 高学年フラグ = 1
            if ($this->session->read('Auth.User.TransferFLG') == COMMON_FLG['FALSE'] && $studentUpperGrade == true) {
                $upperGradePrm = DIV_COMMON['ON'];
                $transferPrm = DIV_COMMON['OFF'];
            }
            // 転入生フラグ =1 && 高学年フラグ = 1
            if ($this->session->read('Auth.User.TransferFLG') == COMMON_FLG['TRUE'] && $studentUpperGrade == true) {
                $upperGradePrm = DIV_COMMON['ON'];
                $transferPrm = DIV_COMMON['ON'];
            }

            // リダイレクト
            return $this->redirect([
                'controller' => $controller,
                'action' => $action,
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $upperGradePrm,
                'TransferFLG' => $transferPrm
            ]);
        }
    }

    /* 採寸予約・カレンダー画面 */
    public function calender()
    {
        // タイトル
        $title = PAGE_TITLE['CALENDER'];
        $this->set(compact('title'));

        // 入学年度のセッションが空だった場合
        if (is_null($this->session->read('Student.EnterNendo'))) {

			// セションが空の場合、予約画面へリダイレクトするように修正
            //$startTime = null;
            //$this->set(compact('startTime'));
            //$endTime = null;
            //$this->set(compact('endTime'));
            //return;

            //リダイレクト
            return $this->redirect(['action' => 'reservation',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }

        // ■戻るボタン押下時
        if ($this->request->getData('backBtn') == 1) {
            //リダイレクト
            return $this->redirect(['action' => 'reservation',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }

//2019.12.03
		$spSchoolFlg = COMMON_FLG['FALSE'];

		$schCode = $this->request->getQuery('SchCode');
		if ( $schCode >= SCHCODE_SP['CODE'] ){
			$current_school = $this->School->current_school();
			$EcFlg = $current_school->EcFlg;
			if ( $EcFlg == COMMON_FLG['FALSE'] ){
    			$spSchoolFlg = COMMON_FLG['TRUE'];
    		}
    	}

        //新入生の場合
        if ($this->session->read('Student.EnterNendo') == $this->year && $this->UpperGradeFLG == COMMON_FLG['FALSE']) {
            //検索ボタン押下時
            if ($this->request->is('post')) {
                //検索日時フォーマット
                $search = $this->request->getData('date')['year']."-".$this->request->getData('date')['month']."-".$this->request->getData('date')['day'];
                //バリデーションエラー無し
                if ($search >= date('Y-m-d')) {
                    //検索日時をセッションに保存
                    $this->session->write('Student.search', $search);
                    //検索日ページ数
                    $planDatesSearchNew = $this->PlanDate->planDatesSearchNew();
                    //リダイレクト
                    return $this->redirect(['action' => 'calender',
                        'SchCode' => $this->request->getQuery('SchCode'),
                        'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                        'TransferFLG' => $this->request->getQuery('TransferFLG'),
                        'ReseveType' => $this->request->getQuery('ReseveType'),
                        'TransferFLG' => $this->request->getQuery('TransferFLG'),
                        'page' => $planDatesSearchNew
                    ]);
                //バリデーションエラー有り
                } else {
                    //受渡(採寸予定日)
                    if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
                    	$planDates = $this->Student->planDatesNew_sp();		//スクールスターの場合。
                    } else {
                    	$planDates = $this->Student->planDatesNew();
                    }
                    $planDates = $this->paginate($planDates); 
                    $this->set(compact('planDates'));
                    //受渡(開始時間)
                    if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
                    	$startTimes = $this->Student->startTimesNew_sp();	//スクールスターの場合。
                    } else {
                    	$startTimes = $this->Student->startTimesNew();
                    }
                    //受渡(採寸予定日一括)
                    if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
                    	$measures = $this->Student->measures_sp();			//スクールスターの場合。
                    } else {
                    	$measures = $this->Student->measures();
                    }
                    $this->set(compact('measures'));
                    $measuresArray = $measures->toArray();
                    $this->set(compact('measuresArray'));
                    //データが空だったら
                    if ($planDates->isEmpty()) {
                        $startTime = null;
                        $this->set(compact('startTime'));
                        $endTime = null;
                        $this->set(compact('endTime'));
                    } else {
                        //受渡(一番早い開始時間取得)
                        $startTimesArray = $startTimes->toArray();
                        $startTime = min($startTimesArray);
                        $this->set(compact('startTime'));
                        //受渡(一番遅い開始時間取得)
                        $endTime = max($startTimesArray);
                        $this->set(compact('endTime'));
                    }
                    //エラーメッセージ
                    $this->Flash->error('本日以降の日付を指定してください。', ['key' => 'date']);
                }
            //検索無し
            } else {
                //受渡(採寸予定日)
                if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
                	$planDates = $this->Student->planDatesNew_sp();		//スクールスターの場合。
                } else {
                	$planDates = $this->Student->planDatesNew();
                }
                $planDates = $this->paginate($planDates); 
                
                $this->set(compact('planDates'));
                //受渡(開始時間)
                if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
                	$startTimes = $this->Student->startTimesNew_sp();	//スクールスターの場合。
                } else {
                	$startTimes = $this->Student->startTimesNew();
                }
                //受渡(採寸予定日一括)
                if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
                	$measures = $this->Student->measures_sp();			//スクールスターの場合。
                } else {
                	$measures = $this->Student->measures();
                }
                $this->set(compact('measures'));
                $measuresArray = $measures->toArray();
                $this->set(compact('measuresArray'));
                //データが空だったら
                if ($planDates->isEmpty()) {
                    $startTime = null;
                    $this->set(compact('startTime'));
                    $endTime = null;
                    $this->set(compact('endTime'));
                } else {
                    //受渡(一番早い開始時間取得)
                    $startTimesArray = $startTimes->toArray();

                    $startTime = min($startTimesArray);
                    $this->set(compact('startTime'));
                    //受渡(一番遅い開始時間取得)
                    $endTime = max($startTimesArray);
                    $this->set(compact('endTime'));
                }
            }
        //新入生以外
        } else {
            //検索有り
            if ($this->request->is('post')) {
                //検索日時フォーマット
                $search = $this->request->getData('date')['year']."-".$this->request->getData('date')['month']."-".$this->request->getData('date')['day'];
                //バリデーションエラー無し
                if ($search >= date('Y-m-d')) {
                    //検索日時をセッションに保存
                    $this->session->write('Student.search', $search);
                    //検索日ページ数
                    $planDatesSearch = $this->PlanDate->planDatesSearch();
                    //リダイレクト
                    return $this->redirect(['action' => 'calender',
                        'SchCode' => $this->request->getQuery('SchCode'),
                        'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                        'TransferFLG' => $this->request->getQuery('TransferFLG'),
                        'page' => $planDatesSearch
                    ]);
                //バリデーションエラー有り
                } else {
                    //受渡(採寸予定日)
                    if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
	                	$planDates = $this->Student->planDates_sp();	//スクールスターの場合。
	                } else {
	                	$planDates = $this->Student->planDates();
	                }
                    $planDates = $this->paginate($planDates); 
                    $this->set(compact('planDates'));
                    //受渡(開始時間)
                    if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
	                	$startTimes = $this->Student->startTimes_sp();	//スクールスターの場合。
	                } else {
	                	$startTimes = $this->Student->startTimes();
	                }
                    //受渡(採寸予定日一括)
                    if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
                		$measures = $this->Student->measures_sp();		//スクールスターの場合。
	                } else {
	                	$measures = $this->Student->measures();
	                }
                    $this->set(compact('measures'));
                    $measuresArray = $measures->toArray();
                    $this->set(compact('measuresArray'));
                    //データが空だったら
                    if ($planDates->isEmpty()) {
                        $startTime = null;
                        $this->set(compact('startTime'));
                        $endTime = null;
                        $this->set(compact('endTime'));
                    } else {
                        //受渡(一番早い開始時間取得/検索)
                        $startTimesArray = $startTimes->toArray();
                        $this->set(compact('startTimesArray'));
                        $startTime = min($startTimesArray);
                        $this->set(compact('startTime'));
                        //受渡(一番遅い開始時間取得/検索)
                        $endTime = max($startTimesArray);
                        $this->set(compact('endTime'));
                    }
                    //エラーメッセージ
                    $this->Flash->error('本日以降の日付を指定してください。', ['key' => 'date']);
                }
            //検索無し
            } else {
                //受渡(採寸予定日)
                if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
                	$planDates = $this->Student->planDates_sp();	//スクールスターの場合。
                } else {
                	$planDates = $this->Student->planDates();
                }
                $planDates = $this->paginate($planDates); 
                $this->set(compact('planDates'));
                //受渡(開始時間)
                if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
                	$startTimes = $this->Student->startTimes_sp();	//スクールスターの場合。
                } else {
                	$startTimes = $this->Student->startTimes();
                }
                //受渡(採寸予定日一括)
                if ( $spSchoolFlg == COMMON_FLG['TRUE'] ){
                	$measures = $this->Student->measures_sp();		//スクールスターの場合。
                } else {
                	$measures = $this->Student->measures();
                }
                $this->set(compact('measures'));
                $measuresArray = $measures->toArray();
                $this->set(compact('measuresArray'));
                //データが空だったら
                if ($planDates->isEmpty()) {
                    $startTime = null;
                    $this->set(compact('startTime'));
                    $endTime = null;
                    $this->set(compact('endTime'));
                } else {
                    //受渡(一番早い開始時間取得/検索)
                    $startTimesArray = $startTimes->toArray();
                    $this->set(compact('startTimesArray'));
                    $startTime = min($startTimesArray);
                    $this->set(compact('startTime'));
                    //受渡(一番遅い開始時間取得/検索)
                    $endTime = max($startTimesArray);
                    $this->set(compact('endTime'));
                }
            }
        }

        //採寸予定日7日分取得(新入生)
        if ($this->session->read('Student.EnterNendo') == $this->year && $this->UpperGradeFLG == COMMON_FLG['FALSE']) {
            $num = 1;
            foreach ($planDates as $planDate):
            	if ( $num >= 8 ){
            		break;
            	}
            	$date    = 'date'.$num;
				$dateFlg = 'date'.$num.'FLG';
                ${$date} = $planDate->PlanDate;
                $this->set(compact( $date ));
                ${$dateFlg} = $planDate->ReserveFLG;
                $this->set(compact( $dateFlg ));
                $num++;
            endforeach;
            
        //採寸予定日7日分取得(通常)
        } else {
            $num = 1;
            foreach ($planDates as $planDate):
                if ( $num >= 8 ){
            		break;
            	}
                $date    = 'date'.$num;
				$dateFlg = 'date'.$num.'FLG';
                ${$date} = $planDate->PlanDate;
                $this->set(compact( $date ));
                ${$dateFlg} = $planDate->ReserveFLG;
                $this->set(compact( $dateFlg ));
                $num++;
            endforeach;
    	}
    }

    /* 採寸日セッション保存 */
    public function planDateSave()
    {
        if($this->request->is('get')) {
            $AtndTime = date('Y年m月d日 H:i', strtotime($this->request->getQuery('TimeFrame_ST')));
            $MeasDate = date('Y-m-d H:i:s', strtotime($this->request->getQuery('TimeFrame_ST')));
            $this->session->write('Student.MeasDate', $MeasDate);
            $this->session->write('Student.AtndTime', $AtndTime." ".$this->request->getQuery('AtndTime'));

            return $this->redirect(['action' => 'reservation',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }
    }

    /* パスワード変更 */
    public function passwordChange()
    {
        // ■タイトル
        $title = PAGE_TITLE['PASSWORD_CHANGE'];
        $this->set(compact('title'));

        // ■セッションが無効になっている場合、ログイン画面へ遷移
        if ($this->Common->checkSession() == false) {
            $this->redirect([
                'controller' => 'Students',
                'action' => 'login',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }

        // ■確定ボタン押下
        if ($this->request->is('post')) {
            // ・ログイン生徒情報を最新の状態にする
            $student = $this->Common->reloadStudent();
            $this->Auth->setUser($student);

            // ・バリデーションチェック
            $formEntity = new PasswordForm();
            if (!$formEntity->execute($this->request->getData())) {
                $this->set('formEntity', $formEntity );
                return;
            }

            // ・パスワード(変更前)存在チェック
            // ログイン生徒の現在のパスワード
            $passwordNow = $this->session->read('Auth.User.password');
            // パスワード(変更前)入力値
            $passwordBefore = $this->request->getData('password');
            // ログイン生徒のソルトキー取得
            $salt = $this->session->read('Auth.User.salt');
            // パスワード(変更前)入力値を暗号化
            $passwordBefore_hash = hash_hmac('sha256', $passwordBefore.":".AUTH_MAGIC, $salt);
            // 存在チェック
            if ($passwordNow != $passwordBefore_hash) {
                $this->Flash->error($this->MSG_item['passwordBefore'].$this->MSG['MSG_COMMON_0012'], ['key' => 'password']);
                return;
            }

            // ・排他チェック
            // 画面オープン時の更新日時
            $UpdTimestampBefore = $this->session->read('Auth.User.UpdTimestamp');
            // 確定ボタン押下時の更新日時
            $UpdTimestampAfter = $this->session->read('Auth.User.UpdTimestamp');
            // 排他チェック
            if ($UpdTimestampBefore != $UpdTimestampAfter) {
                $this->Flash->error($this->MSG['MSG_DB_0001'].$this->MSG_item['student'].$this->MSG['MSG_DB_0001_1'], ['key' => 'exclusive']);
                $this->Flash->error($this->MSG['MSG_DB_0001_2'], ['key' => 'exclusive2']);
                return;
            }

            // ・パスワード変更処理
            // パスワード(変更後)の入力値
            $passwordChange = $this->request->getData('password_change');
            // パスワード(変更後)の入力値を暗号化
            $passwordChange_hash = hash_hmac('sha256', $passwordChange.":".AUTH_MAGIC, $salt);
            // ログイン生徒のパスワードを更新
            $student->password = $passwordChange_hash;
            $student->UpdSts = 2;
            $student->UpdAct = $student->ExaNum;
            $this->Students->save($student);

            //リダイレクト
            return $this->redirect([
                'action' => 'passwordChangeDone',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }
    }

    /* パスワード変更完了 */
    public function passwordChangeDone()
    {
        // タイトル
        $title = PAGE_TITLE['PASSWORD_CHANGE_DONE'];
        $this->set(compact('title'));
    }

    /* パスワード再発行 */
    public function passwordRemind()
    {
        // タイトル
        $title = PAGE_TITLE['PASSWORD_REM'];
        $this->set(compact('title'));

		// 2020.01.30 タイトルに学校名も表示するため、学校名を画面に渡す
		$current_school = $this->School->current_school();
		$title_schname = $current_school['SchName'];

		if($current_school['UpperFLG'] == COMMON_FLG['TRUE']) {
			if ($this->UpperGradeFLG == UPPERGRADE_PRM['OTHER']) {
				$title_schname = $title_schname . '(' .ITEM['FRESHMAN'] .')';
			} else {
				$title_schname = $title_schname . '(' .ITEM['UPPERGRADE'] .')';
			}
		}

        $this->set(compact('title_schname'));

        // ■戻るボタン押下時
        if ($this->request->getData('backBtn') == 1) {
            //リダイレクト
            return $this->redirect([
                'action' => 'login',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }

        // ■送信ボタン押下時
        if ($this->request->is('post')) {
            // ・各フォームバリデーションチェック
            $formEntity = new PasswordForm();
            if (!$formEntity->execute($this->request->getData())) {
                $this->set('formEntity', $formEntity );
                return;
            }

            //存在チェック(佐藤栄学園)
            if ($this->currentSchool->EcFlg == COMMON_FLG['TRUE'] && $this->UpperGradeFLG == COMMON_FLG['FALSE']) {
                $student = $this->Password->existenceSatoe();
                if (empty($student)) {
                    $this->Flash->error($this->MSG['MSG_DB_0002'].$this->MSG_item['student'].$this->MSG['MSG_DB_0002_1'], ['key' => 'existence']);
                } else {
                    //ランダムパスワード暗号化
                    $randomPassword_hash = hash_hmac('sha256', $this->randomPassword.":".AUTH_MAGIC, $student->salt);
                    //パスワード更新
                    $student = $this->Students->get($student->Id);
                    $student->password = $randomPassword_hash;
                    $student->UpdSts = 2;
                    $student->UpdAct = $student->ExaNum;
                    $this->Students->save($student);
                }
            }

            //存在チェック(スクールスター)
            if ($this->currentSchool->EcFlg == COMMON_FLG['FALSE']) {
                $student = $this->Password->existenceSchoolstar();
                if (empty($student)) {
                    $this->Flash->error($this->MSG['MSG_DB_0002'].$this->MSG_item['student'].$this->MSG['MSG_DB_0002_1'], ['key' => 'existence']);
                } else {
                    //ランダムパスワード暗号化
                    $randomPassword_hash = hash_hmac('sha256', $this->randomPassword.":".AUTH_MAGIC, $student->salt);
                    //パスワード更新
                    $student = $this->Students->get($student->Id);
                    $student->password = $randomPassword_hash;
                    $student->UpdSts = 2;
                    $student->UpdAct = $student->ExaNum;
                    $this->Students->save($student);
                }
            }

            //存在チェック(小学校高学年)
            if ($this->UpperGradeFLG == COMMON_FLG['TRUE']) {
                $student = $this->Password->existenceUpperGrade();
                if (empty($student)) {
                    $this->Flash->error($this->MSG['MSG_DB_0002'].$this->MSG_item['student'].$this->MSG['MSG_DB_0002_1'], ['key' => 'existence']);
                } else {
                    //ランダムパスワード暗号化
                    $randomPassword_hash = hash_hmac('sha256', $this->randomPassword.":".AUTH_MAGIC, $student->salt);
                    //パスワード更新
                    $student = $this->Students->get($student->Id);
                    $student->password = $randomPassword_hash;
                    $student->UpdSts = 2;
                    $student->UpdAct = $student->ExaNum;
                    $this->Students->save($student);
                }
            }

            //メール本文文字列置き換え
            if (!empty($student)) {
                $replacement = [
                    "%苗字%" => $student->LName,
                    "%名前%" => $student->FName,
                    "%パスワード再発行受付日時%" => date('Y年m月d日 H:i'),
                    "%新パスワード%" => $this->randomPassword,
                    "%ログインURL%" => Router::URL('/', true)."students/login".$this->param
                ];
                $TemplateText = str_replace(array_keys($replacement), array_values($replacement), $this->mailTemplate->TemplateText);

                //メール送信
                $to = $student->Email;
                $subject = $this->mailTemplate->TemplateTitle;
                $body = $TemplateText;

                $email = $this->Email->sendEmail($to, $subject, $body);

                //メール送信エラー有無確認
                if ($email === TRUE) {
                    $ret = 0;
                } else {
                    $ret =1;
                }

                //リダイレクト
                if ($ret == 0 || $ret == 1) {
                    return $this->redirect(['action' => 'passwordRemindDone',
                        'SchCode' => $this->request->getQuery('SchCode'),
                        'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                        'TransferFLG' => $this->request->getQuery('TransferFLG'),
                    ]);
                }
            }
        }
    }

    /* パスワード再発行完了 */
    public function passwordRemindDone()
    {
        //タイトル
        $title = PAGE_TITLE['PASSWORD_REM_DONE'];
        $this->set(compact('title'));
    }

    /* ナビメニューから採寸予約画面への遷移時、セッション保持確認 */
    public function chkSession()
    {
        // 採寸予約時のセッションを保持していたら削除
        if ($this->session->check('Student')) {
            $this->session->delete('Student');
        }

        // リダイレクト
        return $this->redirect(['action' => 'reservation',
            'SchCode' => $this->request->getQuery('SchCode'),
            'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
            'TransferFLG' => $this->request->getQuery('TransferFLG'),
        ]);
    }

}