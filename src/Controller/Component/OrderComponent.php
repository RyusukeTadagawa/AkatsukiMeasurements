<?php
namespace App\Controller\Component;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;

class OrderComponent extends Component {

    /* コンポーネント読込 */
    public $components = ['Order'];

    /* ログイン生徒の商品一覧 */
    public function itemLists() {
        //テーブル定義
        $this->Schoolitems = TableRegistry::get('Schoolitems');
        //クエリ
        $itemLists = $this->Schoolitems->find()
        ->select(['Id', 'ItemCode', 'ItemName', 'SellTaxPrice', 'DispOdr'])
        ->where(['EnterNendo' => $this->request->getSession()->read('Auth.User.EnterNendo')])
        ->where(['SchCode' => $this->request->getSession()->read('Auth.User.SchCode')])
        ->where(['CrsCode' => $this->request->getSession()->read('Auth.User.CrsCode')])
        ->where(['SexDiv' => $this->request->getSession()->read('Auth.User.Sex')])
        ->where(['RegistSts !=' => 2])
        ->where(['UpdSts !=' => 9])
        ->order(['DispOdr' => 'ASC']);
        //受渡
        return $itemLists;
    }

    /* ログイン生徒の申込内容 */
    public function order() {
        //テーブル定義
        $this->Orders = TableRegistry::get('Orders');
        //クエリ
        $order = $this->Orders->find()
        ->select(['Id', 'OdrSum', 'PaymentMethod', 'SettlementNum', 'SettlementOrdDate'])
        ->where(['studentid' => $this->request->getSession()->read('Auth.User.Id')])
        ->where(['MigrationFLG !=' => 1])
        ->where(['UpdSts !=' => 9]);
        //受渡
        foreach ($order as $value) {
            return $value;
        }
    }

    /* ログイン生徒の入金内容 */
    public function receipt() {
        //テーブル定義
        $this->Receipts = TableRegistry::get('Receipts');
        //クエリ
        $receipt = $this->Receipts->find()
        ->select(['RecTotal' => $this->Receipts->find()->func()->sum('RecSum')])
        ->where(['studentid' => $this->request->getSession()->read('Auth.User.Id')])
        ->where(['UpdSts !=' => 9]);
        //受渡
        foreach ($receipt as $value) {
            return $value;
        }
    }

    /* 宅配料の学校別商品ID取得 */
    public function deliveryFeeId()
    {
        // ログイン生徒の商品一覧
        $itemLists = $this->Order->itemLists();

        // 宅配料の学校別商品ID取得
        $deliveryFeeId = null;
        foreach ($itemLists as $itemList) {
            if ($itemList->ItemCode == '19989000' || $itemList->ItemCode == '0102' || $itemList->ItemCode == '0103') {
                $deliveryFeeId = $itemList->Id;
            }
        }
        return $deliveryFeeId;
    }

    /* 宅配料の表示順取得 */
    public function deliveryFee() {
        // 宅配料の学校別商品ID取得
        $deliveryFeeId = $this->Order->deliveryFeeId();

        // 宅配料の情報が存在しなかった場合、処理中止
        if ($deliveryFeeId == null) {
            return;
        }

        // 宅配料の表示順取得
        $this->Schoolitems = TableRegistry::get('Schoolitems');
        $deliveryFee = $this->Schoolitems->find()
        ->select([
            'DispOdr'
        ])
        ->where([
            'Id' => $deliveryFeeId,
            'UpdSts !=' => 9
        ]);

        foreach ($deliveryFee as $value) {
            return $value;
        }
    }

    /* 宅配料情報取得 */
    public function deliveryFeeDtl() {
        // 宅配料の学校別商品ID取得
        $deliveryFeeId = $this->Order->deliveryFeeId();

        // 宅配料の情報が存在しなかった場合、処理中止
        if ($deliveryFeeId == null) {
            return;
        }

        // 宅配料情報取得
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        $deliveryFee = $this->Schoolitemdetails->find()
        ->select([
            'Id',
            'ItemCode',
            'SellTaxPrice',
            'MeasSize1',
            'MeasSize2',
            'JANCode'
        ])
        ->where([
            'schoolitemID' => $deliveryFeeId,
            'UpdSts !=' => 9
        ]);

        foreach ($deliveryFee as $value) {
            return $value;
        }
    }

