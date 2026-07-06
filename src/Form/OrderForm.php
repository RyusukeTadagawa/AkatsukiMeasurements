<?php
namespace App\Form;

use Cake\Form\Form;
use Cake\Form\Schema;
use Cake\Validation\Validator;

class OrderForm extends Form
{
    protected function _buildSchema(Schema $schema)
    {
        return $schema;
    }

    protected function _buildValidator(Validator $validator)
    {
        // ■バリデーション設定
        $validator
        // ・サイズ1
        //必須チェック
        ->notEmpty('MeasSize1', ITEM['SIZE'].MSG['MSG_COMMON_0013']);

        return $validator; 
    }

    protected function _execute(array $data)
    {
        return true;
    }
}