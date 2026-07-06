<section id="contents">
    <?php $this->Form->SetTemplates(['inputContainer' => '{{content}}', 'inputContainerError' => '{{content}}{{error}}']); ?>
    <?= $this->Form->create(isset($formEntity)?$formEntity:null, ['name' => 'imputform']) ?>

    <?php
    // ■送信フォーム(hidden項目)
    // ・学校コード
    echo $this->Form->control('SchCode', [
        'type' => 'hidden', 
        'value' => h($current_school->SchCode)
    ]);
    // ・更新日時(排他チェック用)
    // ログイン時のみ
    if ($login_student) {
        echo $this->Form->control('UpdTimestamp', [
            'type' => 'hidden', 
            'value' => h($login_student->UpdTimestamp)
        ]);
    }
    // ・採寸日
    // セッション保持時
    if (!empty($session->read('Student.MeasDate'))) {
        echo $this->Form->control('MeasDate', [
            'type' => 'hidden', 

//2019.09.11 NISHI 障害No.18対応 START
            //'value' => $session->consume('Student.MeasDate')
            'value' => $session->read('Student.MeasDate')
//2019.09.11 NISHI 障害No.18対応 END

        ]);
    }
    // ログイン時かつ、セッション未保持時
    if ($login_student && empty($session->read('Student.MeasDate'))) {
//2019.09.14 ktada 障害No.85対応 START
//採寸予約日がNULLの場合、当日日付を設定
        $nowDate = date('Y/m/d H:i:s');
        if (isset($login_student->MeasDate)) {
            $nowDate = $login_student->MeasDate;
        }
        echo $this->Form->control('MeasDate', [
            'type' => 'hidden', 
//            'value' => h(date('Y-m-d H:i:s', strtotime($login_student->MeasDate)))
            'value' => h(date('Y-m-d H:i:s', strtotime($nowDate)))
        ]);
//2019.09.14 ktada 障害No.85対応 END
    } /*else {
		if ($current_school->EcFlg == COMMON_FLG['TRUE'] && $current_school->SchCode != '122') {
		//if (($current_school->SchCode == '0011' && $UpperGradeFLG == COMMON_FLG['FALSE']) || ($current_school->SchCode == '0005') || ($current_school->SchCode == '0008')) {
			$nowDate = $measdate_freshman;
	        echo $this->Form->control('MeasDate', [
	            'type' => 'hidden', 
	            'value' => h(date('Y-m-d H:i:s', strtotime($nowDate)))
	        ]);
		}
	}*/
    ?>

    <table class="form_table">

<!--
<?php if ($current_school->EcFlg == COMMON_FLG['FALSE']) { ?>
        <tr style="display:none;">
<?php } else { ?>
        <tr>
<?php } ?>
-->
	        <?php if (empty($current_school->FreeInfo)) { ?>
                        <tr style="display:none;">
                    <?php } 
	          else { ?>
                <tr>
	        <?php } ?>
			<th class="th_blue"><?= ITEM['OPTIONAL'] ?><?= ITEM['INFO'] ?></th>
            <td>
                <span class="font_red">
                <?php echo($current_school->FreeInfo) ?>
                <!--<span class="font_red">
