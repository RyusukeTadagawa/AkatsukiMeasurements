<section id="contents">
    <?= $this->Form->create() ?>
    <table class="form_table">
        <?php
        // ■高学年の場合
        if ($UpperGradeFLG == UPPERGRADE_PRM['UPPER']) { 
            if ($TransferFLG == TRANSFER_PRM['OTHER']) {
                $NendoSelection = [
                            ['value' => $year, 'text' => '新4年生', 'selected' => true],
                        ];
            } else {
                $NendoSelection = [
                            ['value' => $year -1, 'text' => '4年生転入', 'selected' => true],
                            ['value' => $year -2, 'text' => '5年生転入'],
                            ['value' => $year -3, 'text' => '6年生転入']
                        ];
            }?>
            <tr>
                <th class="th_blue">
                    <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['SCH_GRADE'] ?>
                </th>
                <td>
                    <?php
                    // 学年入力フォーム
                    echo $this->Form->control('EnterNendo', [
                        'label' => false,
                        'class' => 'form_select',
                        'type' => 'select',
                        'options' => $NendoSelection
                    ]); ?>
                </td>
            </tr>

            <tr>
                <th class="th_blue">
                    <!-- <span class="must">※必須</span>学籍番号<span class="txt_small"> または </span>受験番号  -->
                    <span class="must">※必須</span>学年・クラス・出席番号
                </th>
                <td>
                    <?= $this->Form->control('ExaNum', [
                        'label' => false,
                        'class' => 'form',
                        'maxlength' => 10
                    ]) ?>
                    <?= $this->Flash->render('stuno') ?>

					<span class="txt_small"><?= MSG_RESERV['EXANUM'] ?></span>

                </td>
            </tr>
        <?php //認証項目(スクールスター)
        } else if ($current_school->EcFlg == COMMON_FLG['FALSE']) { ?>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>会員ID
                </th>
                <td>
                    <?= $this->Form->control('ExaNum', [
                        'label' => false,
                        'class' => 'form',
                        'maxlength' => 12
                    ]) ?>
                    <?= $this->Flash->render('exanum_2') ?>
                </td>
            </tr>
        <?php //認証項目(佐藤栄学園)
        } else { 
            if ($TransferFLG == TRANSFER_PRM['OTHER']) {
                $NendoSelection = [
                            ['value' => $year, 'text' => '新入生', 'selected' => true],
                        ];
            } else {
                $NendoSelection = [
                            ['value' => $year -1, 'text' => '1年生転入', 'selected' => true],
                            ['value' => $year -2, 'text' => '2年生転入'],
                            ['value' => $year -3, 'text' => '3年生転入']
                        ];
            }?>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>学年
                </th>
                <td>
                    <?= $this->Form->control('EnterNendo', [
                        'label' => false,
                        'class' => 'form_select',
                        'type' => 'select',
                        'options' => $NendoSelection
                    ]) ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>受験番号
                </th>
                <td>
                    <?= $this->Form->control('ExaNum', [
                        'label' => false,
                        'class' => 'form',
                        'maxlength' => '6'
                    ]) ?>
                    <?= $this->Flash->render('exanum') ?>
                </td>
            </tr>
        <?php } ?>

        <tr>
            <th class="th_blue">
                <span class="must"><?= ITEM['MUST'] ?></span><?= ITEM['PASSWORD'] ?>
            </th>
            <td>
                <?php
                // パスワード入力フォーム 
                echo $this->Form->control('password', [
                    'label' => false,
                    'class' => 'form',
                    'maxlength' => 12
                ]);

                // エラーメッセージ表示位置
                echo $this->Flash->render('password');
                ?>
                <span class="txt_small"><?= MSG_LOGIN ?></span>
            </td>
        </tr>
    </table>

    <div class="form_button">
        <?= $this->Form->button('ログイン', ['id' => 'submitBtn']) ?>
        <?= $this->Flash->render() ?>
        <span class="buttonspace"><?= $this->Form->button('クリア', ['type' => 'button', 'class' => 'reset']) ?></span>
        <br>
        <span class="txt_small">
            <?= $this->Html->link('パスワードを忘れた場合はこちら', [
                'action' => 'passwordRemind',
                'SchCode' => $this->request->getQuery('SchCode'),
                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                'TransferFLG' => $this->request->getQuery('TransferFLG')
            ],
            ['class' => 'adef']) ?>
        </span>
    </div>

    <?= $this->Form->end() ?>
    <div class="header_info">
        <?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>
        <?= $CONTACT ?>
    </div>
</section>