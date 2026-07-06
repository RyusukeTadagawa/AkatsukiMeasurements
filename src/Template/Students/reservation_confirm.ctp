<section id="contents">
    <table class="form_table">
        <caption>
            <span class="font_red"><?= $session->consume('error.exclusive') ?></span>
            <span class="font_red"><?= $session->consume('error.memberId') ?></span>
            <span class="font_red"><?= $session->consume('error.ExaNum') ?></span>
            <span>※下記の入力内容をご確認後、送信ボタンを押すと送信されます。</span>
        </caption>


            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>入学年度
                </th>
                <td>
                    <?= $session->read('Student.EnterNendo') ?>
                </td>
            </tr>
            <?php //スクールスター(会員ID)
            if ($current_school->EcFlg == COMMON_FLG['FALSE']) { ?>
                <tr>
                    <th class="th_blue">
                        <span class="must">※必須</span>会員ID
                    </th>
                    <td>
                        <?= $session->read('Student.memberId') ?>
                    </td>
                </tr>
            <?php //佐藤栄学園(受験番号)
            } else { ?>
                <tr>
                    <th class="th_blue">

						<?php if ($UpperGradeFLG == COMMON_FLG['TRUE']) { ?>
	                    	<span class="must">※必須</span>学年・クラス・出席番号
						<?php } else { ?>
		                    <span class="must">※必須</span>受験番号
						<?php } ?>

                    </th>
                    <td>
                        <?= $session->read('Student.ExaNum') ?>
                    </td>
                </tr>
            <?php } ?>  
            <?php //パスワード(ログイン時)
            if(isset($login_student)) { ?>
            <?php //パスワード(未ログイン時)
            } else { ?>
                <tr>
                    <th class="th_blue">
                        <span class="must">※必須</span>パスワード
                    </th>
                    <td>
                        <?= str_repeat('*', strlen(($session->read('Student.password')))) ?>
                    </td>
                </tr>
            <?php } ?>

<!-- 20240124 add st -->
<!--        <tr> -->
            <tr style="display: none">
<!-- 20240124 add ed -->
            
                <th class="th_blue">
                    <span class="must">※必須</span>科
                </th>
                <td>
                    <?= $reserv_course ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>氏名フリガナ
                </th>
                <td>
                    <?= $session->read('Student.LNameKana') ?>
                    <?= $session->read('Student.FNameKana') ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>氏名
                </th>
                <td>
                    <?= $session->read('Student.LName') ?>
                    <?= $session->read('Student.FName') ?>
                </td>
            </tr>
            
<!-- 20240124 add st -->
<!--        <tr> -->
            <tr style="display: none">
<!-- 20240124 add ed -->            
            
                <th class="th_blue">
                    &nbsp;&nbsp;&nbsp;氏名外字使用
                </th>
                <td>
                    <?php //氏名外字使用(チェック有り)
                    if($session->read('Student.Gaiji') == 1) { ?>
                        氏名に外字を使用する
                    <?php //氏名外字使用(チェック無し)
                    } else { ?>
                        氏名に外字を使用しない
                    <?php } ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>性別
                </th>
                <td>
                    <?php //性別(男子)
                    if($session->read('Student.Sex') == 1) { ?>
                        男子
                    <?php //性別(女子)
                    } else { ?>
                        女子
                    <?php } ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>郵便番号
                </th>
                <td>
                    <?= $session->read('Student.Zip1') ?> -
                    <?= $session->read('Student.Zip2') ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>都道府県
                </th>
                <td>
                    <?= $reserv_pref ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>市区町村
                </th>
                <td>
                    <?= $session->read('Student.City') ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>町域番地
                </th>
                <td>
                    <?= $session->read('Student.Addr1') ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    &nbsp;&nbsp;&nbsp;ビル・マンション名
                </th>
                <td>
                    <?= $session->read('Student.Addr2') ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>TEL
                </th>
                <td>
                    <?= $session->read('Student.Tel1') ?> -
                    <?= $session->read('Student.Tel2') ?> -
                    <?= $session->read('Student.Tel3') ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>日中連絡先
                </th>
                <td>
                    <?= $session->read('Student.Mobile1') ?> -
                    <?= $session->read('Student.Mobile2') ?> -
                    <?= $session->read('Student.Mobile3') ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>メールアドレス
                </th>
                <td>
                    <?= $session->read('Student.Email') ?>
                </td>
            </tr>