    /* 振込手数料の学校別商品ID取得 */
    public function transferFeeId()
    {
        // ログイン生徒の商品一覧
        $itemLists = $this->Order->itemLists();

        // 振込手数料の学校別商品ID取得
        $transferFeeId = null;
        foreach ($itemLists as $itemList) {
            if ($itemList->ItemCode == '0104') {
                $transferFeeId = $itemList->Id;
            }
        }
        return $transferFeeId;
    }

    /* 振込手数料の表示順取得 */
    public function transferFee()
    {
        // 振込手数料の学校別商品ID取得
        $transferFeeId = $this->Order->transferFeeId();

        // 振込手数料の情報が存在しなかった場合、処理中止
        if ($transferFeeId == null) {
            return;
        }

        // 振込手数料の表示順取得
        $this->Schoolitems = TableRegistry::get('Schoolitems');
        $transferFee = $this->Schoolitems->find()
        ->select([
            'DispOdr'
        ])
        ->where([
            'Id' => $transferFeeId,
            'UpdSts !=' => 9
        ]);

        foreach ($transferFee as $value) {
            return $value;
        }
    }

    /* 振込手数料情報取得 */
    public function transferFeeDtl()
    {
        // 振込手数料の学校別商品ID取得
        $transferFeeId = $this->Order->transferFeeId();

        // 振込手数料の情報が存在しなかった場合、処理中止
        if ($transferFeeId == null) {
            return;
        }

        // 振込手数料情報取得
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        $transferFee = $this->Schoolitemdetails->find()
        ->select([
            'Id',
            'ItemCode',
            'SellTaxPrice',
            'MeasSize1',
            'MeasSize2',
            'JANCode'
        ])
        ->where([
            'schoolitemID' => $transferFeeId,
            'UpdSts !=' => 9
        ]);

        foreach ($transferFee as $value) {
            return $value;
        }
    }

    /* 防災グッズの学校別商品ID取得 */
    public function disastergoodsId()
    {
        // ログイン生徒の商品一覧
        $itemLists = $this->Order->itemLists();

        // 防災グッズの学校別商品ID取得
        $disastergoodsId = null;
        foreach ($itemLists as $itemList) {
            if ($itemList->ItemCode == 'A202') {
                $disastergoodsId = $itemList->Id;
            }
        }
        return $disastergoodsId;
    }

    /* 防災グッズの表示順取得 */
    public function disastergoods()
    {
        // 防災グッズの学校別商品ID取得
        $disastergoodsId = $this->Order->disastergoodsId();

        // 防災グッズの情報が存在しなかった場合、処理中止
        if ($disastergoodsId == null) {
            return;
        }

        // 防災グッズの表示順取得
        $this->Schoolitems = TableRegistry::get('Schoolitems');
        $disastergoods = $this->Schoolitems->find()
        ->select([
            'DispOdr'
        ])
        ->where([
            'Id' => $disastergoodsId,
            'UpdSts !=' => 9
        ]);

        foreach ($disastergoods as $value) {
            return $value;
        }
    }

    /* 防災グッズ情報取得 */
    public function disastergoodsDtl()
    {
        // 防災グッズの学校別商品ID取得
        $disastergoodsId = $this->Order->disastergoodsId();

        // 防災グッズの情報が存在しなかった場合、処理中止
        if ($disastergoodsId == null) {
            return;
        }

        // 防災グッズ情報取得
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        $disastergoods = $this->Schoolitemdetails->find()
        ->select([
            'Id',
            'ItemCode',
            'SellTaxPrice',
            'MeasSize1',
            'MeasSize2',
            'JANCode'
        ])
        ->where([
            'schoolitemID' => $disastergoodsId,
            'UpdSts !=' => 9
        ]);

        foreach ($disastergoods as $value) {
            return $value;
        }
    }

