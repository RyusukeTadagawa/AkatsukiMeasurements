<section id="topmenu">
<!-- 2019.12.10 高学年も採寸予約で生徒情報を登録する。4月に電子購買部のデータをセットするタイミングで残りの在校生データが投入できれば来年からは不要か？ -->
    <?php //if ($UpperGradeFLG == UPPERGRADE_PRM['OTHER']) { ?>

<!-- 2024/01/18 千葉英和メンテナンス設定1 st -->
    <?php /*
        if ($current_school->SchCode == '122') { */ ?>
        <!--<div class="topmenu_button">
        メンテナンス中のため、しばらくお待ちください。<br>登録開始日は2月1日となります。<br><br>
        </div>-->
        <?php /* } else {
    */ ?>
<!-- 2024/01/18 千葉英和メンテナンス設定1 ed -->
<!-- 2024/01/31 千葉英和メンテナンス解除のためコメントアウト追加 -->

        <div class="topmenu_button">
            <?= $this->Html->link('採寸予約', [
                'action' => 'chkLogOut',
                '?' => [
                    'SchCode' => $this->request->getQuery('SchCode'),
//                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
//                    'TransferFLG' => $this->request->getQuery('TransferFLG'),
                    'UpperGradeFLG' => 0,
                    'TransferFLG' => 0,
                    'Div' => MENU_DIV['RESERV']
                ]
            ]) ?>
        </div>
    <?php //} ?>
    <div class="topmenu_button">
        <?= $this->Html->link('ログイン', [
            'action' => 'chkLogOut',
            '?' => [
                'SchCode' => $this->request->getQuery('SchCode'),
//                'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
//                'TransferFLG' => $this->request->getQuery('TransferFLG'),
                'UpperGradeFLG' => 0,
                'TransferFLG' => 0,
                'Div' => MENU_DIV['LOGIN']
            ]
        ]) ?>
    </div>

<!-- 2024/01/18 千葉英和メンテナンス設定2 st -->
    <?php /* } */ ?>
<!-- 2024/01/18 千葉英和メンテナンス設定2 ed -->
<!-- 2024/01/31 千葉英和メンテナンス解除のためコメントアウト追加 -->

</section>

<!-- 2019.10.02 転入生のリンクは一時的に削除
<p class="transfer">
    <?= $this->Html->link('転入生の採寸予約はこちら', [
        'controller' => 'Students',
        'action' => 'reservation',
        '?' => [
            'SchCode' => $this->request->getQuery('SchCode'),
            'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
            'TransferFLG' => 1
        ]
    ],
    ['class' => 'adef']) ?>
</p>
-->

<section id="agreement">
    <?php if ($file) { ?>
        <p class="attention">※必ずお読みください。</p>
        <div class="agreement_contents">
            <?php $schoolFile = ($UpperGradeFLG == UPPERGRADE_PRM['UPPER']) ? $school_file_upper->tbschoolfile : $school_file->tbschoolfile ?>
            <?php foreach ($schoolFile as $file): ?>
                <div class="agreement_file">
                    <a class="pdfFileBtn" href="<?= h($file->file_url) ?>" target="_blank"><?= h($file->name) ?></a>
                </div>
            <?php endforeach ?>

<!-- 2020.03.13 以下栄高校のみの特殊マニュアル表示 -->
    		<?php if ($current_school->SchCode == '0003') { ?>
				<div class="agreement_file">
					<a class="pdfFileBtn_satoe" href="https://saisun.jgscorp.com/pdf/0003_Notes.pdf" target="_blank">学校内採寸をご希望されるお客様へ</a>
				</div>
    		<?php } ?>

        </div>
    <?php } ?>
    <?php if ($note) { ?>
        <div class="information">
            <p><?= nl2br($current_school->ContactNotes) ?></p>
        </div>
    <?php } ?>
</section>

    <div class="header_info">
        <?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>
        <?= $CONTACT ?>
    </div>