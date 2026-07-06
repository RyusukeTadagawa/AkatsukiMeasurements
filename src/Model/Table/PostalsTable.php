<?php
namespace App\Model\Table;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class PostalsTable extends Table {
    public function initialize(array $config) {
        //テーブル定義
        $this->setTable('tbpostal');
    }
}