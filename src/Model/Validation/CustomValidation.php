<?php
namespace App\Model\Validation;

use Cake\Validation\Validation;
use Cake\Utility\Hash;

class CustomValidation extends Validation {
    //フリガナ未入力
     public static function kanaCheck() {
        if(!empty($value['LName']) && !empty($value['FName'])) {
            return true;
        } else {
            return false;
        }
    }
    //電話番号未入力
     public static function telCheck($value, $context) {
        $tel1 = Hash::get($context, 'Tel1');
        $tel2 = Hash::get($context, 'Tel2');
        $tel3 = Hash::get($context, 'Tel3');
        if(!empty($tel1) && !empty($tel2) && !empty($tel3)) {
            return true;
        } else {
            return false;
        }
    }
    //緊急連絡先未入力
    public static function mobileCheck() {
        if(!empty($value['Mobile1']) && !empty($value['Mobile2']) && !empty($value['Mobile3'])) {
            return true;
        } else {
            return false;
        }
    }
}