<?php if ($current_school->EcFlg == COMMON_FLG['FALSE']) { ?>
        <tr style="display:none;">
<?php } else { ?>
        <tr>
<?php } ?>
                <th class="th_green">
                    <span class="must">※必須</span>お届け先住所
                </th>
                <td>
                    <?php //お届け先住所(上記と同じ)
                    if($session->read('Student.SendDiv') == 0) { ?>
                        上記と同じ
                    <?php //お届け先住所(お届け先変更)
                    } else { ?>
                        お届け先変更
                    <?php } ?>
                </td>
            </tr>
                <?php //寮選択(選択時)
                if(!empty($session->read('Student.DrmCode'))) { ?>
                    <tr>
                        <th class="th_orange">&nbsp;&nbsp;&nbsp;寮選択</th>
                        <td>
                            <?= $reserv_dorm ?>
                        </td>
                    </tr>
                <?php } ?>
                <?php //届先郵便番号(入力時)
                if(!empty($session->read('Student.SendZip1'))) { ?>
                    <tr>
                        <th class="th_green">&nbsp;&nbsp;&nbsp;郵便番号</th>
                        <td>
                            <?= $session->read('Student.SendZip1') ?> -
                            <?= $session->read('Student.SendZip2') ?>
                        </td>
                    </tr>
                <?php } ?>
                <?php //届先都道府県(選択時)
                if(!empty($session->read('Student.Sendprefid'))) { ?>
                    <tr>
                        <th class="th_green">&nbsp;&nbsp;&nbsp;都道府県</th>
                        <td>
                            <?= $reserv_sendpref ?>
                        </td>
                    </tr>
                <?php } ?>
                <?php //届先市区町村(入力時)
                if(!empty($session->read('Student.SendCity'))) { ?>
                    <tr>
                        <th class="th_green">&nbsp;&nbsp;&nbsp;市区町村</th>
                        <td>
                            <?= $session->read('Student.SendCity') ?>
                        </td>
                    </tr>
                <?php } ?>
                <?php //届先町域番地(入力時)
                if(!empty($session->read('Student.SendAddr1'))) { ?>
                    <tr>
                        <th class="th_green">&nbsp;&nbsp;&nbsp;町域番地</th>
                        <td>
                            <?= $session->read('Student.SendAddr1') ?>
                        </td>
                    </tr>
                <?php } ?>
                <?php //届先ビル・マンション名(入力時)
                if(!empty($session->read('Student.SendAddr2'))) { ?>
                    <tr>
                        <th class="th_green">&nbsp;&nbsp;&nbsp;ビル・マンション名</th>
                        <td>
                            <?= $session->read('Student.SendAddr2') ?>
                        </td>
                    </tr>
                <?php } ?>
                <?php //様方(入力時)
                if(!empty($session->read('Student.SendSamakata'))) { ?>
                    <tr>
                        <th class="th_green">&nbsp;&nbsp;&nbsp;様方</th>
                        <td>
                            <?= $session->read('Student.SendSamakata') ?>
                            <span class="txt_small">様方</span>
                        </td>
                    </tr>
                <?php } ?>
                <?php //お届け先TEL(入力時)
                if(!empty($session->read('Student.SendTel1'))) { ?>
                    <tr>
                        <th class="th_green">&nbsp;&nbsp;&nbsp;お届け先TEL</th>
                        <td>
                            <?= $session->read('Student.SendTel1') ?> -
                            <?= $session->read('Student.SendTel2') ?> -
                            <?= $session->read('Student.SendTel3') ?>
                        </td>
                    </tr>
                <?php } ?>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>身長
                </th>
                <td>
                    <?= $session->read('Student.Tall') ?>
                    <span class="txt_small">cm</span>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>体重
                </th>
                <td>
                    <?= $session->read('Student.Weight') ?>
                    <span class="txt_small">kg</span>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>生年月日
                </th>
                <td>
                    <?= $session->read('Student.BirthDay') ?>
                </td>
            </tr>
            <?php //体操着刺繍(入力時)
            if(!empty($session->read('Student.UnifrmName'))) { ?>
            
<!-- 20240124 add st -->
<!--                <tr> -->
                    <tr style="display: none">
<!-- 20240124 add ed --> 
                    
                        <th class="th_blue">
                            <span class="must">※必須</span>体操着刺繍
                        </th>
                        <td>
                            <?= $session->read('Student.UnifrmName') ?>
                        </td>
                    </tr>
                <?php } ?>


            <!-- add 20220815 採寸予約枠を男女で分ける -->
            <!-- カレンダー非表示 -->
            <!--
                <?php if ($current_school->SchCode != '122') { ?>
        	<tr style="display:none;">
<?php } else { ?>
        	<tr">
<?php } ?>

                <th class="th_blue">
                    <span class="must">※必須</span>採寸方法
                </th>
                <td>
                    <?php //採寸方法(採寸会場)
                    if($session->read('Student.MeasuringMethod') == 0) { ?>
                        採寸会場
                    <?php //採寸方法(自宅採寸)
                    } else { ?>
                        自宅採寸
                    <?php } ?>
                </td>
            </tr>
