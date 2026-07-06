<?php
namespace App\Model\Table;
use Cake\ORM\Table;

class SchoolitemsTable extends Table {

    public function initialize(array $config) {
        //テーブル定義
        $this->setTable('tbschoolitem');
    }

}