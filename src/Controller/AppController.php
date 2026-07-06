<?php
namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\Event;

class AppController extends Controller
{
    /* 初期処理 */
    public function initialize()
    {
        parent::initialize();

        // ■コンポーネント読込
        $this->loadComponent('RequestHandler', [
            'enableBeforeRedirect' => false,
        ]);
        $this->loadComponent('Flash');
        $this->loadComponent('Common');
        $this->loadComponent('Login');
        $this->loadComponent('School');
        $this->loadComponent('Student');
        $this->loadComponent('PlanDate');
        $this->loadComponent('Order');
        $this->loadComponent('Password');
        $this->loadComponent('History');
        $this->loadComponent('Deliverynote');
        $this->loadComponent('Email');
        // ・ログイン設定
        $this->loadComponent('Auth', [
            // ログインを扱うアクション
            'loginAction' => [
//                'controller' => 'Students',
//                'action' => 'login',
                'controller' => 'Schools',
                'action' => 'indexSchoolstar',
            ],
            // ログアウト時のリダイレクト
            'logoutRedirect' => [
                'controller' => 'Students',
                'action' => 'login',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ],
            // 未ログイン時にログインページを開いた場合のメッセージ
            'authError' => false,
            // ログイン時の認証項目
            'authenticate' => [
                'Form' => [
                    'userModel' => 'Students',
                    'fields' => ['username' => 'ExaNum', 'password' => 'password'],
                    'subFields' => ['StuNo'],
                    'scope' => ['SchCode' => $this->request->getQuery('SchCode')],
                    'passwordHasher' => ['className' => 'Legacy']
                ]
            ]
        ]);

        // ■共通変数
        // エラーメッセージリスト
        $this->MSG = $this->Common->MSG();
        // エラーメッセージ可変項目リスト
        $this->MSG_item = $this->Common->MSG_item();
        // ・セッション
        $this->session = $this->request->getSession();
        $this->set('session', $this->session);
        // 高学年パラメータ
        $this->UpperGradeFLG = $this->School->UpperGradeFLG();
        $this->set('UpperGradeFLG', $this->UpperGradeFLG);
        // 転入生パラメータ
        $this->TransferFLG = $this->School->TransferFLG(); 
        $this->set('TransferFLG', $this->TransferFLG);
        // 選択中の学校
        $this->currentSchool = $this->School->current_school();
        $this->set('current_school', $this->currentSchool);
        // ログイン中の生徒
        $this->loginStudent = $this->Student->login_student();
        $this->set('login_student', $this->loginStudent);
    }

    // セッションが変更されていないか確認するために
    // 学校コード　+　入学年度　+　受験番号で一意なコードを作成する処理
    // static public $studentAuthCode;
    // public function GetStudentAuthCode():string
    // {
    //     if($this->loginStudent->SchCode != null)
    //     {
    //         $schCode = (string)$this->loginStudent->SchCode;
    //         $enterNendo = (string)$this->loginStudent->EnterNendo;
    //         $exaNum = (string)$this->loginStudent->ExaNum;
            
    //         return $schCode . $enterNendo . $exaNum;
    //     }
    //     else
    //     {
    //         return "";
    //     }
    // }
}
