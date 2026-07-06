<?php
namespace App\Model\Table;
use Cake\ORM\Table;

class PaymentRequestTable extends Table
{

    public function initialize(array $config) {
        // ・テーブル定義
        $this->setTable('tbpaymentrequest');
        // ・アソシエーション
        // 生徒
        $this->hasOne('Students', [
            'joinType' => 'INNNER',
            'foreignKey' => 'Id',
            'bindingKey' => 'studentid'
        ]);
        // 申込
        $this->hasOne('Orders', [
            'joinType' => 'INNNER',
            'foreignKey' => 'Id',
            'bindingKey' => 'OdrId'
        ]);
        // 入金
        $this->hasMany('Receipts', [
            'joinType' => 'LEFT',
            'foreignKey' => 'OdrId',
            'bindingKey' => 'OdrId'
        ]);
    }

}