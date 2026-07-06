<section id="contents">
    <?php //$this->Form->setTemplates(['inputContainer' => '{{content}}', 'inputContainerError' => '{{content}}{{error}}']); ?>
    <?php $this->Form->setTemplates(['inputContainer' => '{{content}}', 'inputContainerError' => '{{content}}']); ?>
    
    <?= $this->Form->create(isset($formEntity)?$formEntity:null) ?>

<?php //サイズ項目表示制御
if (empty(array_filter($selectMeasSize1))) { ?>
<?php } else { ?>
	<?php if ($current_school->EcFlg == COMMON_FLG['TRUE']) { ?>
	  <!--<p><a href="<?= h($Size_chart_PDF) ?>" target="_blank" style="color:blue">※※サイズ表はこちら※※</a></p>-->
	  <!--<p><a href="<?= h($Size_chart_PDF) ?>" target="_blank" class="btn-flat-border">※サイズ表はこちら※</a></p>-->
	<?php } ?>
<?php } ?>
    <!-- add 20220815 商品画像表示 -->
    <script>
    $(function(){
		$('#subImg img').on('click',function(){
            //mainに切り替えるimgのsrc取得
            img = $(this).attr('src');
            //fadeOutできたらsrc変更してfadeIn
			$('#mainImg img').fadeOut(50, function() {
				$('#mainImg img').attr('src', img).on('load', function() {
					 $(this).fadeIn();
				})
		   })
		});
    });
    </script>
    
    <style>
        #mainImg{
            width: 50%;
            height: 50%;
            margin : 0 auto;
            background-color: white;
            margin-bottom: 10px;
        }
        #subImg{
            display: flex;
            justify-content: space-between;
            background-color: white;
            margin : 0 auto;
            width: 100px;
            height: 100px;
        }
    </style>

    <!-- 商品画像を表示する場合 -->
    <?php if ($item->MeasItemImgFlg == 1 && !$productImage->isEmpty()) { ?>
        <!-- 商品画像Directoryパス取得 -->
        <?php foreach ($school as $school) : 
            $fileSvImgUpPath = $school->FileSvImgUpPath;
            break;
        endforeach; ?>

        <!-- 商品画像分繰り返す -->
        <?php foreach ($productImage as $productImg) : ?>
            <td>
                <!-- 1枚目を拡大表示し、処理中止 -->
                <div id="mainImg">
                    <!-- ※環境に合わせてパスを変更すること -->
                    <img src="<?php echo $fileSvImgUpPath.'/'.$productImg->file_name ?>" style = "width: 100%; height: auto;">
                </div>
            </td>
        <?php break; ?>
        <?php endforeach; ?>

        <!-- 商品画像分繰り返す -->
        <ul class="slider" style="list-style: none;">
            <?php foreach ($productImage as $productImg) : ?>
                <div id="subImg">
                    <!-- ※環境に合わせてパスを変更すること -->
                    <li id="subImg"><img src="<?php echo $fileSvImgUpPath.'/'.$productImg->file_name ?>"></li>
                </div>
            <?php endforeach; ?>
        </ul>
    <?php } ?>
    <!-- add 20220815 商品画像表示 -->

    <table class="form_table">
        <caption>
            <?= $this->Flash->render('UpdTimestamp') ?>
            <?= $this->Flash->render('UpdTimestamp2') ?>
        </caption>
        <tbody>
            <tr>
                <th class="th_blue">商品詳細</th>
                <td>
                    <?= h($item->ItemName) ?>
                    <?php //サイズ違いボタン表示制御
                    if ($item->OtherSizeFLG != 1) { ?>
                    <?php } else { ?>
                        <?= $this->Form->button('サイズ違い追加', [
                            'type' => 'button',
                            'class' => 'otherSizeButton'
                        ]) ?>
                    <?php } ?>
                </td>
            </tr>
            <?php //サイズ項目表示制御
            if (empty(array_filter($selectMeasSize1))) { ?>
            <?php } else { ?>
                <tr>
                    <th class="th_blue">サイズ</th>
                    <td>
                        <?php
                            //購入済みかどうか
                            if (empty($order_MeasSize1)) {
                                echo $this->Form->control('MeasSize1', [
                                    'label' => false,
                                    'class' => 'form_select_purchase',
                                    'type' => 'select',
                                    'options' => $selectMeasSize1,
                                    'empty' => ["" => ""]
                                ]);
                            } else {
                                echo $this->Form->control('MeasSize1', [
                                    'label' => false,
                                    'class' => 'form_select_purchase',
                                    'type' => 'select',
                                    'options' => $selectMeasSize1,
                                    'default' => $order_MeasSize1,
                                    'empty' => ["" => ""]
                                ]); 
                            }
                            
	                  //2019.09.13 NISHI サイズ未入力エラー表示（サイズ２無し）
                            if (empty($MeasSize2->MeasSize2)){
                                echo $this->Form->error('MeasSize1');
                            }
                            
                            //区切り文字・サイズ2表示制御
                            if (empty($MeasSize2->MeasSize2)) {
                            } else {
                                echo "<span id='separated'>"." ".$separated->Separated." "."</span>";
                                //購入済みかどうか
                                if (empty($order_MeasSize2)) {
                                    echo $this->Form->control('MeasSize2', [
                                        'label' => false,
                                        'class' => 'form_select_purchase',
                                        'type' => 'select',
//2020.01.10 Fujiwara DEL
//                                        'options' => $selectMeasSize2_purchase,
                                        
                                    ]);
                                } else {
                                    echo $this->Form->control('MeasSize2', [
                                        'label' => false,
                                        'class' => 'form_select_purchase',
                                        'type' => 'select',
                                        'options' => $selectMeasSize2_purchase,
                                        'default' => $order_MeasSize2
                                    ]);
                                }
                                
                          //2019.09.13 NISHI サイズ未入力エラー表示（サイズ２無し）
                                echo $this->Form->error('MeasSize1');
                                echo '<div id="size2-error" class="error-message" style="display:none;">サイズを入力してください。</div>';
                            }
                        ?>
                    </td>
                </tr>
            <?php } ?>
            <?php if (empty($order_MeasLeg) && empty($session->read('Check.MeasLegCheck'))) { ?>
                <tr id="MeasLeg">
<?php if ($current_school->SchCode != '0003') { ?>
                    <th class="th_blue">股下</th>
<?php } else { ?>
                    <th class="th_blue">総丈</th>
<?php } ?>
                    <td>
                        <?= $this->Form->control('MeasLeg', [
                            'label' => false,
                            'class' => 'form_purchase',
                            'maxlength' => 3
                        ]) ?>
                        <span class="txt_small">cm</span>
<?php if ($current_school->EcFlg == COMMON_FLG['TRUE'] && $current_school->SchCode != '0003') { ?>
                        <br><span class="txt_small">※裾上げ無しをご希望の方は股下に「999」と入力して下さい。</span>
<?php } ?>
                    </td>
                </tr>
            <?php } else { ?>
                <tr id="MeasLeg" style="display: table-row;">
<?php if ($current_school->SchCode != '0003') { ?>
                    <th class="th_blue">股下</th>
<?php } else { ?>
                    <th class="th_blue">総丈</th>
<?php } ?>
                    <td>
                        <?php if (!empty($order_MeasLeg)) {
                            echo $this->Form->control('MeasLeg', [
                                'label' => false,
                                'class' => 'form_purchase',
                                'maxlength' => 3,
                                'default' => $order_MeasLeg
                            ]);
                        } else {
                            echo $this->Form->control('MeasLeg', [
                                'label' => false,
                                'class' => 'form_purchase',
                                'maxlength' => 3,
                            ]);
                        }
                        ?>
                        <span class="txt_small">cm</span>
<?php if ($current_school->EcFlg == COMMON_FLG['TRUE'] && $current_school->SchCode != '0003') { ?>
                        <br><span class="txt_small">※裾上げ無しをご希望の方は股下に「999」と入力して下さい。</span>
<?php } ?>
                        <?= $this->Flash->render('MeasLeg') ?>
                        <?php $session->delete('Check.MeasLegCheck') ?>
                    </td>
                </tr>
            <?php } ?>
            <?php if (empty(array_filter($order_EoNotes)) && empty($session->read('Check.EoCheck'))) { ?>
                <tr id="EO">
                    <th class="th_blue">別寸</th>
                    <td>
                        <?php $frmNo = 1 ?>
                        <?php foreach ($EO as $value): ?>
                            <?= $value->label_name ?>
                            <?= $this->Form->control('EoNotes'.$frmNo, [
                                'label' => false,
                                'class' => 'form_eo',
                            ]) ?>
                            <?php $frmNo++ ?><br>
                        <?php endforeach; ?>
                    </td>
                </tr>
            <?php } else { ?>
                <tr id="EO" style="display: table-row;">
                    <th class="th_blue">別寸</th>
                    <td>
                        <?php
                        $cnt = 1;
                        $frmNo = 1;
                        foreach ($EO as $label_name) {
                            echo $label_name->label_name;
                            if (preg_match("/^".$label_name->label_name."/",reset($order_EoNotes))) {
                                $notes = explode(":", reset($order_EoNotes));
                                echo $this->Form->control('EoNotes'.$frmNo, [
                                    'label' => false,
                                    'class' => 'form_eo',
                                    'default' => $notes[1]
                                ]);
                                $frmNo++;
                                array_shift($order_EoNotes);
                                echo "<br>";
                            } else {
                                echo $this->Form->control('EoNotes'.$frmNo, [
                                    'label' => false,
                                    'class' => 'form_eo'
                                ]);
                                $frmNo++;
                                echo "<br>";
                            }
                        }
                        ?>
                        <?php $session->delete('Check.EoCheck') ?>
                    </td>
                </tr>
            <?php } ?>
            <tr>
                <th class="th_blue">注文数</th>
                <td>
                    <?php
                    $defaultOdrCnt = (isset($order_OdrCnt)) ? $order_OdrCnt : $item->BasicOdrCnt;
                    echo $this->Form->control('OdrCnt', [
                            'label' => false,
                            'class' => 'form_select_purchase',
                            'type' => 'select',
                            'default' => $defaultOdrCnt,
                            'options' => [
                                ['value' => 0, 'text' => 0],
                                ['value' => 1, 'text' => 1],
                                ['value' => 2, 'text' => 2],
                                ['value' => 3, 'text' => 3],
                                ['value' => 4, 'text' => 4],
                                ['value' => 5, 'text' => 5],
                                ['value' => 6, 'text' => 6],
                                ['value' => 7, 'text' => 7],
                                ['value' => 8, 'text' => 8],
                                ['value' => 9, 'text' => 9],
                                ['value' => 10, 'text' => 10]
                            ]
                        ]);
                    ?>
                    <?= $this->Flash->render('OdrCnt') ?>
                    <?= $session->delete('Check.OdrCntCheck'); ?>
                </td>
            </tr>

            <?php if (empty($otherOrder_MeasSize1) && empty($session->read('Check.MeasSize1_otherCheck'))) { ?>
                <tr id="otherSize">
                    <th class="th_green">サイズ</th>
                    <td>
                        <?php
                            echo $this->Form->control('MeasSize1_other', [
                                'label' => false,
                                'class' => 'form_select_purchase',
                                'type' => 'select',
                                'options' => $selectMeasSize1,
                                'empty' => ["" => ""]
                            ]);
                            //区切り文字・サイズ2表示制御
                            if (empty($MeasSize2->MeasSize2)) {
                            } else {
                                echo "<span id='separated-other'>"." ".$separated->Separated." "."</span>";
                                echo $this->Form->control('MeasSize2_other', [
                                    'label' => false,
                                    'class' => 'form_select_purchase',
                                    'type' => 'select',
                                ]);
                            }
                            echo '<div id="size2-other-error" class="error-message" style="display:none;">サイズを入力してください。</div>';
                        ?>
                    </td>
                </tr>
            <?php } else { ?>
                <tr id="otherSize" style="display: table-row;">
                    <th class="th_green">サイズ</th>
                    <td>
                        <?php
                        if (!empty($otherOrder_MeasSize1)) {
                            echo $this->Form->control('MeasSize1_other', [
                                'label' => false,
                                'class' => 'form_select_purchase',
                                'type' => 'select',
                                'options' => $selectMeasSize1,
                                'default' => $otherOrder_MeasSize1,
                                'empty' => ["" => ""]
                            ]);
                            //区切り文字・サイズ2表示制御
                            if (empty($MeasSize2->MeasSize2)) {
                            } else {
                                echo "<span id='separated-other'>"." ".$separated->Separated." "."</span>";
                                echo $this->Form->control('MeasSize2_other', [
                                    'label' => false,
                                    'class' => 'form_select_purchase',
                                    'options' => $selectMeasSize2_purchaseOther,
                                    'default' => $otherOrder_MeasSize2,
                                    'type' => 'select',
                                ]);
                            }
                        } else {
                            echo $this->Form->control('MeasSize1_other', [
                                'label' => false,
                                'class' => 'form_select_purchase',
                                'type' => 'select',
                                'options' => $selectMeasSize1,
                                'empty' => ["" => ""]
                            ]);
                            //区切り文字・サイズ2表示制御
                            if (empty($MeasSize2->MeasSize2)) {
                            } else {
                                echo "<span id='separated-other'>"." ".$separated->Separated." "."</span>";
                                echo $this->Form->control('MeasSize2_other', [
                                    'label' => false,
                                    'class' => 'form_select_purchase',
                                    'type' => 'select',
                                    'options' => $selectMeasSize2_purchaseOther,
                                    'default' => $otherOrder_MeasSize2,
                                ]);
                            }
                        }
                        echo '<div id="size2-other-error" class="error-message" style="display:none;">サイズを入力してください。</div>';
                        ?>
                        <?php $session->delete('Check.MeasSize1_otherCheck') ?>
                    </td>
                </tr>
            <?php } ?>
            <?php if (empty($otherOrder_MeasLeg) && empty($session->read('Check.MeasLeg_otherCheck'))) { ?>
                <tr id="MeasLeg_other">
<?php if ($current_school->SchCode != '0003') { ?>
                    <th class="th_green">股下</th>
<?php } else { ?>
                    <th class="th_green">総丈</th>
<?php } ?>
                    <td>
                        <?= $this->Form->control('MeasLeg_other', [
                            'label' => false,
                            'class' => 'form_purchase',
                            'maxlength' => 3
                        ]) ?>
                        <span class="txt_small">cm</span>
<?php if ($current_school->EcFlg == COMMON_FLG['TRUE'] && $current_school->SchCode != '0003') { ?>
                        <br><span class="txt_small">※裾上げ無しをご希望の方は股下に「999」と入力して下さい。</span>
<?php } ?>
                    </td>
                </tr>
            <?php } else { ?>
                <tr id="MeasLeg_other" style="display: table-row;">
<?php if ($current_school->SchCode != '0003') { ?>
                    <th class="th_green">股下</th>
<?php } else { ?>
                    <th class="th_green">総丈</th>
<?php } ?>
                    <td>
                        <?php
                        if (!empty($otherOrder_MeasLeg)) {
                            echo $this->Form->control('MeasLeg_other', [
                                'label' => false,
                                'class' => 'form_purchase',
                                'default' => $otherOrder_MeasLeg,
                                'maxlength' => 3
                            ]);
                        } else {
                            echo $this->Form->control('MeasLeg_other', [
                                'label' => false,
                                'class' => 'form_purchase',
                                'maxlength' => 3
                            ]);
                        }
                        ?>
                        <span class="txt_small">cm</span>
<?php if ($current_school->EcFlg == COMMON_FLG['TRUE'] && $current_school->SchCode != '0003') { ?>
                        <br><span class="txt_small">※裾上げ無しをご希望の方は股下に「999」と入力して下さい。</span>
<?php } ?>
                        <?= $this->Flash->render('MeasLeg_other') ?>
                        <?php $session->delete('Check.MeasLeg_otherCheck') ?>
                    </td>
                </tr>
            <?php } ?>
            <?php if (empty(array_filter($otherOrder_EoNotes)) && empty($session->read('Check.Eo_otherCheck'))) { ?>
                <tr id="EO_other">
                    <th class="th_green">別寸</th>
                    <td>
                        <?php $frmNo = 1 ?>
                        <?php foreach ($EO as $value): ?>
                            <?= $value->label_name ?>
                            <?= $this->Form->control('EoNotes_other'.$frmNo, [
                                'label' => false,
                                'class' => 'form_eo',
                            ]) ?>
                            <?php $frmNo++ ?><br>
                        <?php endforeach; ?>
                    </td>
                </tr>
            <?php } else { ?>
                <tr id="EO_other" style="display: table-row;">
                    <th class="th_green">別寸</th>
                    <td>
                        <?php
                        $cnt = 1;
                        $frmNo = 1;
                        foreach ($EO as $label_name) {
                            echo $label_name->label_name;
                            if (preg_match("/^".$label_name->label_name."/",reset($otherOrder_EoNotes))) {
                                $notes = explode(":", reset($otherOrder_EoNotes));
                                echo $this->Form->control('EoNotes_other'.$frmNo, [
                                    'label' => false,
                                    'class' => 'form_eo',
                                    'default' => $notes[1]
                                ]);
                                $frmNo++;
                                array_shift($otherOrder_EoNotes);
                                echo "<br>";
                            } else {
                                echo $this->Form->control('EoNotes_other'.$frmNo, [
                                    'label' => false,
                                    'class' => 'form_eo'
                                ]);
                                $frmNo++;
                                echo "<br>";
                            }
                        }
                        ?>
                        <?php $session->delete('Check.Eo_otherCheck') ?>
                    </td>
                </tr>
            <?php } ?>
            <?php if (empty($otherOrder_OdrCnt) && empty($session->read('Check.OdrCnt_otherCheck'))) { ?>
                <tr id="otherCnt">
                    <th class="th_green">注文数</th>
                    <td>
                        <?= $this->Form->control('OdrCnt_other', [
                            'label' => false,
                            'class' => 'form_select_purchase',
                            'type' => 'select',
                            'default' => $item->BasicOdrCnt,
                            'options' => [
                                ['value' => 1, 'text' => 1],
                                ['value' => 2, 'text' => 2],
                                ['value' => 3, 'text' => 3],
                                ['value' => 4, 'text' => 4],
                                ['value' => 5, 'text' => 5],
                                ['value' => 6, 'text' => 6],
                                ['value' => 7, 'text' => 7],
                                ['value' => 8, 'text' => 8],
                                ['value' => 9, 'text' => 9],
                                ['value' => 10, 'text' => 10]
                            ]
                        ]) ?>
                        <?= $this->Form->button('削除', [
                            'type' => 'button',
                            'class' => 'otherSizeDelete'
                        ]) ?>
                    </td>
                </tr>
            <?php } else { ?>
                <tr id="otherCnt" style="display: table-row;">
                    <th class="th_green">注文数</th>
                    <td>
                        <?php
                        if (!empty($otherOrder_OdrCnt)) {
                            echo $this->Form->control('OdrCnt_other', [
                                'label' => false,
                                'class' => 'form_select_purchase',
                                'type' => 'select',
                                'default' => $otherOrder_OdrCnt,
                                'options' => [
                                    ['value' => 1, 'text' => 1],
                                    ['value' => 2, 'text' => 2],
                                    ['value' => 3, 'text' => 3],
                                    ['value' => 4, 'text' => 4],
                                    ['value' => 5, 'text' => 5],
                                    ['value' => 6, 'text' => 6],
                                    ['value' => 7, 'text' => 7],
                                    ['value' => 8, 'text' => 8],
                                    ['value' => 9, 'text' => 9],
                                    ['value' => 10, 'text' => 10]
                                ]
                            ]);
                        } else {
                            echo $this->Form->control('OdrCnt_other', [
                                'label' => false,
                                'class' => 'form_select_purchase',
                                'type' => 'select',
                                'options' => [
                                    ['value' => 1, 'text' => 1],
                                    ['value' => 2, 'text' => 2],
                                    ['value' => 3, 'text' => 3],
                                    ['value' => 4, 'text' => 4],
                                    ['value' => 5, 'text' => 5],
                                    ['value' => 6, 'text' => 6],
                                    ['value' => 7, 'text' => 7],
                                    ['value' => 8, 'text' => 8],
                                    ['value' => 9, 'text' => 9],
                                    ['value' => 10, 'text' => 10]
                                ]
                            ]);
                        }
                        ?>
                        <?= $this->Form->button('削除', [
                            'type' => 'button',
                            'class' => 'otherSizeDelete'
                        ]) ?>
                        <?= $this->Flash->render('OdrCnt_other') ?>
                        <?php $session->delete('Check.OdrCnt_otherCheck') ?>
                    </td>
                </tr>
            <?php } ?>

        </tbody>
    </table><br>
    <p>購入不要の場合は注文数を0にして登録してください。</p><br>

    <div class="form_button">
    
        <div class="payment_button_pc">
	        <?= $this->Form->button('登録',[
	            'formnovalidate' => true,
	            'id' => 'submitBtn'
	        ]) ?>
	        
	        <script>
