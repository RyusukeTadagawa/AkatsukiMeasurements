<?php
namespace App\Shell;

use Cake\Console\Shell;
use Cake\Mailer\Email;
use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;
use App\Controller\Component\EmailComponent;
use App\Controller\Component\CommonComponent;

class RemindMailShell extends Shell
{
    /* 共通処理 */
    public function initialize()
    {
        $this->Email = new EmailComponent(new ComponentRegistry());
        $this->Common = new CommonComponent(new ComponentRegistry());
    }

    /* 採寸予約日リマインドメール送信処理 */
    public function reservation()
    {
        // メールテンプレート取得
        $tmp = $this->Email->getTmpReservRem();
        // リマインドメール送信日取得
        $remindDay = $tmp->RemindDaysAgo;
        // 生徒テーブル検索条件生成
        $condDay = date('Y-m-d', strtotime($remindDay.'day'));
        // 対象生徒取得
        $students = $this->Email->getReservStu($condDay);
        // 対象生徒がいない場合処理中止
        if ($students->isEmpty()) {
            return;
        }

        // メール送信処理
        foreach ($students as $student) {
            // ・メール件名文字列置き換え処理
            // 採寸予約日フォーマット
            $measDate = date('Y年m月d日', strtotime($student->MeasDate));
            // メール件名文字列置き換え
            $replace = [
                '%採寸予約日%' => $measDate
            ];
            $templateTitle = str_replace(array_keys($replace), array_values($replace), $tmp->TemplateTitle);

            // ・メール本文文字列置き換え処理
            // 対象生徒の学校の電子購買部有無区分によって表示制御
            $note = ($student->_matchingData['Schools']->EcFlg == COMMON_FLG['TRUE']) ? ITEM['EXANUM'] : ITEM['MEMBER_ID'];
            // ログインURLのパラメータ生成
            $schCode = $student->SchCode;
            $upperFlg = ($student->_matchingData['Courses']->UpperGradeFLG == COMMON_FLG['TRUE']) ? DIV_COMMON['ON'] : DIV_COMMON['OFF'];
            $transFlg = ($student->TransferFLG == COMMON_FLG['TRUE']) ? DIV_COMMON['ON'] : DIV_COMMON['OFF'];
            $param = $this->Common->getPrmFromStu($schCode, $upperFlg, $transFlg);
            // メール本文文字列置き換え
            $replace = [
                '%苗字%' => $student->LName,
                '%名前%' => $student->FName,
                '%来場案内%' => $student->AtndTime,
                '{受験番号・会員ID}' => $note,
                '%ログインURL%' => LOGIN_URL.$param
            ];
            $templateText = str_replace(array_keys($replace), array_values($replace), $tmp->TemplateText);

            // ・宛先、件名、本文を設定
            $to = $student->Email;
            $subject = $templateTitle;
            $body = $templateText;

            // ・メール送信
            $sendMail = $this->Email->sendEmail($to, $subject, $body);
            // メール送信エラーが起きた場合、処理を中止し、次のループへ
            if ($sendMail == false) {
                continue;
            }
        }
    }

