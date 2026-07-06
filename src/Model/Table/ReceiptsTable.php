<?php
namespace App\Model\Table;
use Cake\ORM\Table;

class ReceiptsTable extends Table {

    public function initialize(array $config) {
        //テーブル定義
        $this->setTable('tbreceipt');
    }

}