<?php if ($current_school->SchCode == '122') { ?>
					<?= MSG_RESERV['INFO_SEL'] ?>
<?php } else { ?>
					<?= MSG_RESERV['INFO'] ?>
<?php } ?>
                </span>-->
            </td>
        </tr>





            </td>
        </tr>


        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['SCH_GRADE'] ?>
            </th>
            <td>
                <?php //学年(セッション保持時)
                if(!is_null($session->read('Student.EnterNendo'))) { ?>
                    <?php //学年(セッション保持時-転入生)
                    if ($TransferFLG == COMMON_FLG['TRUE'] && $UpperGradeFLG == COMMON_FLG['FALSE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'default' => $session->consume('Student.EnterNendo'),
                            'options' => [
                                ['value' => $year -1, 'text' => '1年生転入'],
                                ['value' => $year -2, 'text' => '2年生転入'],
                                ['value' => $year -3, 'text' => '3年生転入']
                            ]
                        ]) ?>
                    <?php //学年(セッション保持時-・高学年)
                    } else if ($TransferFLG == COMMON_FLG['FALSE'] && $UpperGradeFLG == COMMON_FLG['TRUE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'default' => $session->consume('Student.EnterNendo'),
                            'options' => [
                                ['value' => $year, 'text' => '新4年生'],
                            ]
                        ]) ?>
                    <?php //学年(セッション保持時-転入生・高学年)
                    } else if ($TransferFLG == COMMON_FLG['TRUE'] && $UpperGradeFLG == COMMON_FLG['TRUE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'default' => $session->consume('Student.EnterNendo'),
                            'options' => [
                                ['value' => $year, 'text' => '新4年生転入'],
                                ['value' => $year -1, 'text' => '4年生転入'],
                                ['value' => $year -2, 'text' => '5年生転入'],
                                ['value' => $year -3, 'text' => '6年生転入']
                            ]
                        ]) ?>
                    <?php //学年(セッション保持時-スクールスター)
                    } else if ($current_school->EcFlg == COMMON_FLG['FALSE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'default' => $session->consume('Student.EnterNendo'),
                            'options' => [
                                ['value' => $year, 'text' => '新入生'],
                                ['value' => $year -1, 'text' => '1年生'],
                                ['value' => $year -2, 'text' => '2年生'],
                                ['value' => $year -3, 'text' => '3年生']
                            ]
                        ]) ?>
                    <?php //学年(セッション保持時-佐藤栄学園)
                    } else { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'default' => $session->consume('Student.EnterNendo'),
                            'options' => [
                                ['value' => $year, 'text' => '新入生']
                            ]
                        ]) ?>
                    <?php } ?>
                <?php //学年(ログイン時)
                } else if($login_student) { ?>
                    <?php //学年(ログイン時-転入生)
                    if ($TransferFLG == COMMON_FLG['TRUE'] && $UpperGradeFLG == COMMON_FLG['FALSE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'default' => h($login_student->EnterNendo),
                            'options' => [
                                ['value' => $year -1, 'text' => '1年生転入'],
                                ['value' => $year -2, 'text' => '2年生転入'],
                                ['value' => $year -3, 'text' => '3年生転入']
                            ]
                        ]) ?>
                    <?php //学年(ログイン時-高学年)
                    } else if ($TransferFLG == COMMON_FLG['FALSE'] && $UpperGradeFLG == COMMON_FLG['TRUE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'default' => h($login_student->EnterNendo),
                            'options' => [
                                ['value' => $year, 'text' => '新4年生'],
                            ]
                        ]) ?>
                    <?php //学年(ログイン時-転入生・高学年)
                    } else if ($TransferFLG == COMMON_FLG['TRUE'] && $UpperGradeFLG == COMMON_FLG['TRUE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'default' => h($login_student->EnterNendo),
                            'options' => [
                                ['value' => $year, 'text' => '新4年生転入'],
                                ['value' => $year -1, 'text' => '4年生転入'],
                                ['value' => $year -2, 'text' => '5年生転入'],
                                ['value' => $year -3, 'text' => '6年生転入']
                            ]
                        ]) ?>
                    <?php //学年(ログイン時-スクールスター)
                    } else if ($current_school->EcFlg == COMMON_FLG['FALSE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'default' => h($login_student->EnterNendo),
                            'options' => [
                                ['value' => $year, 'text' => '新入生'],
                                ['value' => $year -1, 'text' => '1年生'],
                                ['value' => $year -2, 'text' => '2年生'],
                                ['value' => $year -3, 'text' => '3年生']
                            ]
                        ]) ?>
                    <?php //学年(ログイン時-佐藤栄学園)
                    } else { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'default' => h($login_student->EnterNendo),
                            'options' => [
                                ['value' => $year, 'text' => '新入生']
                            ]
                        ]) ?>
                    <?php } ?>
                <?php //学年(未ログイン時)
                } else { ?>
                    <?php //学年(未ログイン時-転入生)
                    if ($TransferFLG == COMMON_FLG['TRUE'] && $UpperGradeFLG == COMMON_FLG['FALSE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'options' => [
                                ['value' => $year -1, 'text' => '1年生転入'],
                                ['value' => $year -2, 'text' => '2年生転入'],
                                ['value' => $year -3, 'text' => '3年生転入']
                            ]
                        ]) ?>
                    <?php //学年(未ログイン時-高学年)
                    } else if ($TransferFLG == COMMON_FLG['FALSE'] && $UpperGradeFLG == COMMON_FLG['TRUE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'options' => [
                                ['value' => $year, 'text' => '新4年生'],
                            ]
                        ]) ?>
                    <?php //学年(未ログイン時-転入生・高学年)
                    } else if ($TransferFLG == COMMON_FLG['TRUE'] && $UpperGradeFLG == COMMON_FLG['TRUE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'options' => [
                                ['value' => $year, 'text' => '新4年生転入'],
                                ['value' => $year -1, 'text' => '4年生転入'],
                                ['value' => $year -2, 'text' => '5年生転入'],
                                ['value' => $year -3, 'text' => '6年生転入']
                            ]
                        ]) ?>
                    <?php //学年(未ログイン時-スクールスター)
                    } else if ($current_school->EcFlg == COMMON_FLG['FALSE']) { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'options' => [
                                ['value' => $year, 'text' => '新入生'],
                                ['value' => $year -1, 'text' => '1年生'],
                                ['value' => $year -2, 'text' => '2年生'],
                                ['value' => $year -3, 'text' => '3年生']
                            ]
                        ]) ?>
                    <?php //学年(未ログイン時-佐藤栄学園)
                    } else { ?>
                        <?= $this->Form->control('EnterNendo', [
                            'label' => false,
                            'class' => 'form_select',
                            'type' => 'select',
                            'options' => [
                                ['value' => $year, 'text' => '新入生']
                            ]
                        ])?>
                    <?php } ?>
                <?php }  ?>
                <?= $this->Flash->render('error') ?>
            </td>
        </tr>

        <?php
        // ■受験番号
        // 電子購買部有無区分がありの場合のみ表示
        if ($current_school->EcFlg == COMMON_FLG['TRUE']) { ?>
            <tr>
                <th class="th_blue">

					<?php if ($UpperGradeFLG == COMMON_FLG['TRUE']) { ?>
                    	<span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['EXANUM_UP'] ?>
					<?php } else { ?>
	                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['EXANUM'] ?>
					<?php } ?>

                </th>
                <td>
                    <?php
                    // ・規定値
                    $exaNumValue = false;
                    // セッション保持時
                    if (!is_null($session->read('Student.ExaNum'))) {
                        $exaNumValue = $session->consume('Student.ExaNum');
                    // セッション未保持かつ、ログイン時
                    } else if ($login_student) {
                        $exaNumValue = h($login_student->ExaNum);
                    }

if (!empty($login_student->MeasSts)) {
	if (h($login_student->MeasSts) == 1)
	{
	                    // ・入力フォーム
	                    echo $this->Form->control('ExaNum', [
	                        'label' => false,
	                        'class' => 'form',
	                        'maxlength' => 6,
	                        'value' => $exaNumValue
	                    ]);
	}  else { 

	                    // ・入力フォーム
	                    echo $this->Form->control('ExaNum', [
	                        'label' => false,
	                        'class' => 'form_hidden_Exanum',
		                    'readonly' => true,
	                        'maxlength' => 6,
	                        'value' => $exaNumValue
	                    ]);
	}
} else{
    // ・入力フォーム
    echo $this->Form->control('ExaNum', [
        'label' => false,
        'class' => 'form',
        'maxlength' => 6,
        'value' => $exaNumValue
    ]);
} ?>

                    <?= $this->Flash->render('ExaNum') ?>

					<?php if ($UpperGradeFLG == COMMON_FLG['TRUE']) { ?>
						<span class="txt_small"><?= MSG_RESERV['EXANUM'] ?></span>
					<?php } ?>

					<?php if (!empty($login_student->MeasSts)) {?>
					<?php if (h($login_student->MeasSts) != 1) { ?>
						<span class="txt_small"><?= MSG_RESERV['EXANUMWARNING'] ?></span>
					<?php } ?>
					<?php } ?>

                </td>
            </tr>
        <?php } ?>

        <?php
        // ■会員ID
        // 電子購買部有無区分がなしの場合のみ表示
        if ($current_school->EcFlg == COMMON_FLG['FALSE']) { ?>
            <tr>
                <th class="th_blue">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['MEMBER_ID'] ?>
                </th>
                <td>
                    <?php
                    // ・規定値
                    $memberIdValue = false;
                    // セッション保持時
                    if (!is_null($session->read('Student.memberId'))) {
                        $memberIdValue = $session->consume('Student.memberId');
                    // セッション未保持かつ、ログイン時
                    } else if ($login_student) {
                        $memberIdValue = h($login_student->ExaNum);
                    }

                    // ・入力フォーム
                    echo $this->Form->control('memberId', [
                        'label' => false,
                        'class' => 'form',
                        'maxlength' => 12,
                        'value' => $memberIdValue
                    ]); ?>
                    
                    <?= $this->Flash->render('memberId') ?>
                </td>
            </tr>
        <?php } ?>

        <?php
        // ■パスワード
        // 未ログイン時のみ表示
        if(!$session->read('Auth.User')) { ?>
            <tr>
                <th class="th_blue">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['PASSWORD'] ?>
                </th>
                <td>
                    <?= $this->Form->control('password', [
                            'label' => false,
                            'class' => 'form',
                            'maxlength' => 12,
                            'value' => $session->consume('Student.password')
                    ]) ?>
                    <span class="txt_small"><?= MSG_RESERV['PASSWORD'] ?></span><span class="txt_small" style="color:#FF6600"><?= MSG_RESERV['PASSWORD2'] ?></span>
                </td>
            </tr>
        <?php } ?>

        <?php
        // ■パスワード(確認用)
        // 未ログイン時のみ表示
        if(!$session->read('Auth.User')) { ?>
            <tr>
                <th class="th_blue">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['PASSWORD_CONF'] ?>
                </th>
                <td>
                    <?= $this->Form->control('password_remind', [
                            'label' => false,
                            'class' => 'form',
                            'type' => 'password',
                            'maxlength' => 12,
                            'value' => $session->consume('Student.password_remind')
                    ]) ?>
                </td>
            </tr>
        <?php } ?>

