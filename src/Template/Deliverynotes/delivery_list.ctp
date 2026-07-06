<section id="contents">
    <table class="deliverytitle_table">
        <tbody>
            <tr>
                <th class="th_studentinfo">学校：</th>
                <td class="td_studentinfo"><?= h($current_school['SchName']) ?></td>
                <th class="th_studentinfo">学科：</th>
                <td class="td_studentinfo"><?= h($coursename) ?></td>
                <th class="th_studentinfo">受験番号：</th>
                <td class="td_studentinfo"><?= h($login_student['ExaNum']) ?></td>
            </tr>
            <tr>
                <th class="th_studentinfo">氏名：</th>
                <td class="td_studentinfo"><?= h($login_student['LName']) ?><?= h($login_student['FName']) ?></td>
                <th class="th_studentinfo">フリガナ：</th>
                <td class="td_studentinfo"><?= h($login_student['LNameKana']) ?><?= h($login_student['FNameKana']) ?></td>
                <th class="th_studentinfo">性別：</th>
                <td class="td_studentinfo">
                    <?php //性別(男子)
                    if(h($login_student['Sex']) == 1) { ?>
                        男子
                    <?php //性別(女子)
                    } else { ?>
                        女子
                    <?php } ?>
				</td>
            </tr>


            <tr>
                <th class="th_responsive_studentinfo">学校：</th>
                <td class="td_responsive_studentinfo"><?= h($current_school['SchName']) ?></td>
            </tr>
            <tr>
                <th class="th_responsive_studentinfo">学科：</th>
                <td class="td_responsive_studentinfo"><?= h($coursename) ?></td>
            </tr>
            <tr>
                <th class="th_responsive_studentinfo">受験番号：</th>
                <td class="td_responsive_studentinfo"><?= h($login_student['ExaNum']) ?></td>
            </tr>
            <tr>
                <th class="th_responsive_studentinfo">氏名：</th>
                <td class="td_responsive_studentinfo"><?= h($login_student['LName']) ?><?= h($login_student['FName']) ?></td>
            </tr>
            <tr>
                <th class="th_responsive_studentinfo">フリガナ：</th>
                <td class="td_responsive_studentinfo"><?= h($login_student['LNameKana']) ?><?= h($login_student['FNameKana']) ?></td>
            </tr>
            <tr>
                <th class="th_responsive_studentinfo">性別：</th>
                <td class="td_responsive_studentinfo">
                    <?php //性別(男子)
                    if(h($login_student['Sex']) == 1) { ?>
                        男子
                    <?php //性別(女子)
                    } else { ?>
                        女子
                    <?php } ?>
				</td>
            </tr>


        </tbody>
    </table>


<br>


    <table class="delivery_table">
        <tbody>
            <tr>
                <th class="th_medium">商品名</th>
                <th class="th_medium">サイズ</th>
                <th class="th_long">注文数</th>
                <th class="th_long">納品数</th>
                <th class="th_long">備考</th>
            </tr>
                <?php foreach ($deliverylist as $value): ?>
	                <tr>
	                    <th class="th_responsive_delivery">商品名</th>
	                    <th class="th_responsive_delivery_item_name" colspan="4">
	                        <?= h($value->schoolitem['ItemName']) ?>
	                    </th>
	                </tr>
	                <tr>
	                    <th class="th_responsive_delivery">サイズ</th>
	                    <th class="th_responsive_delivery">注文数</th>
	                    <th class="th_responsive_delivery">納品数</th>
	                    <th class="th_responsive_delivery_last">備考</th>
	                </tr>
                    <tr>
                        <td class="td_responsive_delivery"><?= h($value->orderdetail['MeasSize1']) ?>
						<?php if (!empty(h($value->orderdetail['MeasSize2'])) && h($value->orderdetail['MeasSize1']) != 'EO') { ?>
							- <?= h($value->orderdetail['MeasSize2']) ?>
						<?php } ?>
						</td>
                        <td class="td_responsive_delivery"><?= h($value->orderdetail['OdrCnt']) ?></td>
                        <td class="td_responsive_delivery"><?= h($value->DeliPicCnt) ?></td>
                        <td class="td_responsive_delivery">
		                    <?php 
		                    if(h($value->DeliPicCnt) == 0 && !is_null(h($value->DeliPicCnt))) { ?>
		                        別途送付
		                    <?php 
		                    } else if(h($value->DeliPicCnt) != h($value->orderdetail['OdrCnt']) && !is_null(h($value->DeliPicCnt))) { ?>
		                        一部別途送付
		                    <?php } else { ?>
		                    <?php } ?>
		                    <?php 
		                    if(h($value->schoolitem['OutDiv']) == 1) { ?>
								学校へ直送
		                    <?php } ?>
						</td>
                        <td></td>
                    </tr>
	                <tr>
	                    <th class="th_responsive_note">別寸備考：</th>
	                    <td colspan="4" class="td_responsive_note"><?= h($value->orderdetail['EoNotes']) ?></td>
	                </tr>






                    <tr>
                        <td class="td_delivery"><?= h($value->schoolitem['ItemName']) ?></td>
                        <td class="td_delivery"><?= h($value->orderdetail['MeasSize1']) ?>
						<?php if (!empty(h($value->orderdetail['MeasSize2'])) && h($value->orderdetail['MeasSize1']) != 'EO') { ?>
							- <?= h($value->orderdetail['MeasSize2']) ?>
						<?php } ?>
						</td>
                        <td class="td_delivery"><?= h($value->orderdetail['OdrCnt']) ?></td>
                        <td class="td_delivery"><?= h($value->DeliPicCnt) ?></td>
                        <td class="td_delivery">
		                    <?php 
		                    if(h($value->DeliPicCnt) == 0 && !is_null(h($value->DeliPicCnt))) { ?>
		                        別途送付
		                    <?php 
		                    } else if(h($value->DeliPicCnt) != h($value->orderdetail['OdrCnt']) && !is_null(h($value->DeliPicCnt))) { ?>
		                        一部別途送付
		                    <?php } else { ?>
		                    <?php } ?>
		                    <?php 
		                    if(h($value->schoolitem['OutDiv']) == 1) { ?>
								学校へ直送
		                    <?php } ?>
						</td>
                    </tr>
	                <tr>
	                    <th class="th_note">別寸備考：</th>
	                    <td colspan="4" class="td_note"><?= h($value->orderdetail['EoNotes']) ?></td>
	                </tr>








                <?php endforeach; ?>
        </tbody>
    </table>
    <div class="header_info">
	    <?= CONTACT['NAME'] ?>
    </div>
</section>