    /* 氏名印の学校別商品ID取得 */
    public function namestampId()
    {
        // ログイン生徒の商品一覧
        $itemLists = $this->Order->itemLists();

        // 氏名印の学校別商品ID取得
        $namestampId = null;
        foreach ($itemLists as $itemList) {
            if ($itemList->ItemCode == 'A299') {
                $namestampId = $itemList->Id;
            }
        }
        return $namestampId;
    }

    /* 氏名印の表示順取得 */
    public function namestamp()
    {
        // 氏名印の学校別商品ID取得
        $namestampId = $this->Order->namestampId();

        // 氏名印の情報が存在しなかった場合、処理中止
        if ($namestampId == null) {
            return;
        }

        // 氏名印の表示順取得
        $this->Schoolitems = TableRegistry::get('Schoolitems');
        $namestamp = $this->Schoolitems->find()
        ->select([
            'DispOdr'
        ])
        ->where([
            'Id' => $namestampId,
            'UpdSts !=' => 9
        ]);

        foreach ($namestamp as $value) {
            return $value;
        }
    }

    /* 氏名印情報取得 */
    public function namestampDtl()
    {
        // 氏名印の学校別商品ID取得
        $namestampId = $this->Order->namestampId();

        // 氏名印の情報が存在しなかった場合、処理中止
        if ($namestampId == null) {
            return;
        }

        // 氏名印情報取得
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        $namestamp = $this->Schoolitemdetails->find()
        ->select([
            'Id',
            'ItemCode',
            'SellTaxPrice',
            'MeasSize1',
            'MeasSize2',
            'JANCode'
        ])
        ->where([
            'schoolitemID' => $namestampId,
            'UpdSts !=' => 9
        ]);

        foreach ($namestamp as $value) {
            return $value;
        }
    }

    /* ログイン生徒の購入一覧 */
    public function purchaseLists() {


		// 2019.09.15 現在生徒の未移行注文番号を取得し、注文明細を取得する条件にする。
		// まだオーダーがない場合に呼ばれた場合、ＩＤ＝０で検索し、これまで同様該当データなしのロジックに流れるはず・・・
        //テーブル定義
        $this->Orders = TableRegistry::get('Orders');
        //クエリ
        $order = $this->Orders->find()
        ->select(['Id'])
        ->where(['studentid' => $this->request->getSession()->read('Auth.User.Id')])
        ->where(['MigrationFLG !=' => 1])
        ->where(['UpdSts !=' => 9]);

        $order_id = 0;
        foreach ($order as $order) {
                $order_id = $order->Id;
        }

        //テーブル定義
        $this->Orderdetails = TableRegistry::get('Orderdetails');
        //クエリ
        $purchaseLists = $this->Orderdetails->find()
        ->select(['ItemCode', 'DispOdr', 'MeasSize1', 'MeasSize2', 'OdrCnt', 'EoNotes', 'OdrNotes'])
        ->where(['studentid' => $this->request->getSession()->read('Auth.User.Id')])
        ->where(['odrid' => $order_id])
        ->order([
            'DispOdr' => 'ASC',
            'Orderdetails.Id' => 'ASC',
        ])
        ->matching('Schoolitemdetails', function($q) {
            return $q
            ->select(['SellTaxPrice', 'Separated']);
        });
        //受渡
        return $purchaseLists;
    }

