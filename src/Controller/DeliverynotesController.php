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

class DeliverynotesController extends AppController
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
        // ランダムパスワード発行
        $this->randomPassword = $this->Password->randomPassword();
        //パスワード再発行メールテンプレート
        $this->mailTemplate = $this->Email->passwordRemind();
        $this->set('year', $this->year);
        // 各種パラメータ取得
        $this->param = $this->Common->param();
        // 遷移元URL取得
        $this->referer = $this->referer();
        // 採寸予約・確認画面のURL取得
        $this->reservConfUrl = Router::URL([
            'controller' => 'Deliverynotes',
            'action' => 'deliveryListConfirm',
        ], true);
    }

    /* 採寸予約・入力 */
    public function deliveryList()
    {
        // ■タイトル
        $title = PAGE_TITLE['DELIVERYNOTE'];
        $this->set(compact('title'));

        $deliverylist = $this->Deliverynote->deliverynote_ALL(); 
        $this->set(compact('deliverylist'));

        $login_student = $this->Student->login_student();
        $this->session->write('Student.CrsCode', $login_student->CrsCode);
        //学科名
        $coursename = $this->Student->reserv_course();
        $this->set(compact('coursename'));


        // ■遷移元確認処理
        $chkReferer = false;
        // 遷移元が採寸予約・確認画面の場合
        if (strpos($this->referer, $this->reservConfUrl) !== false) {
            $chkReferer = true;
        }
        // 遷移元が上記2つ以外の場合、セッションを削除する
        if ($chkReferer == false) {
            $this->session->delete('Student');
        }
    }

    /* ログイン画面 */
    public function login()
    {
        // ■タイトル
        $title = PAGE_TITLE['LOGIN'];
        $this->set(compact('title'));

        // ■ログイン中だった場合ログアウトしてリロード
        if (!$this->request->is('post') && $this->session->read('Auth.User')) {
            $this->session->delete('Auth.User');
            return $this->redirect([
                'action' => 'login',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG'),
                'OrderId' => $this->request->getQuery('OrderId')
            ]);
        }

		// 該当ピッキングIDをセッションに退避
        //$this->session->write('DeliPicId', $this->request->getQuery('DeliPicId'));

        //$this->session->write('Student.Id', $this->session->read('Auth.User.Id'));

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
                    $this->Flash->error('学籍番号または受験番号を入力してください。', ['key' => 'stuno']);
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
                $controller = LOGIN_DIV['DELIVERYNOTES'];
                $action = LOGIN_DIV['DELIVERY_LIST'];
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
                $controller = LOGIN_DIV['DELIVERYNOTES'];
                $action = LOGIN_DIV['DELIVERY_LIST'];
            }

            // 高学年の場合
            if ($this->UpperGradeFLG == UPPERGRADE_PRM['UPPER']) {
                // ・ログイン生徒取得処理
                // 受験番号で一致しなかった場合
                if (!$this->nendoCheck) {
                    // 学籍番号で一致しなかった場合
                    if (!$this->nendoCheckUpper) {
                        $this->Flash->error(MSG['MSG_COMMON_0008'], ['key' => 'password']);
                        $this->Flash->error(ITEM['STU_NO']."または".ITEM['EXANUM']."、または".ITEM['PASSWORD'].MSG['MSG_COMMON_0008_1'], ['key' => 'password']);
                        return;
                    }
                }
                 // ログイン生徒情報取得
                $loginStudent = $this->Login->loginUpperGrade();
                // 該当生徒がいなかった場合
                if (!$loginStudent) {
                    $this->Flash->error(MSG['MSG_COMMON_0008'], ['key' => 'password']);
                    $this->Flash->error(ITEM['STU_NO']."または".ITEM['EXANUM']."、または".ITEM['PASSWORD'].MSG['MSG_COMMON_0008_1'], ['key' => 'password']);
                    return;
                }
                // リダイレクト先設定
                $controller = LOGIN_DIV['DELIVERYNOTES'];
                $action = LOGIN_DIV['DELIVERY_LIST'];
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
                'TransferFLG' => $transferPrm,
                'OrderId' => $this->request->getQuery('OrderId'),
            ]);
        }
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

            $this->Students = TableRegistry::get('Students');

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

}