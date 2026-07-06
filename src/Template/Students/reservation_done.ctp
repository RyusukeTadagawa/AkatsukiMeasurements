<section id="contents">
    <p class="center">
        採寸予約が完了しました。<br>
        ご登録のメールアドレスに予約内容を送信しております。
    </p>
    <div class="header_info">
        <?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>
        <?= $CONTACT ?>
    </div>
</section>