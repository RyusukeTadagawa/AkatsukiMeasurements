<header>
    <div class="header_left">

    </div>

    <div class="header_right">
        <?php $headerTitle = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? HEADER_TITLE['PRIVATE'] : HEADER_TITLE['PUBLIC'] ?>
        <p class="header_title"><?= $headerTitle ?></p>
    </div>

    <div class="border">
<?php if (isset($title_schname)) { ?>
        <p class="header_txt"><?= $title_schname ?></p>
<?php } ?>
        <p class="header_txt"><?= $title ?></p>
    </div>

    <div id="navi">
<?php if ( strcmp($title, PAGE_TITLE['DELIVERYNOTE']) != 0 ) { ?>
        <?php $myPage = (!empty($session->read('Auth.User'))) ? 'mypage' : 'mypage_logout' ?>
        <p class="<?= $myPage ?>">
            <?php if ($session->read('Auth.User')) { ?>
                <span class="mybtn">
                    <?= $this->Html->image('menu.png', [
                        'alt' => 'メニュー画像',
                        'class' => 'menubtn',
                        'height' => '32'
                    ]); ?>
                </span>
            <?php } ?>
        </p>

        <?php if ($session->read('Auth.User')) { ?>
            <div class="list">
                <ul>
                    <li>
                        <p class="list_menu">
                            <span class="font_red">■</span>
                            <?= $this->Html->link(NAV_MENU['MENU01'], [
                                'controller' => 'Orders',
                                'action' => 'purchaseList',
                                '?' => [
                                    'SchCode' => $this->request->getQuery('SchCode'),
                                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                                    'TransferFLG' => $this->request->getQuery('TransferFLG')
                                ]
                            ]) ?>
                        </p>
                    </li>
                    <li>
                        <p class="list_menu">
                            <span class="font_red">■</span>
                            <?= $this->Html->link(NAV_MENU['MENU02'], [
                                'controller' => 'Students',
                                'action' => 'chkSession',
                                '?' => [
                                    'SchCode' => $this->request->getQuery('SchCode'),
                                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                                    'TransferFLG' => $this->request->getQuery('TransferFLG')
                                ]
                            ]) ?>
                        </p>
                    </li>
                    <li>
                        <p class="list_menu">
                            <span class="font_red">■</span>
                            <?= $this->Html->link(NAV_MENU['MENU03'], [
                                'controller' => 'Students',
                                'action' => 'passwordChange',
                                '?' => [
                                    'SchCode' => $this->request->getQuery('SchCode'),
                                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                                    'TransferFLG' => $this->request->getQuery('TransferFLG')
                                ]
                            ]) ?>
                        </p>
                    </li>
                    <li>
                        <p class="list_menu">
                            <span class="font_red">■</span>
                            <?= $this->Html->link(NAV_MENU['MENU04'], [
                                'controller' => 'Historys',
                                'action' => 'history',
                                '?' => [
                                    'SchCode' => $this->request->getQuery('SchCode'),
                                    'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                                    'TransferFLG' => $this->request->getQuery('TransferFLG')
                                ]
                            ]) ?>
                        </p>
                    </li>
                </ul>
            </div>
        <?php } ?>
<?php } ?>
    </div>
</header>