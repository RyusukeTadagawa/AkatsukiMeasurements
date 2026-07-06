<?php
namespace App\Model\Table;
use Cake\ORM\Table;

class OrderdetailsTable extends Table {

    public function initialize(array $config) {
        //テーブル定義
        $this->setTable('tborderdetail');
        //アソシエーション
        $this->hasMany('Schoolitemdetails', [
            'foreignKey' => 'Id',
            'bindingKey' => 'schoolitemdetailid'
        ]);
    }

}