//2019.12.16 nishi start
        	$(function() {
				$('#submitBtn').click(function(){
					$(this).css('pointer-events','');		//ダブルクリック制限を解除する。
					
					if ( $('#meassize2').val() == "0" ){
						if ( !$('.error-message:not(#size2-error,#size2-other-error)').length ){
						//サイズ１のエラーが表示されていない場合。
							$('div#size2-error').css( 'display', '' );
						}
		    			
		    			//サイズ違いの入力判定
		    			var style = $('tr#otherSize').css('display');
				    	if ( style != "none" ){
				    		if ( $('#meassize2-other').val() == "0" ){
				    			$('div#size2-other-error').css( 'display', '' );
				    			return false;
				    		}
				    	}
		    			return false;
			    	}
			    	
			    	//サイズ違いの入力判定
			    	var style = $('tr#otherSize').css('display');
			    	if ( style != "none" ){
			    		if ( $('#meassize2-other').val() == "0" ){
			    			$('div#size2-other-error').css( 'display', '' );
			    			return false;
			    		}
			    	}
				});
				
				//サイズ違いエリアを非表示にしたとき、エラーメッセージも消す。
				$('.otherSizeDelete').click(function(){
					var style = $('tr#otherSize').css('display');
			    	if ( style == "none" ){
						$('div#size2-other-error').css( 'display', 'none' );
					}
				});
			});
