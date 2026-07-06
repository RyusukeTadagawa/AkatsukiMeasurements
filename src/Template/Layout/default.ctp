<!DOCTYPE html>
<html lang="ja">
<head>
    <?= $this->Html->charset('UTF-8') ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta name="referrer" content="unsafe-url">
    <link href="../img/favicon.ico" rel="SHORTCUT ICON" />
    <title><?= $title ?> | 採寸ナビゲーション123</title>
    <?= $this->Html->css('style.css') ?>
    <?= $this->Html->css('sumoselect.css') ?>
    <?= $this->Html->script('jquery-1.8.1.min') ?>
    <?= $this->Html->script('script.js?202103051252') ?>
    <?= $this->Html->script('jquery.sumoselect.min') ?>

    <!-- add 20220815 商品画像表示 -->
    <?= $this->Html->css('slick.css') ?>
    <?= $this->Html->css('slider.css') ?>
    <!-- add 20220815 商品画像表示 -->

</head>
<body>
    <div id="wrapper">
        <?= $this->element('header'); ?>
        <article>
            <?= $this->fetch('content') ?>
        </article>
        <?= $this->element('footer'); ?>
    </div>
</body>
</html>