<!-- 20240124 add st -->
<!--    <tr> -->
        <tr style="display: none;">
<!-- 20240124 add ed -->
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['COURSE'] ?>
            </th>
            <td>
                <?php
                // ■科
                // ・規定値
                $crsValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.CrsCode'))) {
                    $crsValue = $session->consume('Student.CrsCode');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $crsValue = h($login_student->CrsCode);
                }

                // 入力フォーム
                echo $this->Form->control('CrsCode', [
                    'label' => false,
                    'class' => 'form_select',
                    'type' => 'select',
                    'default' => $crsValue,
                    'options' => $select_course,
//20240124 del      'empty' => ["" => ""],
                    'style' => 'width:165px;'
                ]); ?>
                
                <script>
                	//体操着刺繍フォームの表示切替処理を設定。
                	$('select#crscode').attr( 'onchange', 'unifrmNameFunc()' );
                </script>
                
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['KANA'] ?>
            </th>
            <td>
                <?php
                // ■フリガナ
                // ・規定値
                $kanaLValue = false;
                $kanaFValue = false;
                // セイ
                // セッション保持時
                if (!is_null($session->read('Student.LNameKana'))) {
                    $kanaLValue = $session->consume('Student.LNameKana');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $kanaLValue = h($login_student->LNameKana);
                }
                // メイ
                // セッション保持時
                if (!is_null($session->read('Student.FNameKana'))) {
                    $kanaFValue = $session->consume('Student.FNameKana');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $kanaFValue = h($login_student->FNameKana);
                }

                // 入力フォーム
                echo ITEM['LNAME_KANA'];
                echo $this->Form->control('LNameKana', [
                    'label' => false,
                    'class' => 'form',
                    'maxlength' => 10,
                    'value' => $kanaLValue
                ]);

                echo ITEM['FNAME_KANA'];
                echo $this->Form->control('FNameKana', [
                    'label' => false,
                    'class' => 'form',
                    'maxlength' => 10,
                    'value' => $kanaFValue
                ]); ?>
                <span class="txt_small"><?= NEWLINE_SP ?><?= STR_CHK['ZENKAKU_KANA'] ?></span>
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['NAME'] ?>
            </th>
            <td>
                <?php
                // ■氏名
                // ・規定値
                $nameLValue = false;
                $nameFValue = false;
                // セイ
                // セッション保持時
                if (!is_null($session->read('Student.LName'))) {
                    $nameLValue = $session->consume('Student.LName');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $nameLValue = h($login_student->LName);
                }
                // メイ
                // セッション保持時
                if (!is_null($session->read('Student.FName'))) {
                    $nameFValue = $session->consume('Student.FName');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $nameFValue = h($login_student->FName);
                }

                // ・入力フォーム
                echo ITEM['LNAME'];
                echo $this->Form->control('LName', [
                    'label' => false,
                    'class' => 'form',
                    'maxlength' => 10,
                    'value' => $nameLValue
                ]);

                echo ITEM['FNAME'];
                echo $this->Form->control('FName', [
                    'label' => false,
                    'class' => 'form',
                    'maxlength' => 10,
                    'value' => $nameFValue
                ]); ?>
                <span class="txt_small">
                    <?= STR_CHK['ZENKAKU'] ?><br>
                    <?= MSG_RESERV['NAME'] ?>
                </span>
            </td>
        </tr>
<!-- 20240124 add st -->
<!--    <tr> -->
        <tr style="display: none">
