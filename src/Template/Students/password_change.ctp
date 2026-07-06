<section id="contents">
    <?php $this->Form->setTemplates(['inputContainer' => '{{content}}', 'inputContainerError' => '{{content}}{{error}}']); ?>
    <?= $this->Form->create(isset($formEntity)?$formEntity:null) ?>
    <table class="form_table">
        <caption>
            <?= $this->Flash->render('exclusive') ?>
            <?= $this->Flash->render('exclusive2') ?>
        </caption>
        <tbody>
            <tr>
                <th class="th_green">
                    <span class="must">※必須</span>パスワード(変更前)
                </th>
                <td>
                    <?= $this->Form->control('password', [
                        'type' => 'password', 
                        'label' => false,
                        'maxlength' => 12,
                        'class' => 'form'
                    ]) ?>
                    <?= $this->Flash->render('password') ?>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>パスワード(変更後)
                </th>
                <td>
                    <?= $this->Form->control('password_change', [
                        'type' => 'password', 
                        'label' => false,
                        'maxlength' => 12,
                        'class' => 'form'
                    ]) ?><br>
                    <span class="txt_small">※半角英数記号8〜12文字</span>
                </td>
            </tr>
            <tr>
                <th class="th_blue">
                    <span class="must">※必須</span>パスワード(確認用)
                </th>
                <td>
                    <?= $this->Form->control('password_remind', [
                        'type' => 'password', 
                        'label' => false,
                        'maxlength' => 12,
                        'class' => 'form'
                    ]) ?>
                </td>
            </tr>
        </tbody>
    </table>
    <div class="form_button">
        <?= $this->Form->button('確定',[
            'formnovalidate' => true,
            'id' => 'submitBtn'
        ]) ?>
    </div>
    <?= $this->Form->end() ?>

    <div class="header_info">
        <?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>
        <?= $CONTACT ?>
    </div>
</section>