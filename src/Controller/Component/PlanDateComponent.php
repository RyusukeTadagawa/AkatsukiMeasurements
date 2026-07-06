<?php
namespace App\Controller\Component;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;
use Cake\Core\Configure;

class PlanDateComponent extends Component {

    /* 本日の受付キー取得 */
    public function receptionKey()
    {
        // 本日がない場合は直近を取得する為、本日以前の直近の受付キーを1件取得
        $this->Schoolopens = TableRegistry::get('Schoolopens');
        $receptionKey = $this->Schoolopens->find()
        ->select([
            'ReceptionKey'
        ])
        ->where([
            'PlanDate <=' => date('Y-m-d'),
            'SchCode' => $this->request->getQuery('SchCode'),
            'UpdSts !=' => 9
        ])
        ->order(['PlanDate' => 'DESC Limit 1']);

        foreach ($receptionKey as $value) {
            return $value;
        }
    }

    /* カレンダー検索 ジャンプ先取得 */
    public function planDatesSearch() {
        //テーブル定義
        $this->Schoolopens = TableRegistry::get('Schoolopens');
        //クエリ
        $planDatesSearch = $this->Schoolopens->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['PlanDate >=' =>date('Y-m-d')])
        ->where(['PlanDate <=' => $this->request->getSession()->read('Student.search')])
        ->where(['UpdSts !=' => 9])
        ->order(['PlanDate' => 'ASC'])
        ->count();
        //受渡
        return ceil($planDatesSearch / 7);
    }

    /* カレンダー検索 ジャンプ先取得(新入生) */
    public function planDatesSearchNew() {
        //テーブル定義
        $this->Schoolopens = TableRegistry::get('Schoolopens');
        //クエリ
        $planDatesSearchNew = $this->Schoolopens->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['PlanDate >=' =>date('Y-m-d')])
        ->where(['PlanDate <=' => $this->request->getSession()->read('Student.search')])
        ->where(['NewstudentFLG' => COMMON_FLG['TRUE']])
        ->where(['UpdSts !=' => 9])
        ->order(['PlanDate' => 'ASC'])
        ->count();
        //受渡
        return ceil($planDatesSearchNew / 7);
    }

    /* 予約フォームからのセッション保持 ジャンプ先取得(新入生) */
    public function measDateSearch() {
        //テーブル定義
        $this->Schoolopens = TableRegistry::get('Schoolopens');
        //クエリ
        $measDateSearch = $this->Schoolopens->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['PlanDate >=' =>date('Y-m-d')])
        ->where(['PlanDate <=' => date('Y-m-d', strtotime($this->request->getSession()->read('Student.MeasDate')))])
        ->where(['UpdSts !=' => 9])
        ->order(['PlanDate' => 'ASC'])
        ->count();
        //受渡
        return ceil($measDateSearch / 7);
    }

    /* ログイン生徒のキャンセル期限取得 */
    public function getCancelDeadLine($schCode, $receiptDate) {
        // キャンセル期限取得
        $query = TableRegistry::get('Schoolopens')->find();
        $planDates = $query
        ->select([
            'Cancel_Deadline'
        ])
        ->where([
            'SchCode' => $schCode,
            'PlanDate' => $receiptDate,
            'UpdSts !=' => 9
        ]);

        foreach ($planDates as $planDate) {
            return $planDate->Cancel_Deadline;
        }
    }

}