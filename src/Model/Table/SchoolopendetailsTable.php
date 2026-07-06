<?php
namespace App\Model\Table;
use Cake\ORM\Table;

class SchoolopendetailsTable extends Table {
    public function initialize(array $config) {
        //テーブル定義
        $this->setTable('tbschoolopendetail');
        //アソシエーション(生徒)
        $this->hasOne('Students', [
            'joinType' => 'LEFT',
            'foreignKey' => 'MeasDate',
            'bindingKey' => 'TimeFrame_ST'
        ]);
        //アソシエーション(採寸予定日)
        $this->hasOne('Schoolopens', [
            'foreignKey' => 'Id',
            'bindingKey' => 'tbschoolopen_id'
        ]);
    }
}