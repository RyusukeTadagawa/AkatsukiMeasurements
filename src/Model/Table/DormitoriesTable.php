<?php
namespace App\Model\Table;
use Cake\ORM\Table;

class DormitoriesTable extends Table {
    public function initialize(array $config) {
        //テーブル定義
        $this->setTable('tbdorm');
        //アソシエーション(学校寮詳細)
        $this->hasMany('tbschooldorm', [
            'foreignKey' => 'DrmCode',
            'bindingKey' => 'DrmCode'
        ]);
    }
}