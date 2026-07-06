<?php
namespace App\Controller\Component;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;
use Cake\Mailer\Email;

class EmailComponent extends Component
{

    /*メール送信*/
    public function sendEmail($to, $subject, $body)
    {
        $email = new Email("default");
        $email->setTo($to)
              ->setSubject($subject);

        $ret = true;
        try {
            $email->send($body);
        } catch (\Exception $e) {
            $ret = false;
        }

        return $ret;
    }

    /*採寸予約完了メールテンプレート取得*/
    public function reservation() {
        //テーブル定義
        $this->Mailtemplates = TableRegistry::get('tbmailtemplate');
        //テンプレート取得
        $reservation = $this->Mailtemplates->find()
        ->where(['TemplateTitle' => "ご予約を受付ました"])
        ->where(['UpdSts !=' => 9]);

        foreach ($reservation as $value) {
            return $value;
        }
    }

    /*採寸予約変更メールテンプレート取得*/
    public function reservationChange() {
        //テーブル定義
        $this->Mailtemplates = TableRegistry::get('tbmailtemplate');
        //テンプレート取得
        $reservationChange = $this->Mailtemplates->find()
        ->where(['TemplateTitle' => "ご予約内容変更を受付ました"])
        ->where(['UpdSts !=' => 9]);

        foreach ($reservationChange as $value) {
            return $value;
        }
    }

    /*パスワード再発行メールテンプレート取得*/
    public function passwordRemind() {
        //テーブル定義
        $this->Mailtemplates = TableRegistry::get('tbmailtemplate');
        //テンプレート取得
        $passwordRemind = $this->Mailtemplates->find()
        ->where(['TemplateTitle' => "パスワード再発行を受付ました"])
        ->where(['UpdSts !=' => 9]);

        foreach ($passwordRemind as $value) {
            return $value;
        }
    }

    /* 採寸予約リマインドメールテンプレート取得 */
    public function getTmpReservRem() {
        // 採寸予約リマインドメールテンプレート取得
        $this->Mailtemplates = TableRegistry::get('tbmailtemplate');
        $templates = $this->Mailtemplates->find()
        ->select([
            'TemplateTitle',
            'TemplateText',
            'RemindDaysAgo'
        ])
        ->where([
            'TemplateTitle' => 'ご予約いただいた%採寸予約日%採寸のご案内',
            'UpdSts !=' => 9
        ]);

        foreach ($templates as $template) {
            return $template;
        }
    }

    /* 採寸予約リマインド対象生徒取得 */
    public function getReservStu($condDay) {
        // ・対象生徒取得処理
        $this->Students = TableRegistry::get('Students');
        // 採寸日フォーマット
        $measDate = $this->Students->find()->func()->date_format([
            'MeasDate' => 'literal',
            "'%Y-%m-%d'" => 'literal'
        ]);
        // 対象生徒取得
        $students = $this->Students->find()
        ->select([
            'SchCode',
            'MeasDate',
            'LName',
            'FName',
            'AtndTime',
            'Email',
            'TransferFLG'
        ])
        ->where(function ($exp) use($measDate, $condDay) {
            return $exp
            ->eq($measDate, $condDay)
            ->notEq('Students.UpdSts', DIV_UPD['DELETE']);
        })
        ->matching('Schools', function($q) {
            return $q
            ->select([
                'EcFlg'
            ])
            ->where([
                'Schools.UpdSts !=' => DIV_UPD['DELETE']
            ]);
        })
        ->matching('Courses', function($q) {
            return $q
            ->select([
                'UpperGradeFLG'
            ])
            ->where([
                'Courses.UpdSts !=' => DIV_UPD['DELETE']
            ]);
        });

        return $students;
    }

    /* 入金リマインドメールテンプレート取得(セブンイレブン) */
    public function getTmpPaymentSeven() {
        // メールテンプレート取得
        $query = TableRegistry::get('tbmailtemplate')->find();
        $templates = $query
        ->select([
            'TemplateTitle',
            'TemplateText',
            'RemindDaysAgo'
        ])
        ->where([
            'TemplateTitle' => 'ご注文いただいた商品のお支払い期限のご案内（セブンイレブン）',
            'UpdSts !=' => 9
        ]);

        foreach ($templates as $template) {
            return $template;
        }
    }

