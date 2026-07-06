<?php $this->layout = "entry_satoe"; ?>
<section id="topmenu">
    <?php foreach ($schools as $school): ?>
        <?php //学校ボタン(小学校の場合)
        if ($school->UpperFLG == COMMON_FLG['TRUE']) { ?>
            <div class="topmenu_button">
				<div class=t<?php echo h($school->SchCode) ?><?php echo UPPERGRADE_PRM['OTHER'] ?>>
                <?= $this->Html->link(h($school->SchName).' ('.ITEM['FRESHMAN'].')', [
                    'action' => 'menu',
                    '?' => [
                        'SchCode' => h($school->SchCode),
                        'UpperGradeFLG' => UPPERGRADE_PRM['OTHER'],
                        'TransferFLG' => TRANSFER_PRM['OTHER']
                    ]
                ]) ?>
	           </div>
            </div>
            <div class="topmenu_button">
				<div class=t<?php echo h($school->SchCode) ?><?php echo UPPERGRADE_PRM['UPPER'] ?>>
                <?= $this->Html->link(h($school->SchName).' ('.ITEM['UPPERGRADE'].')', [
                    'action' => 'menu',
                    '?' => [
                        'SchCode' => h($school->SchCode),
                        'UpperGradeFLG' => UPPERGRADE_PRM['UPPER'],
                        'TransferFLG' => TRANSFER_PRM['OTHER']
                    ]
                ]) ?>
	           </div>
            </div>
        <?php //学校ボタン(通常)
        } else { ?>
            <div class="topmenu_button">
				<div class=t<?php echo h($school->SchCode) ?><?php echo UPPERGRADE_PRM['OTHER'] ?>>
                <?= $this->Html->link(h($school->SchName), [
                    'action' => 'menu',
                    '?' => [
                        'SchCode' => h($school->SchCode),
                        'UpperGradeFLG' => UPPERGRADE_PRM['OTHER'],
                        'TransferFLG' => TRANSFER_PRM['OTHER']
                    ]
                ]) ?>
	           </div>
           </div>
        <?php } ?>
    <?php endforeach; ?>



</section>

    <div class="header_info">
	    <?= CONTACT['NAME'] ?>
    </div>