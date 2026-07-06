<?php
use Cake\Core\Configure;

return [
    // ■パス
    // ログインURL
    define('LOGIN_URL', 'https://c-eiwa122s.ss-school.com/students/login'),

    // ■EC-CUBE暗号化キー
    define('AUTH_MAGIC', 'SdJdqrdxBBqMLz6XTKLHBRjHbZTT0D5c'),

    // ■定数
    // CSS
    // スマホのみ改行
    define('NEWLINE_SP', '<br class="br_sp">'),
    // 半角スペース
    define('H_SPACE', '&nbsp;'),
    // 表示制御
    define('DISPLAY', [
        'BLOCK' => 'display: block;',
        'NONE' => 'display: none;'
    ]),

    // 画面タイトル
    define('PAGE_TITLE', [
        // 共通
        'COMMON' => '採寸ナビゲーション',
        // 学校選択画面
        'SCH_SELECT' => '学校選択',
        // メニュー画面
        'MENU' => '採寸予約・ログイン',
        // 採寸予約・入力画面
        'RESERVATION' => '採寸予約・入力',
        // 採寸予約・確認画面
        'RESERVATION_CONF' => '採寸予約・確認',
        // 採寸予約・完了画面
        'RESERVATION_DONE' => '採寸予約・完了',
        // 採寸予約・カレンダー画面
        'CALENDER' => '採寸予約・カレンダー',
        // ログイン画面
        'LOGIN' => 'ログイン',
        // 商品一覧・購入登録画面
        'PURCHASE_LIST' => '商品一覧・購入登録',
        // 商品購入登録画面
        'PURCHASE_ITEM' => '商品購入登録',
        // 変更履歴画面
        'HISTORY' => '変更履歴',
        // パスワード変更画面
        'PASSWORD_CHANGE' => 'パスワード変更',
        // パスワード変更・完了画面
        'PASSWORD_CHANGE_DONE' => 'パスワード変更・完了',
        // パスワード再発行
        'PASSWORD_REM' => 'パスワード再発行',
        // パスワード再発行・完了画面
        'PASSWORD_REM_DONE' => 'パスワード再発行・完了',
        // 納品書確認画面
        'DELIVERYNOTE' => '納品書',
    ]),

    // ヘッダータイトル
    define('HEADER_TITLE', [
        'PRIVATE' => '採寸ナビゲーション'.NEWLINE_SP.'',
        'PUBLIC' => '採寸ナビゲーション'.NEWLINE_SP.'',
    ]),

    // ナビメニュー
    define('NAV_MENU', [
        'MENU01' => '商品一覧･購入登録',
        'MENU02' => '採寸予約･個人情報変更',
        'MENU03' => 'パスワード変更',
        'MENU04' => '変更履歴'
    ]),

    // 項目名
    define('ITEM', [
        'MUST' => '※必須',
        'OPTIONAL' => '&nbsp;&nbsp;&nbsp;',
        'ATND_TIME' => '来場予定',
        'SCH_GRADE' => '学年',
        'EXANUM' => '受験番号',
        'EXANUM_UP' => '学年・クラス・出席番号',
        'MEMBER_ID' => '会員ID',
        'STU_NO' => '学籍番号',
        'PASSWORD' => 'パスワード',
        'PASSWORD_CONF' => 'パスワード(確認用)',
        'PASSWORD_BEFORE' => 'パスワード(変更前)',
        'PASSWORD_AFTER' => 'パスワード(変更後)',
        'COURSE' => '科',
        'KANA' => 'フリガナ',
        'LNAME_KANA' => 'セイ',
        'FNAME_KANA' => 'メイ',
        'NAME' => '氏名',
        'LNAME' => '姓',
        'FNAME' => '名',
        'GAIJI' => '氏名外字使用',
        'SEX' => '性別',
        'MALE' => '男子',
        'FEMALE' => '女子',
        'ZIP' => '郵便番号',
        'PREF' => '都道府県',
        'CITY' => '市区町村',
        'ADDR1' => '町域番地',
        'ADDR2' => 'ビル・マンション名',
        'TEL' => 'TEL',
        'MOBILE' => '日中連絡先',
        'EMAIL' => 'メールアドレス',
        'SEND' => 'お届け先',
        'DORM' => '寮選択',
        'SAMAKATA' => '様方',
        'SEND_TEL' => 'お届け先TEL',
        'TALL' => '身長',
        'CM' => 'cm',
        'WHEIGHT' => '体重',
        'KG' => 'kg',
        'UNIFRM_NAME' => '刺繍',
        'BIRTHDAY' => '生年月日',
        'PERSONAL' => '個人情報の取り扱いについて',
        'UPPERGRADE' => '高学年',
        'FRESHMAN' => '新入生',
        'RECEPTION_KEY' => '会場コード',
        'SIZE' => 'サイズ',
        'CNT' => '数量',
        'DISCONTINUED_NOTE' => '採寸中断（体調不良等により）',
        'DISCONTINUED_MSG' => '再開する場合は会場コードを入力して下さい。',
        'MEASURING_METHOD' => '採寸方法',
        'INFO' => 'お知らせ',
    ]),

    // 会社情報
    define('COMPANY', [
        'NAME' => 'アカツキ商事株式会社',
        'ZIP' => '130-8577',
        'ADDRESS' => '東京都墨田区両国２丁目1-3',
        'TEL' => '03-6679-4275',
        'FAX' => '03-3635-4410'
    ]),

    //コピーライト
//    define('COPYRIGHT', 'copyright &copy; JGS Corporation. All rights Reserved.'),
    define('COPYRIGHT', ''),

    // お届け先
    define('SEND', [
        'NONE' => '上記と同じ',
        'CHANGE' => 'お届け先変更'
    ]),

    // 入金状況
    define('REC_STS', [
        'END' => '入金済',
        'OVER' => '過入金',
        'REST' => '一部入金',
        'NONE' => '未入金'
    ]),

    // コンビニ種別
    define('COMBINI', [
        'SEVEN' => 'セブンイレブン',
        'OTHER' => 'ローソン、ファミリーマート等'
    ]),

    // フッターテキスト
    define('FOOTER_TEXT', '※当サイトではJavaScriptを使用しております。ブラウザの設定を有効にしてご利用ください。JavaScriptを無効とされている場合、メニューバーなど一部の機能が正しく機能しない、もしくは正しく表示されないことがございます。JavaScriptの項目を有効に設定、もしくは有効なブラウザにてご利用頂きますよう宜しくお願い致します。'),

    // 遷移先分岐
    // ログイン画面・ログインボタン押下時
    define('LOGIN_DIV', [
        'STUDENTS' => 'Students',
        'DELIVERYNOTES' => 'Deliverynotes',
        'ORDERS' => 'Orders',
        'RESERVATION' => 'reservation',
        'DELIVERY_LIST' => 'deliveryList',
        'PURCHASE_LIST' => 'purchaseList'
    ]),
    // メニュー画面・採寸予約/ログインボタン押下時
    define('MENU_DIV', [
        'RESERV' => 0,
        'LOGIN' => 1
    ]),
    // 商品一覧・購入登録・決済ボタン押下時
    define('SETTLE_DIV', [
//        'COMBINI' => '/web/cvs/Authorize.php',
        'COMBINI' => '/web/other/OtherAuthorize.php',
        'OTHER' => '/web/other/OtherAuthorize.php'
    ]),
    // 商品一覧・購入登録・キャンセルボタン押下時
    define('CANCEL_DIV', [
//        'COMBINI' => '/web/cvs/Cancel.php',
        'COMBINI' => '/web/other/OtherCancel.php',
        'OTHER' => '/web/other/OtherCancel.php'
    ]),

    // ■区分
    // 共通
    define('DIV_COMMON', [
        'ON' => 1,
        'OFF' => 0,
    ]),

    // 性別
    define('DIV_SEX', [
        'MALE' => 1,
        'FEMALE' => 2,
    ]),

    // 更新区分
    define('DIV_UPD', [
        'INSERT' => 1,
        'UPDATE' => 2,
        'DELETE' => 9
    ]),

    // 体操着刺繍文字区分
    define('DIV_LANG', [
        'NONE' => 0,
        'KANJI' => 1,
        'ROMAJI' => 2
    ]),

    // 届先区分
    define('DIV_SEND', [
        'NONE' => 0,
        'CHANGE' => 1,
    ]),

    // コンビニ種類
    define('DIV_COMBINI', [
        'SEVEN' => 'sej',
        'OTHER' => 'econ',
    ]),

    // 汎用的な判定フラグ(元電子購買部有無区分)
    define('COMMON_FLG', [
        'TRUE' => 1,
        'FALSE' => 0,
    ]),

    // 高学年パラメータ
    define('UPPERGRADE_PRM', [
        'OTHER' => 0,
        'UPPER' => 1,
    ]),

    // 転入生パラメータ
    define('TRANSFER_PRM', [
        'OTHER' => 0,
        'TRANS' => 1,
    ]),

    // 採寸状態
    define('MEAS_STS', [
        'RESERV' => 1,
        'RECEPT' => 2,
        'SETTLE' => 3,
        'DISCONTINUED' => 9
    ]),

    // お問い合わせ
    define('CONTACT', [
        'NAME' => '',
        'SCHOOLSTAR_NAME' => '',
    ]),

    // スクールスター専用学校コード
    // この学校コード以上の場合はスクールスターと判定する。
    define('SCHCODE_SP',[
    	'CODE' => 1001,
    ]),	
    
    // スクールスター専用学校コード
    // この学校コードの採寸日がカレンダーに表示される。
    define('SCHSTAR_CODE', [
    	'CODE' => 1001,
    ]),
    
    //体操着刺繍表示学校コード(埼玉栄のみ)
    define('UNIFRM_SCHOOL', [
    	'CODE' => 9999,
    ]),
    
    //体操着刺繍表示学科コード(埼玉栄：保体科、保体科(内進)のみ)
    define('UNIFRM_COURSE', [
    	'CODE1' => 05,
    	'CODE2' => 06,
    ]),

    // 採寸方法
    define('MEASURING_METHOD', [
        'VENUE' => '採寸会場',
        'HOME' => '自宅注文'
    ]),


    // 採寸方法（採寸会場、自宅採寸）
    define('DIV_MEASURING_METHOD', [
        'VENUE' => 0,
        'HOME' => 1,
    ]),
];
