<?php
namespace App\Form;

use Cake\Form\Form;
use Cake\Form\Schema;
use Cake\Validation\Validator;

class PasswordForm extends Form {

    protected function _buildSchema(Schema $schema)
    {
        return $schema;
    }

    protected function _buildValidator(Validator $validator)
    {
        // ■バリデーション設定
        $validator
        // ・パスワード(変更前)
        // 必須チェック
        ->notEmpty('password', ITEM['PASSWORD_BEFORE'].MSG['MSG_COMMON_0013'])
        // 桁チェック
        ->lengthBetween('password', [8, 12], MSG['MSG_COMMON_0015'])
        // 型チェック
        ->add('password', 'alphaNumericSymbols', [
                'rule' => function($value, $context) {
                    return preg_match("/^[!-~]+$/", $value) ? true : false;
                },
                'message' => MSG['MSG_COMMON_0014']
            ])

        // ・パスワード(変更後)
        // 必須チェック
        ->notEmpty('password_change', ITEM['PASSWORD_AFTER'].MSG['MSG_COMMON_0013'])
        // 桁チェック
        ->lengthBetween('password_change', [8, 12], MSG['MSG_COMMON_0015'])
        // 型チェック
        ->add('password_change', 'alphaNumericSymbols', [
                'rule' => function($value, $context) {
                    return preg_match("/^[!-~]+$/", $value) ? true : false;
                },
                'message' => MSG['MSG_COMMON_0014']
            ])

        // ・パスワード(確認用)
        // 必須チェック
        ->notEmpty('password_remind', ITEM['PASSWORD_CONF'].MSG['MSG_COMMON_0013'])
        // 関連チェック
        ->equalToField('password_remind', 'password_change',ITEM['PASSWORD_AFTER'].'と'.ITEM['PASSWORD_CONF'].MSG['MSG_COMMON_0011'])

        // ・受験番号
        // 必須チェック
        ->notEmpty('ExaNum', ITEM['EXANUM'].MSG['MSG_COMMON_0013'])
        // 型チェック
        ->numeric('ExaNum', MSG['MSG_COMMON_0037'])

        // ・会員ID
        // 必須チェック
        ->notEmpty('memberId', ITEM['MEMBER_ID'].MSG['MSG_COMMON_0013'])
        // 桁チェック
        ->lengthBetween('memberId', [8, 12], MSG['MSG_COMMON_0015'])
        // 型チェック
        ->add('memberId', 'alphaNumericSymbols', [
                'rule' => function($value, $context) {
                    return preg_match("/^[!-~]+$/", $value) ? true : false;
                },
                'message' => MSG['MSG_COMMON_0014']
            ])

        // ・学籍番号
        // 必須チェック
        ->notEmpty('StuNo', ITEM['STU_NO'].MSG['MSG_COMMON_0013'])
        // 型チェック
        ->add('StuNo', 'alphaNumericSymbols', [
                'rule' => function($value, $context) {
                    return preg_match("/^[!-~]+$/", $value) ? true : false;
                },
                'message' => MSG['MSG_COMMON_0014']
            ])

        // ・生年月日
        // 必須チェック
        ->notEmpty('BirthDay', ITEM['BIRTHDAY'].MSG['MSG_COMMON_0013'])
        // 型チェック
        ->add('BirthDay', 'date', [
                'rule' => function($value, $context) {
                    return checkdate(intval(substr($value, 4, 2)), intval(substr($value, 6)), intval(substr($value, 0, 4))) ? true : false;
                },
                'message' => MSG['MSG_COMMON_0071']
            ]);

        return $validator; 
    }

    protected function _execute(array $data)
    {
        return true;
    }

}