<!-- 20240124 add ed -->
            <th class="th_blue"><?= ITEM['OPTIONAL'] ?><?= ITEM['GAIJI'] ?></th>
            <td>
                <?php
                // ■氏名外字使用
                // ・規定値
                $gaijiValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.Gaiji'))) {
                    $gaijiValue = $session->consume('Student.Gaiji');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $gaijiValue = h($login_student->Gaiji);
                }
                $gaijiValue = ($gaijiValue == DIV_COMMON['ON']) ? true : false;

                //入力フォーム
                echo $this->Form->control('Gaiji', [
                    'class' => 'form_checkbox',
                    'label' => false,
                    'type' => 'checkbox',
                    'value' => 1,
                    'checked' => $gaijiValue
                ]);
                echo ' 氏名に外字を使用する'; ?>
            </td>
        </tr>
        
        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['SEX'] ?>
            </th>
            <td>
                <?php
                // ■性別
                // ・規定値
                $sexValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.Sex'))) {
                    $sexValue = $session->consume('Student.Sex');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $sexValue = h($login_student->Sex);
                }

                // add 20220815 採寸予約枠を男女で分ける
                // ・入力フォーム
                // 新規登録時、かつ予約枠種類「男女別」
                if (!$login_student &&
                    $current_school->ReseveType == 1)
                {
                    echo $this->Form->control('Sex', [
                            'label' => false,
                            'type' => 'radio',
	                        'onclick' => 'unifrmNameFunc()',
                            'onChange' => 'change_sex1()',
                            'options' => [
                                ['value' => DIV_SEX['MALE'], 'text' => ITEM['MALE']],
                                ['value' => DIV_SEX['FEMALE'], 'text' => ITEM['FEMALE']]
                            ],
                            'class' => 'form_radio',
                            'value' => $sexValue,
                            'disabled' => false
                        ]);
                }
                // 変更時、かつ予約枠種類「男女別」、かつ採寸会場、かつ受付前
                else if ($login_student &&
                         $current_school->ReseveType == 1 &&
                         $login_student->MeasuringMethod == 0 &&
                         $login_student->MeasSts < 2)
                {
                    echo $this->Form->control('Sex', [
                            'label' => false,
                            'type' => 'radio',
	                        'onclick' => 'unifrmNameFunc()',
                            'onChange' => 'change_sex2()',
                            'options' => [
                                ['value' => DIV_SEX['MALE'], 'text' => ITEM['MALE']],
                                ['value' => DIV_SEX['FEMALE'], 'text' => ITEM['FEMALE']]
                            ],
                            'class' => 'form_radio',
                            'value' => $sexValue,
                            'disabled' => false
                        ]);
                }
                // 変更時、かつ予約枠種類「男女別」、かつ採寸会場予約日が当日、かつ受付後
                else if ($login_student &&
                         $current_school->ReseveType == 1 &&
                         $login_student->MeasuringMethod == 0 &&
                         !is_null($login_student->MeasDate) &&
                         h(date('Y-m-d', strtotime($login_student->MeasDate))) == h(date('Y-m-d')) &&
                         $login_student->MeasSts > 1)
                {
                    echo $this->Form->control('Sex', [
                            'label' => false,
                            'type' => 'radio',
                            'options' => [
                                ['value' => DIV_SEX['MALE'], 'text' => ITEM['MALE']],
                                ['value' => DIV_SEX['FEMALE'], 'text' => ITEM['FEMALE']]
                            ],
                            'class' => 'form_radio',
                            'value' => $sexValue,
                            'disabled' => true
                        ]);
                        echo('<br>※性別変更を希望する場合、受付係にお声がけください。');
                }
                // 上記以外
                else
                {
                    echo $this->Form->control('Sex', [
                            'label' => false,
                            'type' => 'radio',
	                        'onclick' => 'unifrmNameFunc()',
                            'options' => [
                                ['value' => DIV_SEX['MALE'], 'text' => ITEM['MALE']],
                                ['value' => DIV_SEX['FEMALE'], 'text' => ITEM['FEMALE']]
                            ],
                            'class' => 'form_radio',
                            'value' => $sexValue,
                            'disabled' => false
                        ]);
                }
                // add 20220815 採寸予約枠を男女で分ける
                ?>
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['ZIP'] ?>
            </th>
            <td>
                <?php
                // ■郵便番号
                // ・規定値
                $zip1Value = false;
                $zip2Value = false;
                // 郵便番号(前半)
                // セッション保持時
                if (!is_null($session->read('Student.Zip1'))) {
                    $zip1Value = $session->consume('Student.Zip1');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $zip = explode("-", h($login_student->Zip));
                    $zip1Value = $zip[0];
                }
                // 郵便番号(後半)
                // セッション保持時
                if (!is_null($session->read('Student.Zip2'))) {
                    $zip2Value = $session->consume('Student.Zip2');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $zip = explode("-", h($login_student->Zip));
                    $zip2Value = $zip[1];
                }

                // ・入力フォーム
                echo $this->Form->control('Zip1', [
                    'label' => false,
                    'class' => 'form_medium',
                    'maxlength' => 3,
                    'value' => $zip1Value
                ]);
                echo ' - ';
                echo $this->Form->control('Zip2', [
                    'label' => false,
                    'class' => 'form_medium',
                    'maxlength' => 4,
                    'value' => $zip2Value
                ]);

                echo H_SPACE;

                // ・検索ボタン
                echo $this->Form->button('検索', [
                    'type' => 'button',
                    'class' => 'search'
                ]); ?>
                <span class="txt_small"><?= STR_CHK['NUMERIC'] ?></span>
                <div class="zip_error"><?= MSG['MSG_COMMON_0017'] ?></div>
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['PREF'] ?>
            </th>
            <td>
                <?php
                // ■都道府県
                // ・規定値
                $prefValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.prefid'))) {
                    $prefValue = $session->consume('Student.prefid');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $prefValue = h($login_student->prefid);
                }

                // ・入力フォーム
                echo $this->Form->control('prefid', [
                    'label' => false,
                    'class' => 'form_select',
                    'type' => 'select',
                    'default' => $prefValue,
                    'options' => $select_pref,
                    'empty' => ["" => ""]
                ]); ?>
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['CITY'] ?>
            </th>
            <td>
                <?php
                // ■市区町村
                // ・規定値
                $cityValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.City'))) {
                    $cityValue = $session->consume('Student.City');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $cityValue = h($login_student->City);
                }

                // ・入力フォーム
                echo $this->Form->control('City', [
                    'label' => false,
                    'class' => 'form_long',
                    'maxlength' => 25,
                    'value' => $cityValue
                ]); ?>
                <span class="txt_small"><?= NEWLINE_SP ?><?= MSG_RESERV['EX_CITY'] ?></span>
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['ADDR1'] ?>
            </th>
            <td>
                <?php
                // ■町域番地
                // ・規定値
                $addr1Value = false;
                // セッション保持時
                if (!is_null($session->read('Student.Addr1'))) {
                    $addr1Value = $session->consume('Student.Addr1');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $addr1Value = h($login_student->Addr1);
                }

                // ・入力フォーム
                echo $this->Form->control('Addr1', [
                        'label' => false,
                        'class' => 'form_long',
                        'maxlength' => 25,
                        'value' => $addr1Value
                    ]); ?>
                <span class="txt_small"><?= NEWLINE_SP ?><?= MSG_RESERV['EX_ADDR1'] ?></span>
            </td>
        </tr>

        <tr>
            <th class="th_blue"><?= ITEM['OPTIONAL'] ?><?= ITEM['ADDR2'] ?></th>
            <td>
                <?php
                // ■ビル・マンション名
                // ・規定値
                $addr2Value = false;
                // セッション保持時
                if (!is_null($session->read('Student.Addr2'))) {
                    $addr2Value = $session->consume('Student.Addr2');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $addr2Value = h($login_student->Addr2);
                }

                // ・入力フォーム
                echo $this->Form->control('Addr2', [
                    'label' => false,
                    'class' => 'form_long',
                    'maxlength' => 25,
                    'value' => $addr2Value
                ]); ?>
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['TEL'] ?>
            </th>
            <td>
                <?php
                // ■TEL
                // ・規定値
                $tel1Value = false;
                $tel2Value = false;
                $tel3Value = false;
                // TEL1
                // セッション保持時
                if (!is_null($session->read('Student.Tel1'))) {
                    $tel1Value = $session->consume('Student.Tel1');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $tel1Value = h($login_student->Tel1);
                }
                // TEL2
                // セッション保持時
                if (!is_null($session->read('Student.Tel2'))) {
                    $tel2Value = $session->consume('Student.Tel2');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $tel2Value = h($login_student->Tel2);
                }
                // TEL3
                // セッション保持時
                if (!is_null($session->read('Student.Tel3'))) {
                    $tel3Value = $session->consume('Student.Tel3');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $tel3Value = h($login_student->Tel3);
                }

                // ・入力フォーム
                echo $this->Form->control('Tel1', [
                    'label' => false,
                    'class' => 'form_medium',
                    'maxlength' => 4,
                    'value' => $tel1Value
                ]);
                echo ' - ';
                echo $this->Form->control('Tel2', [
                    'label' => false,
                    'class' => 'form_medium',
                    'maxlength' => 4,
                    'value' => $tel2Value
                ]);
                echo ' - ';
                echo $this->Form->control('Tel3', [
                    'label' => false,
                    'class' => 'form_medium',
                    'maxlength' => 4,
                    'value' => $tel3Value
                ]); ?>
                <span class="txt_small"><?= STR_CHK['NUMERIC'] ?></span>
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['MOBILE'] ?>
            </th>
            <td>
                <?php
                // ■緊急連絡先
                // ・規定値
                $mobile1Value = false;
                $mobile2Value = false;
                $mobile3Value = false;
                // ■緊急連絡先1
                // セッション保持時
                if (!is_null($session->read('Student.Mobile1'))) {
                    $mobile1Value = $session->consume('Student.Mobile1');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $mobile1Value = h($login_student->Mobile1);
                }
                // ■緊急連絡先2
                // セッション保持時
                if (!is_null($session->read('Student.Mobile2'))) {
                    $mobile2Value = $session->consume('Student.Mobile2');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $mobile2Value = h($login_student->Mobile2);
                }
                // ■緊急連絡先3
                // セッション保持時
                if (!is_null($session->read('Student.Mobile3'))) {
                    $mobile3Value = $session->consume('Student.Mobile3');
                }
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $mobile3Value = h($login_student->Mobile3);
                }

                // ・入力フォーム
                echo $this->Form->control('Mobile1', [
                    'label' => false,
                    'class' => 'form_medium',
                    'maxlength' => 4,
                    'value' => $mobile1Value
                ]);
                echo ' - ';
                echo $this->Form->control('Mobile2', [
                    'label' => false,
                    'class' => 'form_medium',
                    'maxlength' => 4,
                    'value' => $mobile2Value
                ]);
                echo ' - ';
                echo $this->Form->control('Mobile3', [
                    'label' => false,
                    'class' => 'form_medium',
                    'maxlength' => 4,
                    'value' => $mobile3Value
                ]); ?>
                <span class="txt_small"><?= STR_CHK['NUMERIC'] ?></span>
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['EMAIL'] ?>
            </th>
            <td>
                <?php
                // ■メールアドレス
                // ・規定値
                $emailValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.Email'))) {
                    $emailValue = $session->consume('Student.Email');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $emailValue = h($login_student->Email);
                }

                // ・入力フォーム
                echo $this->Form->control('Email', [
                    'label' => false,
                    'class' => 'form_long',
                    'maxlength' => 100,
                    'value' => $emailValue
                ]); ?>
                <span class="txt_small">
                    <?= STR_CHK['ALPHANUMERIC'] ?><br>
                </span>
                <span class="txt_small" style="color:#FF6600">
