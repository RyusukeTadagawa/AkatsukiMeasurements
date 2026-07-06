<?php
namespace App\Controller\Component;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;

class SchoolComponent extends Component {

    /* 学校選択文言 */
    public $guide = 'ご入学する学校を選択してください。<br>ご登録の際に、受験番号をご入力いただきますので、受験票等をお手元にご用意ください。';

    /* パラメータ取得(学校コード) */
    public function sch_code() {
        return $this->request->getQuery('SchCode');
    }

    /* パラメータ取得(高学年) */
    public function UpperGradeFLG() {
        return $this->request->getQuery('UpperGradeFLG');
    }

    /* パラメータ取得(転入生) */
    public function TransferFLG() {
        return $this->request->getQuery('TransferFLG');
    }

    /* 選択中の学校取得 */
    public function current_school() {
        //テーブル定義
        $this->Schools = TableRegistry::get('Schools');
        //学校コード=画面の学校の学校コードを取得
        $current_school = $this->Schools->find('all')
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($current_school as $school):
            return $school;
        endforeach;
    }

    /* 学校ファイル配列取得 */
    public function school_files() {
        //テーブル定義
        $this->Schools = TableRegistry::get('Schools');
        //学校コード=画面の学校の学校コードを取得(表示順=昇順)
        $school_files = $this->Schools->find('all')
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['UpdSts !=' => 9])
            ->contain('tbschoolfile', function($q) {
                return $q
	            ->where(['tbschoolfile.UpdSts !=' => 9])
                ->order([
                    'DispOdr' => 'ASC'
                ]);
            });
        //配列受渡
        foreach ($school_files as $school_file):
                return $school_file;
        endforeach;
    }

    /* 学校ファイル配列取得(高学年) */
    public function school_files_upper() {
        //テーブル定義
        $this->Schools = TableRegistry::get('Schools');
        //学校コード=画面の学校の学校コード、高学年非表示フラグ=0を取得(表示順=昇順)
        $school_files = $this->Schools->find('all')
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['UpdSts !=' => 9])
            ->contain('tbschoolfile', function($q) {
                return $q
                ->where([
                    'tbschoolfile.HiddenFLG' => COMMON_FLG['FALSE']
                ])
	            ->where(['tbschoolfile.UpdSts !=' => 9])
                ->order([
                    'DispOdr' => 'ASC'
                ]);
            });
        //配列受渡
        foreach ($school_files as $school_file):
                return $school_file;
        endforeach;
    }

    /* 学校ファイル取得 */
    public function files() {
        //テーブル定義
        $this->Schools = TableRegistry::get('Schools');
        //学校コード=画面の学校の学校コードを取得(表示順=昇順)
        $school_files = $this->Schools->find('all')
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['UpdSts !=' => 9])
            ->contain('tbschoolfile', function($q) {
                return $q
	            ->where(['tbschoolfile.UpdSts !=' => 9])
                ->order([
                    'DispOdr' => 'ASC'
                ]);
            });
        //配列受渡
        foreach ($school_files as $school_file):
                foreach ($school_file->tbschoolfile as $file):
                    return $file;
                endforeach;
        endforeach;
    }

    /* お問い合わせ先取得 */
    public function contact_notes() {
        //テーブル定義
        $this->Schools = TableRegistry::get('Schools');
        //学校コード=画面の学校の学校コードを取得
        $contact_notes = $this->Schools->find('all')
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($contact_notes as $contact_note):
            $note = h($contact_note->ContactNotes);
            return $note;
        endforeach;
    }

    /* 入学年度関数 */
    public function enter_nendo($start_date = '04/30') {
        //定義(今日の日付)
        $today = date('Y/m/d');
        //定義(年度開始日)
        $start_year = date('Y').'/'.$start_date;

        //(今日の日付>年度開始日)
        if(strtotime($today) > strtotime($start_year)) {
            $year = date('Y') + 1;
        //(今日の日付<年度開始日)
        } else {
            $year = date('Y') + 0;
        }
        //受渡
        return $year;
    }

    /* メール送信(高学年パラメータ) */
    public function email_upper() {
            return "&UpperGradeFLG=".$this->request->getQuery('UpperGradeFLG');
    }

    /* メール送信(転入生パラメータ) */
    public function email_transfer() {
            return "&TransferFLG=".$this->request->getQuery('TransferFLG');
    }




    /* 学校の直近採寸予定日を取得 */
	/* この処理は小学校（学校コード0011）高学年専用 */
    public function schoolopen_freshman() {
        //テーブル定義
        $this->Schoolopens = TableRegistry::get('Schoolopens');
        //学校コード=画面の学校の学校コードを取得
        $contact_notes = $this->Schoolopens->find('all')
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
	        ->where(['PlanDate >=' => date('Y-m-d')])
            ->where(['UpdSts !=' => 9])
            ->order(['PlanDate' => 'ASC']);
        //配列受渡
        foreach ($contact_notes as $contact_note):
            $note = h($contact_note->AtndTime);
            return $note;
        endforeach;
    }

    /* 学校の直近採寸予定日開始時間を取得 */
	/* この処理は小学校（学校コード0011）専用 */
    public function schoolopendetail_freshman() {
        //テーブル定義
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //学校コード=画面の学校の学校コードを取得

		//UpperGradeFLG（小学校の新入生か高学年か）で実行するSQLを判別
		/* UpperGradeFLGがOTHER（0）低学年の場合 */
		if ($this->request->getQuery('UpperGradeFLG') == UPPERGRADE_PRM['OTHER']) {

	        $contact_notes = $this->Schoolopendetails->find('all')
	            ->where(['SchCode' => $this->request->getQuery('SchCode')])
	            ->where(['NewstudentFLG !=' => $this->request->getQuery('UpperGradeFLG')])
		        ->where(['PlanDate >=' => date('Y-m-d')])
	            ->where(['UpdSts !=' => 9])
	            ->order(['PlanDate' => 'ASC', 'TimeFrame_ST' => 'ASC']);
		} else {
		/* 高学年の場合 */
	        $contact_notes = $this->Schoolopendetails->find('all')
	            ->where(['SchCode' => $this->request->getQuery('SchCode')])
		        ->where(['PlanDate >=' => date('Y-m-d')])
	            ->where(['UpdSts !=' => 9])
	            ->order(['PlanDate' => 'ASC', 'TimeFrame_ST' => 'ASC']);
		}

        //配列受渡
        foreach ($contact_notes as $contact_note):
            $note = h($contact_note->TimeFrame_ST);
            return $note;
        endforeach;
    }

}