    /* 入金リマインドメール送信処理 */
    public function payment()
    {
        // 対象生徒取得
        $students = $this->Email->getPaymentStu();
        // 対象生徒がいない場合処理中止
        if ($students->isEmpty()) {
            return;
        }

        //メール送信処理
        foreach ($students as $student) {
            // 既に入金がされている場合
            if (!empty($student->receipts)) {
                // 入金金額の合計が申込金額を上回っていれば処理中止
                if ($student->_matchingData['Orders']->OdrSum <= current($student->receipts)->RecTotal) {
                    continue;
                }
            }

            // ・メールテンプレート取得処理
            // メールテンプレート検索条件生成
            $condTmp = $student->ServiceOptionType;
            // コンビニ種類が空だった場合処理を中止し、次のループへ
            if (is_null($condTmp)) {
                continue;
            }

            // メールテンプレート取得
            $tmp = ($condTmp == DIV_COMBINI['SEVEN']) ? $this->Email->getTmpPaymentSeven() : $this->Email->getTmpPaymentOther();

            // リマインドメール送信日取得
            $remindDay = $tmp->RemindDaysAgo;

            // メール本文文字列置き換え
            $replace = [
                '%苗字%' => $student->_matchingData['Students']->LName,
                '%名前%' => $student->_matchingData['Students']->FName,
                '%注文番号%' => $student->OdrId,
                '%支払金額%' => number_format($student->Amount),
                '%コンビニ受付番号%' => $student->ReceiptNumber,
                '%払込票URL%' => $student->HaraikomiUrl,
                '%支払期限%' => $student->PayLimit
            ];
            $templateText = str_replace(array_keys($replace), array_values($replace), $tmp->TemplateText);

            // 支払期限、リマインドメール送信日フォーマット
            $payLimit = date('Y-m-d', strtotime($student->PayLimit));
            $remindDay = date('Y-m-d', strtotime($remindDay.'day'));

            // 支払期限とリマインドメール送信日が一致する場合
            if ($payLimit == $remindDay) {
                // 宛先、件名、本文を設定
                $to = $student->_matchingData['Students']->Email;
                $subject = $tmp->TemplateTitle;
                $body = $templateText;

                // ・メール送信
                $sendMail = $this->Email->sendEmail($to, $subject, $body);
                // メール送信エラーが起きた場合、処理を中止し、次のループへ
                if ($sendMail == false) {
                    continue;
                }
            }
        }
    }

    /* 入金期限超過メール送信処理 */
    public function payLimitOver()
    {
        // メールテンプレート取得
        $tmp = $this->Email->getTmpPayLimitOver();
        // 決済申請テーブル検索条件生成
        $condDay = date('Y-m-d');
        // 対象生徒取得
        $students = $this->Email->getPayLimitOverStu($condDay);
        // 対象生徒がいない場合処理中止
        if ($students->isEmpty()) {
            return;
        }

        // メール送信処理
        foreach ($students as $student) {
            // 既に入金がされている場合
            if (!empty($student->receipts)) {
                // 入金金額の合計が申込金額を上回っていれば処理中止
                if ($student->_matchingData['Orders']->OdrSum <= current($student->receipts)->RecTotal) {
                    continue;
                }
            }

            // ・メール本文文字列置き換え処理
            // 支払先コンビニによって表示制御
            $combini = ($student->ServiceOptionType == DIV_COMBINI['SEVEN']) ? COMBINI['SEVEN'] : COMBINI['OTHER'];
            // 決済申請日フォーマット
            $settlementOrdDate = date('Y/m/d', strtotime($student->_matchingData['Orders']->SettlementOrdDate));
            // メール本文文字列置き換え
            $replace = [
                '%苗字%' => $student->_matchingData['Students']->LName,
                '%名前%' => $student->_matchingData['Students']->FName,
                '%注文番号%' => $student->OdrId,
                '%決済番号%' => $student->SettlementNum,
                '%支払金額%' => number_format($student->Amount),
                '%支払先ストア%' => $combini,
                '%コンビニ受付番号%' => $student->ReceiptNumber,
                '%払込票URL%' => $student->HaraikomiUrl,
                '%決済申請日%' => $settlementOrdDate,
                '%支払期限%' => $student->PayLimit
            ];
            $templateText = str_replace(array_keys($replace), array_values($replace), $tmp->TemplateText);

            // ・宛先、件名、本文を設定
            $to = $student->_matchingData['Students']->Email;
            $subject = $tmp->TemplateTitle;
            $body = $templateText;

            // ・メール送信
            $sendMail = $this->Email->sendEmail($to, $subject, $body);
            // メール送信エラーが起きた場合、処理を中止し、次のループへ
            if ($sendMail == false) {
                continue;
            }
        }
    }

}