<!--                    <?= MSG_RESERV['MAIL'] ?><br> -->
                    <?= MSG_RESERV['MAIL2'] ?>
                </span>
            </td>
        </tr>

<?php if ($current_school->EcFlg == COMMON_FLG['FALSE']) { ?>
        <tr style="display:none;">
<?php } else { ?>
        <tr>
<?php } ?>
            <th class="th_green">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['SEND'] ?>
            </th>
            <td>
                <?php
                // ■お届け先
                // ・規定値
                $sendValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.SendDiv'))) {
                    $sendValue = $session->consume('Student.SendDiv');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $sendValue = h($login_student->SendDiv);
                }

                // ・入力フォーム
                echo $this->Form->control('SendDiv', [
                    'label' => false,
                    'type' => 'radio',
                    'onclick' => 'change()',
                    'options' => [
                        ['value' => DIV_SEND['NONE'], 'text' => SEND['NONE']],
                        ['value' => DIV_SEND['CHANGE'], 'text' => SEND['CHANGE']]
                    ],
                    'class' => 'form_radio',
                    'value' => $sendValue
                ]); ?>
            </td>
        </tr>
    </table>

    <?php
    // ・■表示制御
    $sendChk = DIV_SEND['NONE'];
    // ・寮選択
    // セッション保持時
    if (!is_null($session->read('Student.SendDiv'))) {
        $sendChk = $session->consume('Student.SendDiv');
    // セッション未保持かつ、ログイン時
    } else if ($login_student) {
        $sendChk = h($login_student->SendDiv);
    }
    $drmDisp = ($sendChk == DIV_SEND['CHANGE']) ? DISPLAY['BLOCK'] : DISPLAY['NONE'];

    // ・届先各フォーム
    $sendDisp = DISPLAY['NONE'];
    // 寮選択が表示中の場合
    if ($drmDisp == DISPLAY['BLOCK']) {
        // セッション保持時
        if (!is_null($session->read('Student.DrmCode'))) {
            $drmChk = $session->read('Student.DrmCode');
        // セッション未保持かつ、ログイン時
        } else if ($login_student) {
            $drmChk = h($login_student->DrmCode);
        }
        $sendDisp = (empty($drmChk)) ? DISPLAY['BLOCK'] : DISPLAY['NONE'];
    }
    ?>

     <div id="drm_frm" style="<?= $drmDisp ?>"><br>
        <p class="note"><?= MSG_RESERV['SEND'] ?></p>
        <table class="form_table">
            <tr>
                <th class="th_orange"><?= ITEM['OPTIONAL'] ?><?= ITEM['DORM'] ?></th>
                <td>
                    <?php
                    // ■寮選択
                    // ・規定値
                    $drmValue = false;
                    // セッション保持時
                    if (!is_null($session->read('Student.DrmCode'))) {
                        $drmValue = $session->consume('Student.DrmCode');
                    // セッション未保持かつ、ログイン時
                    } else if ($login_student) {
                        $drmValue = h($login_student->DrmCode);
                    }
                    
                    // ・入力フォーム
                    echo $this->Form->control('DrmCode', [
                        'label' => false,
                        'class' => 'form_select_max',
                        'type' => 'select',
                        'default' => $drmValue,
                        'options' => $select_dormitory,
                        'empty' => ["" => ""]
                    ]); ?>
                </td>
            </tr>
        </table>
        <br>
    </div>

    <div id="send_frm" style="<?= $sendDisp ?>">
        <p class="note"><?= MSG_RESERV['SEND2'] ?></p>
        <table class="form_table">
            <tr>
                <th class="th_green">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['ZIP'] ?>
                </th>
                <td>
                    <?php
                    // ■届先郵便番号
                    // ・規定値
                    $sendZip1Value = false;
                    $sendZip2Value = false;
                    // 郵便番号(前半)
                    // セッション保持時
                    if (!is_null($session->read('Student.SendZip1'))) {
                        $sendZip1Value = $session->consume('Student.SendZip1');
                    }
                    // セッション未保持かつ、ログイン時
                    else if ($login_student && !empty($login_student->SendZip)) {
                        $sendZip = explode("-", h($login_student->SendZip));
                        $sendZip1Value = $sendZip[0];
                    }
                    // 郵便番号(後半)
                    // セッション保持時
                    if (!is_null($session->read('Student.SendZip2'))) {
                        $sendZip2Value = $session->consume('Student.SendZip2');
                    }
                    // セッション未保持かつ、ログイン時
                    else if ($login_student && !empty($login_student->SendZip)) {
                        $sendZip = explode("-", h($login_student->SendZip));
                        $sendZip2Value = $sendZip[1];
                    }

                    // ・入力フォーム
                    echo $this->Form->control('SendZip1', [
                        'label' => false,
                        'class' => 'form_medium',
                        'maxlength' => 3,
                        'value' => $sendZip1Value
                    ]);
                    echo ' - ';
                    echo $this->Form->control('SendZip2', [
                        'label' => false,
                        'class' => 'form_medium',
                        'maxlength' => 4,
                        'value' => $sendZip2Value
                    ]);

                    // エラーメッセージ表示位置
                    echo $this->Flash->render('sendZip');

                    echo H_SPACE;

                    // ・検索ボタン
                    echo $this->Form->button('検索', [
                        'type' => 'button',
                        'class' => 'send_search'
                    ]);
                    ?>
                    <span class="txt_small"><?= STR_CHK['NUMERIC'] ?></span>
                    <div class="sendzip_error"><?= MSG['MSG_COMMON_0017'] ?></div>
                </td>
            </tr>

            <tr>
                <th class="th_green">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['PREF'] ?>
                </th>
                <td>
                    <?php
                    // ■届先都道府県
                    // ・規定値
                    $sendPrefValue = false;
                    // セッション保持時
                    if (!is_null($session->read('Student.Sendprefid'))) {
                        $sendPrefValue = $session->consume('Student.Sendprefid');
                    // セッション未保持かつ、ログイン時
                    } else if ($login_student && !empty($login_student->Sendprefid)) {
                        $sendPrefValue = h($login_student->Sendprefid);
                    }

                    // ・入力フォーム
                    echo $this->Form->control('Sendprefid', [
                        'label' => false,
                        'class' => 'form_select',
                        'type' => 'select',
                        'default' => $sendPrefValue,
                        'options' => $select_pref,
                        'empty' => ["" => ""]
                    ]);

                    // エラーメッセージ表示位置
                    echo $this->Flash->render('sendPref');
                    ?>
                </td>
            </tr>

            <tr>
                <th class="th_green">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['CITY'] ?>
                </th>
                <td>
                    <?php
                    // ■届先市区町村
                    // ・規定値
                    $sendCityValue = false;
                    // セッション保持時
                    if (!is_null($session->read('Student.SendCity'))) {
                        $sendCityValue = $session->consume('Student.SendCity');
                    // セッション未保持かつ、ログイン時
                    } else if ($login_student && !empty($login_student->SendCity)) {
                        $sendCityValue = h($login_student->SendCity);
                    }

                    // ・入力フォーム
                    echo $this->Form->control('SendCity', [
                        'label' => false,
                        'class' => 'form_long',
                        'maxlength' => 25,
                        'value' => $sendCityValue
                    ]);

                    // エラーメッセージ表示位置
                    echo $this->Flash->render('sendCity');
                    ?>
                    <span class="txt_small"><?= NEWLINE_SP ?><?= MSG_RESERV['EX_CITY'] ?></span>
                </td>
            </tr>

            <tr>
                <th class="th_green">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['ADDR1'] ?>
                </th>
                <td>
                    <?php
                    // ■届先町域番地
                    // ・規定値
                    $sendAddr1Value = false;
                    // セッション保持時
                    if (!is_null($session->read('Student.SendAddr1'))) {
                        $sendAddr1Value = $session->consume('Student.SendAddr1');
                    // セッション未保持かつ、ログイン時
                    } else if ($login_student && !empty($login_student->SendAddr1)) {
                        $sendAddr1Value = h($login_student->SendAddr1);
                    }

                    // ・入力フォーム
                    echo $this->Form->control('SendAddr1', [
                        'label' => false,
                        'class' => 'form_long',
                        'maxlength' => 25,
                        'value' => $sendAddr1Value
                    ]);

                    // エラーメッセージ表示位置
                    echo $this->Flash->render('sendAddr1');
                    ?>
                    <span class="txt_small"><?= NEWLINE_SP ?><?= MSG_RESERV['EX_ADDR1'] ?></span>
                </td>
            </tr>

            <tr>
                <th class="th_green"><?= ITEM['OPTIONAL'] ?><?= ITEM['ADDR2'] ?></th>
                <td>
                    <?php
                    // ■届先ビル・マンション名
                    // ・規定値
                    $sendAddr2Value = false;
                    // セッション保持時
                    if (!is_null($session->read('Student.SendAddr2'))) {
                        $sendAddr2Value = $session->consume('Student.SendAddr2');
                    // セッション未保持かつ、ログイン時
                    } else if ($login_student && !empty($login_student->SendAddr2)) {
                        $sendAddr2Value = h($login_student->SendAddr2);
                    }

                    // ・入力フォーム
                    echo $this->Form->control('SendAddr2', [
                        'label' => false,
                        'class' => 'form_long',
                        'maxlength' => 25,
                        'value' => $sendAddr2Value
                    ]); ?>
                </td>
            </tr>

            <tr>
                <th class="th_green">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['SAMAKATA'] ?>
                </th>
                <td>
                    <?php
                    // ■届先様方
                    // ・規定値
                    $samakataValue = false;
                    // セッション保持時
                    if (!is_null($session->read('Student.SendSamakata'))) {
                        $samakataValue = $session->consume('Student.SendSamakata');
                    // セッション未保持かつ、ログイン時
                    } else if ($login_student && !empty($login_student->SendSamakata)) {
                        $samakataValue = h($login_student->SendSamakata);
                    }

                    // ・入力フォーム
                    echo $this->Form->control('SendSamakata', [
                        'label' => false,
                        'class' => 'form',
                        'maxlength' => 5,
                        'value' => $samakataValue
                    ]); ?>
                    <span class="txt_small"><?= ITEM['SAMAKATA'] ?></span>
                    <?= $this->Flash->render('sendSamakata');?>
                </td>
            </tr>

            <tr>
                <th class="th_green">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['SEND_TEL'] ?>
                </th>
                <td>
                    <?php
                    // ■届先TEL
                    // ・規定値
                    $sendTel1Value = false;
                    $sendTel2Value = false;
                    $sendTel3Value = false;
                    // TEL1
                    // セッション保持時
                    if (!is_null($session->read('Student.SendTel1'))) {
                        $sendTel1Value = $session->consume('Student.SendTel1');
                    }
                    // セッション未保持かつ、ログイン時
                    else if ($login_student && !empty($login_student->SendTel1)) {
                        $sendTel1Value = h($login_student->SendTel1);
                    }
                    // TEL2
                    // セッション保持時
                    if (!is_null($session->read('Student.SendTel2'))) {
                        $sendTel2Value = $session->consume('Student.SendTel2');
                    }
                    // セッション未保持かつ、ログイン時
                    else if ($login_student && !empty($login_student->SendTel2)) {
                        $sendTel2Value = h($login_student->SendTel2);
                    }
                    // TEL3
                    // セッション保持時
                    if (!is_null($session->read('Student.SendTel3'))) {
                        $sendTel3Value = $session->consume('Student.SendTel3');
                    }
                    // セッション未保持かつ、ログイン時
                    else if ($login_student && !empty($login_student->SendTel3)) {
                        $sendTel3Value = h($login_student->SendTel3);
                    }

                    // ・入力フォーム
                    echo $this->Form->control('SendTel1', [
                        'label' => false,
                        'class' => 'form_medium',
                        'maxlength' => 4,
                        'value' => $sendTel1Value
                    ]);
                    echo ' - ';
                    echo $this->Form->control('SendTel2', [
                        'label' => false,
                        'class' => 'form_medium',
                        'maxlength' => 4,
                        'value' => $sendTel2Value
                    ]);
                    echo ' - ';
                    echo $this->Form->control('SendTel3', [
                        'label' => false,
                        'class' => 'form_medium',
                        'maxlength' => 4,
                        'value' => $sendTel3Value
                    ]);

                    // エラーメッセージ表示位置
                    echo $this->Flash->render('sendTel');
                    ?>
                </td>
            </tr>
        </table>
    </div>

    <p class="note"></p>

    <table class="form_table">
        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['TALL'] ?>
            </th>
            <td>
                <?php
                // ■身長
                // ・規定値
                $tallValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.Tall'))) {
                    $tallValue = $session->consume('Student.Tall');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $tallValue = h($login_student->Tall);
                }

                // ・入力フォーム
                echo $this->Form->control('Tall', [
                    'label' => false,
                    'class' => 'form_medium',
                    'maxlength' => 3,
                    'value' => $tallValue
                ]); ?>
                <span class="txt_small"><?= ITEM['CM']?> <?= STR_CHK['NUMERIC']?></span>
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST']?></span><?= ITEM['WHEIGHT']?>
            </th>
            <td>
                <?php
                // ■体重
                // ・規定値
                $weightValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.Weight'))) {
                    $weightValue = $session->consume('Student.Weight');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $weightValue = h($login_student->Weight);
                }

                // ・入力フォーム
                echo $this->Form->control('Weight', [
                    'label' => false,
                    'class' => 'form_medium',
                    'maxlength' => 3,
                    'value' => $weightValue
                ]); ?>
                <span class="txt_small"><?= ITEM['KG']?> <?= STR_CHK['NUMERIC']?></span>
            </td>
        </tr>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST']?></span><?= ITEM['BIRTHDAY']?>
            </th>
            <td>
                <?php
                // ■生年月日
                // ・規定値
                $birthdayValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.BirthDay'))) {
                    $birthdayValue = $session->consume('Student.BirthDay');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $birthdayValue = date('Ymd', strtotime(h($login_student->BirthDay)));
                }

                echo $this->Form->control('BirthDay', [
                // ・入力フォーム
                    'label' => false,
                    'class' => 'form',
                    'maxlength' => 8,
                    'placeholder' => 'yyyymmdd',
                    'value' => $birthdayValue
                ]); ?>
                <span class="txt_small"><?= MSG_RESERV['EX_BIRTHDAY'] ?></span>
            </td>
        </tr>
		
            <tr id="unifrmName">
            
