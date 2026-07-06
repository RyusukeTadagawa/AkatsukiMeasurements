<?php
namespace App\Controller\Component;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;
use Cake\Core\Configure;

class CommonComponent extends Component {

        /*エラーメッセージリスト*/
    public function MSG() {
        $MSG = Configure::read('MSG');
        return $MSG;
    }

    /*エラーメッセージ可変項目リスト*/
    public function MSG_item() {
        $MSG_item = Configure::read('MSG_item');
        return $MSG_item;
    }

    /*各種パラメータ取得*/
    public function param() {
        $SchCode = $this->request->getQuery('SchCode');
        $UpperGradeFLG = $this->request->getQuery('UpperGradeFLG');
        $TransferFLG = $this->request->getQuery('TransferFLG');

        $param = "?SchCode=".$SchCode."&UpperGradeFLG=".$UpperGradeFLG."&TransferFLG=".$TransferFLG;
        return $param;
    }

    /* 生徒情報から各種パラメータを取得 */
    public function getPrmFromStu($schCode, $upperFlg, $transFlg) {
        $param = "?SchCode=".$schCode."&UpperGradeFLG=".$upperFlg."&TransferFLG=".$transFlg;
        return $param;
    }

    /* セッションが無効になっているかチェック */
    public function checkSession()
    {
        if ($this->request->getSession()->check("Auth.User")) {
            return true;
        }
    }

    /* ログイン生徒情報を最新に更新 */
     public function reloadStudent()
    {
        $this->Students = TableRegistry::get('Students');
        $this->Students = TableRegistry::getTableLocator()->get('Students');
        $student = $this->Students->get($this->request->getSession()->read('Auth.User.Id'));
        return $student;
    }

    /* 型チェック(半角数値) */
     public function chkNumeric($value)
    {
        return preg_match("/^[0-9]+$/", $value) ? true : false;
    }

    /* 桁チェック(電話番号) */
     public function chkTel($value)
    {
        return ($value == 10 || $value == 11) ? true : false;
    }

}