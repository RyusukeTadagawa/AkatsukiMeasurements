<?php
namespace App\Model\Entity;

use App\Auth\LegacyPasswordHasher;
use Cake\ORM\Entity;

class Student extends Entity {

    /* パスワードハッシュ化-参照カラム */
    protected $_accessible = [
        '*' => true,
        'id' => false
    ];
    
    /* パスワードハッシュ化 */
    protected function _setPassword($password) {
        if (strlen($password) > 0) {
            $hasher = new LegacyPasswordHasher();
            return $hasher->hash($password);
        }
    }

}