<!-- 20240124 add st -->
<!--        <th class="th_blue"> -->
            <th class="th_blue" style="display: none">
<!-- 20240124 add ed -->

                <span class="must"><?= ITEM['MUST']?></span><?= ITEM['UNIFRM_NAME']?>
            </th>
            
<!-- 20240124 add st -->            
<!--        <td> -->
            <td style="display: none">
<!-- 20240124 add ed -->            
                <?php
                // ■体操着刺繍
                // ・規定値
                $unifrmValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.UnifrmName'))) {
                    $unifrmValue = $session->consume('Student.UnifrmName');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $unifrmValue = h($login_student->UnifrmName);
                }

                // 最大入力文字数
                $unifrmMaxLength = ($current_school->LangDiv == DIV_LANG['KANJI']) ? 10 : 15;

                // ・入力フォーム
                echo $this->Form->control('UnifrmName', [
                    'label' => false,
                    'class' => 'form',
                    'maxlength' => $unifrmMaxLength,
//20240124 del      'value' => $unifrmValue
//20240124 add st
					'value' => 'ー'
//20240124 add ed	
                ]);

                // エラーメッセージ表示位置
                echo $this->Flash->render('UnifrmName');
                ?>
                <span class="txt_small"><?= h($current_school->UnifrmInfo) ?></span>
            </td>
        </tr>
        
		<script>
