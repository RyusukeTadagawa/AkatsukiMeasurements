<?php
namespace App\Form;

use Cake\Form\Form;
use Cake\Form\Schema;
use Cake\Utility\Hash;
use Cake\Validation\Validator;
use Cake\Core\Configure;

class ReservationForm extends Form {
    protected function _buildSchema(Schema $schema) {
        return $schema;
    }

    protected function _buildValidator(Validator $validator) {
        //エラーメッセージ取得
        $MSG = Configure::read('MSG');

        $validator
            // ■必須チェック
            // 来場日時
			// 来場日時は別の場所で入力チェックを実施する
            //->notEmpty('AtndTime', '来場日時'.$MSG['MSG_COMMON_0024'])
            // 受験番号
            //->notEmpty('ExaNum', '受験番号'.$MSG['MSG_COMMON_0013'])
            ->notEmpty('ExaNum', '入力して下さい。')
            // 会員ID
            ->notEmpty('memberId', '会員ID'.$MSG['MSG_COMMON_0013'])
            //パスワード
            ->notEmpty('password', 'パスワード'.$MSG['MSG_COMMON_0013'])
            //科
            ->notEmpty('CrsCode', '学科'.$MSG['MSG_COMMON_0024'])
            //フリガナ
            ->notEmpty('FNameKana', 'フリガナ'.$MSG['MSG_COMMON_0013'])
            ->add('FNameKana', 'notEmpty', [
                'rule' => function($value, $context) {
                    return !empty(Hash::get($context, 'data.LNameKana')) ? true : false;
                },
                'message' => 'フリガナ'.$MSG['MSG_COMMON_0013']
            ])
            //氏名
            ->notEmpty('FName', '氏名'.$MSG['MSG_COMMON_0013'])
            ->add('FName', 'notEmpty', [
                'rule' => function($value, $context) {
                    return !empty(Hash::get($context, 'data.LName')) ? true : false;
                },
                'message' => '氏名'.$MSG['MSG_COMMON_0013']
            ])
            //性別
            ->notEmpty('Sex', '性別'.$MSG['MSG_COMMON_0024'])
            //郵便番号
            ->notEmpty('Zip2', '郵便番号'.$MSG['MSG_COMMON_0013'])
            ->add('Zip2', 'notEmpty', [
                'rule' => function($value, $context) {
                    return !empty(Hash::get($context, 'data.Zip1')) ? true : false;
                },
                'message' => '郵便番号'.$MSG['MSG_COMMON_0013']
            ])
            //都道府県
            ->notEmpty('prefid', '都道府県'.$MSG['MSG_COMMON_0024'])
            //市区町村
            ->notEmpty('City', '市区町村'.$MSG['MSG_COMMON_0013'])
            //町域番地
            ->notEmpty('Addr1', '町域番地'.$MSG['MSG_COMMON_0013'])
            //TEL
            ->notEmpty('Tel3', '電話番号'.$MSG['MSG_COMMON_0013'])
            ->add('Tel3', 'notEmpty', [
                'rule' => function($value, $context) {
                    return !empty(Hash::get($context, 'data.Tel1')) && !empty(Hash::get($context, 'data.Tel2')) ? true : false;
                },
                'message' => '電話番号'.$MSG['MSG_COMMON_0013']
            ])
            //日中連絡先
            ->notEmpty('Mobile3', '日中連絡先'.$MSG['MSG_COMMON_0013'])
            ->add('Mobile3', 'notEmpty', [
                'rule' => function($value, $context) {
                    return !empty(Hash::get($context, 'data.Mobile1')) && !empty(Hash::get($context, 'data.Mobile2')) ? true : false;
                },
                'message' => '日中連絡先'.$MSG['MSG_COMMON_0013']
            ])
            //メールアドレス
            ->notEmpty('Email', 'メールアドレス'.$MSG['MSG_COMMON_0013'])
            //身長
            ->notEmpty('Tall', '身長'.$MSG['MSG_COMMON_0013'])
            //体重
            ->notEmpty('Weight', '体重'.$MSG['MSG_COMMON_0013'])
            //生年月日
            ->notEmpty('BirthDay', '生年月日'.$MSG['MSG_COMMON_0013'])
            //体操着刺繍
            ->notEmpty('UnifrmName', '体操着刺繍'.$MSG['MSG_COMMON_0013'])
            //個人情報の取り扱いについて
            ->add('agree', 'required', [
                'rule' => ['comparison', '==', 1],
                'message' => $MSG['MSG_COMMON_0092']
            ])

            // ■型チェック
            // 受験番号
            ->numeric('ExaNum', '半角数字で入力してください。')
            // 会員ID
            ->add('memberId', 'alphaNumericSymbols', [
                'rule' => function($value, $context) {
                    return preg_match("/^[!-~]+$/", $value) ? true : false;
                },
                'message' => '半角英数記号で入力してください。'
            ])
            // パスワード
            ->add('password', 'alphaNumericSymbols', [
                'rule' => function($value, $context) {
                    return preg_match("/^[!-~]+$/", $value) ? true : false;
                },
                'message' => '半角英数記号で入力してください。'
            ])
            // フリガナ
            ->add('FNameKana', 'kana', [
                'rule' => function($value, $context) {
                    return preg_match("/^[ァ-ヶー]+$/u", $value) && preg_match("/^[ァ-ヶー]+$/u", Hash::get($context, 'data.LNameKana')) ? true : false;
                },
                'message' => '全角カタカナで入力してください。'
            ])
            // 氏名
            ->add('FName', 'zenkaku', [
                'rule' => function($value, $context) {
                    return !preg_match("/(?:\xEF\xBD[\xA1-\xBF]|\xEF\xBE[\x80-\x9F])|[\x20-\x7E]/", $value) && !preg_match("/(?:\xEF\xBD[\xA1-\xBF]|\xEF\xBE[\x80-\x9F])|[\x20-\x7E]/", Hash::get($context, 'data.LName')) ? true : false;
                },
                'message' => '全角で入力してください。'
            ])
            // 郵便番号
            ->add('Zip2', 'numeric', [
                'rule' => function($value, $context) {
                    return preg_match("/^[0-9]+$/", $value) && preg_match("/^[0-9]+$/", Hash::get($context, 'data.Zip1')) ? true : false;
                },
                'message' => '半角数字で入力してください。'
            ])
            // 電話番号
            ->add('Tel3', 'numeric', [
                'rule' => function($value, $context) {
                    return preg_match("/^[0-9]+$/", $value) && preg_match("/^[0-9]+$/", Hash::get($context, 'data.Tel2')) && preg_match("/^[0-9]+$/", Hash::get($context, 'data.Tel1')) ? true : false;
                },
                'message' => '半角数字で入力してください。'
            ])
            // 日中連絡先
            ->add('Mobile3', 'numeric', [
                'rule' => function($value, $context) {
                    return preg_match("/^[0-9]+$/", $value) && preg_match("/^[0-9]+$/", Hash::get($context, 'data.Mobile2')) && preg_match("/^[0-9]+$/", Hash::get($context, 'data.Mobile1')) ? true : false;
                },
                'message' => '半角数字で入力してください。'
            ])
            // メールアドレス
            ->email('Email', false, '正しい形式で入力してください。')
            // 身長
            ->numeric('Tall', '半角数字で入力してください。')
            // 体重
            ->numeric('Weight', '半角数字で入力してください。')
            // 生年月日
            ->add('BirthDay', 'date', [
                'rule' => function($value, $context) {
                    return checkdate(intval(substr($value, 4, 2)), intval(substr($value, 6)), intval(substr($value, 0, 4))) ? true : false;
                },
                'message' => '日付として有効ではありません。'
            ])

            // ■桁チェック
            // 会員ID
            ->lengthBetween('memberId', [8, 12], '8～12文字以内で入力して下さい。')
            ->lengthBetween('password', [8, 12], '8～12文字以内で入力して下さい。')
            
            // 入力値チェック
            ->greaterThan('Tall', 0, str_replace('{0}','0',$MSG['MSG_COMMON_0098']))
            ->greaterThan('Weight', 0, str_replace('{0}','0',$MSG['MSG_COMMON_0098']))

            // ■関連チェック
            // パスワード(確認用)
            ->notEmpty('password_remind', 'パスワードが一致しません。')
            ->equalToField('password_remind', 'password','パスワードが一致しません。')
            // 電話番号
            ->add('Tel3', 'strlen', [
                'rule' => function($value, $context) {
                    return mb_strlen($value) + mb_strlen(Hash::get($context, 'data.Tel2')) + mb_strlen(Hash::get($context, 'data.Tel1')) == 10
                    || mb_strlen($value) + mb_strlen(Hash::get($context, 'data.Tel2')) + mb_strlen(Hash::get($context, 'data.Tel1')) == 11 ? true : false;
                },
                'message' => '正しい形式で入力してください。'
            ])
            // 日中連絡先
            ->add('Mobile3', 'strlen', [
                'rule' => function($value, $context) {
                    return mb_strlen($value) + mb_strlen(Hash::get($context, 'data.Mobile2')) + mb_strlen(Hash::get($context, 'data.Mobile1')) == 10
                    || mb_strlen($value) + mb_strlen(Hash::get($context, 'data.Mobile2')) + mb_strlen(Hash::get($context, 'data.Mobile1')) == 11 ? true : false;
                },
                'message' => '正しい形式で入力してください。'
            ]);

        return $validator; 
    }

    protected function _execute(array $data) {
        return true;
    }
}