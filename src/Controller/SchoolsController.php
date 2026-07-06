<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\Event;

class SchoolsController extends AppController
{
    /* 共通処理 */
    public function beforeFilter(Event $event)
    {
        // ■未ログイン時、全てのページへアクセスを許可
        $this->Auth->allow();

        // ■変数
        // 学校ファイル配列
        $school_file = $this->School->school_files();
        $this->set(compact('school_file'));
        // 学校ファイル配列(高学年)
        $school_file_upper = $this->School->school_files_upper();
        $this->set(compact('school_file_upper'));
        // 学校ファイル
        $file = $this->School->files();
        $this->set(compact('file'));
        // お問い合わせ先
        $note = $this->School->contact_notes();
        $this->set(compact('note'));
    }

    /* 学校選択(佐藤栄学園) */
    public function index()
    {
        // ■電子購買部有無区分ありの学校一覧取得
        $schools = $this->Schools->find()
            ->where(['EcFlg' => COMMON_FLG['TRUE']])
	        ->where(['UpdSts !=' => DIV_UPD['DELETE']])
            ->order(['DispOdr' => 'ASC']);
        $this->set(compact('schools'));
    }

    /* 学校選択(佐藤栄学園) */
    public function indexSatoe()
    {
        // ■電子購買部有無区分ありの学校一覧取得
        $schools = $this->Schools->find()
            ->where(['EcFlg' => COMMON_FLG['TRUE']])
	        ->where(['UpdSts !=' => DIV_UPD['DELETE']])
            ->order(['DispOdr' => 'ASC']);
        $this->set(compact('schools'));
    }

    /* 学校選択(スクールスター) */
    public function indexSchoolstar()
    {
        // ■電子購買部有無区分なしの学校一覧取得
        $schools = $this->Schools->find()
            ->where(['EcFlg' => COMMON_FLG['FALSE']])
	        ->where(['UpdSts !=' => DIV_UPD['DELETE']])
            ->order(['DispOdr' => 'ASC']);
        $this->set(compact('schools'));
    }

    /* メニュー */
    public function menu($id = null)
    {

		// 2021年度専用の特殊対応
		if($this->request->getQuery('SchCode') == '0828')
		{
		    // ・リダイレクト
		    return $this->redirect(['action' => 'menu',
		        'SchCode' => '122',
		        'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
		        'TransferFLG' => $this->request->getQuery('TransferFLG')
		    ]);
		}

        // ■タイトル
        $title = PAGE_TITLE['MENU'];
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



        // ■画面オープン時、ログイン中だった場合ログアウト
        if ($this->session->read('Auth.User')) {
            $this->session->delete('Auth.User');
        }
    }

    /* ログイン中にメニュー画面まで戻ってきた場合ログアウトする */
    public function chkLogOut()
    {
        // ■ログイン中だった場合ログアウト
        if ($this->session->read('Auth.User')) {
            $this->session->delete('Auth.User');
        }

        // ■リダイレクト
        // 採寸予約画面
        if ($this->request->getQuery('Div') == MENU_DIV['RESERV']){
            return $this->redirect([
                'controller' => 'Students',
                'action' => 'reservation',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }
        // ログイン画面
        if ($this->request->getQuery('Div') == MENU_DIV['LOGIN']){
            return $this->redirect([
                'controller' => 'Students',
                'action' => 'login',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }
    }

}