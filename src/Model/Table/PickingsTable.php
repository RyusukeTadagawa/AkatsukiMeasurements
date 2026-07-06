<?php
namespace App\Model\Table;
use Cake\ORM\Table;

class PickingsTable extends Table {

    public function initialize(array $config) {
        //テーブル定義
        $this->setTable('tbstudent');
        // ・アソシエーション
        // 学校
        $this->belongsTo('Schools', [
            'joinType' => 'INNER',
            'foreignKey' => 'SchCode',
            'bindingKey' => 'SchCode'
        ]);
    }

}