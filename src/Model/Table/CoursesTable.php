<?php
namespace App\Model\Table;
use Cake\ORM\Table;

class CoursesTable extends Table {
    public function initialize(array $config) {
        //テーブル定義
        $this->setTable('tbcourse');
        //アソシエーション(学校詳細マスタ)
        $this->hasMany('tbschoolcourse', [
            'foreignKey' => 'CrsCode',
            'bindingKey' => 'CrsCode'
        ]);
    }
}