<?php $this->layout = "entry_schoolstar"; ?>
<section id="topmenu">
    <?php foreach ($schools as $school): ?>
        <div class="topmenu_button">
            <?= $this->Html->link(h($school->SchName), [
                'action' => 'menu',
                '?' => [
                        'SchCode' => h($school->SchCode),
                        'UpperGradeFLG' => UPPERGRADE_PRM['OTHER'],
                        'TransferFLG' => TRANSFER_PRM['OTHER']
                    ]
            ]) ?>
       </div>
    <?php endforeach; ?>

    <div class="header_info">
	    <?= CONTACT['SCHOOLSTAR_NAME'] ?>
    </div>

</section>