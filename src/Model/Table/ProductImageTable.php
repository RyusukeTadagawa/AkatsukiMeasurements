<?php
// add 20220815 商品画像表示
namespace App\Model\Table;
use Cake\ORM\Table;

class ProductImageTable extends Table {

    public function initialize(array $config) {
        //テーブル定義
        $this->setTable('tbproduct_image');
    }

}