//2019.12.16 nishi end
        	</script>
	        
	        <span class="buttonspace">
	        <!-- 戻るをボタン化し、javascriptで遷移 -->
	        <script>
	            function backPurchaseList(schcode, uppergradeflg, transferflg, itemcode){
	                location.href="purchase-list?SchCode="+schcode+"&UpperGradeFLG="+uppergradeflg+"&TransferFLG="+transferflg+"#"+itemcode;
	            }
	        </script>
	        <?= $this->Form->button('戻る',[
	            'id' => 'backBtn',
	            'type' => 'button',
	            'onclick' => "backPurchaseList('".$this->request->getQuery('SchCode')."','".$this->request->getQuery('UpperGradeFLG')."','".$this->request->getQuery('TransferFLG')."','".$item->ItemCode."')"
	        ]) ?>
	        </span>
        </div>
        
        <div class="payment_button_responsive" id="floatButton2">
	        <?= $this->Form->button('登録',[
	            'formnovalidate' => true,
	            'id' => 'submitBtn',
	            'class' => 'buttonbuy'
	        ]) ?>
	        <span class="buttonspace">
	        <!-- 戻るをボタン化し、javascriptで遷移 -->
	        <script>
	            function backPurchaseList(schcode, uppergradeflg, transferflg, itemcode){
	                location.href="purchase-list?SchCode="+schcode+"&UpperGradeFLG="+uppergradeflg+"&TransferFLG="+transferflg+"#"+itemcode;
	            }
	        </script>
	        <?= $this->Form->button('戻る',[
	            'id' => 'backBtn',
	            'type' => 'button',
	            'class' => 'buttonbuy',
	            'onclick' => "backPurchaseList('".$this->request->getQuery('SchCode')."','".$this->request->getQuery('UpperGradeFLG')."','".$this->request->getQuery('TransferFLG')."','".$item->ItemCode."')"
	        ]) ?>
	        </span>
	    </div>

	    <div class="header_info">
	        <?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>
	        <?= $CONTACT ?>
	    </div>
    </div>
    
    <!-- add 20220815 商品画像表示 -->
    <!-- <?= $this->Html->script('jquery-3.4.1.min.js') ?> -->
    <?= $this->Html->script('slick.min.js') ?>
    <?= $this->Html->script('slider.js') ?>
    <!-- add 20220815 商品画像表示 -->

    <?= $this->Form->end() ?>
</section>