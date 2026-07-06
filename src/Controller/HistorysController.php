<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\Event;

class HistorysController extends AppController
{
    /* 共通処理 */
    public function beforeFilter(Event $event)
    {
        // ■viewへ受渡
        // ログイン生徒の変更履歴取得
        $history = $this->History->history(); 
        $this->set(compact('history'));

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

        //作成したコードが変化していないか確認する処理
        // if(empty(AppController::$studentAuthCode))
        // {
        //     AppController::$studentAuthCode = $this->GetStudentAuthCode();
        // }
        // else
        // {
        // ページの遷移時毎に保持してる変数が変化していないか調べる
        //     $nowAuthCode = (string)$this->loginStudent->SchCode . (string)$this->loginStudent->EnterNendo . (string)$this->loginStudent->ExaNum;
        //     if(AppController::$studentAuthCode != $nowAuthCode)
        //     {
        //         $this->redirect([
        //             'controller' => 'Students',
        //             'action' => 'login',
        //             'SchCode' => $this->request->getQuery('SchCode'),
        //             'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
        //             'TransferFLG' => $this->request->getQuery('TransferFLG')
        //         ]);
        //     }
        // }
    }

    /* 変更履歴 */
    public function history()
    {
        // ■タイトル
        $title = PAGE_TITLE['HISTORY'];
        $this->set(compact('title'));
    }

}