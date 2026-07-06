<?php
namespace App\Controller\Component;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;

class HistoryComponent extends Component {

    /* ログイン生徒の変更履歴取得 */
    public function history()
    {
        // ログイン生徒の変更履歴取得
        $query = TableRegistry::get('Historys')->find();
        $history = $query
        ->where([
            'studentid' => $this->request->getSession()->read('Auth.User.Id'),
            'UpdSts !=' => 9
        ]);

        return $history;
    }

}