    // add 20220815 商品画像表示
    /* 商品画像テーブル情報取得 */
    public function product_image($itemid)
    {
	    //クエリ
	    $query = TableRegistry::get('ProductImage')->find();
	    $productImage = $query
	    ->select([
		    'ProductImage.file_name'
	    ])
        ->where([
	        'ProductImage.schoolitemID =' => $itemid,
	        'ProductImage.UpdSts !=' => 9
	    ])
        ->order(['ProductImage.rank' => 'ASC']);

        //受渡
        return $productImage;
    }
    public function school($schCode)
    {
	    //クエリ
	    $query = TableRegistry::get('Schools')->find();
	    $schools = $query
	    ->select([
		    'Schools.FileSvImgUpPath'
	    ])
        ->where([
	        'Schools.SchCode =' => $schCode,
	        'Schools.UpdSts !=' => 9
	    ]);

        //受渡
        return $schools;
    }
    // add 20220815 商品画像表示
    /* 画面の商品取得 */
    public function item() {
        //テーブル定義
        $this->Schoolitems = TableRegistry::get('Schoolitems');
        //クエリ
        $item = $this->Schoolitems->find()
        ->select(['Id', 'ItemName', 'ItemCode', 'OtherSizeFLG', 'BasicOdrCnt', 'Productcategory_id', 'OdrCntChangeFLG', 'DispOdr', 'MeasItemImgFlg'])
        ->where(['ItemCode' => $this->request->getQuery('ItemCode')])
        ->where(['EnterNendo' => $this->request->getSession()->read('Auth.User.EnterNendo')])
        ->where(['SchCode' => $this->request->getSession()->read('Auth.User.SchCode')])
        ->where(['CrsCode' => $this->request->getSession()->read('Auth.User.CrsCode')])
        ->where(['SexDiv' => $this->request->getSession()->read('Auth.User.Sex')])
        ->where(['RegistSts !=' => 2])
        ->where(['UpdSts !=' => 9]);
        //受渡
        foreach ($item as $value) {
            return $value;
        }
    }

