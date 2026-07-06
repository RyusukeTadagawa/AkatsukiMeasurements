<section id="contents">
    <table class="history_table">
        <tbody>
            <tr>
                <th class="th_medium">区分</th>
                <th class="th_medium">ご依頼日付</th>
                <th class="th_long">処理内容</th>
            </tr>
                <?php foreach ($history as $value): ?>
                    <tr>
                        <td><?= h($value->DataDiv) ?></td>
                        <td><?= date('Y/m/d H:i', strtotime(h($value->TaskDate))) ?></td>
                        <td><?= h($value->ChangeNote) ?></td>
                    </tr>
                <?php endforeach; ?>
        </tbody>
    </table>
    <div class="header_info">
        <?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>
        <?= $CONTACT ?>
    </div>
</section>
