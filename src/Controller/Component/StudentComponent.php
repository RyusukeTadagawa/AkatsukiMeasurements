<?php
namespace App\Controller\Component;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;

class StudentComponent extends Component {

    /* ログイン中の生徒取得 */
    public function login_student() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //生徒ID=ログイン中の生徒の生徒IDを取得
        $students = $this->Students->find()
            ->where(['Id' => $this->request->getSession()->read('Auth.User.Id')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($students as $student):
            return $student;
        endforeach;
    }

    /* 入学年度一致確認 */
    public function nendo_check() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //学校コード・入学年度・受験番号(会員ID)=フォームの入力値を取得
        $login_students = $this->Students->find('all')
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['EnterNendo' => $this->request->getData('EnterNendo')])
            ->where(['ExaNum' => $this->request->getData('ExaNum')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($login_students as $login_student):
                return $login_student;
        endforeach;
    }

    /* 入学年度一致確認(高学年) */
    public function nendo_check_upper() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //学校コード・入学年度・学籍番号=フォームの入力値を取得
        $login_students = $this->Students->find('all')
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['EnterNendo' => $this->request->getData('EnterNendo')])
            ->where(['StuNo' => $this->request->getData('ExaNum')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($login_students as $login_student):
                return $login_student;
        endforeach;
    }

    /* 学科取得 */
    public function course() {
        //テーブル定義
        $this->Courses = TableRegistry::get('Courses');
        //学校コード=画面の学校の学校コードを取得(表示順=表示順)
        $courses = $this->Courses->find()
        ->where(['Courses.UpdSts !=' => 9])
        ->order(['DispOdr' => 'ASC'])
            ->matching('tbschoolcourse', function($q) {
                return $q
                ->where([
                    'SchCode' => $this->request->getQuery('SchCode'),
                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG')
                ]);
            });
        //配列定義
        $select_course = array();
        //配列受渡
        foreach ($courses as $course):
            $select_course += [h($course->CrsCode) => h($course->CrsName)];
        endforeach;
        return $select_course;
    }

    /* 寮取得 */
    public function dormitory() {
        //テーブル定義
        $this->Dormitories = TableRegistry::get('Dormitories');
        $this->Prefs = TableRegistry::get('Prefs');
        //学校コード=画面の学校の学校コードを取得
        $dormitories = $this->Dormitories->find()
            ->matching('tbschooldorm', function($q) {
                return $q
                ->where([
                    'tbschooldorm.SchCode' => $this->request->getQuery('SchCode')
                ])
	            ->where(['tbschooldorm.UpdSts !=' => 9]);
            });
        //配列定義
        $select_dormitory = array();
        //配列受渡(寮)
        foreach ($dormitories as $dormitory):
            //都道府県ID=寮マスタ.都道府県IDの都道府県を取得
            $prefs = $this->Prefs->find()
                ->where([
                    'prefid' => $dormitory->prefid
                ]);
                //配列受渡(都道府県)
                foreach ($prefs as $pref):
                    $pref = $pref->name;
                endforeach;
            $select_dormitory += [h($dormitory->DrmCode) => h($dormitory->DrmName)." (".h($pref).h($dormitory->City).h($dormitory->Addr1).h($dormitory->Addr2).")"];
        endforeach;
        return $select_dormitory;
    }

    /* 都道府県取得 */
    public function pref() {
        //テーブル定義
        $this->Prefs = TableRegistry::get('Prefs');
        //表示順=表示順
        $prefs = $this->Prefs->find('all')
            ->order([
                'rank' => 'ASC'
            ]);
        //配列定義
        $select_pref = array();
        //配列受渡
        foreach ($prefs as $pref):
            $select_pref += [h($pref->prefid) => h($pref->name)];
        endforeach;
        return $select_pref;
    }

    /* 学科名表示 */
    public function reserv_course() {
        //テーブル定義
        $this->Courses = TableRegistry::get('Courses');
        //学科コード=セッションの学科コードを取得
        $courses = $this->Courses->find()
            ->where(['CrsCode' => $this->request->getSession()->read('Student.CrsCode')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($courses as $course):
            return h($course->CrsName);
        endforeach;
    }

    /* 都道府県名表示 */
    public function reserv_pref() {
        //テーブル定義
        $this->Prefs = TableRegistry::get('Prefs');
        //都道府県ID=セッションの都道府県IDを取得
        $prefs = $this->Prefs->find()
            ->where(['prefid' => $this->request->getSession()->read('Student.prefid')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($prefs as $pref):
            return h($pref->name);
        endforeach;
    }

    /* 届先都道府県名表示 */
    public function reserv_sendpref() {
        //テーブル定義
        $this->Prefs = TableRegistry::get('Prefs');
        //都道府県ID=セッションの届先都道府県IDを取得
        $prefs = $this->Prefs->find()
            ->where(['prefid' => $this->request->getSession()->read('Student.Sendprefid')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($prefs as $pref):
            return h($pref->name);
        endforeach;
    }

    /* 寮名表示 */
    public function reserv_dorm() {
        //テーブル定義
        $this->Dormitories = TableRegistry::get('Dormitories');
        //寮コード=セッションの寮コードを取得
        $dormitories = $this->Dormitories->find()
            ->where(['DrmCode' => $this->request->getSession()->read('Student.DrmCode')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($dormitories as $dormitory):
            return h($dormitory->DrmName);
        endforeach;
    }

    /* 重複チェック(佐藤栄学園) */
    public function sameCheckSatoe() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //学校コード=画面の学校の学校コード、受験番号、学年=各フォームの入力値を取得
        $students = $this->Students->find()
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['ExaNum' => $this->request->getData('ExaNum')])
            ->where(['Email' => $this->request->getData('Email')])
            ->where(['EnterNendo' => $this->request->getData('EnterNendo')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($students as $student):
            return $student;
        endforeach;
    }

    /* 重複チェック確認(佐藤栄学園) */
    public function sameCheckConfirmSatoe() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //学校コード=画面の学校の学校コード、受験番号、学年、生年月日=各フォームの入力値を取得
        $students = $this->Students->find()
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['ExaNum' => $this->request->getSession()->read('Student.ExaNum')])
            ->where(['Email' => $this->request->getData('Email')])
            ->where(['EnterNendo' => $this->request->getSession()->read('Student.EnterNendo')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($students as $student):
            return $student;
        endforeach;
    }

    /* 重複チェック(スクールスター) */
    public function sameCheckSchoolstar() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //学校コード=画面の学校の学校コード、会員ID、生年月日=各フォームの入力値を取得
        $students = $this->Students->find()
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['ExaNum' => $this->request->getData('memberId')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($students as $student):
            return $student;
        endforeach;
    }

     /* 重複チェック確認(スクールスター) */
    public function sameCheckConfirmSchoolstar() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //学校コード=画面の学校の学校コード、会員ID、生年月日=各フォームの入力値を取得
        $students = $this->Students->find()
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['ExaNum' => $this->request->getSession()->read('Student.memberId')])
            ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($students as $student):
            return $student;
        endforeach;
    }

    //暗号化キー作成
    public function secret_key() {
        $str = array_merge(range('a', 'z'), range('0', '9'), range('A', 'Z'));
            $r_str = null;
            for ($i = 0; $i < 32; $i++) {
                $r_str .= $str[rand(0, count($str)-1)];
            }
        return $r_str;
    }

    /* 採寸予定日取得 */
    public function planDates() {
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //採寸予定日詳細.採寸日取得
        $planDates = $this->Schoolopendetails->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['PlanDate >=' => date('Y-m-d')])
        ->where(['UpdSts !=' => 9])
        ->order(['PlanDate' => 'ASC'])
        ->select(['PlanDate', 'ReserveFLG'])
        ->distinct(['PlanDate']);
        //配列受渡
        return $planDates;
    }

    /* 開始時間取得 */
    public function startTimes() {
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //開始時間取得
        $startTimes = $this->Schoolopendetails->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['TimeFrame_ST >=' => date('Y-m-d')])
        ->where(['UpdSts !=' => 9])
        ->select(['TimeFrame_ST_format' => "date_format(TimeFrame_ST, '%H:%i')"]);
        //配列受渡
        return $startTimes;
    }

    /* 採寸予定日一括取得 */
    public function measures() {
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //採寸予定日詳細.採寸日取得
        $measures = $this->Schoolopendetails->find()
        ->where(['Schoolopendetails.SchCode' => $this->request->getQuery('SchCode')])
        ->where(['Schoolopendetails.PlanDate >=' => date('Y-m-d')])
        ->where(['Schoolopendetails.UpdSts !=' => 9])
        // add 20220815 採寸予約枠を男女で分ける
        ->order(['Schoolopendetails.PlanDate' => 'ASC', 'TimeFrame_ST' => 'ASC'])
        ->select(['Schoolopendetails.TimeFrame_ST', 'Schoolopendetails.TimeFrame_ED', 'Schoolopendetails.PlanDate', 'Schoolopendetails.Reservnumber', 'Schoolopendetails.ReservNumberMale','Schoolopendetails.ReservNumberFemale', 'Schoolopendetails.ReserveFLG'])
        ->contain('Students', function($q) {
                return $q
                ->select([
                    'Students.MeasDate' 
                ]);
            })
        ->contain('Schoolopens', function($q) {
                return $q
                ->select([
                    'Schoolopens.AtndTime'
                ])
                ->where(['Schoolopens.UpdSts !=' => 9]);
            })
        ->contain('Students', function($q) {
            $ReseveType = $this->request->getQuery('ReseveType');
            // 予約枠種類が共用の場合
            if ($ReseveType == 0)
            {
                $sexParam = null;
            }
            // 予約枠種類が男女別の場合
            else if ($ReseveType == 1)
            {
                $sexParam = $this->request->getQuery('Sex');
            }
            if (isset($sexParam))
            {
                return $q
                ->where(['Students.Sex =' => $sexParam])
                ->where(['Students.SchCode' => $this->request->getQuery('SchCode')])
                ->where(['Students.MeasuringMethod' => 0])
                ->where(['Students.UpdSts !=' => 9])
                ->where(['LEFT(Students.ExaNum, 3) !=' => 999]);
            }
            else
            {
                return $q
                ->where(['Students.SchCode' => $this->request->getQuery('SchCode')])
                ->where(['Students.MeasuringMethod' => 0])
                ->where(['Students.UpdSts !=' => 9])
                ->where(['LEFT(Students.ExaNum, 3) !=' => 999]);
            }});
        // add 20220815 採寸予約枠を男女で分ける
        //配列受渡
        return $measures;
    }

    /* 曜日関数 */
    public function week() {
        return $week = ['日','月','火','水','木','金','土'];
    }


    /* 採寸予定日取得(新入生) */
    public function planDatesNew() {
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //採寸予定日詳細.採寸日取得
		$planDatesNew = $this->Schoolopendetails->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['PlanDate >=' => date('Y-m-d')])
        ->where(['UpdSts !=' => 9])
        ->order(['PlanDate' => 'ASC'])
		->select(['PlanDate', 'ReserveFLG'])
        ->distinct(['PlanDate'])
        ->where(['NewstudentFLG' => 1]);
        //配列受渡
        return $planDatesNew;
    }

    /* 開始時間取得(新入生) */
    public function startTimesNew() {
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //開始時間取得
        $startTimesNew = $this->Schoolopendetails->find()
        ->select(['TimeFrame_ST_format' => "date_format(TimeFrame_ST, '%H:%i')"])
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['PlanDate >=' => date('Y-m-d')])
        ->where(['NewstudentFLG' => 1])
        ->where(['UpdSts !=' => 9]);
        //配列受渡
        return $startTimesNew;
    }

    /* ログイン生徒・高学年確認 */
    public function studentUpperGrade() {
        //テーブル定義
        $this->Courses = TableRegistry::get('Courses');
        //クエリ
        $studentUpperGrade = $this->Courses->find()
        ->where(['CrsCode' => $this->request->getSession()->read('Auth.User.CrsCode')])
        ->where(['UpdSts !=' => 9]);
        //配列受渡
        foreach ($studentUpperGrade as $value):
            return $value->UpperGradeFLG;
        endforeach;
    }

/***********************************/
/* スクールスター専用処理 ここから */
/***********************************/
    
    /* 採寸予定日取得 */
    public function planDates_sp() {
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //採寸予定日詳細.採寸日取得
        $planDates = $this->Schoolopendetails->find()
        ->where(['SchCode' => SCHSTAR_CODE['CODE']])
        ->where(['PlanDate >=' => date('Y-m-d')])
        ->where(['UpdSts !=' => 9])
        ->order(['PlanDate' => 'ASC'])
        ->select(['PlanDate', 'ReserveFLG'])
        ->distinct(['PlanDate']);
        //配列受渡
        return $planDates;
    }

    /* 開始時間取得 */
    public function startTimes_sp() {
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //開始時間取得
        $startTimes = $this->Schoolopendetails->find()
        ->where(['SchCode' => SCHSTAR_CODE['CODE']])
        ->where(['TimeFrame_ST >=' => date('Y-m-d')])
        ->where(['UpdSts !=' => 9])
        ->select(['TimeFrame_ST_format' => "date_format(TimeFrame_ST, '%H:%i')"]);
        //配列受渡
        return $startTimes;
    }

    /* 採寸予定日一括取得 */
    public function measures_sp() {
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //採寸予定日詳細.採寸日取得
        $measures = $this->Schoolopendetails->find()
        ->where(['Schoolopendetails.SchCode' => SCHSTAR_CODE['CODE']])
        ->where(['Schoolopendetails.PlanDate >=' => date('Y-m-d')])
        ->where(['Schoolopendetails.UpdSts !=' => 9])
        // add 20220815 採寸予約枠を男女で分ける
        ->order(['Schoolopendetails.PlanDate' => 'ASC', 'TimeFrame_ST' => 'ASC'])
        ->select(['Schoolopendetails.TimeFrame_ST', 'Schoolopendetails.TimeFrame_ED', 'Schoolopendetails.PlanDate', 'Schoolopendetails.Reservnumber', 'Schoolopendetails.ReservNumberMale','Schoolopendetails.ReservNumberFemale', 'Schoolopendetails.ReserveFLG'])
        ->contain('Students', function($q) {
                return $q
                ->select([
                    'Students.MeasDate' 
                ]);
            })
        ->contain('Schoolopens', function($q) {
                return $q
                ->select([
                    'Schoolopens.AtndTime'
                ])
                ->where(['Schoolopens.UpdSts !=' => 9]);
            })
        ->contain('Students', function($q) {
            $ReseveType = $this->request->getQuery('ReseveType');
    
            // 予約枠種類が共用の場合
            if ($ReseveType == 0)
            {
                $sexParam = null;
            }
            // 予約枠種類が男女別の場合
            else if ($ReseveType == 1)
            {
                $sexParam = $this->request->getQuery('Sex');
            }
            if (isset($sexParam))
            {
                return $q
                ->where(['Students.Sex =' => $sexParam])
                ->where(['Students.SchCode >=' => SCHCODE_SP['CODE']])
                ->where(['Students.MeasuringMethod' => 0])
                ->where(['Students.UpdSts !=' => 9])
                ->where(['LEFT(Students.ExaNum, 3) !=' => 999]);
            }
            else
            {
                return $q
                ->where(['Students.SchCode >=' => SCHCODE_SP['CODE']])
                ->where(['Students.MeasuringMethod' => 0])
                ->where(['Students.UpdSts !=' => 9])
                ->where(['LEFT(Students.ExaNum, 3) !=' => 999]);
            }});
        // add 20220815 採寸予約枠を男女で分ける
        //配列受渡
        return $measures;
    }
    
    /* 採寸予定日取得(新入生) */
    public function planDatesNew_sp() {
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //採寸予定日詳細.採寸日取得
        $planDatesNew = $this->Schoolopendetails->find()
        ->where(['SchCode' => SCHSTAR_CODE['CODE']])
        ->where(['PlanDate >=' => date('Y-m-d')])
        ->where(['UpdSts !=' => 9])
        ->order(['PlanDate' => 'ASC'])
        ->select(['PlanDate', 'ReserveFLG'])
        ->distinct(['PlanDate'])
        ->where(['NewstudentFLG' => 1]);
        //配列受渡
        return $planDatesNew;
    }

    /* 開始時間取得(新入生) */
    public function startTimesNew_sp() {
        $this->Schoolopendetails = TableRegistry::get('Schoolopendetails');
        //開始時間取得
        $startTimesNew = $this->Schoolopendetails->find()
        ->select(['TimeFrame_ST_format' => "date_format(TimeFrame_ST, '%H:%i')"])
        ->where(['SchCode' => SCHSTAR_CODE['CODE']])
        ->where(['PlanDate >=' => date('Y-m-d')])
        ->where(['NewstudentFLG' => 1])
        ->where(['UpdSts !=' => 9]);
        //配列受渡
        return $startTimesNew;
    }
    
/***********************************/
/* スクールスター専用処理 ここまで */
/***********************************/

}