//2019.12.05 体操着刺繍フォームの表示条件を変更。
			unifrmNameFunc();	//ページロード時に呼び出す。
			
			//体操着刺繍フォームの表示/非表示切替
			function unifrmNameFunc(){
				
				var upGdFlg = <?= $this->request->getQuery('UpperGradeFLG') ?>; 	//高学年フラグ
				var schCode = <?= $current_school->SchCode ?>;						//学校コード
				var crsCode = document.getElementById("crscode").value;				//学年コード
				var langDiv = <?= $current_school->LangDiv ?>;						//体操着刺繍フラグ
				var dispFlg = false;												//フォーム表示フラグ
				
				if ( upGdFlg == <?=COMMON_FLG['FALSE']?> ){		//低学年の場合
					if (( schCode == <?=UNIFRM_SCHOOL['CODE']?> ) && (crsCode == <?=UNIFRM_COURSE['CODE1']?> || crsCode == <?=UNIFRM_COURSE['CODE2']?> )){
						dispFlg = true;
						console.log("栄");
					} else {
        				if ( langDiv != <?=DIV_LANG['NONE']?> ){	// 体操着刺繍文字区分が刺繍なし以外の場合
        					dispFlg = true;
        					console.log("刺繍あり");
        				}
					}
				}
				
				if ( dispFlg == <?=COMMON_FLG['TRUE']?> ){				//フォーム表示
					$("input#unifrmname").attr('name', 'UnifrmName');	//name属性を戻さないとsubmitされないので注意。
					$("tr#unifrmName").css( 'display', '' );
				} else {												//フォーム非表示
					$("input#unifrmname").attr('name', 'none');			//name属性を変更しないとsubmitされるので注意。
					$("tr#unifrmName").css( 'display', 'none' );
				}
			}
		</script>
		

		<!-- add 20220815 採寸予約枠を男女で分ける -->
        <!--<?php 
	if ($current_school->EcFlg == COMMON_FLG['FALSE'] || $current_school->SchCode != '122') { 
?>
        <tr style="display:none;">
<?php } else { ?>
        <tr>
<?php } ?>-->

<?php // 学校マスタの採寸方法が２（両方）以外の場合、非表示にする
	if ($current_school->MeasType != 2) { 
?>
        <tr style="display:none;">
<?php } else { ?>
        <tr>
<?php } ?>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['MEASURING_METHOD'] ?>
            </th>
            <td>
                <?php
                // ■採寸方法
				// 学校マスタの採寸方法が１（自宅）以外の場合、初期値は採寸会場
				if ($current_school->MeasType != 1) {
	                $MeasuringMethodValue = false;
				// 上記以外の初期値は自宅
				} else {
	                $MeasuringMethodValue = true;
				}
                // ■採寸方法
                // ・規定値
				// スクールスターか栄高校以外は初期値は自宅採寸とする
				//if ($current_school->EcFlg == COMMON_FLG['TRUE'] && $current_school->SchCode != '122') {
	            //    $MeasuringMethodValue = true;
				// スクールスター、栄高校は初期値を採寸会場にする
				//} else {
	            //    $MeasuringMethodValue = false;
				//}
                // セッション保持時
                if (!is_null($session->read('Student.MeasuringMethod'))) {
                    $MeasuringMethodValue = $session->consume('Student.MeasuringMethod');
                // セッション未保持かつ、ログイン時
                } else if ($login_student) {
                    $MeasuringMethodValue = h($login_student->MeasuringMethod);
                }

                // ・入力フォーム
                echo $this->Form->control('MeasuringMethod', [
                    'label' => false,
                    'type' => 'radio',
                    'onclick' => 'change_method()',
                    'options' => [
                        ['value' => DIV_MEASURING_METHOD['VENUE'], 'text' => MEASURING_METHOD['VENUE']],
                        ['value' => DIV_MEASURING_METHOD['HOME'], 'text' => MEASURING_METHOD['HOME']]
                    ],
                    'class' => 'form_radio',
                    'value' => $MeasuringMethodValue
                ]); ?>
            </td>
        </tr>


        <?php // 採寸方法が自宅のみの学校の場合、カレンダー開くボタンは表示しない
	if ($current_school->MeasType != 1 && $current_school->CalendarType != 2) {
?>
        <!-- カレンダー表示 -->        
        <tr id="calendar_control">
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['ATND_TIME'] ?>
            </th>
            <td>
        
        <!-- カレンダー表示 -->
        <?php
    } else {
    ?>
    <!-- カレンダー非表示 -->
    
    <tr id="calendar_control">
        <th class="th_blue" style="display:none;">
            <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['ATND_TIME'] ?>
        </th>
        <td style="display:none;">
        
    <!-- カレンダー非表示 -->
        <?php
    } 
    ?>
