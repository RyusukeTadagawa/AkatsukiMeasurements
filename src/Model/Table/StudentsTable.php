<?php
namespace App\Model\Table;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class StudentsTable extends Table
{
    public function initialize(array $config) {
        // ・テーブル定義
        $this->setTable('tbstudent');
        // ・アソシエーション
        // 学校
        $this->hasOne('Schools', [
            'joinType' => 'INNNER',
            'foreignKey' => 'SchCode',
            'bindingKey' => 'SchCode'
        ]);
        // 学科
        $this->hasOne('Courses', [
            'joinType' => 'INNNER',
            'foreignKey' => 'CrsCode',
            'bindingKey' => 'CrsCode'
        ]);
    }
}