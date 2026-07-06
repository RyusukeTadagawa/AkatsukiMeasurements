<?php
namespace App\Model\Table;
use Cake\ORM\Table;

class SchoolsTable extends Table {

    public function initialize(array $config) {
        //テーブル定義
        $this->setTable('tbschool');
        //アソシエーション
        $this->hasMany('tbschoolfile', [
            'foreignKey' => 'SchCode',
            'bindingKey' => 'SchCode'
        ]);
    }

}