    /* 入金リマインドメールテンプレート取得(その他) */
    public function getTmpPaymentOther() {
        // メールテンプレート取得
        $query = TableRegistry::get('tbmailtemplate')->find();
        $templates = $query
        ->select([
            'TemplateTitle',
            'TemplateText',
            'RemindDaysAgo'
        ])
        ->where([
            'TemplateTitle' => 'ご注文いただいた商品のお支払い期限のご案内（その他）',
            'UpdSts !=' => 9
        ]);

        foreach ($templates as $template) {
            return $template;
        }
    }

    /* 入金リマインドメール対象生徒取得 */
    public function getPaymentStu() {
        // ・対象生徒取得処理
        $query = TableRegistry::get('PaymentRequest')->find();
        $students = $query
        ->select([
            'OdrId',
            'Amount',
            'ServiceOptionType',
            'ReceiptNumber',
            'HaraikomiUrl',
            'PayLimit'
        ])
        ->where([
            'PaymentRequest.UpdSts !=' => DIV_UPD['DELETE']
        ])
        ->matching('Students', function($q) {
            return $q
            ->select([
                'LName',
                'FName',
                'Email'
            ])
            ->where([
                'Students.UpdSts !=' => DIV_UPD['DELETE']
            ]);
        })
        ->contain('Receipts', function($q) use($query) {
            return $q
            ->select([
                'Receipts.OdrId',
                'RecTotal' => $query->func()->sum('RecSum')
            ])
            ->where([
                'Receipts.UpdSts !=' => DIV_UPD['DELETE']
            ]);
        })
        ->matching('Orders', function($q) {
            return $q
            ->select([
                'OdrSum'
            ])
            ->where([
                'Orders.UpdSts !=' => DIV_UPD['DELETE']
            ]);
        });

        return $students;
    }

    /* 入金期限超過メールテンプレート取得 */
    public function getTmpPayLimitOver() {
        // メールテンプレート取得
        $query = TableRegistry::get('tbmailtemplate')->find();
        $templates = $query
        ->select([
            'TemplateTitle',
            'TemplateText',
            'RemindDaysAgo'
        ])
        ->where([
            'TemplateTitle' => 'ご注文いただいた商品のお支払い確認のお願い',
            'UpdSts !=' => 9
        ]);

        foreach ($templates as $template) {
            return $template;
        }
    }

    /* 入金期限超過メール対象生徒取得 */
    public function getPayLimitOverStu($condDay) {
        // ・対象生徒取得処理
        $query = TableRegistry::get('PaymentRequest')->find();
        // 支払期限フォーマット
        $payLimit = $query->func()->date_format([
            'PayLimit' => 'literal',
            "'%Y-%m-%d'" => 'literal'
        ]);
        // 対象生徒取得
        $students = $query
        ->select([
            'OdrId',
            'SettlementNum',
            'Amount',
            'ServiceOptionType',
            'ReceiptNumber',
            'HaraikomiUrl',
            'PayLimit'
        ])
        ->where(function ($exp) use($payLimit, $condDay) {
            return $exp
            ->lt($payLimit, $condDay)
            ->notEq('PaymentRequest.UpdSts', DIV_UPD['DELETE']);
        })
        ->matching('Students', function($q) {
            return $q
            ->select([
                'LName',
                'FName',
                'Email'
            ])
            ->where([
                'Students.UpdSts !=' => DIV_UPD['DELETE']
            ]);
        })
        ->contain('Receipts', function($q) use($query) {
            return $q
            ->select([
                'Receipts.OdrId',
                'RecTotal' => $query->func()->sum('RecSum')
            ])
            ->where([
                'Receipts.UpdSts !=' => DIV_UPD['DELETE']
            ]);
        })
        ->matching('Orders', function($q) {
            return $q
            ->select([
                'OdrSum',
                'SettlementOrdDate'
            ])
            ->where([
                'Orders.UpdSts !=' => DIV_UPD['DELETE']
            ]);
        });

        return $students;
    }

}