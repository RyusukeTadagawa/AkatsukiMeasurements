<section id="contents">
    <div class="label">
    パスワードを変更しました。<br>
    ご登録のメールアドレスにパスワードを送信しております。
	</div>
    <div class="header_info">
        <?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>
        <?= $CONTACT ?>
    </div>
</section>