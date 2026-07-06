<section id="contents">
    <?php
    // フォーム設定
    $this->Form->setTemplates([
        'inputContainer' => '{{content}}',
        'inputContainerError' => '{{content}}{{error}}'
    ]);
    // フォーム開始
    echo $this->Form->create(isset($formEntity)?$formEntity:null);
    ?>

    <p class="note"><?= str_replace('\r\n', '<br>', MSG_REMIND) ?></p>
    <br>

    <table class="form_table">
        <tbody>
            <?php
            // 電子購買部有無区分あり、かつ高学年以外の場合
            if ($current_school->EcFlg == COMMON_FLG['TRUE'] && $UpperGradeFLG == UPPERGRADE_PRM['OTHER']) { ?>
                <tr>
                    <th class="th_green">
                        <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['SCH_GRADE'] ?>
                    </th>
                    <td>
                        <?php
                        // 学年入力フォーム
                        echo $this->Form->control('EnterNendo', [
                            'type' => 'select',
                            'label' => false,
                            'class' => 'form_select',
                            'options' => [
                                ['value' => $year, 'text' => '新入生', 'selected' => true],
                                ['value' => $year -1, 'text' => '1年生転入'],
                                ['value' => $year -2, 'text' => '2年生転入'],
                                ['value' => $year -3, 'text' => '3年生転入']
                            ]
                        ]); ?>
                    </td>
                </tr>

                <tr>
                    <th class="th_green">
                        <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['EXANUM'] ?>
                    </th>
                    <td>
                        <?php
                        // 受験番号入力フォーム
                        echo $this->Form->control('ExaNum', [
                            'label' => false,
                            'class' => 'form',
                            'maxlength' => '6'
                        ]); ?>
                    </td>
                </tr>
            <?php } ?>


            <?php
            // 電子購買部有無区分なしの場合
            if($current_school->EcFlg == COMMON_FLG['FALSE']) { ?>
                <tr>
                    <th class="th_green">
                        <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['MEMBER_ID'] ?>
                    </th>
                    <td>
                        <?php
                        // 会員ID入力フォーム
                        echo $this->Form->control('memberId', [
                            'label' => false,
                            'class' => 'form',
                            'maxlength' => '12'
                        ]); ?>
                    </td>
                </tr>
            <?php } ?>

            <?php
            // 高学年の場合
            if($UpperGradeFLG == UPPERGRADE_PRM['UPPER']) { ?>
                <tr>
                    <th class="th_green">
                        <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['SCH_GRADE'] ?>
                    </th>
                    <td>
                        <?php
                        // 学年入力フォーム
                        echo $this->Form->control('EnterNendo', [
                            'type' => 'select',
                            'label' => false,
                            'class' => 'form_select',
                            'options' => [
                                ['value' => $year, 'text' => '新4年生', 'selected' => true]
                            ]
                        ]); ?>
                    </td>
                </tr>
                <tr>
                    <th class="th_green">
                        <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['EXANUM_UP'] ?>
                    </th>
                    <td>
                        <?php
                        // 学籍番号入力フォーム
                        //echo $this->Form->control('StuNo', [
                        //    'label' => false,
                        //    'class' => 'form',
                        //    'maxlength' => '10'
                        //]); ?>

                        <?php
                        echo $this->Form->control('ExaNum', [
                            'label' => false,
                            'class' => 'form',
                            'maxlength' => '6'
                        ]); ?>
                    </td>
                </tr>
            <?php } ?>

            <tr>
                <th class="th_green">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['BIRTHDAY'] ?>
                </th>
                <td>
                    <?php
                    // 生年月日入力フォーム
                    echo $this->Form->control('BirthDay', [
                            'label' => false,
                            'class' => 'form',
                            'maxlength' => '8'
                    ]); ?>
                    <?= $this->Flash->render('existence') ?>
                    <span class="txt_small">例）2010年5月1日 → 20100501</span>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="form_button">
        <?= $this->Form->button('送信',[
            'formnovalidate' => true,
            'id' => 'submitBtn',
        ]) ?> 
        <span class="buttonspace">
        <?= $this->Form->button('戻る', [
            'formnovalidate' => true,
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