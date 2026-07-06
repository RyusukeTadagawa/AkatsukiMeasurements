<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset('utf8') ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="../img/favicon.ico" rel="SHORTCUT ICON" />
    <title><?= PAGE_TITLE['SCH_SELECT']." | ".PAGE_TITLE['COMMON'] ?></title>
    <?= $this->Html->css('style.css') ?>
</head>
<body>
    <div id="wrapper">
        <header>
            <div class="header_left">

            </div>

            <div class="header_right">
                <p class="header_title"><?= HEADER_TITLE['PRIVATE'] ?></p>
            </div>

            <div class="border"></div>

            <div id="navi_logout">
                <p class="mypage_logout"></p>
            </div>

            <div class="header_info">
                <?= str_replace('\r\n', '<br>', MSG_GUIDE['SATOE']) ?>
            </div>
        </header>

        <article>
            <?= $this->fetch('content') ?>
        </article>

        <?= $this->element('footer'); ?>
    </div>
</body>
</html>