<?php //if($session->read('Student.MeasuringMethod') == 1) { ?>
<?php if ($current_school->SchCode != '1') { ?>
        	<tr style="display:none;">
<?php } else { ?>
        	<tr>
<?php } ?>

                <th class="th_blue">
                    <span class="must">※必須</span>来場予定
                </th>
                <td>
                    <?= $session->read('Student.AtndTime') ?>
                </td>
            </tr>
            -->
            
            <!-- カレンダー表示 -->
        	<tr">
                <th class="th_blue">
                    <span class="must">※必須</span>採寸方法
                </th>
                <td>
                    <?php //採寸方法(採寸会場)
                    if($session->read('Student.MeasuringMethod') == 0) { ?>
                        採寸会場
                    <?php //採寸方法(自宅採寸)
                    } else { ?>
                        自宅採寸
                    <?php } ?>
                </td>
            </tr>

<?php if($session->read('Student.MeasuringMethod') == 1) { ?>
        	<tr style="display:none;">
<?php } else { ?>
        	<tr>
<?php } ?>
                <th class="th_blue">
                    <span class="must">※必須</span>来場予定
                </th>
                <td>
                    <?= $session->read('Student.AtndTime') ?>
                </td>
            </tr>
            
            <!-- add 20220815 採寸予約枠を男女で分ける -->

            <tr>
                <th class="th_blue">
                    &nbsp;&nbsp;&nbsp;備考
                </th>
                <td>
                    <?= nl2br($session->read('Student.Notes')) ?>
                </td>
            </tr>
    </table>
    <div class="form_button">
        <?php
        // ■送信・戻るボタン
        // フォーム設定
        $this->Form->setTemplates([
            'inputContainer' => '{{content}}',
            'inputContainerError' => '{{content}}{{error}}'
        ]);
        // フォーム開始
        echo $this->Form->create(); ?>

        <?= $this->Form->button('送信', [
            'name' => 'submitBtn',
            'id' => 'submitBtn',
            'value' => 1
        ]) ?>
        <span class="buttonspace">
        <?= $this->Form->button('戻る', [
            'name' => 'backBtn',
            'id' => 'backBtn',
            'value' => 1
        ]) ?>
        </span>
        <?= $this->Form->end() ?>
    </div>
    <div class="header_info">
        <?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>
        <?= $CONTACT ?>
    </div>
</section>