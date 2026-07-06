<?php
namespace App\Controller\Component;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;
use Cake\Core\Configure;

class LoginComponent extends Component {

    /*ログイン生徒取得(佐藤栄学園)*/
    public function loginSatoe() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //学年の入力値
        $EnterNendo = $this->request->getData('EnterNendo');
        //受験番号の入力値
        $ExaNum = $this->request->getData('ExaNum');

        //ソルトキー取得
        $studentSalts = $this->Students->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['EnterNendo' => $EnterNendo])
        ->where(['ExaNum' => $ExaNum])
        ->where(['UpdSts !=' => 9]);

        foreach ($studentSalts as $studentSalt):

	        //$salt = $studentSalt->salt;
	        if ($studentSalt) {
	            $salt = $studentSalt->salt;
	        } else {
	            $salt = "";
	        }

	        //パスワードの入力値
	        $password = $this->request->getData('password');
	        //パスワード暗号化
	        $password = hash_hmac('sha256', $password.":".AUTH_MAGIC, $salt);

	        //ログイン生徒取得
	        $loginStudent = $this->Students->find()
	        ->where(['SchCode' => $this->request->getQuery('SchCode')])
	        ->where(['EnterNendo' => $EnterNendo])
	        ->where(['ExaNum' => $ExaNum])
	        ->where(['password' => $password])
	        ->where(['UpdSts !=' => 9])
	        ->first();


	        if (!empty($loginStudent)) {
				return $loginStudent;
			}

        endforeach;

//        return $loginStudent;
		if(isset($loginStudent)) {
			return $loginStudent;
		} else {
			return;
		}
    }

    /*ログイン生徒取得(スクールスター)*/
    public function loginSchoolstar() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //受験番号の入力値
        $ExaNum = $this->request->getData('ExaNum');

        //ソルトキー取得
        $studentSalt = $this->Students->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['ExaNum' => $ExaNum])
        ->where(['UpdSts !=' => 9])
        ->first();

        if ($studentSalt) {
            $salt = $studentSalt->salt;
        } else {
            $salt = "";
        }

        //パスワードの入力値
        $password = $this->request->getData('password');
        //パスワード暗号化
        $password = hash_hmac('sha256', $password.":".AUTH_MAGIC, $salt);

        //ログイン生徒取得
        $loginStudent = $this->Students->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['ExaNum' => $ExaNum])
        ->where(['password' => $password])
        ->where(['UpdSts !=' => 9])
        ->first();

        return $loginStudent;
    }

    /*ログイン生徒取得(高学年)*/
    public function loginUpperGrade() {
        //テーブル定義
        $this->Students = TableRegistry::get('Students');
        //学年の入力値
        $EnterNendo = $this->request->getData('EnterNendo');
        //学籍番号または受験番号の入力値
        $ExaNum = $this->request->getData('ExaNum');

        //学績番号を条件にソルトキー取得
/*
        $studentSalts = $this->Students->find()
        ->where(['SchCode' => $this->request->getQuery('SchCode')])
        ->where(['EnterNendo' => $EnterNendo])
        ->where(['StuNo' => $ExaNum])
        ->where(['UpdSts !=' => 9]);
*/

        //学績番号で一致しなかった場合
//        if (empty($studentSalts)) {
            $studentSalts = $this->Students->find()
            ->where(['SchCode' => $this->request->getQuery('SchCode')])
            ->where(['EnterNendo' => $EnterNendo])
            ->where(['ExaNum' => $ExaNum])
            ->where(['UpdSts !=' => 9]);
//        }

        foreach ($studentSalts as $studentSalt):

	        // ソルトキーが取得できなかった場合、処理中止
	        if (empty($studentSalt)) {
	            return;
	        }

	        $salt = $studentSalt->salt;

	        //パスワードの入力値
	        $password = $this->request->getData('password');
	        //パスワード暗号化
	        $password = hash_hmac('sha256', $password.":".AUTH_MAGIC, $salt);

/*
	        //学績番号を条件にログイン生徒取得
	        $loginStudent = $this->Students->find()
	        ->where(['SchCode' => $this->request->getQuery('SchCode')])
	        ->where(['EnterNendo' => $EnterNendo])
	        ->where(['StuNo' => $ExaNum])
	        ->where(['password' => $password])
	        ->where(['UpdSts !=' => 9])
	        ->first();
*/

	        //学績番号で一致しなかった場合
//	        if (empty($loginStudent)) {
	            $loginStudent = $this->Students->find()
	            ->where(['SchCode' => $this->request->getQuery('SchCode')])
	            ->where(['EnterNendo' => $EnterNendo])
	            ->where(['ExaNum' => $ExaNum])
	            ->where(['password' => $password])
	            ->where(['UpdSts !=' => 9])
	            ->first();
//	        }

	        if (!empty($loginStudent)) {
				return $loginStudent;
			}

        endforeach;

        return $loginStudent;
    }

}