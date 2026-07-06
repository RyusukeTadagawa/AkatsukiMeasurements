<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\Event;
use Cake\ORM\TableRegistry;
use Cake\Core\Configure;
use App\Form\OrderForm;

class OrdersController extends AppController
{
    /* 共通処理 */
    public function beforeFilter(Event $event)
    {
        // ■変数
        //ログイン生徒の商品一覧
        $this->itemLists = $this->Order->itemLists();
        $this->set('itemLists', $this->itemLists);
        //ログイン生徒の商品一覧(配列数)
        $itemListsArray = $this->itemLists->toArray();
        $this->set(compact('itemListsArray'));
        //ログイン生徒の購入一覧
        $purchaseLists = $this->Order->purchaseLists();
        $this->set(compact('purchaseLists'));
        //ログイン生徒の購入一覧(配列数)
        $purchaseListsArray = $purchaseLists->toArray();
        $this->set(compact('purchaseListsArray'));
        //ログイン生徒の申込内容
        $this->order = $this->Order->order();
        $this->set('order', $this->order);
        //ログイン生徒の入金内容
        $this->receipt = $this->Order->receipt();
        $this->set('receipt', $this->receipt);
        // 本日の受付キー
        $this->receptionKey = $this->PlanDate->receptionKey();

        // セッションが無効になっている場合、ログイン画面へ遷移
        if ($this->Common->checkSession() == false) {
            $this->redirect([
                'controller' => 'Students',
                'action' => 'login',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }
    }

    /* 商品一覧・購入登録画面 */
    public function purchaseList()
    {
        // タイトル
        $title = PAGE_TITLE['PURCHASE_LIST'];
        $this->set(compact('title'));

        // ■画面読込時にログイン生徒情報を更新
        $student = $this->Common->reloadStudent();
        $this->Auth->setUser($student);

        // ■お支払い状況取得
        // 入金がある場合
        if ($this->receipt->RecTotal) {
            // 入金済
            if ($this->receipt->RecTotal == $this->order->OdrSum) {
                $settlementSts = REC_STS['END'];
                $this->set(compact('settlementSts'));
            // 過入金
            } else if ($this->receipt->RecTotal > $this->order->OdrSum) {
                $settlementSts = REC_STS['OVER'];
                $this->set(compact('settlementSts'));
            // 一部入金
            } else if ($this->receipt->RecTotal < $this->order->OdrSum && $this->receipt->RecTotal != 0) {
                $settlementSts = REC_STS['REST'];
                $this->set(compact('settlementSts'));
            // 未入金
            } else {
                $settlementSts = REC_STS['NONE'];
                $this->set(compact('settlementSts'));
            }
        } 
        // 入金がない場合
        if (!$this->receipt->RecTotal) {
            $settlementSts = REC_STS['NONE'];
            $this->set(compact('settlementSts'));
        }

        // ■ログイン生徒のキャンセル期限取得
        // ログイン生徒の採寸状態が決済の場合
        if ($this->loginStudent->MeasSts == MEAS_STS['SETTLE']) {
            // ・生徒情報取得
            // 学校コード
            $schCode = $this->loginStudent->SchCode;
            $this->set(compact('schCode'));
            // 受付日時
            $receiptDate = $this->loginStudent->ReceiptDatetime;
            $receiptDate = date('Y-m-d', strtotime($receiptDate));
            $this->set(compact('receiptDate'));

            // ・キャンセル期限取得
            $cancelDeadLine = $this->PlanDate->getCancelDeadLine($schCode, $receiptDate);
            $cancelDeadLine = date('Y-m-d H:i:s', strtotime($cancelDeadLine));
            $this->set(compact('cancelDeadLine'));
        }

        // ■中断ボタン押下時
        if ($this->request->getData('DiscontinuedBtn') == 1) {
	            // 生徒情報更新
	            $this->Students = TableRegistry::get('Students');
	            $this->Students = TableRegistry::getTableLocator()->get('Students');
	            $student = $this->Students->get($this->session->read('Auth.User.Id'));
	            $student->MeasSts = 9;
	            $student->ReceiptDatetime = NULL;
	            $this->Students->save($student);

	            return $this->redirect([
	                'action' => 'purchaseList',
	                'SchCode' => $this->request->getQuery('SchCode'),
	                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
	                'TransferFLG' => $this->request->getQuery('TransferFLG')
	            ]);
		}

        // ■受付ボタン押下時
        if ($this->request->getData('receptionBtn') == 1) {

			// 複数端末でログインを実施された際に注文データが複数できる事を防ぐ処置
			// 2020.02.09 時点では同一生徒が複数回採寸アプリを使用する想定ではない為
			// 将来的にスクールスターは複数回の購入が可能になるので、その際に当処理は再度検証が必要
			// 但し複数回購入する際は一旦未受付に戻すことになる為、おそらくこのチェックで問題ないはず
        	// 受付キー入力時に既に受付済みだった場合、以降の処理は行わない。
            if ($this->session->read('Auth.User.MeasSts') != "1") {
                return;
            }

            // ・入力チェック ※受験番号先頭3桁が「999」はチェックを行わない
			if (substr($this->session->read('Auth.User.ExaNum'), 0, 3) != "999") {
	            // 未入力の場合
	            if ($this->request->getData('receptionKey') == "") {
	                $this->Flash->error(ITEM['RECEPTION_KEY'].MSG['MSG_COMMON_0013'], ['key' => 'receptionKey']);
	                return;
	            }
	            // 受付パスワードが取得できなかった場合
	            if (empty($this->receptionKey->ReceptionKey)) {
	                $this->Flash->error(ITEM['RECEPTION_KEY'].MSG['MSG_COMMON_0012'], ['key' => 'receptionKey']);
	                return;
	            }
	            // 受付パスワード不一致の場合
	            if ($this->request->getData('receptionKey') != $this->receptionKey->ReceptionKey) {
	                $this->Flash->error(ITEM['RECEPTION_KEY'].MSG['MSG_COMMON_0012'], ['key' => 'receptionKey']);
	                return;
	            }
			}

			// 現在のステータスが「9」の場合
			// 生徒情報のみを更新して画面に戻す
            if ($this->session->read('Auth.User.MeasSts') == 9) {

	            // 生徒情報更新
	            $this->Students = TableRegistry::get('Students');
	            $this->Students = TableRegistry::getTableLocator()->get('Students');
	            $student = $this->Students->get($this->session->read('Auth.User.Id'));
	            $student->MeasSts = 2;
	            $student->ReceiptDatetime = date('Y-m-d H:i:s');
	            $this->Students->save($student);

	            return $this->redirect([
	                'action' => 'purchaseList',
	                'SchCode' => $this->request->getQuery('SchCode'),
	                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
	                'TransferFLG' => $this->request->getQuery('TransferFLG')
	            ]);
            }
			

            // 生徒情報更新
            $this->Students = TableRegistry::get('Students');
            $this->Students = TableRegistry::getTableLocator()->get('Students');
            $student = $this->Students->get($this->session->read('Auth.User.Id'));
            $student->MeasSts = 2;
            $student->ReceiptDatetime = date('Y-m-d H:i:s');
            $this->Students->save($student);

            // 申込テーブル作成
            $this->Orders = TableRegistry::get('Orders');
            $this->Orders = TableRegistry::getTableLocator()->get('Orders');
            $order = $this->Orders->newEntity();
            $order->SchCode = $this->session->read('Auth.User.SchCode');
            $order->CrsCode = $this->session->read('Auth.User.CrsCode');
            $order->EnterNendo = $this->session->read('Auth.User.EnterNendo');
            $order->ExaNum = $this->session->read('Auth.User.ExaNum');
            $order->studentid = $this->session->read('Auth.User.Id');
            $order->OrdDate = date('Y-m-d');
            $order->UpdSts = 1;
            $order->EntAct = $this->session->read('Auth.User.ExaNum');
            $order->UpdAct = $this->session->read('Auth.User.ExaNum');
            if ($this->Orders->save($order)) {
                $id = $order->Id;
            }

            // スクールスターの場合は処理終了
            if ($this->currentSchool->EcFlg == COMMON_FLG['FALSE']) {
                //リダイレクト
                return $this->redirect([
                    'action' => 'purchaseList',
                    'SchCode' => $this->request->getQuery('SchCode'),
                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                    'TransferFLG' => $this->request->getQuery('TransferFLG')
                ]);
                return;
            }

            // 防災グッズ取得
            $disastergoods = $this->Order->disastergoods();
            $disastergoodsDtl = $this->Order->disastergoodsDtl();

            // 氏名印取得
            $namestamp = $this->Order->namestamp();
            $namestampDtl = $this->Order->namestampDtl();

            // 宅配料取得
            $deliveryFee = $this->Order->deliveryFee();
            $deliveryFeeDtl = $this->Order->deliveryFeeDtl();

            // 振込手数料取得
            $TransferFee = $this->Order->transferFee();
            $TransferFeeDtl = $this->Order->transferFeeDtl();

            // 防災グッズのデータがある場合
            if ($disastergoods) {
                // 申込明細テーブル作成(防災グッズ)
                $this->Orderdetails = TableRegistry::get('Orderdetails');
                $this->Orderdetails = TableRegistry::getTableLocator()->get('Orderdetails');
                $orderdetail = $this->Orderdetails->newEntity();
                $orderdetail->OdrId = $id;
                $orderdetail->studentid = $this->session->read('Auth.User.Id');
                $orderdetail->schoolitemdetailid = $disastergoodsDtl->Id;
                $orderdetail->EnterNendo = $this->session->read('Auth.User.EnterNendo');
                $orderdetail->ItemCode = $disastergoodsDtl->ItemCode;
                $orderdetail->JANCode = $disastergoodsDtl->JANCode;
                $orderdetail->DispOdr = $disastergoods->DispOdr;
                $orderdetail->OdrCnt = 1;
                $orderdetail->MeasSize1 = $disastergoodsDtl->MeasSize1;
                $orderdetail->MeasSize2 = $disastergoodsDtl->MeasSize2;
                $orderdetail->ChangeDiv = 0;
                $orderdetail->UpdSts = 1;
                $orderdetail->EntAct = $this->session->read('Auth.User.ExaNum');
                $orderdetail->UpdAct = $this->session->read('Auth.User.ExaNum');
                $this->Orderdetails->save($orderdetail);

                // 申込テーブル金額追加
                $order = $this->Orders->get($id);
                $order->OdrSum = $order->OdrSum + $disastergoodsDtl->SellTaxPrice;
                $this->Orders->save($order);
            }

            // 氏名印のデータがある場合
            if ($namestamp) {
                // 申込明細テーブル作成(防災グッズ)
                $this->Orderdetails = TableRegistry::get('Orderdetails');
                $this->Orderdetails = TableRegistry::getTableLocator()->get('Orderdetails');
                $orderdetail = $this->Orderdetails->newEntity();
                $orderdetail->OdrId = $id;
                $orderdetail->studentid = $this->session->read('Auth.User.Id');
                $orderdetail->schoolitemdetailid = $namestampDtl->Id;
                $orderdetail->EnterNendo = $this->session->read('Auth.User.EnterNendo');
                $orderdetail->ItemCode = $namestampDtl->ItemCode;
                $orderdetail->JANCode = $namestampDtl->JANCode;
                $orderdetail->DispOdr = $namestamp->DispOdr;
                $orderdetail->OdrCnt = 1;
                $orderdetail->MeasSize1 = $namestampDtl->MeasSize1;
                $orderdetail->MeasSize2 = $namestampDtl->MeasSize2;
                $orderdetail->ChangeDiv = 0;
                $orderdetail->UpdSts = 1;
                $orderdetail->EntAct = $this->session->read('Auth.User.ExaNum');
                $orderdetail->UpdAct = $this->session->read('Auth.User.ExaNum');
                $this->Orderdetails->save($orderdetail);

                // 申込テーブル金額追加
                $order = $this->Orders->get($id);
                $order->OdrSum = $order->OdrSum + $namestampDtl->SellTaxPrice;
                $this->Orders->save($order);
            }

            // 宅配料のデータがある場合
            if ($deliveryFee) {
                // 申込明細テーブル作成(宅配料)
                $this->Orderdetails = TableRegistry::get('Orderdetails');
                $this->Orderdetails = TableRegistry::getTableLocator()->get('Orderdetails');
                $orderdetail = $this->Orderdetails->newEntity();
                $orderdetail->OdrId = $id;
                $orderdetail->studentid = $this->session->read('Auth.User.Id');
                $orderdetail->schoolitemdetailid = $deliveryFeeDtl->Id;
                $orderdetail->EnterNendo = $this->session->read('Auth.User.EnterNendo');
                $orderdetail->ItemCode = $deliveryFeeDtl->ItemCode;
                $orderdetail->JANCode = $deliveryFeeDtl->JANCode;
                $orderdetail->DispOdr = $deliveryFee->DispOdr;
                $orderdetail->OdrCnt = 1;
                $orderdetail->MeasSize1 = $deliveryFeeDtl->MeasSize1;
                $orderdetail->MeasSize2 = $deliveryFeeDtl->MeasSize2;
                $orderdetail->ChangeDiv = 0;
                $orderdetail->UpdSts = 1;
                $orderdetail->EntAct = $this->session->read('Auth.User.ExaNum');
                $orderdetail->UpdAct = $this->session->read('Auth.User.ExaNum');
                $this->Orderdetails->save($orderdetail);

                // 申込テーブル金額追加
                $order = $this->Orders->get($id);
                $order->OdrSum = $order->OdrSum + $deliveryFeeDtl->SellTaxPrice;
                $this->Orders->save($order);
            }

            // 振込手数料のデータがある場合
            if ($TransferFee) {
                // 申込明細テーブル作成(振込手数料)
                $this->Orderdetails = TableRegistry::get('Orderdetails');
                $this->Orderdetails = TableRegistry::getTableLocator()->get('Orderdetails');
                $orderdetail = $this->Orderdetails->newEntity();
                $orderdetail->OdrId = $id;
                $orderdetail->studentid = $this->session->read('Auth.User.Id');
                $orderdetail->schoolitemdetailid = $TransferFeeDtl->Id;
                $orderdetail->EnterNendo = $this->session->read('Auth.User.EnterNendo');
                $orderdetail->ItemCode = $TransferFeeDtl->ItemCode;
                $orderdetail->JANCode = $TransferFeeDtl->JANCode;
                $orderdetail->DispOdr = $TransferFee->DispOdr;
                $orderdetail->OdrCnt = 1;
                $orderdetail->MeasSize1 = $TransferFeeDtl->MeasSize1;
                $orderdetail->MeasSize2 = $TransferFeeDtl->MeasSize2;
                $orderdetail->ChangeDiv = 0;
                $orderdetail->UpdSts = 1;
                $orderdetail->EntAct = $this->session->read('Auth.User.ExaNum');
                $orderdetail->UpdAct = $this->session->read('Auth.User.ExaNum');
                $this->Orderdetails->save($orderdetail);

                // 申込テーブル金額追加
                $order = $this->Orders->get($id);
                $order->OdrSum = $order->OdrSum + $TransferFeeDtl->SellTaxPrice;
                $this->Orders->save($order);
            }

            // リダイレクト
            return $this->redirect([
                'action' => 'purchaseList',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ]);
        }

        // ■決済ボタン押下時エラーメッセージ
        // 採寸状態 = 予約
        if ($this->request->getData('settlementNG') == 1) {
            $this->Flash->error(ITEM['RECEPTION_KEY'].MSG['MSG_COMMON_0013'], ['key' => 'receptionKey']);
        }
        // 採寸状態 = 受付、かつ購入商品未入力有り
        if ($this->request->getData('settlementNG') == 2) {
            $this->Flash->error(ITEM['SIZE']."または".ITEM['CNT'].str_replace('\r\n', '<br>', MSG['MSG_COMMON_0020']), ['key' => 'settlementNG', "escape" => false]);
        }
        // 採寸状態 = 受付、かつご請求残高0円
        if ($this->request->getData('settlementNG') == 3) {
            $this->Flash->error(str_replace('{0}', '0円', MSG['MSG_COMMON_0009']), ['key' => 'settlementNG', "escape" => false]);
        }
        // 遷移先未取得エラー
        if ($this->request->getData('settlementNG') == 4) {
            $this->Flash->error(MSG['MSG_COMMON_0110'], ['key' => 'settlementNG', "escape" => false]);
        }
    }

    /* 商品購入登録画面 */
    public function purchaseItem()
    {
        // タイトル
        $title = PAGE_TITLE['PURCHASE_ITEM'];
        $this->set(compact('title'));
        //画面の商品
        $item = $this->Order->item();
        $this->set(compact('item'));
        
        //add 20220815 商品画像表示
        $productImage = $this->Order->product_image($item->Id);
        $this->set(compact('productImage'));
        $school = $this->Order->school($this->loginStudent->SchCode);
        $this->set(compact('school'));
        //add 20220815 商品画像表示

        //サイズ2
        $MeasSize2 = $this->Order->MeasSize2();
        $this->set(compact('MeasSize2'));
        //区切り文字
        $separated = $this->Order->separated();
        $this->set(compact('separated'));
        //サイズ1 プルダウン選択肢用配列
        $selectMeasSize1 = $this->Order->selectMeasSize1();
        $this->set(compact('selectMeasSize1'));
        //別寸内容
        $EO = $this->Order->EO();
        $this->set(compact('EO'));
        //購入済み確認
        $purchaseDone = $this->Order->purchaseDone();
        //ログイン生徒の申込内容
        $order = $this->Order->order();
        $this->set(compact('order'));
        //別寸項目 空配列定義
        $order_EoNotes = array();
        $this->set(compact('order_EoNotes'));
        $otherOrder_EoNotes = array();
        $this->set(compact('otherOrder_EoNotes'));
        $UpdTimestamp = $this->Order->UpdTimestamp();
        $this->set(compact('UpdTimestamp'));

		// 2020.03.02 ADD ST Fujiwara 学校性別別のサイズ表リンクを設置
        // 学校、性別別サイズ表のＵＲＬを設定
        $Size_chart_PDF = "https://c-eiwa122s.ss-school.com/pdf/" . $this->loginStudent->SchCode. "_" . $this->loginStudent->Sex . ".pdf";
        $this->set(compact('Size_chart_PDF'));
		// 2020.03.02 ADD ED Fujiwara 学校性別別のサイズ表リンクを設置

        //購入情報取得
        if (!empty($purchaseDone)) {
            //サイズ
//2020.01.09 fujiwara
//            $order_MeasSize = $purchaseDone[0]->MeasSize1;
if (isset($separated->Separated)) {
            $order_MeasSize = $purchaseDone[0]->MeasSize1.$separated->Separated.$purchaseDone[0]->MeasSize2;
} else {
            $order_MeasSize = $purchaseDone[0]->MeasSize1;
}

            if (isset($separated->Separated)) {
                $order_MeasSize = explode($separated->Separated, $order_MeasSize);
                //サイズ1
                $order_MeasSize1 = $order_MeasSize[0];
                $this->set(compact('order_MeasSize1'));
                //サイズ2
                if (empty($order_MeasSize[1])) {
                    $order_MeasSize2 = "";
                    $this->set(compact('order_MeasSize2'));
                } else {
                    $order_MeasSize2 = $order_MeasSize[1];
                    $this->set(compact('order_MeasSize2'));
                }
                //サイズ2選択肢
                $selectMeasSize2_purchase = $this->Order->selectMeasSize2_purchase();
                $this->set(compact('selectMeasSize2_purchase'));
            } else {
                //サイズ1
                $order_MeasSize1 = $order_MeasSize;
                $this->set(compact('order_MeasSize1'));
                //股下
                $order_MeasLeg = $purchaseDone[0]->MeasSize2;
                $this->set(compact('order_MeasLeg'));
            }


            //別寸
            $order_EoNotes = $purchaseDone[0]->EoNotes;
            $order_EoNotes = explode("/", $order_EoNotes);
            $this->set(compact('order_EoNotes'));

            //申込数
            $order_OdrCnt = $purchaseDone[0]->OdrCnt;
            $this->set(compact('order_OdrCnt'));
            //更新日時保存(排他チェック用)
            $this->session->write('Check.UpdTimestamp', date('Y-m-d H:i:s', strtotime($purchaseDone[0]->UpdTimestamp)));
        }

        //購入情報取得(サイズ違い商品)
        if(!empty($purchaseDone[1])) {
            //サイズ
//2020.01.09 fujiwara
            //$otherOrder_MeasSize = $purchaseDone[1]->MeasSize1;
if (isset($separated->Separated)) {
            $otherOrder_MeasSize = $purchaseDone[1]->MeasSize1.$separated->Separated.$purchaseDone[1]->MeasSize2;
} else {
            $otherOrder_MeasSize = $purchaseDone[1]->MeasSize1;
}

            if (isset($separated->Separated)) {
                $otherOrder_MeasSize = explode($separated->Separated, $otherOrder_MeasSize);
                //サイズ1
                $otherOrder_MeasSize1 = $otherOrder_MeasSize[0];
                $this->set(compact('otherOrder_MeasSize1'));
                //サイズ2
                if (empty($otherOrder_MeasSize[1])) {
                    $otherOrder_MeasSize2 = "";
                    $this->set(compact('otherOrder_MeasSize2'));
                } else {
                    $otherOrder_MeasSize2 = $otherOrder_MeasSize[1];
                    $this->set(compact('otherOrder_MeasSize2'));
                }
                //サイズ2選択肢
                $selectMeasSize2_purchaseOther = $this->Order->selectMeasSize2_purchaseOther();
                $this->set(compact('selectMeasSize2_purchaseOther'));
            } else {
                //サイズ1
                $otherOrder_MeasSize1 = $otherOrder_MeasSize;
                $this->set(compact('otherOrder_MeasSize1'));
                //股下
                $otherOrder_MeasLeg = $purchaseDone[1]->MeasSize2;
                $this->set(compact('otherOrder_MeasLeg'));
            }


            //別寸
            $otherOrder_EoNotes = $purchaseDone[1]->EoNotes;
            $otherOrder_EoNotes = explode("/", $otherOrder_EoNotes);
            $this->set(compact('otherOrder_EoNotes'));


            //申込数
            $otherOrder_OdrCnt = $purchaseDone[1]->OdrCnt;
            $this->set(compact('otherOrder_OdrCnt'));
        }

        // 登録ボタン押下時
        if ($this->request->is('post')) {

            // ■サイズ1バリデーション
            // 注文数が0の場合はサイズ1の未入力を許容する
            if ($this->request->getData('OdrCnt') != 0) {
                // サイズ1バリデーション
                $formEntity = new OrderForm();
                if (!$formEntity->execute($this->request->getData())) {
                    // バリデーションフォーム再セット
                    $this->set('formEntity', $formEntity );
                    if (!empty($this->request->getData('MeasSize1_other'))) {
                        $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                        $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                    }
                    if ($this->request->getData('MeasSize1_other') == 'EO') {
                        $this->session->write('Check.Eo_otherCheck', 'NG');
                    }
                    if (!empty($this->request->getData('MeasLeg_other'))) {
                        $this->session->write('Check.MeasLeg_otherCheck', 'NG');
                    }
                    
                //2019.09.13 NISHI サイズ2選択肢
	                $selectMeasSize2_purchase = $this->Order->selectMeasSize2();
		            $this->set(compact('selectMeasSize2_purchase'));
		            $order_MeasSize2 = $this->request->getData('MeasSize2');
		            $this->set(compact('order_MeasSize2'));
                    
                    
        		//2019.09.13 NISHI サイズ2(サイズ違い)選択肢 
		            $selectMeasSize2_purchaseOther = $this->Order->selectMeasSize2_other();
		            $this->set(compact('selectMeasSize2_purchaseOther'));
		            $otherOrder_MeasSize2 = $this->request->getData('MeasSize2_other');
		            $this->set(compact('otherOrder_MeasSize2'));
                    
                    return;
                }
            }

                //股下バリデーション
                $MeasLeg = $this->Order->MeasLeg();
                $MeasLegCheck = 0;
                if ($MeasLeg == 0 ) {
                    $MeasLegCheck = 1;
                } else {
if ($this->request->getData('MeasSize1') != "EO") {
                    if (empty($this->request->getData('MeasLeg'))) {
                        if (!empty($this->request->getData('MeasSize1_other'))) {
                            if ($this->request->getData('MeasSize1_other') == "EO") {
                                $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                                $this->session->write('Check.Eo_otherCheck', 'NG');
                                $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                            } else {
                                $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                                $this->session->write('Check.MeasLeg_otherCheck', 'NG');
                                $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                            }
                        }
                        $this->session->write('Check.MeasLegCheck', 'NG');
                        $this->Flash->error($this->MSG_item['MeasLeg'].$this->MSG['MSG_COMMON_0013'], ['key' => 'MeasLeg']);
                    //下限・上限チェック
                    } else {
                        $MeasLegDetail = $this->Order->MeasLegDetail();
						// 下限、上限内に収まっているか　もしくはスクールスター、栄高校以外で入力値が999であればエラーにしない
                        if ($MeasLegDetail->lower_limit <= $this->request->getData('MeasLeg') && $MeasLegDetail->upper_limit >= $this->request->getData('MeasLeg') || ($this->currentSchool->EcFlg == COMMON_FLG['TRUE'] && $this->loginStudent->SchCode != "0003" && $this->request->getData('MeasLeg') == "999")) {
                            //ピッチチェック
// スクールスター、栄高校以外は999の時に限りピッチチェックは行わない
if ($this->currentSchool->EcFlg == COMMON_FLG['TRUE'] && $this->loginStudent->SchCode != "0003" && $this->request->getData('MeasLeg') == "999") {
	$MeasLegCheck = 1;
} else {
                            if ($this->request->getData('MeasLeg') % $MeasLegDetail->pitch == 0) {
                                $MeasLegCheck = 1;
                            } else {
                                if (!empty($this->request->getData('MeasSize1_other'))) {
                                    if ($this->request->getData('MeasSize1_other') == "EO") {
                                        $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                                        $this->session->write('Check.Eo_otherCheck', 'NG');
                                        $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                                    } else {
                                        $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                                        $this->session->write('Check.MeasLeg_otherCheck', 'NG');
                                        $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                                    }
                                }
                                $this->session->write('Check.MeasLegCheck', 'NG');
                                $this->Flash->error($this->MSG_item['MeasLeg'].$this->MSG['MSG_COMMON_0012'], ['key' => 'MeasLeg']);
                            }
}
                        } else {
                            if (!empty($this->request->getData('MeasSize1_other'))) {
                                if ($this->request->getData('MeasSize1_other') == "EO") {
                                    $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                                    $this->session->write('Check.Eo_otherCheck', 'NG');
                                    $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                                } else {
                                    $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                                    $this->session->write('Check.MeasLeg_otherCheck', 'NG');
                                    $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                                }
                            }
                            $this->session->write('Check.MeasLegCheck', 'NG');
                            $this->Flash->error($this->MSG_item['MeasLeg'].$this->MSG['MSG_COMMON_0012'], ['key' => 'MeasLeg']);
                        }
                    }
} else {
$MeasLegCheck = 1;
}
                } 

                //股下バリデーション(サイズ違い商品)
                if (empty($this->request->getData('MeasSize1_other'))) {
                    $MeasLeg_otherCheck = 1;
                } else {
if ($this->request->getData('MeasSize1_other') != "EO") {
                    $MeasLeg_other = $this->Order->MeasLeg_other();
                    $MeasLeg_otherCheck = 0;
                    if ($MeasLeg_other == 0 ) {
                        $MeasLeg_otherCheck = 1;
                    } else {
                        if (empty($this->request->getData('MeasLeg_other'))) {
                            if (!empty($this->request->getData('MeasLeg'))) {
                                $this->session->write('Check.MeasLegCheck', 'NG');
                            }
                            if ($this->request->getData('MeasSize1') == "EO") {
                                $this->session->write('Check.EoCheck', 'NG');
                            }
                            $this->session->write('Check.MeasLeg_otherCheck', 'NG');
                            $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                            $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                            $this->Flash->error($this->MSG_item['MeasLeg'].$this->MSG['MSG_COMMON_0013'], ['key' => 'MeasLeg_other']);
                        //下限・上限チェック
                        } else {
                            $MeasLegOtherDetail = $this->Order->MeasLegOtherDetail();
							// 下限、上限内に収まっているか　もしくはスクールスター、栄高校以外で入力値が999であればエラーにしない
                            if ($MeasLegOtherDetail->lower_limit <= $this->request->getData('MeasLeg_other') && $MeasLegOtherDetail->upper_limit >= $this->request->getData('MeasLeg_other') || ($this->currentSchool->EcFlg == COMMON_FLG['TRUE'] && $this->loginStudent->SchCode != "0003" && $this->request->getData('MeasLeg_other') == "999")) {
                                //ピッチチェック
// スクールスター、栄高校以外は999の時に限りピッチチェックは行わない
if ($this->currentSchool->EcFlg == COMMON_FLG['TRUE'] && $this->loginStudent->SchCode != "0003" && $this->request->getData('MeasLeg_other') == "999") {
	$MeasLeg_otherCheck = 1;
} else {
                                if ($this->request->getData('MeasLeg_other') % $MeasLegOtherDetail->pitch == 0) {
                                    $MeasLeg_otherCheck = 1;
                                } else {
                                    if (!empty($this->request->getData('MeasLeg'))) {
                                        $this->session->write('Check.MeasLegCheck', 'NG');
                                    }
                                    if ($this->request->getData('MeasSize1') == "EO") {
                                        $this->session->write('Check.EoCheck', 'NG');
                                    }

                                    $this->session->write('Check.MeasLeg_otherCheck', 'NG');
                                    $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                                    $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                                    $this->Flash->error($this->MSG_item['MeasLeg'].$this->MSG['MSG_COMMON_0012'], ['key' => 'MeasLeg_other']);
                                }
}
                            } else {
                                if (!empty($this->request->getData('MeasLeg'))) {
                                        $this->session->write('Check.MeasLegCheck', 'NG');
                                    }
                                if ($this->request->getData('MeasSize1') == "EO") {
                                    $this->session->write('Check.EoCheck', 'NG');
                                }
                                $this->session->write('Check.MeasLeg_otherCheck', 'NG');
                                $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                                $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                                $this->Flash->error($this->MSG_item['MeasLeg'].$this->MSG['MSG_COMMON_0012'], ['key' => 'MeasLeg_other']);
                            }
                        }
                    }
} else {
$MeasLeg_otherCheck = 1;
}
                }

                //購入数変更可否フラグ確認
                $OdrCntCheck = 0;
                if ($item->OdrCntChangeFLG == COMMON_FLG['FALSE']) {
                    $OdrCntCheck = 1;
                } else {
                    if ($this->request->getData('OdrCnt') == $item->BasicOdrCnt || $this->request->getData('OdrCnt') == 0) {
                        $OdrCntCheck = 1;
                    } else {
                        if ($this->request->getData('MeasSize1') == 'EO') {
                            $this->session->write('Check.EoCheck', 'NG');
                        }
                        if ($this->request->getData('MeasSize1_other') == 'EO') {
                            $this->session->write('Check.Eo_otherCheck', 'NG');
                        }
                        if (!empty($this->request->getData('MeasSize1_other'))) {
                            $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                            $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                        }
                        if (!empty($this->request->getData('MeasLeg_other'))) {
                            $this->session->write('Check.MeasLeg_otherCheck', 'NG');
                        }
                        if (empty($this->request->getData('MeasLeg'))) {
                            $this->session->write('Check.OdrCntCheck', 'NG');
                            // 結合テスト障害No.15 START
                            //$this->Flash->error($this->MSG['MSG_COMMON_0068'], ['key' => 'OdrCnt']);
                            $this->Flash->error(str_replace('{0}', strval($item->BasicOdrCnt), MSG['MSG_COMMON_0099']), ['key' => 'OdrCnt']);
                            // 結合テスト障害No.15 END
                        } else {
                            $this->session->write('Check.OdrCntCheck', 'NG');
                            $this->session->write('Check.MeasLegCheck', 'NG');
                            // 結合テスト障害No.15 START
                            //$this->Flash->error($this->MSG['MSG_COMMON_0068'], ['key' => 'OdrCnt']);
                            $this->Flash->error(str_replace('{0}', strval($item->BasicOdrCnt), MSG['MSG_COMMON_0099']), ['key' => 'OdrCnt']);
                            // 結合テスト障害No.15 END
                        }
                    }
                }

                //購入数変更可否フラグ確認(サイズ違い商品)
                if (empty($this->request->getData('MeasSize1_other'))) {
                    $OdrCnt_otherCheck = 1;
                } else {
                    $OdrCnt_otherCheck = 0;
                    if ($item->OdrCntChangeFLG == COMMON_FLG['FALSE']) {
                        $OdrCnt_otherCheck = 1;
                    } else {
                        if ($this->request->getData('OdrCnt_other') == $item->BasicOdrCnt || $this->request->getData('OdrCnt_other') == 0) {
                            $OdrCnt_otherCheck = 1;
                        } else {
                            if ($this->request->getData('MeasSize1') == 'EO') {
                                $this->session->write('Check.EoCheck', 'NG');
                            }
                            if ($this->request->getData('MeasSize1_other') == 'EO') {
                                $this->session->write('Check.Eo_otherCheck', 'NG');
                            }
                            if (!empty($this->request->getData('MeasSize1_other'))) {
                                $this->session->write('Check.MeasSize1_otherCheck', 'NG');
                            }
                            if (!empty($this->request->getData('MeasLeg'))) {
                                $this->session->write('Check.MeasLegCheck', 'NG');
                            }
                            if (empty($this->request->getData('MeasLeg_other'))) {
                                $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                                // 結合テスト障害No.15 START
                                //$this->Flash->error($this->MSG['MSG_COMMON_0068'], ['key' => 'OdrCnt_other']);
                                $this->Flash->error(str_replace('{0}', strval($item->BasicOdrCnt), MSG['MSG_COMMON_0099']), ['key' => 'OdrCnt_other']);
                                // 結合テスト障害No.15 END
                            } else {
                                $this->session->write('Check.OdrCnt_otherCheck', 'NG');
                                $this->session->write('Check.MeasLeg_otherCheck', 'NG');
                                // 結合テスト障害No.15 START
                                //$this->Flash->error($this->MSG['MSG_COMMON_0068'], ['key' => 'OdrCnt_other']);
                                $this->Flash->error(str_replace('{0}', strval($item->BasicOdrCnt), MSG['MSG_COMMON_0099']), ['key' => 'OdrCnt_other']);
                                // 結合テスト障害No.15 END
                            }
                        }
                    }
                }

                $UpdTimestampCheck = 0;
                if (empty($purchaseDone)) {
                    $UpdTimestampCheck = 1;
                } else {
                    $UpdTimestamp = $this->Order->UpdTimestamp();
                    if ($this->session->read('Check.UpdTimestamp') == date('Y-m-d H:i:s', strtotime($UpdTimestamp[0]->UpdTimestamp))) {
                        $UpdTimestampCheck = 1;
                    } else {
                        $this->Flash->error($this->MSG['MSG_DB_0001'].$this->MSG_item['Order'].$this->MSG['MSG_DB_0001_1'], ['key' => 'UpdTimestamp']);
                        $this->Flash->error($this->MSG['MSG_DB_0001_2'], ['key' => 'UpdTimestamp2']);
                    }
                }


                //購入商品の明細特定
                $purchase_itemDetail = $this->Order->purchase_itemDetail();
                //購入商品の明細特定(サイズ無し商品)
                $purchase_itemDetail_noSize = $this->Order->purchase_itemDetail_noSize();
                //サイズ1フォーマット
                if (empty($this->request->getData('MeasSize1'))) {
                    $itemDetail = $purchase_itemDetail_noSize;
                } else {
                    $itemDetail = $purchase_itemDetail;
                }
                
                //区切り文字フォーマット
                if (empty($this->request->getData('MeasLeg'))) {
                    if (empty($this->request->getData('MeasSize1'))) {
                        $MeasSize1 = "";
                    } else if ($this->request->getData('MeasSize1') == 'EO') {
                        $MeasSize1 = $this->request->getData('MeasSize1');
                    } else {
//2020.01.09 fujiwara
//                        $MeasSize1 = $this->request->getData('MeasSize1').$purchase_itemDetail->Separated.$this->request->getData('MeasSize2');
                        $MeasSize1 = $this->request->getData('MeasSize1');
                        $MeasSize2 = $this->request->getData('MeasSize2');

                    }
                } else {
                    $MeasSize1 = $this->request->getData('MeasSize1');
                }
                
            //2019.09.12 NISHI 障害No.26 27対応 START
	            //サイズ2選択肢
	            $selectMeasSize2_purchase = $this->Order->selectMeasSize2();
	            $this->set(compact('selectMeasSize2_purchase'));
	            $order_MeasSize2 = $this->request->getData('MeasSize2');
	            $this->set(compact('order_MeasSize2'));
            //2019.09.12 NISHI 障害No.26 27対応 END
                
                //EO・標準区分フォーマット
                $frmNo = 1;
                $EoNotesArray = array();
                $EoNotes = "";
                foreach ($EO as $value) {
                    array_push($EoNotesArray, $this->request->getData('EoNotes'.$frmNo));
                    $frmNo++;
                }
                if ($this->request->getData('MeasSize1') != "EO") {
                    $RegDiv = 0;
                } else {
                    $RegDiv = 1;
                    $EoArray = $EO->toArray();
                    $cnt = 0;
                    foreach ($EO as $value) {
						/*
                        if (count($EoArray) -1 == $cnt ) {
                            if ($EoNotesArray[0] == "") {
                                $EoNotes = rtrim($EoNotes, "/");
                            } else {
                                $EoNotes .= $value->label_name.":".array_shift($EoNotesArray);
                            }
                        } else {
                            if ($EoNotesArray[0] == "") {
                                array_shift($EoNotesArray);
                                $cnt++;
                            } else {
                                $EoNotes .= $value->label_name.":".array_shift($EoNotesArray)."/";
                                $cnt++;
                            }
                        }
						*/
						// 未入力でも項目を返すように変更
                        if (count($EoArray) -1 == $cnt ) {
								if ($EoNotes == "") {
	                                $EoNotes .= $value->label_name.":".array_shift($EoNotesArray);
								} else {
	                                $EoNotes = rtrim($EoNotes, "/");
	                                $EoNotes .= "/". $value->label_name.":".array_shift($EoNotesArray);
								}
                        } else {
                                $EoNotes .= $value->label_name.":".array_shift($EoNotesArray)."/";
                                $cnt++;
                        }
                    }
                }
                //新規登録時
                if (empty($purchaseDone) && $MeasLegCheck == 1 && $MeasLeg_otherCheck == 1 && $OdrCntCheck == 1 && $OdrCnt_otherCheck == 1 && $UpdTimestampCheck == 1) {
                    //申込明細テーブル作成
                    $this->Orderdetails = TableRegistry::get('Orderdetails');
                    $this->Orderdetails = TableRegistry::getTableLocator()->get('Orderdetails');
                    $orderdetail = $this->Orderdetails->newEntity();
                    $orderdetail->OdrId = $order->Id;
                    $orderdetail->studentid = $this->session->read('Auth.User.Id');
                    $orderdetail->schoolitemdetailid = $itemDetail->Id;
                    $orderdetail->EnterNendo = $this->session->read('Auth.User.EnterNendo');
                    $orderdetail->ItemCode = $itemDetail->ItemCode;
                    $orderdetail->JANCode = $itemDetail->JANCode;
                    $orderdetail->DispOdr = $item->DispOdr;
                    $orderdetail->OdrCnt = $this->request->getData('OdrCnt');
                    $orderdetail->MeasSize1 = $MeasSize1;
//2020.01.09 Fujiwara
//                    $orderdetail->MeasSize2 = $this->request->getData('MeasLeg');
//if (empty($this->request->getData('MeasLeg')) && $this->request->getData('MeasSize1') != 'EO' && !empty($this->request->getData('MeasSize1'))) {
if (!empty($this->request->getData('MeasSize2'))) {
                    $orderdetail->MeasSize2 = $MeasSize2;
}
else
{
                    $orderdetail->MeasSize2 = $this->request->getData('MeasLeg');
}

                    $orderdetail->RegDiv = $RegDiv;
                    $orderdetail->EoNotes = $EoNotes;
                    $orderdetail->ChangeDiv = 0;
                    $orderdetail->UpdSts = 1;
                    $orderdetail->EntAct = $this->session->read('Auth.User.ExaNum');
                    $orderdetail->UpdAct = $this->session->read('Auth.User.ExaNum');
                    $this->Orderdetails->save($orderdetail);

                    //申込テーブル金額追加
                    $this->Orders = TableRegistry::get('Orders');
                    $this->Orders = TableRegistry::getTableLocator()->get('Orders');
                    $order = $this->Orders->get($order->Id);
                    $SellTaxPrice = $itemDetail->SellTaxPrice * $this->request->getData('OdrCnt');
                    $order->OdrSum = $order->OdrSum + $SellTaxPrice;
                    $this->Orders->save($order);
                } else if (!empty($purchaseDone) && $MeasLegCheck == 1 && $MeasLeg_otherCheck == 1 && $OdrCntCheck == 1 && $OdrCnt_otherCheck == 1 && $UpdTimestampCheck == 1) {
                    //申込明細テーブル作成(更新)
                    $this->Orderdetails = TableRegistry::get('Orderdetails');
                    $this->Orderdetails = TableRegistry::getTableLocator()->get('Orderdetails');
                    $orderdetail = $this->Orderdetails->get($purchaseDone[0]->Id);
                    $orderdetail->schoolitemdetailid = $itemDetail->Id;
                    $orderdetail->ItemCode = $itemDetail->ItemCode;
                    $orderdetail->JANCode = $itemDetail->JANCode;
                    $orderdetail->DispOdr = $item->DispOdr;
                    $orderdetail->OdrCnt = $this->request->getData('OdrCnt');
                    $orderdetail->MeasSize1 = $MeasSize1;
//2020.01.09 Fujiwara
//                    $orderdetail->MeasSize2 = $this->request->getData('MeasLeg');
//if (empty($this->request->getData('MeasLeg')) && $this->request->getData('MeasSize1') != 'EO' && !empty($this->request->getData('MeasSize1'))) {
if (!empty($this->request->getData('MeasSize2'))) {
                    $orderdetail->MeasSize2 = $MeasSize2;
}
else
{
                    $orderdetail->MeasSize2 = $this->request->getData('MeasLeg');
}

                    $orderdetail->RegDiv = $RegDiv;
                    $orderdetail->EoNotes = $EoNotes;
                    $orderdetail->ChangeDiv = 0;
                    $orderdetail->UpdSts = 2;
                    $orderdetail->UpdAct = $this->session->read('Auth.User.ExaNum');
                    $this->Orderdetails->save($orderdetail);

                    //申込テーブル金額追加
                    $this->Orders = TableRegistry::get('Orders');
                    $this->Orders = TableRegistry::getTableLocator()->get('Orders');
                    $order = $this->Orders->get($order->Id);
                    $SellTaxPrice1 = $itemDetail->SellTaxPrice * $this->request->getData('OdrCnt');
                    $SellTaxPrice2 = $itemDetail->SellTaxPrice * $order_OdrCnt;
                    $SellTaxPrice = $SellTaxPrice1 - $SellTaxPrice2;

//2020.03.17 更新する金額は注文明細からの積み上げ金額を渡すように変更
                    //$order->OdrSum = $order->OdrSum + $SellTaxPrice;
					$total = $this->Order->orderdetail($order->Id);
                    $order->OdrSum = $total->Total;
//2020.03.17 更新する金額は注文明細からの積み上げ金額を渡すように変更


                    $this->Orders->save($order);
                } else {
                }
				
                //サイズ違い商品購入
                if(!empty($this->request->getData('MeasSize1_other'))) {
                    //購入商品の明細特定(サイズ違い)
                    $purchase_itemDetail_other = $this->Order->purchase_itemDetail_other();
                    //サイズ1フォーマット
                    $itemDetail_other = $purchase_itemDetail_other;
                    //区切り文字フォーマット
                    if (empty($this->request->getData('MeasLeg_other'))) {
                        if ($this->request->getData('MeasSize1_other') == 'EO') {
                            $MeasSize1_other = $this->request->getData('MeasSize1_other');
                        } else {
//2020.01.09 fujiwara
//                            $MeasSize1_other = $this->request->getData('MeasSize1_other').$purchase_itemDetail_other->Separated.$this->request->getData('MeasSize2_other');
                            $MeasSize1_other = $this->request->getData('MeasSize1_other');
                            $MeasSize2_other = $this->request->getData('MeasSize2_other');
                        }
                    } else {
                        $MeasSize1_other = $this->request->getData('MeasSize1_other');
                    }
            
            //2019.09.12 NISHI 障害No.26 27対応 START
            		//サイズ2選択肢
		            $selectMeasSize2_purchaseOther = $this->Order->selectMeasSize2_other();
		            $this->set(compact('selectMeasSize2_purchaseOther'));
		            $otherOrder_MeasSize2 = $this->request->getData('MeasSize2_other');
		            $this->set(compact('otherOrder_MeasSize2'));
            //2019.09.12 NISHI 障害No.26 27対応 END
                    
                    //EO・標準区分フォーマット
                    $frmNo = 1;
                    $EoNotesArray = array();
                    $EoNotes_other = "";
                    foreach ($EO as $value) {
                        array_push($EoNotesArray, $this->request->getData('EoNotes_other'.$frmNo));
                        $frmNo++;
                    }
                    if ($this->request->getData('MeasSize1_other') != "EO") {
                        $RegDiv_other = 0;
                    } else {
                        $RegDiv_other = 1;
                        $EoArray = $EO->toArray();
                        $cnt = 0;
                        foreach ($EO as $value) {
							/*
                            if (count($EoArray) -1 == $cnt ) {
                                if ($EoNotesArray[0] == "") {
                                    $EoNotes_other = rtrim($EoNotes_other, "/");
                                } else {
                                    $EoNotes_other .= $value->label_name.":".array_shift($EoNotesArray);
                                }
                            //中間
                            } else {
                                if ($EoNotesArray[0] == "") {
                                    array_shift($EoNotesArray);
                                    $cnt++;
                                } else {
                                    $EoNotes_other .= $value->label_name.":".array_shift($EoNotesArray)."/";
                                    $cnt++;
                                }
                            }
							*/
							// 未入力でも項目を返すように変更
	                        //if (count($EoArray) -1 == $cnt ) {
	                        //        $EoNotes_other = rtrim($EoNotes_other, "/");
	                        //        $EoNotes_other .= "/". $value->label_name.":".array_shift($EoNotesArray);
	                        //} else {
	                        //        $EoNotes_other .= $value->label_name.":".array_shift($EoNotesArray)."/";
	                        //        $cnt++;
	                        //}

							// 未入力でも項目を返すように変更
	                        if (count($EoArray) -1 == $cnt ) {
									if ($EoNotes_other == "") {
		                                $EoNotes_other .= $value->label_name.":".array_shift($EoNotesArray);
									} else {
		                                $EoNotes_other = rtrim($EoNotes_other, "/");
		                                $EoNotes_other .= "/". $value->label_name.":".array_shift($EoNotesArray);
									}
	                        } else {
	                                $EoNotes_other .= $value->label_name.":".array_shift($EoNotesArray)."/";
	                                $cnt++;
	                        }
                        }
                    }

                    if (empty($purchaseDone[1]) && $MeasLegCheck == 1 && $MeasLeg_otherCheck == 1 && $OdrCntCheck == 1 && $OdrCnt_otherCheck == 1 && $UpdTimestampCheck == 1) {
                        //申込明細テーブル作成(登録)
                        $this->Orderdetails = TableRegistry::get('Orderdetails');
                        $this->Orderdetails = TableRegistry::getTableLocator()->get('Orderdetails');
                        $orderdetail = $this->Orderdetails->newEntity();
                        $orderdetail->OdrId = $order->Id;
                        $orderdetail->studentid = $this->session->read('Auth.User.Id');
                        $orderdetail->schoolitemdetailid = $itemDetail_other->Id;
                        $orderdetail->EnterNendo = $this->session->read('Auth.User.EnterNendo');
                        $orderdetail->ItemCode = $itemDetail_other->ItemCode;
                        $orderdetail->JANCode = $itemDetail_other->JANCode;
                        $orderdetail->DispOdr = $item->DispOdr;
                        $orderdetail->OdrCnt = $this->request->getData('OdrCnt_other');
                        $orderdetail->MeasSize1 = $MeasSize1_other;
//2020.01.09 Fujiwara
//                        $orderdetail->MeasSize2 = $this->request->getData('MeasLeg_other');
//if (empty($this->request->getData('MeasLeg')) && $this->request->getData('MeasSize1_other') != 'EO' && !empty($this->request->getData('MeasSize1_other'))) {
if (!empty($this->request->getData('MeasSize2_other'))) {
                        $orderdetail->MeasSize2 = $MeasSize2_other;
}
else
{
                        $orderdetail->MeasSize2 = $this->request->getData('MeasLeg_other');
}

                        $orderdetail->RegDiv = $RegDiv_other;
                        $orderdetail->EoNotes = $EoNotes_other;
                        $orderdetail->ChangeDiv = 0;
                        $orderdetail->UpdSts = 1;
                        $orderdetail->EntAct = $this->session->read('Auth.User.ExaNum');
                        $orderdetail->UpdAct = $this->session->read('Auth.User.ExaNum');
                        $this->Orderdetails->save($orderdetail);

                        //申込テーブル金額追加
                        $this->Orders = TableRegistry::get('Orders');
                        $this->Orders = TableRegistry::getTableLocator()->get('Orders');
                        $order = $this->Orders->get($order->Id);
                        $SellTaxPrice = $itemDetail_other->SellTaxPrice * $this->request->getData('OdrCnt_other');
                        $order->OdrSum = $order->OdrSum + $SellTaxPrice;
                        $this->Orders->save($order);
                    } else if (!empty($purchaseDone[1]) && $MeasLegCheck == 1 && $MeasLeg_otherCheck == 1 && $OdrCntCheck == 1 && $OdrCnt_otherCheck == 1 && $UpdTimestampCheck == 1) {
                        //申込明細テーブル作成(更新)
                        $this->Orderdetails = TableRegistry::get('Orderdetails');
                        $this->Orderdetails = TableRegistry::getTableLocator()->get('Orderdetails');
                        $orderdetail = $this->Orderdetails->get($purchaseDone[1]->Id);
                        $orderdetail->schoolitemdetailid = $itemDetail_other->Id;
                        $orderdetail->ItemCode = $itemDetail_other->ItemCode;
                        $orderdetail->JANCode = $itemDetail_other->JANCode;
                        $orderdetail->DispOdr = $item->DispOdr;
                        $orderdetail->OdrCnt = $this->request->getData('OdrCnt_other');
                        $orderdetail->MeasSize1 = $MeasSize1_other;
//2020.01.09 Fujiwara
//                        $orderdetail->MeasSize2 = $this->request->getData('MeasLeg_other');
//if (empty($this->request->getData('MeasLeg')) && $this->request->getData('MeasSize1_other') != 'EO' && !empty($this->request->getData('MeasSize1_other'))) {
if (!empty($this->request->getData('MeasSize2_other'))) {
                        $orderdetail->MeasSize2 = $MeasSize2_other;
}
else
{
                        $orderdetail->MeasSize2 = $this->request->getData('MeasLeg_other');
}

                        $orderdetail->RegDiv = $RegDiv_other;
                        $orderdetail->EoNotes = $EoNotes_other;
                        $orderdetail->ChangeDiv = 0;
                        $orderdetail->UpdSts = 2;
                        $orderdetail->UpdAct = $this->session->read('Auth.User.ExaNum');
                        $this->Orderdetails->save($orderdetail);

                        //申込テーブル金額追加
                        $this->Orders = TableRegistry::get('Orders');
                        $this->Orders = TableRegistry::getTableLocator()->get('Orders');
                        $order = $this->Orders->get($order->Id);
                        $SellTaxPrice1 = $itemDetail_other->SellTaxPrice * $this->request->getData('OdrCnt_other');
                        $SellTaxPrice2 = $itemDetail_other->SellTaxPrice * $otherOrder_OdrCnt;
                        $SellTaxPrice = $SellTaxPrice1 - $SellTaxPrice2;
                        $order->OdrSum = $order->OdrSum + $SellTaxPrice;
                        $this->Orders->save($order);
                    } else {
                    }
                } else {
                    if(!empty($purchaseDone[1]) && $MeasLegCheck == 1 && $MeasLeg_otherCheck == 1 && $OdrCntCheck == 1 && $OdrCnt_otherCheck == 1 && $UpdTimestampCheck == 1) {
                        //削除する商品の金額取得
                        $purchaseDelete = $this->Order->purchaseDelete();
                        //申込テーブルの金額減算
                        $this->Orders = TableRegistry::get('Orders');
                        $this->Orders = TableRegistry::getTableLocator()->get('Orders');
                        $order = $this->Orders->get($order->Id);
                        $SellTaxPrice = $purchaseDelete->SellTaxPrice * $otherOrder_OdrCnt;
                        $order->OdrSum = $order->OdrSum - $SellTaxPrice;
                        $this->Orders->save($order);

                        //申込明細削除
                        $this->Orderdetails = TableRegistry::get('Orderdetails');
                        $this->Orderdetails = TableRegistry::getTableLocator()->get('Orderdetails');
                        $orderdetail = $this->Orderdetails->get($purchaseDone[1]->Id);
                        $this->Orderdetails->delete($orderdetail);
                    }
                }
                if ($MeasLegCheck == 1 && $MeasLeg_otherCheck == 1 && $OdrCntCheck == 1 && $OdrCnt_otherCheck == 1 && $UpdTimestampCheck == 1) {
                    //リダイレクト
                    return
                     $this->redirect([
                        'action' => 'purchaseList',
                        '?' => [
                        'SchCode' => $this->request->getQuery('SchCode'),
                        'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                        'TransferFLG' => $this->request->getQuery('TransferFLG')
                        ],
                        '#' => $itemDetail->ItemCode
                    ]);
                } else {
                }
        }
    }

    /* サイズ2 プルダウン選択肢用配列取得 Ajax */
    public function sizeCheck()
    {
        if($this->request->is('ajax')) {
            //サイズ2 プルダウン選択肢用配列
            $selectMeasSize2 = $this->Order->selectMeasSize2();
            header("Content-type: application/json; charset=UTF-8");

//2021.03.05 サイズ内の型が混在する場合、json_encodeのみだと並び順が崩れる為、array_valuesで連番設定するように修正
// 受け取り側のscript.jsも修正
            echo json_encode($selectMeasSize2);
//            echo json_encode(array_values($selectMeasSize2));

            exit();
        }
    }

    /* 股下区分取得 Ajax */
    public function legCheck()
    {
        if($this->request->is('ajax')) {
            //サイズ2 プルダウン選択肢用配列
            $MeasLeg = $this->Order->MeasLeg();
            header("Content-type: application/json; charset=UTF-8");
            echo json_encode($MeasLeg);
            exit();
        }
    }

}