    /* 画面の商品の明細 */
    public function itemDetail() {
        $item = $this->Order->item();
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $itemDetail = $this->Schoolitemdetails->find()
        ->select(['MeasSize1', 'Separated', 'MeasSize2', 'MeasLeg'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['UpdSts !=' => 9])
        ->order(['SizeDispOdr' => 'ASC']);
        //受渡
         return $itemDetail;
    }

    /* 区切り文字 */
    public function separated() {
        $item = $this->Order->item();
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $separated = $this->Schoolitemdetails->find()
        ->select(['Separated'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['UpdSts !=' => 9])
        ->where(['MeasSize2 IS NOT' => ""]);
        //受渡
        foreach ($separated as $value) {
            return $value;
        }
    }

    /* サイズ2 */
    public function MeasSize2() {
        $item = $this->Order->item();
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $MeasSize2 = $this->Schoolitemdetails->find()
        ->select(['MeasSize2'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['UpdSts !=' => 9])
        ->where(['MeasSize2 IS NOT' => ""]);
        //受渡
        foreach ($MeasSize2 as $value) {
            return $value;
        }
    }

    /* サイズ1 プルダウン選択肢用配列 */
    public function selectMeasSize1() {
        $itemDetail = $this->Order->itemDetail();
        //配列作成
        $selectMeasSize1 = array();
        foreach ($itemDetail as $value) {
            $selectMeasSize1 += [h($value->MeasSize1) => h($value->MeasSize1)];
        }
        return $selectMeasSize1;
    }

    /* サイズ2 プルダウン選択肢用配列 */
    public function selectMeasSize2() {
        $item = $this->Order->item();
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $itemdetail = $this->Schoolitemdetails->find()
        ->select(['MeasSize2'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['MeasSize1' => $this->request->getData('MeasSize1')])
        ->where(['UpdSts !=' => 9])
        ->order(['SizeDispOdr' => 'ASC']);
        
//2019.12.13 NISHI START
// サイズ２ プルダウン選択肢に空要素を追加する。
// テーブルに空要素が登録されている場合は追加しない。
// 購入済みの場合は追加しない。
        //配列作成
	        $selectMeasSize2 = [ "0" => " " ];	//空要素を含む配列を用意する。
	        foreach ($itemdetail as $value) {
	        	$size = $value->MeasSize2;
	        	if ( $size == "" ){
	        	//テーブルにempty要素が登録されていた場合は、空要素を含まない配列を用意する。
	        		$selectMeasSize2 = array();
	        	}
	        }
//2019.12.13 NISHI END

        foreach ($itemdetail as $value) {
            $selectMeasSize2 += [h($value->MeasSize2).' ' => h($value->MeasSize2).' '];
        }
        
//2019.12.16 NISHI START
//画面上でサイズ１プルダウンが空欄の場合、サイズ２の選択肢は０件とする。
        if (count($selectMeasSize2) == 1){
        	$selectMeasSize2 = array();
        }
//2019.12.16 NISHI END
        
        return $selectMeasSize2;
    }

	/* 2019.09.13 ADD ST Fujiwara サイズ違いのサイズ２プルダウン取得処理追加 */
    /* サイズ2 プルダウン選択肢用配列 */
    public function selectMeasSize2_other() {
        $item = $this->Order->item();
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $itemdetail = $this->Schoolitemdetails->find()
        ->select(['MeasSize2'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['MeasSize1' => $this->request->getData('MeasSize1_other')])
        ->where(['UpdSts !=' => 9])
        ->order(['SizeDispOdr' => 'ASC']);
        //配列作成
        $selectMeasSize2 = array();
        foreach ($itemdetail as $value) {
            $selectMeasSize2 += [h($value->MeasSize2) => h($value->MeasSize2)];
        }
        return $selectMeasSize2;
    }
	/* 2019.09.13 ADD ED Fujiwara サイズ違いのサイズ２プルダウン取得処理追加 */

    /* 股下区分取得 */
    public function MeasLeg() {
        $item = $this->Order->item();
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $MeasLeg = $this->Schoolitemdetails->find()
        ->select(['MeasLeg'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['MeasSize1' => $this->request->getData('MeasSize1')])
        ->where(['UpdSts !=' => 9])
        ->order(['SizeDispOdr' => 'ASC']);
        //受渡
        foreach ($MeasLeg as $value) {
            return $value->MeasLeg;
        }
    }

    /* 股下区分取得(サイズ違い商品) */
    public function MeasLeg_other() {
        $item = $this->Order->item();
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $MeasLeg_other = $this->Schoolitemdetails->find()
        ->select(['MeasLeg'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['MeasSize1' => $this->request->getData('MeasSize1_other')])
        ->where(['UpdSts !=' => 9])
        ->order(['SizeDispOdr' => 'ASC']);
        //受渡
        foreach ($MeasLeg_other as $value) {
            return $value->MeasLeg;
        }
    }

    /* 別寸区分 */
    public function EO() {
        $item = $this->Order->item();
        //テーブル定義
        $this->EO = TableRegistry::get('tbproduct_eo');
        //クエリ
        $EO = $this->EO->find()
        ->select(['label_name'])

		->join([
			'table' => 'tbschool',
			'alias' => 'tbschool',
			'type'  => 'INNER',
			'conditions' => 'tbproduct_eo.EcDbSchemaName = tbschool.EcDbSchemaName'
		])

        ->where(['tbproduct_eo.Productcategory_id' => $item->Productcategory_id])
        ->where(['tbschool.SchCode' => $this->request->getQuery('SchCode')])
        ->where(['tbproduct_eo.UpdSts !=' => 9])
        ->where(['tbschool.UpdSts !=' => 9])
        ->order(['tbproduct_eo.rank' => 'ASC']);
        //受渡
        return $EO;
    }

    /* 購入済み確認 */
    public function purchaseDone() {
        //テーブル定義
        $this->Orderdetails = TableRegistry::get('Orderdetails');
        //クエリ
        $purchaseDone = $this->Orderdetails->find()
        ->where(['studentid' => $this->request->getSession()->read('Auth.User.Id')])
        ->where(['ItemCode' => $this->request->getQuery('ItemCode')])
        ->where(['UpdSts !=' => 9])
        ->order(['DispOdr' => 'ASC']);
        //受渡
        return $purchaseDone->toArray();
    }

    /* サイズ2 プルダウン選択肢用配列(購入済み) */
    public function selectMeasSize2_purchase() {
        $item = $this->Order->item();
        $purchaseDone = $this->Order->purchaseDone();
        $separated = $this->Order->separated();

        $order_MeasSize = $purchaseDone[0]->MeasSize1;
        $order_MeasSize = explode($separated->Separated, $order_MeasSize);
        $order_MeasSize1 = $order_MeasSize[0];
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $itemdetail = $this->Schoolitemdetails->find()
        ->select(['MeasSize2'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['MeasSize1' => $order_MeasSize1])
        ->where(['UpdSts !=' => 9])
        ->order(['SizeDispOdr' => 'ASC']);
        //配列作成
        $selectMeasSize2_purchase = array();
        foreach ($itemdetail as $value) {
            $selectMeasSize2_purchase += [h($value->MeasSize2) => h($value->MeasSize2)];
        }
        return $selectMeasSize2_purchase;
    }

    /* サイズ2 プルダウン選択肢用配列(購入済み・サイズ違い商品) */
    public function selectMeasSize2_purchaseOther() {
        $item = $this->Order->item();
        $purchaseDone = $this->Order->purchaseDone();
        $separated = $this->Order->separated();
        
        $order_MeasSize = $purchaseDone[1]->MeasSize1;
        $order_MeasSize = explode($separated->Separated, $order_MeasSize);
        $order_MeasSize1 = $order_MeasSize[0];
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $itemdetail = $this->Schoolitemdetails->find()
        ->select(['MeasSize2'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['MeasSize1' => $order_MeasSize1])
        ->where(['UpdSts !=' => 9])
        ->order(['SizeDispOdr' => 'ASC']);
        //配列作成
        $selectMeasSize2_purchaseOther = array();
        foreach ($itemdetail as $value) {
            $selectMeasSize2_purchaseOther += [h($value->MeasSize2) => h($value->MeasSize2)];
        }
        return $selectMeasSize2_purchaseOther;
    }

    /* 購入商品の明細特定 */
    public function purchase_itemDetail() {
        $item = $this->Order->item();
        //サイズ2中身確認
        if (empty($this->request->getData('MeasSize2'))) {
            $MeasSize2 = "";
        } else {
            $MeasSize2 = $this->request->getData('MeasSize2');
        }
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $purchase_itemDetail = $this->Schoolitemdetails->find()
        ->select(['Id', 'ItemCode', 'JANCode', 'SizeDispOdr', 'Separated', 'SellTaxPrice'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['MeasSize1' => $this->request->getData('MeasSize1')])
        ->where(['MeasSize2' => $MeasSize2])
        ->where(['UpdSts !=' => 9]);
        //受渡
        foreach ($purchase_itemDetail as $value) {
            return $value;
        }
    }

    /* 購入商品の明細特定(サイズ無し商品) */
    public function purchase_itemDetail_noSize() {
        $item = $this->Order->item();
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $purchase_itemDetail_noSize = $this->Schoolitemdetails->find()
        ->select(['Id', 'ItemCode', 'JANCode', 'SizeDispOdr', 'Separated', 'SellTaxPrice'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['UpdSts !=' => 9]);
        //受渡
        foreach ($purchase_itemDetail_noSize as $value) {
            return $value;
        }
    }

    /* 購入商品の明細特定(サイズ違い) */
    public function purchase_itemDetail_other() {
        $item = $this->Order->item();
        //サイズ2中身確認
        if (empty($this->request->getData('MeasSize2_other'))) {
            $MeasSize2 = "";
        } else {
            $MeasSize2 = $this->request->getData('MeasSize2_other');
        }
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $purchase_itemDetail_other = $this->Schoolitemdetails->find()
        ->select(['Id', 'ItemCode', 'JANCode', 'SizeDispOdr', 'Separated', 'SellTaxPrice'])
        ->where(['schoolitemID' => $item->Id])
        ->where(['MeasSize1' => $this->request->getData('MeasSize1_other')])
        ->where(['MeasSize2' => $MeasSize2])
        ->where(['UpdSts !=' => 9]);
        //受渡
        foreach ($purchase_itemDetail_other as $value) {
            return $value;
        }
    }

    /* 削除する商品の金額取得 */
    public function purchaseDelete() {
        $purchaseDone = $this->Order->purchaseDone();
        //テーブル定義
        $this->Schoolitemdetails = TableRegistry::get('Schoolitemdetails');
        //クエリ
        $purchaseDelete = $this->Schoolitemdetails->find()
        ->select(['SellTaxPrice'])
        ->where(['Id' => $purchaseDone[1]->schoolitemdetailid])
        ->where(['UpdSts !=' => 9]);
        //受渡
        foreach ($purchaseDelete as $value) {
            return $value;
        }
    }

    /* 股下(下限・上限・ピッチ取得) */
    public function MeasLegDetail() {
        $MeasLeg = $this->Order->MeasLeg();
        //テーブル定義
        $this->MeasLeg = TableRegistry::get('tbmeasleg');
        //クエリ
        $MeasLegDetail = $this->MeasLeg->find()
        ->select(['pitch', 'lower_limit', 'upper_limit'])
        ->where(['MeasLeg_id' => $MeasLeg])
        ->where(['UpdSts !=' => 9]);
        //受渡
        foreach ($MeasLegDetail as $value) {
            return $value;
        }
    }

    /* 股下(サイズ違い商品)(下限・上限・ピッチ取得) */
    public function MeasLegOtherDetail() {
        $MeasLeg_other = $this->Order->MeasLeg_other();
        //テーブル定義
        $this->MeasLeg = TableRegistry::get('tbmeasleg');
        //クエリ
        $MeasLegOtherDetail = $this->MeasLeg->find()
        ->select(['pitch', 'lower_limit', 'upper_limit'])
        ->where(['MeasLeg_id' => $MeasLeg_other])
        ->where(['UpdSts !=' => 9]);
        //受渡
        foreach ($MeasLegOtherDetail as $value) {
            return $value;
        }
    }

    /* 購入済み商品データ更新時間取得(排他チェック用) */
    public function UpdTimestamp() {
        //テーブル定義
        $this->Orderdetails = TableRegistry::get('Orderdetails');
        //クエリ
        $UpdTimestamp = $this->Orderdetails->find()
        ->where(['studentid' => $this->request->getSession()->read('Auth.User.Id')])
        ->where(['ItemCode' => $this->request->getQuery('ItemCode')])
        ->order(['DispOdr' => 'ASC'])
        ->where(['UpdSts !=' => 9]);
        //受渡
        return $UpdTimestamp->toArray();
    }

	//2020.03.17 orderテーブルの合計金額は明細の積み上げ金額にする
    /* ログイン生徒の申し込み明細金額合計 */
    public function orderdetail($orderid) {
        //テーブル定義
        $this->Orderdetails = TableRegistry::get('Orderdetails');

        //クエリ
        $receipt = $this->Orderdetails->find()
        ->select(['Total' => $this->Orderdetails->find()->func()->sum('Orderdetails.OdrCnt * schoolitemdetail.SellTaxPrice')])
		->join([
			'table' => 'tbschoolitemdetail',
			'alias' => 'schoolitemdetail',
			'type'  => 'INNER',
			'conditions' => 'Orderdetails.schoolitemdetailid = schoolitemdetail.Id'
		])
        ->where([
            'Orderdetails.OdrId =' => $orderid,
            'Orderdetails.UpdSts !=' => 9,
            'schoolitemdetail.UpdSts !=' => 9
        ]);
        //受渡
        foreach ($receipt as $value) {
            return $value;
        }
    }

}