<!--
<?php
//if ($current_school->EcFlg == COMMON_FLG['TRUE'] && $current_school->SchCode != '122')
//if (($current_school->SchCode == '0011' && $UpperGradeFLG == COMMON_FLG['FALSE']) || ($current_school->SchCode == '0005') || ($current_school->SchCode == '0008'))
//{
//}
//else
//{
?>
-->

<?php // 採寸方法が自宅のみの学校の場合、カレンダー開くボタンは表示しない
	if ($current_school->MeasType != 1) {
?>
                <br>
                <!-- EnterでSubmitしてしまうため、typeをbuttonにして、Javascriptでsubmitする -->
                <?= $this->Form->button('カレンダーを開く',[
                    'name' => 'calenderBtn',
                    'value' => 1,
                    'formnovalidate' => true,
                    'type' => 'button',
                    'onclick' => 'calenderFunc()'
                    ])
                ?>
                <?= $this->Form->control('calenderBtnh', [
                    'type' => 'hidden', 
                    'value' => null
                    ])
                ?>
                    <script>
                      function calenderFunc(){
                          var chkMale = document.getElementById("sex-1");
                          var chkFemale = document.getElementById("sex-2");

                          if (chkMale.checked)
                          {
                            document.imputform.calenderBtnh.value = "1";
                          }
                          else if (chkFemale.checked)
                          {
                            document.imputform.calenderBtnh.value = "2";
                          }
                          else
                          {
                            alert('性別を選択してください。');
                            return;
                          }

                          document.imputform.submit();
                      }
                    </script>
                <br>
                
<?php
	}
?>
<!--
<?php
	//}
?>
-->




                <?php
                // ■来場予定
                // ・規定値
                $atndTimeValue = false;
                // セッション保持時
                if (!is_null($session->read('Student.AtndTime'))) {
                    $atndTimeValue = $session->consume('Student.AtndTime');
                }
                
                // セッション未保持かつ、ログイン時
                else if ($login_student) {
                    $atndTimeValue = $login_student->AtndTime;
                }
				else {
$atndTimeValue = $atndTime_freshman;
				}

                // ・プレースホルダ
                // 転入生
                if ($TransferFLG == COMMON_FLG['TRUE']) {
                    $atndTimePh = MSG_RESERV['ATND_PH_TRANS'];
                }
                // 通常
                else {
                    $atndTimePh = MSG_RESERV['ATND_PH'];
                }

                // ・入力フォーム
                echo $this->Form->control('AtndTime', [
                    'label' => false,
                    'class' => 'form_hidden',
                    'id' => 'AtndTime',
                    'placeholder' => $atndTimePh,
                    'readonly' => true,
                    'style' => 'background-color:#FFFFFF',
                    'value' => $atndTimeValue
                ]); ?>
                <br>

<!--
<?php if ($current_school->SchCode == '0005') { ?>
                <span class="txt_small"><?= MSG_RESERV['ATND_HANA'] ?></span>
<?php } else if ($current_school->SchCode == '0008') { ?>
                <span class="txt_small"><?= MSG_RESERV['ATND_KITA'] ?></span>
<?php } else if ($current_school->SchCode >= '1000') { ?>
                <span class="txt_small"></span>
<?php } else { ?>
                <span class="txt_small"><?= MSG_RESERV['ATND'] ?></span>
<?php }?>
-->
                <span class="txt_small"><?= MSG_RESERV['ATND'] ?></span>
				<?php echo $this->Flash->render('atndTime'); ?>

                <!-- add 20220815 採寸予約枠を男女で分ける -->



        
        <tr>
            <th class="th_blue">&nbsp;&nbsp;&nbsp;備考</th>
            <td>
                <?php //備考(セッション保持時)
                if(!is_null($session->read('Student.Notes'))) { ?>
                    <?= $this->Form->control('Notes', [
                        'label' => false,
                        'type' => 'textarea',
                        'class' => 'form_textarea',
                        'cols' => 20,
                        'rows' => 5,
                        'value' => $session->consume('Student.Notes')
                    ]) ?>
                <?php //備考(ログイン時)
                } else if($login_student) { ?>
                    <?= $this->Form->control('Notes', [
                        'label' => false,
                        'type' => 'textarea',
                        'class' => 'form_textarea',
                        'cols' => 20,
                        'rows' => 5,
                        'value' => h($login_student->Notes)
                    ]) ?>
                <?php //備考(未ログイン時)
                } else { ?>
                    <?= $this->Form->control('Notes', [
                        'label' => false,
                        'type' => 'textarea',
                        'class' => 'form_textarea',
                        'cols' => 20,
                        'rows' => 5,
                    ]) ?>
                <?php } ?>
            </td>
        </tr>
        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST']?></span><?= ITEM['PERSONAL']?>
            </th>
            <td>
                <span class="note_agree">
                    お客様からご登録いただいた個人情報は制服および関連商品の提供等に利用させていただき、目的以外には利用いたしません。
                    <br><br>
                    <a href="/cojinjyoho.html" target="_blank" class="adef">個人情報保護方針について</a>
                    <br>
                    <?php
                    // ■個人情報の取り扱いについて
                    // ・規定値
                    $personalValue = false;
                    // セッション保持時
                    if (!is_null($session->read('Student.agree'))) {
                        $personalValue = $session->consume('Student.agree');
                    // セッション未保持かつ、ログイン時
                    } else if ($login_student) {
                        $personalValue = DIV_COMMON['ON'];
                    }
                    $personalValue = ($personalValue == DIV_COMMON['ON']) ? true : false;

                    // ・入力フォーム
                    echo $this->Form->control('agree', [
                        'class' => 'form_checkbox',
                        'label' => '個人情報の取り扱いを承認する',
                        'type' => 'checkbox',
                        'value' => 1,
                        'checked' => $personalValue
                    ]); ?>
                </span>
            </td>
        </tr>
        <?php //文言(佐藤栄学園)
        if ($current_school->EcFlg == true) { ?>
        <tr>
            <td colspan="2">
                <span class="font_red"><br>
                    <!-- ※採寸当日、制服等の代金をお持ちいただく必要はございません<br><br> -->
                </span>
            </td>
        </tr>
        <?php //文言(スクールスター)
        } else { ?>
        <?php } ?>
    </table>
    <div class="form_button">
        <!-- EnterでSubmitしてしまうため、typeをbuttonにして、Javascriptでsubmitする -->
        <?= $this->Form->button('確認',[
            'formnovalidate' => true,
            'id' => 'submitBtn',
            'type' => 'button',
            'onclick' => 'confirmationFunc()'
        ]) ?>
        <?= $this->Form->control('confBtn', [
            'type' => 'hidden', 
            'value' => null
            ])
        ?>
        <script>
            function confirmationFunc(){
                document.imputform.confBtn.value = "1";
                document.imputform.submit();
            }
        </script>
        <span class="buttonspace">
        <?php
        // 未ログイン時のみ取消ボタンを表示
        if (!$session->read('Auth.User')) {
            echo$this->Form->button('取消', ['type' => 'button', 'class' => 'reset']);
        } ?>
        </span>
    </div>
    <?= $this->Form->end() ?>
    <div class="header_info">
        <?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>
        <?= $CONTACT ?>
    </div>
</section>