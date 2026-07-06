<?php
namespace App\Auth;
 
use Cake\Auth\AbstractPasswordHasher;
use Cake\Core\Configure;
 
class LegacyPasswordHasher extends AbstractPasswordHasher {
    //パスワードハッシュ化
    public function hash($password) {
        return $password;
    }
    //パスワード復号化
    public function check($password, $hashedPassword) {
        return $password === $hashedPassword;
    }
}