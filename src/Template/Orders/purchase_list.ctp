<section id="contents">
    <div class="pass">
        <?php // ■受付パスワード
        // ・ログイン生徒の採寸状態が1の場合
        if ($session->read('Auth.User.MeasSts') == MEAS_STS['RESERV']) {
            // フォーム設定
            $this->Form->setTemplates([
                'inputContainer' => '{{content}}',
                'inputContainerError' => '{{content}}{{error}}'
            ]);
            // フォーム開始
            echo $this->Form->create(); ?>

            <span class="password_label"><?= ITEM['RECEPTION_KEY'] ?></span>

            <?php
            // 受付パスワード入力フォーム
            echo $this->Form->control('receptionKey',[
                'label' => false,
                'class' => 'password_form',
                'maxlength' => 20
            ]);
            // 受付ボタン
            echo $this->Form->button('受付', [
                'name' => 'receptionBtn',
                'id' => 'receptionBtn',
                'value' => 1
            ]);

            // フォーム終了
            echo $this->Form->end();
            // エラーメッセージ表示位置
            echo $this->Flash->render('receptionKey');

		// ログイン生徒の採寸状態が9「中断」の場合
        } else if ($session->read('Auth.User.MeasSts') == MEAS_STS['DISCONTINUED']) {
            // フォーム設定
            $this->Form->setTemplates([
                'inputContainer' => '{{content}}',
                'inputContainerError' => '{{content}}{{error}}'
            ]);
            // フォーム開始
            echo $this->Form->create(); ?>

            <span class="password_label"><?= ITEM['RECEPTION_KEY'] ?></span>

            <?php
            // 受付パスワード入力フォーム
            echo $this->Form->control('receptionKey',[
                'label' => false,
                'class' => 'password_form',
                'maxlength' => 20
            ]);
            // 再開ボタン
            echo $this->Form->button('再開', [
                'name' => 'receptionBtn',
                'id' => 'receptionBtn',
                'value' => 1
            ]); ?>


	        <?php if ($session->read('Auth.User.MeasSts') == MEAS_STS['DISCONTINUED']) { ?>
	            <br><?= ITEM['DISCONTINUED_MSG'] ?>
			<?php }

            // フォーム終了
            echo $this->Form->end();
            // エラーメッセージ表示位置
            echo $this->Flash->render('receptionKey');
        } ?>

        <?= $this->Flash->render('settlementNG'); ?>
    </div>

    <table class="item_table">
        <tr>
            <th class="th_title" colspan="5">商品一覧・購入登録</th>
        </tr>
        <tr>
            <th class="th_long">品名</th>
            <th class="th_medium">サイズ</th>
            <th class="th_medium">数量</th>
            <th class="th_medium">単価</th>
            <th class="th_medium_last">金額</th>
        </tr>

        <?php $purchaseCnt = 0 ?>

        <?php
        // ■ログイン生徒の採寸状態が1の場合
        if ($session->read('Auth.User.MeasSts') != MEAS_STS['DISCONTINUED']) { ?>


	        <?php
	        // ■ログイン生徒の採寸状態が1の場合
	        if ($session->read('Auth.User.MeasSts') == MEAS_STS['RESERV']) { ?>
	            <?php foreach ($itemLists as $itemList) : ?>
	                <tr>
	                    <th class="th_responsive_item_name" colspan="4">
	                        <?= h($itemList->DispOdr).".  ".h($itemList->ItemName) ?>
	                    </th>
	                </tr>
	                <tr>
	                    <th class="th_responsive">サイズ</th>
	                    <th class="th_responsive">数量</th>
	                    <th class="th_responsive">単価</th>
	                    <th class="th_responsive_last">金額</th>
	                </tr>
	                <tr>
	                    <td class="td_item_name">
	                        <?= h($itemList->DispOdr).". ".h($itemList->ItemName) ?>
	                    </td>
	                    <td class="td_item_data"></td>
	                    <td class="td_item_data"></td>
	                    <td class="td_item_data">
	                        <?= '&yen;'.number_format(h($itemList->SellTaxPrice)) ?>
	                    </td>
	                    <td class="td_item_data_last"></td>
	                </tr>
	                <tr>
	                    <th class="th_note">商品備考：</th>
	                    <td colspan="4" class="td_note"></td>
	                </tr>
	            <?php endforeach; ?>
	        <?php } ?>

	        <?php // ■ログイン生徒の採寸状態が1以外かつ、購入商品がない場合
	        if ($session->read('Auth.User.MeasSts') != MEAS_STS['RESERV'] && empty($purchaseListsArray)) { ?>
	            <?php foreach ($itemLists as $itemList) : ?>
	                <tr id="<?= h($itemList->ItemCode) ?>">
	                    <th class="th_responsive_item_name" colspan="4">
	                        <?= h($itemList->DispOdr).".  ".h($itemList->ItemName) ?>
	                    </th>
	                </tr>
	                <tr>
	                    <th class="th_responsive">サイズ</th>
	                    <th class="th_responsive">数量</th>
	                    <th class="th_responsive">単価</th>
	                    <th class="th_responsive_last">金額</th>
	                </tr>
	                <tr class="click" onclick="location.href='<?= $this->Url->build([
	                    "action" => "purchaseItem",
	                    'SchCode' => $this->request->getQuery('SchCode'),
	                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
	                    'TransferFLG' => $this->request->getQuery('TransferFLG'),
	                    'ItemCode' => h($itemList->ItemCode)
	                ]) ?>'">
	                    <td class="td_item_name">
	                        <?= h($itemList->DispOdr).". ".h($itemList->ItemName) ?>
	                    </td>
	                    <td class="td_item_data_pink"></td>
	                    <td class="td_item_data_pink"></td>
	                    <td class="td_item_data">
	                        <?= '&yen;'.number_format(h($itemList->SellTaxPrice)) ?>
	                    </td>
	                    <td class="td_item_data_last_pink"></td>
	                </tr>
	                <tr>
	                    <th class="th_note">商品備考：</th>
	                    <td colspan="4" class="td_note"></td>
	                </tr>
	            <?php endforeach; ?>
	        <?php } ?>

	        <?php // ■ログイン生徒の採寸状態が1以外の場合
	        if ($session->read('Auth.User.MeasSts') != MEAS_STS['RESERV']) { ?>

	            <?php foreach ($itemLists as $itemList) : ?>
	            <?php $i = 0 ?>
	            <?php foreach ($purchaseLists as $purchaseList) : ?>
	                <?php foreach ($purchaseList->_matchingData as $value) : ?>

	                    <?php //商品コードが一致
	                    if ($itemList->ItemCode == $purchaseList->ItemCode) { ?>
	                        <?php //防災グッズ・宅配料・振込手数料の場合
	                        if ($purchaseList->ItemCode == '19989000' && $current_school->EcFlg == COMMON_FLG['TRUE'] || $purchaseList->ItemCode == '0102' && $current_school->EcFlg == COMMON_FLG['TRUE']
							 || $purchaseList->ItemCode == '0103' && $current_school->EcFlg == COMMON_FLG['TRUE'] || $purchaseList->ItemCode == '0104' && $current_school->EcFlg == COMMON_FLG['TRUE']
							 || $purchaseList->ItemCode == 'A202' && $current_school->EcFlg == COMMON_FLG['TRUE'] || $purchaseList->ItemCode == 'A299' && $current_school->EcFlg == COMMON_FLG['TRUE']) { ?>
	                            <tr id="<?= h($itemList->ItemCode) ?>">
	                                <th class="th_responsive_item_name" colspan="4">
	                                    <?= h($itemList->DispOdr).".  ".h($itemList->ItemName) ?>
	                                </th>
	                            </tr>
	                            <tr>
	                                <th class="th_responsive">サイズ</th>
	                                <th class="th_responsive">数量</th>
	                                <th class="th_responsive">単価</th>
	                                <th class="th_responsive_last">金額</th>
	                            </tr>
	                            <tr>
	                                <td class="td_item_name">
	                                    <?= h($itemList->DispOdr).". ".h($itemList->ItemName) ?>
	                                </td>
	                                <td class="td_item_data"></td>
	                                <td class="td_item_data">
	                                    <?= h($purchaseList->OdrCnt) ?>
	                                </td>
	                                <td class="td_item_data">
	                                    <?= '&yen;'.number_format(h($value->SellTaxPrice)) ?>
	                                </td>
	                                <td class="td_item_data_last">
	                                    <?= '&yen;'.number_format(h($value->SellTaxPrice) * h($purchaseList->OdrCnt)) ?>
	                                </td>
	                            </tr>
	                            <tr>
	                                <th class="th_note">商品備考：</th>
	                                <td colspan="4" class="td_note">
	                                    <?= h($purchaseList->EoNotes)." ".h($purchaseList->OdrNotes) ?>
	                                </td>
	                            </tr>
	                            <?php $purchaseCnt++ ?>
	                        <?php //それ以外の商品
	                        } else { ?>
	                            <tr id="<?= h($itemList->ItemCode) ?>">
	                                <th class="th_responsive_item_name" colspan="4" >
	                                    <?= h($itemList->DispOdr).".  ".h($itemList->ItemName) ?>
	                                </th>
	                            </tr>
	                            <tr>
	                                <th class="th_responsive">サイズ</th>
	                                <th class="th_responsive">数量</th>
	                                <th class="th_responsive">単価</th>
	                                <th class="th_responsive_last">金額</th>
	                            </tr>
	                            <?php //採寸状態 = 3
	                            if($session->read('Auth.User.MeasSts') == MEAS_STS['SETTLE']) { ?>
	                                <tr>
	                            <?php //採寸状態 = 3以外
	                            } else { ?>
	                                <tr class="click" onclick="location.href='<?= $this->Url->build([
	                                    "action" => "purchaseItem",
	                                    'SchCode' => $this->request->getQuery('SchCode'),
	                                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
	                                    'TransferFLG' => $this->request->getQuery('TransferFLG'),
	                                    'ItemCode' => h($itemList->ItemCode)
	                                ]) ?>'">
	                            <?php } ?>
	                                <td class="td_item_name" >
	                                    <?= h($itemList->DispOdr).". ".h($itemList->ItemName) ?>
	                                </td>
	                                <td class="td_item_data">
	                                    <?php //股下がない場合
	                                    if (empty($purchaseList->MeasSize2)) { ?>
	                                        <?= h($purchaseList->MeasSize1) ?>
	                                    <?php //股下がある場合
	                                    } else { ?>
	                                        <?= h($purchaseList->MeasSize1).h($value->Separated).h($purchaseList->MeasSize2) ?>
	                                    <?php } ?>
	                                </td>
	                                <td class="td_item_data">
	                                    <?= h($purchaseList->OdrCnt) ?>
	                                </td>
	                                <td class="td_item_data">
	                                    <?= '&yen;'.number_format(h($value->SellTaxPrice)) ?>
	                                </td>
	                                <td class="td_item_data_last">
	                                    <?= '&yen;'.number_format(h($value->SellTaxPrice) * h($purchaseList->OdrCnt)) ?>
	                                </td>
	                            </tr>
	                            <tr>
	                                <th class="th_note">商品備考：</th>
	                                <td colspan="4" class="td_note">
	                                    <?= h($purchaseList->EoNotes)." ".h($purchaseList->OdrNotes) ?>
	                                </td>
	                            </tr>
	                            <?php $purchaseCnt++ ?>
	                        <?php } ?>

	                    <?php //商品コードが不一致
	                    } else { ?>
	                        <?php //通常ループ
	                        if (count($purchaseListsArray) -1 != $i ) { ?>
	                            <?php $i++ ?>
	                        <?php //最後のループ
	                        } else { ?>
	                            <tr id="<?= h($itemList->ItemCode) ?>">
	                                <th class="th_responsive_item_name" colspan="4" >
	                                    <?= h($itemList->DispOdr).".  ".h($itemList->ItemName) ?>
	                                </th>
	                            </tr>
	                            <tr>
	                                <th class="th_responsive">サイズ</th>
	                                <th class="th_responsive">数量</th>
	                                <th class="th_responsive">単価</th>
	                                <th class="th_responsive_last">金額</th>
	                            </tr>
	                            <tr class="click" onclick="location.href='<?= $this->Url->build([
	                                "action" => "purchaseItem",
	                                'SchCode' => $this->request->getQuery('SchCode'),
	                                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
	                                'TransferFLG' => $this->request->getQuery('TransferFLG'),
	                                'ItemCode' => h($itemList->ItemCode)
	                            ]) ?>'">
	                                <td class="td_item_name" >
	                                    <?= h($itemList->DispOdr).". ".h($itemList->ItemName) ?>
	                                </td>
	                                <td class="td_item_data_pink"></td>
	                                <td class="td_item_data_pink"></td>
	                                <td class="td_item_data">
	                                    <?= '&yen;'.number_format(h($itemList->SellTaxPrice)) ?>
	                                </td>
	                                <td class="td_item_data_last_pink"></td>
	                            </tr>
	                            <tr>
	                                <th class="th_note">商品備考：</th>
	                                <td colspan="4" class="td_note"></td>
	                            </tr>
	                        <?php } ?>
	                    <?php } ?>

	                <?php endforeach;  ?>
	            <?php endforeach;  ?>
	        <?php endforeach;  ?>

	        <?php } ?>

        <?php //ステータスが「9」中断の場合　現在の状況だけ表示して編集は行えないようにする
        } else { ?>
	            <?php foreach ($itemLists as $itemList) : ?>
	            <?php $i = 0 ?>
	            <?php foreach ($purchaseLists as $purchaseList) : ?>
	                <?php foreach ($purchaseList->_matchingData as $value) : ?>

	                    <?php //商品コードが一致
	                    if ($itemList->ItemCode == $purchaseList->ItemCode) { ?>
	                        <?php // 防災グッズ・宅配料・振込手数料の場合
	                        if ($purchaseList->ItemCode == '19989000' && $current_school->EcFlg == COMMON_FLG['TRUE'] || $purchaseList->ItemCode == '0102' && $current_school->EcFlg == COMMON_FLG['TRUE']
							 || $purchaseList->ItemCode == '0103' && $current_school->EcFlg == COMMON_FLG['TRUE'] || $purchaseList->ItemCode == '0104' && $current_school->EcFlg == COMMON_FLG['TRUE']
							 || $purchaseList->ItemCode == 'A202' && $current_school->EcFlg == COMMON_FLG['TRUE'] || $purchaseList->ItemCode == 'A299' && $current_school->EcFlg == COMMON_FLG['TRUE']) { ?>
	                            <tr id="<?= h($itemList->ItemCode) ?>">
	                                <th class="th_responsive_item_name" colspan="4">
	                                    <?= h($itemList->DispOdr).".  ".h($itemList->ItemName) ?>
	                                </th>
	                            </tr>
	                            <tr>
	                                <th class="th_responsive">サイズ</th>
	                                <th class="th_responsive">数量</th>
	                                <th class="th_responsive">単価</th>
	                                <th class="th_responsive_last">金額</th>
	                            </tr>
	                            <tr>
	                                <td class="td_item_name">
	                                    <?= h($itemList->DispOdr).". ".h($itemList->ItemName) ?>
	                                </td>
	                                <td class="td_item_data"></td>
	                                <td class="td_item_data">
	                                    <?= h($purchaseList->OdrCnt) ?>
	                                </td>
	                                <td class="td_item_data">
	                                    <?= '&yen;'.number_format(h($value->SellTaxPrice)) ?>
	                                </td>
	                                <td class="td_item_data_last">
	                                    <?= '&yen;'.number_format(h($value->SellTaxPrice) * h($purchaseList->OdrCnt)) ?>
	                                </td>
	                            </tr>
	                            <tr>
	                                <th class="th_note">商品備考：</th>
	                                <td colspan="4" class="td_note">
	                                    <?= h($purchaseList->EoNotes)." ".h($purchaseList->OdrNotes) ?>
	                                </td>
	                            </tr>
	                            <?php $purchaseCnt++ ?>
	                        <?php //それ以外の商品
	                        } else { ?>
	                            <tr id="<?= h($itemList->ItemCode) ?>">
	                                <th class="th_responsive_item_name" colspan="4" >
	                                    <?= h($itemList->DispOdr).".  ".h($itemList->ItemName) ?>
	                                </th>
	                            </tr>
	                            <tr>
	                                <th class="th_responsive">サイズ</th>
	                                <th class="th_responsive">数量</th>
	                                <th class="th_responsive">単価</th>
	                                <th class="th_responsive_last">金額</th>
	                            </tr>
	                            <?php //採寸状態 = 3
	                            if($session->read('Auth.User.MeasSts') == MEAS_STS['SETTLE']) { ?>
	                                <tr>
	                            <?php //採寸状態 = 3以外
	                            } else { ?>
	                                <tr>
	                            <?php } ?>
	                                <td class="td_item_name" >
	                                    <?= h($itemList->DispOdr).". ".h($itemList->ItemName) ?>
	                                </td>
	                                <td class="td_item_data">
	                                    <?php //股下がない場合
	                                    if (empty($purchaseList->MeasSize2)) { ?>
	                                        <?= h($purchaseList->MeasSize1) ?>
	                                    <?php //股下がある場合
	                                    } else { ?>
	                                        <?= h($purchaseList->MeasSize1).h($value->Separated).h($purchaseList->MeasSize2) ?>
	                                    <?php } ?>
	                                </td>
	                                <td class="td_item_data">
	                                    <?= h($purchaseList->OdrCnt) ?>
	                                </td>
	                                <td class="td_item_data">
	                                    <?= '&yen;'.number_format(h($value->SellTaxPrice)) ?>
	                                </td>
	                                <td class="td_item_data_last">
	                                    <?= '&yen;'.number_format(h($value->SellTaxPrice) * h($purchaseList->OdrCnt)) ?>
	                                </td>
	                            </tr>
	                            <tr>
	                                <th class="th_note">商品備考：</th>
	                                <td colspan="4" class="td_note">
	                                    <?= h($purchaseList->EoNotes)." ".h($purchaseList->OdrNotes) ?>
	                                </td>
	                            </tr>
	                            <?php $purchaseCnt++ ?>
	                        <?php } ?>

	                    <?php //商品コードが不一致
	                    } else { ?>
	                        <?php //通常ループ
	                        if (count($purchaseListsArray) -1 != $i ) { ?>
	                            <?php $i++ ?>
	                        <?php //最後のループ
	                        } else { ?>
	                            <tr id="<?= h($itemList->ItemCode) ?>">
	                                <th class="th_responsive_item_name" colspan="4" >
	                                    <?= h($itemList->DispOdr).".  ".h($itemList->ItemName) ?>
	                                </th>
	                            </tr>
	                            <tr>
	                                <th class="th_responsive">サイズ</th>
	                                <th class="th_responsive">数量</th>
	                                <th class="th_responsive">単価</th>
	                                <th class="th_responsive_last">金額</th>
	                            </tr>
	                            <tr>
	                                <td class="td_item_name" >
	                                    <?= h($itemList->DispOdr).". ".h($itemList->ItemName) ?>
	                                </td>
	                                <td class="td_item_data_pink"></td>
	                                <td class="td_item_data_pink"></td>
	                                <td class="td_item_data">
	                                    <?= '&yen;'.number_format(h($itemList->SellTaxPrice)) ?>
	                                </td>
	                                <td class="td_item_data_last_pink"></td>
	                            </tr>
	                            <tr>
	                                <th class="th_note">商品備考：</th>
	                                <td colspan="4" class="td_note"></td>
	                            </tr>
	                        <?php } ?>
	                    <?php } ?>

	                <?php endforeach;  ?>
	            <?php endforeach;  ?>
	        <?php endforeach;  ?>
        <?php } ?>

    </table>

    <table class="item_table">
        <tr>
            <td class="th_total">合計金額</td>
            <?php //採寸状態 = 1
            if ($session->read('Auth.User.MeasSts') == 1) { ?>
                <td class="td_total">&yen;0</td>
            <?php //採寸状態 = 1以外
            } else { ?>
                <td class="td_total"><?= '&yen;'.number_format(h($order->OdrSum)) ?></td>
            <?php } ?>
        </tr>
    </table>

    <table class="payment_table">
        <tbody>
            <tr>
                <th class="payment_th">お支払い状況</th>
                <th class="payment_th">ご請求額</th>
                <th class="payment_th">お支払い額</th>
                <th class="payment_th_last">ご請求残高</th>
            </tr>
            <tr>
                <td class="payment_td">
                    <?= $settlementSts ?>
                </td>
                <td class="payment_td">
                    <?php //採寸状態 = 1
                    if ($session->read('Auth.User.MeasSts') == 1) { ?>
                        &yen;0
                    <?php //採寸状態 = 1以外
                    } else { ?>
                        <?= '&yen;'.number_format(h($order->OdrSum)) ?>
                    <?php } ?>
                </td>
                <td class="payment_td">
                    <?php //未入金
                    if (empty($receipt)) { ?>
                        &yen;0
                    <?php //入金
                    } else { ?>
                        <?= '&yen;'.number_format(h($receipt->RecTotal)) ?>
                    <?php } ?>
                </td>
                <td class="payment_td_last">
                    <?php //採寸状態 = 1
                    if ($session->read('Auth.User.MeasSts') == 1) { ?>
                        &yen;0
                    <?php //未入金
                    } else if (empty($receipt)) { ?>
                        <?= '&yen;'.number_format(h($order->OdrSum)) ?>
                    <?php //入金
                    } else { ?>
                        <?= '&yen;'.number_format(h($order->OdrSum) - h($receipt->RecTotal)) ?>
                    <?php } ?>
                </td>
            </tr>
            <tr>
                <th class="payment_th">決済方法</th>
                <th class="payment_th">決済番号</th>
                <th class="payment_th_last">決済申込日</th>
            </tr>
            <tr>
                <td class="payment_td">
                    <?php //採寸状態 = 1
                    if ($session->read('Auth.User.MeasSts') == 1) { ?>
                    <?php //採寸状態 = 1以外
                    } else { ?>
                        <?= (h($order->PaymentMethod)) ?>
                    <?php } ?>
                </td>
                <td class="payment_td">
                    <?php //採寸状態 = 1
                    if ($session->read('Auth.User.MeasSts') == 1) { ?>
                    <?php //採寸状態 = 1以外
                    } else { ?>
                        <?php //佐藤栄学園
                        if ($current_school->EcFlg == COMMON_FLG['TRUE']) { ?>
                            <?= h($order->SettlementNum) ?>
                        <?php //スクールスター
                        } else { ?>
                            <?= h($order->SettlementNum) ?>
                        <?php } ?>
                    <?php } ?>
                </td>
                <td class="payment_td_last">
                    <?php //採寸状態 = 1
                    if ($session->read('Auth.User.MeasSts') == 1) { ?>
                    <?php //採寸状態 = 1以外
                    } else { ?>
                        <?php if (empty($order->SettlementOrdDate)) { ?>
                        <?php } else { ?>
                            <?= date('Y/m/d', strtotime((h($order->SettlementOrdDate)))) ?>
                        <?php } ?>
                    <?php } ?>
                </td>

                <td class="payment_button">
                    <?php
                    // ■キャンセルボタン表示制御
                    // ・採寸状態 = 予約
                    if ($session->read('Auth.User.MeasSts') == MEAS_STS['RESERV']) {
                        // 決済ボタン
                        //echo $this->Form->create();
                        //echo $this->Form->button('決済',[
                        //    'name' => 'settlementNG',
                        //    'id' => 'settlementBtn',
                        //    'value' => 1
                        //]);
                        //echo $this->Form->end();
                    } ?>
                    <?php
                    // ・採寸状態 = 受付
                    if ($session->read('Auth.User.MeasSts') == MEAS_STS['RECEPT']) {
                        // 全ての商品が購入されている場合
                        if (count($itemListsArray) <= $purchaseCnt) {
                            if (h($order->OdrSum) - h($receipt->RecTotal) > 0) {
                                // ・遷移先設定
								if ($current_school->EcFlg == COMMON_FLG['TRUE']) {
									$url = SETTLE_DIV['COMBINI'];
								} else if ($current_school->EcFlg == COMMON_FLG['FALSE']) {
									$url = SETTLE_DIV['OTHER'];
								}
                                //$url = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? SETTLE_DIV['COMBINI'] : SETTLE_DIV['OTHER']; ?>
<?php if ($url <> "") { ?>
                                <form method="POST" action="<?= $url ?>">
                                    <input type="hidden" name="odrid" value="<?= h($order->Id) ?>">
                                    <input type="submit" value="ご注文手続き">
                                </form>
<?php } else { 
                                echo $this->Form->create();
                                echo $this->Form->button('ご注文手続き',[
                                    'name' => 'settlementNG',
                                    'id' => 'settlementBtn',
                                    'value' => 4
                                ]);
                                echo $this->Form->end();
 } ?>
                        <?php
                            } else {
                                echo $this->Form->create();
                                echo $this->Form->button('ご注文手続き',[
                                    'name' => 'settlementNG',
                                    'id' => 'settlementBtn',
                                    'value' => 3
                                ]);
                                echo $this->Form->end();
                            }
                        // 購入商品に未入力がある場合
                        } else {
                            echo $this->Form->create();
                            echo $this->Form->button('ご注文手続き',[
                                'name' => 'settlementNG',
                                'id' => 'settlementBtn',
                                'value' => 2
                            ]);
                            echo $this->Form->end();
                        }
                    } ?>
                    <?php
                    // ・採寸状態 = 決済
                    if ($session->read('Auth.User.MeasSts') == MEAS_STS['SETTLE']) {
                        // キャンセル期限内の場合
                        if ($cancelDeadLine >= date('Y-m-d H:i:s') || substr($session->read('Auth.User.ExaNum'), 0, 3) == '999') {
                            // ・遷移先設定
							if ($current_school->EcFlg == COMMON_FLG['TRUE']) {
								$url = CANCEL_DIV['COMBINI'];
							} else if ($current_school->EcFlg == COMMON_FLG['FALSE']) {
								$url = CANCEL_DIV['OTHER'];
							}
                            //$url = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CANCEL_DIV['COMBINI'] : CANCEL_DIV['OTHER']; ?>
<?php if ($url <> "") { ?>
                            <form method="POST" action="<?= $url ?>">
                                <input type="hidden" name="odrid" value="<?= h($order->Id) ?>">
                                <input type="submit" value="キャンセル手続" id="settlementBtn">
                            </form>
<?php } else { 
                                echo $this->Form->create();
                                echo $this->Form->button('キャンセル手続',[
                                    'name' => 'settlementNG',
                                    'id' => 'settlementBtn',
                                    'value' => 4
                                ]);
                                echo $this->Form->end();
 } ?>
                        <?php } ?>
                    <?php } ?>
                </td>
            </tr>
        </tbody>
    </table>
    <br><br>

    <table class="payment_table_responsive">
        <tbody>
            <tr>
                <th>お支払い状況</th>
                <td>
                    <?= $settlementSts ?>
                </td>
            </tr>
            <tr>
                <th>ご請求額</th>
                <td>
                    <?php //採寸状態 = 1
                    if ($session->read('Auth.User.MeasSts') == 1) { ?>
                        &yen;0
                    <?php //採寸状態 = 1以外
                    } else { ?>
                        <?= '&yen;'.number_format(h($order->OdrSum)) ?>
                    <?php } ?>
                </td>
            </tr>
            <tr>
                <th>お支払い額</th>
                <td>
                    <?php //採寸状態 = 1
                    if (empty($receipt)) { ?>
                        &yen;0
                    <?php //採寸状態 = 1以外
                    } else { ?>
                        <?= '&yen;'.number_format(h($receipt->RecTotal)) ?>
                    <?php } ?>
                </td>
            </tr>
            <tr>
                <th>ご請求残高</th>
                <td>
                    <?php //採寸状態 = 1
                    if ($session->read('Auth.User.MeasSts') == 1) { ?>
                        &yen;0
                    <?php //未入金
                    } else if (empty($receipt)) { ?>
                        <?= '&yen;'.number_format(h($order->OdrSum)) ?>
                    <?php //入金
                    } else { ?>
                        <?= '&yen;'.number_format(h($order->OdrSum) - h($receipt->RecTotal)) ?>
                    <?php } ?>
                </td>
            </tr>
            <tr>
                <th>決済方法</th>
                <td>
                    <?php //採寸状態 = 1
                    if ($session->read('Auth.User.MeasSts') == 1) { ?>
                    <?php //採寸状態 = 1以外
                    } else { ?>
                        <?= (h($order->PaymentMethod)) ?>
                    <?php } ?>
                </td>
            </tr>
            <tr>
                <th>決済番号</th>
                <td>
                    <?php //採寸状態 = 1
                    if ($session->read('Auth.User.MeasSts') == 1) { ?>
                    <?php //採寸状態 = 1以外
                    } else { ?>
                        <?php //佐藤栄学園
                        if ($current_school->EcFlg == COMMON_FLG['TRUE']) { ?>
                            <?= h($order->SettlementNum) ?>
                        <?php //スクールスター
                        } else { ?>
                            <?= h($order->SettlementNum) ?>
                        <?php } ?>
                    <?php } ?>
                </td>
            </tr>
            <tr>
                <th>決済申込日</th>
                <td>
                    <?php //採寸状態 = 1
                    if ($session->read('Auth.User.MeasSts') == 1) { ?>
                    <?php //採寸状態 = 1以外
                    } else { ?>
                        <?php if (empty($order->SettlementOrdDate)) { ?>
                        <?php } else { ?>
                            <?= date('Y/m/d', strtotime((h($order->SettlementOrdDate)))) ?>
                        <?php } ?>
                    <?php } ?>
                </td>
            </tr>
            <tr>
        </tbody>
    </table>

    <div class="payment_button_responsive" id="floatButton2">
        <?php
        // ■キャンセルボタン表示制御
        // ・採寸状態 = 予約
        if ($session->read('Auth.User.MeasSts') == MEAS_STS['RESERV']) {
            // 決済ボタン
           // echo $this->Form->create();
           // 予約時に決済ボタンを表示しない 2019/09/11 k.tada
           // echo $this->Form->button('決済',[
           //     'name' => 'settlementNG',
           //     'value' => 1,
           //     'id' => 'settlementBtn',
           // ]);
           // echo $this->Form->end();
        } ?>
        <?php
        // ・採寸状態 = 受付
        if ($session->read('Auth.User.MeasSts') == MEAS_STS['RECEPT']) {
            // 全ての商品が購入されている場合
            if (count($itemListsArray) <= $purchaseCnt) {
                if (h($order->OdrSum) - h($receipt->RecTotal) > 0) {
                    // ・遷移先設定
					if ($current_school->EcFlg == COMMON_FLG['TRUE']) {
						$url = SETTLE_DIV['COMBINI'];
					} else if ($current_school->EcFlg == COMMON_FLG['FALSE']) {
						$url = SETTLE_DIV['OTHER'];
					}
                    //$url = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? SETTLE_DIV['COMBINI'] : SETTLE_DIV['OTHER']; ?>
                    
<?php if ($url <> "") { ?>
                    <form method="POST" action="<?= $url ?>">
                        <input type="hidden" name="odrid" value="<?= h($order->Id) ?>">
                        <!--<input type="submit" value="ご注文手続き" class="buttonbuy">-->
                        <input type ="image" name="submit" width="270" height="60" src="https://c-eiwa122s.ss-school.com/img/kanryo.gif" alt=" ご注文手続き">
                        
                    </form>
<?php } else { 
//                echo $this->Form->create();
//                echo $this->Form->button('ご注文手続き',[
//                    'name' => 'settlementNG',
//                    'value' => 4,
//                    'id' => 'settlementBtn',
//                    'class' => 'buttonbuy',
//                ]);
//                echo $this->Form->end();
?>
<img src= "https://c-eiwa122s.ss-school.com/img/tochu.gif" width="260" height="100" alt="採寸中">
<?php } ?>
            <?php
                } else {
//                echo $this->Form->create();
//                echo $this->Form->button('ご注文手続き',[
//                    'name' => 'settlementNG',
//                    'value' => 3,
//                    'id' => 'settlementBtn',
//                    'class' => 'buttonbuy',
//                ]);
//                echo $this->Form->end();
?>
<img src= "https://c-eiwa122s.ss-school.com/img/tochu.gif" width="260" height="100" alt="採寸中">
<?php                }
            // 購入商品に未入力がある場合
            } else {
//                echo $this->Form->create();
//                echo $this->Form->button('ご注文手続き',[
//                    'name' => 'settlementNG',
//                    'value' => 2,
//                    'id' => 'settlementBtn',
//                    'class' => 'buttonbuy',
//                ]);
//                echo $this->Form->end();
?>
<img src= "https://c-eiwa122s.ss-school.com/img/tochu.gif" width="260" height="100" alt="採寸中">
<?php            }
        } ?>
        <?php
        // ・採寸状態 = 決済
        if ($session->read('Auth.User.MeasSts') == MEAS_STS['SETTLE']) {
            // キャンセル期限内の場合
            if ($cancelDeadLine >= date('Y-m-d H:i:s') || substr($session->read('Auth.User.ExaNum'), 0, 3) == '999') {
                // ・遷移先設定
				if ($current_school->EcFlg == COMMON_FLG['TRUE']) {
					$url = CANCEL_DIV['COMBINI'];
				} else if ($current_school->EcFlg == COMMON_FLG['FALSE']) {
					$url = CANCEL_DIV['OTHER'];
				}
				
                //$url = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CANCEL_DIV['COMBINI'] : CANCEL_DIV['OTHER']; ?>
                
<?php if ($url <> "") { ?>
                <form method="POST" action="<?= $url ?>">
                    <input type="hidden" name="odrid" value="<?= h($order->Id) ?>">
                    <input type="submit" value="キャンセル手続" id="settlementBtn" class="buttonbuy">
                </form>
<?php } else { 
                echo $this->Form->create();
                echo $this->Form->button('キャンセル手続',[
                    'name' => 'settlementNG',
                    'value' => 4,
                    'id' => 'settlementBtn',
                    'class' => 'buttonbuy',
                ]);
                echo $this->Form->end();
 } ?>
            <?php } ?>
        <?php } ?>
    </div>
    <div class="header_info">
        <?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>
        <?= $CONTACT ?>
    </div>
</section>