<?php
namespace App\Controller\Component;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;

class PasswordComponent extends Component {

    /* ソルトキー発行 */
    public function randomSalt() {
        $str = array_merge(range('a', 'z'), range('0', '9'));
        $randomSalt = null;
        for ($i = 0; $i < 10; $i++) {
            $randomSalt .= $str[rand(0, count($str) - 1)];
        }

        return $randomSalt;
    }

    /* パスワード再発行 生徒取得(佐藤栄学園) */
    public function existenceSatoe() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //学年の入力値
        $EnterNendo = $this->request->getData('EnterNendo');
        //受験番号の入力値
        $ExaNum = $this->request->getData('ExaNum');
        //生年月日の入力値
        $BirthDay = $this->request->getData('BirthDay');

        //入力値と一致する生徒を取得
        $student = $this->Students->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['EnterNendo' => $EnterNendo])
        ->where(['ExaNum' => $ExaNum])
        ->where(['BirthDay' => $BirthDay])
        ->where(['UpdSts !=' => 9])
        ->first();

        return $student;
    }

    /* パスワード再発行 生徒取得(スクールスター) */
    public function existenceSchoolstar() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //会員IDの入力値
        $memberId = $this->request->getData('memberId');
        //生年月日の入力値
        $BirthDay = $this->request->getData('BirthDay');

        //入力値と一致する生徒を取得
        $student = $this->Students->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['ExaNum' => $memberId])
        ->where(['BirthDay' => $BirthDay])
        ->where(['UpdSts !=' => 9])
        ->first();

        return $student;
    }

    /* パスワード再発行 生徒取得(小学校高学年) */
    public function existenceUpperGrade() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //学年の入力値
        $EnterNendo = $this->request->getData('EnterNendo');
        //受験番号の入力値
        $ExaNum = $this->request->getData('ExaNum');
/*
        //学籍番号の入力値
        $StuNo = $this->request->getData('StuNo');
*/
        //生年月日の入力値
        $BirthDay = $this->request->getData('BirthDay');

        //入力値と一致する生徒を取得
/*
        $student = $this->Students->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['StuNo' => $StuNo])
        ->where(['BirthDay' => $BirthDay])
        ->where(['UpdSts !=' => 9])
        ->first();
*/
        $student = $this->Students->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['EnterNendo' => $EnterNendo])
        ->where(['ExaNum' => $ExaNum])
        ->where(['BirthDay' => $BirthDay])
        ->where(['UpdSts !=' => 9])
        ->first();

        return $student;
    }

    /* ランダムパスワード発行 */
    public function randomPassword() {
        $str = array_merge(range('a', 'z'), range('0', '9'),range('!', '/'));
        $randomPassword = null;
        for ($i = 0; $i < 8; $i++) {
            $randomPassword .= $str[rand(0, count($str) - 1)];
        }

        return $randomPassword;
    }

}