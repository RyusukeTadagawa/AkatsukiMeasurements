<section id="contents">
    <div class="calender_search">
        <?php $this->Form->setTemplates(['inputContainer' => '{{content}}', 'dateWidget' => '予約日検索<br>{{year}}年 {{month}}月 {{day}}日 〜']); ?>
        <?= $this->Form->create() ?>
        <?php
        //検索あり
        if ($session->read('Student.search')) { 
            echo $this->Form->control('date',[
                'label' => false,
                'type' => 'date',
                'monthNames' => false,
                'default' => $session->read('Student.search')
            ]);
        //遷移元セッション保持
        } else if ($session->read('Student.MeasDate')) {
            echo $this->Form->control('date',[
                'label' => false,
                'type' => 'date',
                'monthNames' => false,
                'default' => $session->read('Student.MeasDate')
            ]);
        //通常
        } else {
            echo $this->Form->control('date',[
                'label' => false,
                'type' => 'date',
                'monthNames' => false
            ]);
        }
        ?>
        <?= $this->Form->button('検索') ?>
        <?= $this->Flash->render('date') ?>
        <span class="">※グレー背景の日程は学校から指定された方のみになります。</span>
    </div><br>

    <table class="calender">
        <thead>
            <tr>
                <th class="time"></th>
<?php 
//採寸日ループ ここから/////////////////////////////////////////////////////////////////////////////////////////////////////////
				for ( $i=1; $i<=7; $i++ ){
                	if (isset( ${"date{$i}"} )){
                		$date    = ${"date{$i}"};									// 月/日/年(西暦下2桁)
                		$date_md = date('m/d', strtotime(h($date)))."<br>";			// 月/日
                		$dayWeek = "(".$week[date('w', strtotime(h($date)))].")";	// 曜日

	        			if (date('w', strtotime(h($date))) == 6) {
	                    	echo '<th class="blue">'.$date_md.$dayWeek.'</th>';
	                	} else if (date('w', strtotime(h($date))) == 0) {
	                        echo '<th class="red">'.$date_md.$dayWeek.'</th>';
	                    } else if (${"date{$i}FLG"} == true) {
	                        echo '<th class="gray">'.$date_md.$dayWeek.'</th>';
	                    } else {
	                        echo '<th class="date">'.$date_md.$dayWeek.'</th>';
	                    }
	        		} else {
	        			echo '<th class="date"></th>';
	        		}
        		}
//採寸日ループ ここまで/////////////////////////////////////////////////////////////////////////////////////////////////////////
?>
        </tr>
            <tr>
                <th colspan="8" class="head">
                    <?php
                    if ($this->Paginator->hasPrev()){
                    	//前へ
                        echo $this->Paginator->prev('<前');
                    } 
                    
                    //if ($current_school->EcFlg == COMMON_FLG['TRUE']){
                    //	//佐藤栄学園
                        echo "※現在の予約人数の表記になります。";
                    //} else {
                    //	//スクールスター
                    //    echo "※現在の予約可能枠数の表記になります。";
                    //} 
                    
                    if ($this->Paginator->hasNext()){
                    	//次へ
                        echo $this->Paginator->next('次>');
                    }
                    ?>
                </th>
            </tr>
        </thead>

<?php 
///////////////////////////////////////////////////////////////////////////////////////////////////////////
            $ReseveType = $this->request->getQuery('ReseveType');
            
//        if ($current_school->EcFlg == COMMON_FLG['FALSE']){
            echo '<tbody>';
            if ($startTime != null){
                $time = $startTime->TimeFrame_ST_format;
                $endTime = date('H:i', strtotime($endTime->TimeFrame_ST_format));
            } else {
                $time = null;
            }
            $row = 0;
            $day1row = 0; 
            $day2row = 0; 
            $day3row = 0; 
            $day4row = 0; 
            $day5row = 0; 
            $day6row = 0; 
            $day7row = 0;
            for ( $time = $time; $time <= $endTime; $time = date('H:i', strtotime($time.'+15minute')) ){
                echo '<tr>';
                if ($row == 0 || $row == 4){

					// 開始時間に3600秒足してその枠の終了時間として使用する
					$time_ed = date('H:i', strtotime($time) + 3600);
                    echo '<td class="time" rowspan="4">'.$time.'～' .$time_ed .'</td>';

                    $row=0;
                    $row++;
                } else {
                    $row++;
                }
                
//予約日付のループ開始
                for ( $num=1; $num<=7; $num++ ){
					if (isset( ${"date{$num}"} )){
						$date    = ${"date{$num}"};
						$dateFlg = ${"date{$num}FLG"};
                
                    	$i = 0;
                    	$rsv = 0;
                    	
                    	foreach ($measures as $measure):
                            // 予約枠種類が共用の場合
                            if ($ReseveType == 0)
                            {
                                $reservnumber = $measure->Reservnumber;
                            }
                            // 予約枠種類が男女別の場合
                            else if ($ReseveType == 1)
                            {
                                // 男子の場合
                                if ($this->request->getQuery('Sex') == 1)
                                {
                                    $reservnumber = $measure->ReservNumberMale;
                                }
                                // 女子の場合
                                else
                                {
                                    $reservnumber = $measure->ReservNumberFemale;
                                }
                            }

	                        $date_ST = date('Y-m-d H:i', strtotime($measure->TimeFrame_ST));
	                    	$date_ED = date('Y-m-d H:i', strtotime($measure->TimeFrame_ED) - 900);
                        	
                        	$link = ['action' => 'planDateSave',
                                      '?' => ['SchCode' => $this->request->getQuery('SchCode'),
                                              'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                                              'TransferFLG' => $this->request->getQuery('TransferFLG')]];
                            $link_A = array_merge( $link, array( 'TimeFrame_ST' => h($measure->TimeFrame_ST),
                                              						'AtndTime' => h($measure->schoolopen->AtndTime)) );
                    		$class = ['class' => 'adef'];
                        	
                        	if (count($measuresArray) -1 == $i){
                            	if ($measure->PlanDate == $date){
                                	if (date_format($measure->TimeFrame_ST, 'H:i') == $time){
                                    	$Reservnumber = $reservnumber;
                                    	if (isset($measure->student->MeasDate)){
                                        	$rsv++;
                                        	if ($dateFlg == true){
												if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                                	echo '<td class="gray" rowspan="4">×</td>';
                                            	} else {
                                                	echo '<td class="gray" rowspan="4">'.$this->Html->link($rsv, $link_A, $class).'</td>';
                                            	}
                                        	} else {
												if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                                	echo '<td class="date" rowspan="4">×</td>';
                                            	} else {
                                                	echo '<td class="date" rowspan="4">'.$this->Html->link($rsv, $link_A, $class).'</td>';
                                            	}
                                        	}
                                        	${"day{$num}row"}=0;
                                        	${"day{$num}row"}++;
                                        	break;
                                    	} else {
                                        	if ($dateFlg == true){
												if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                                	echo '<td class="gray" rowspan="4">×</td>';
                                            	} else {
                                                	echo '<td class="gray" rowspan="4">'.$this->Html->link($rsv, $link_A, $class).'</td>';
                                            	}
                                        	} else {
												if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
													echo '<td class="date" rowspan="4">×</td>';
                                            	} else {
                                                	echo '<td class="date" rowspan="4">'.$this->Html->link($rsv, $link_A, $class).'</td>';
                                           		}
                                        	}
                                        	${"day{$num}row"}=0;
                                       		${"day{$num}row"}++;
                                        	break;
                                    	}
                                	} else {
                                    	if ($rsv > 0){
                                        	if ($dateFlg == true){
												if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                                	echo '<td class="gray" rowspan="4">×</td>';
                                            	} else {
                                                	echo '<td  class="date" rowspan="4">'
                                             		 .$this->Html->link($rsv,
                                             			array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
                                                    					 		  'AtndTime' => h($AtndTime))),$class).'</td>';
                                            	}
                                        	} else {
												if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                                	echo '<td class="date" rowspan="4">×</td>';
                                            	} else {
                                                	echo '<td  class="date" rowspan="4">'
                                             		 .$this->Html->link($rsv,
                                             			array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
                                                    					 		  'AtndTime' => h($AtndTime))),$class).'</td>';
                                            	}
                                        	}
                                        	${"day{$num}row"}=0;
                                        	${"day{$num}row"}++;
                                    	} else {
                                        	if (${"day{$num}row"} == 0 || ${"day{$num}row"} == 4){
                                            	echo '<td class="none"></td>';
                                        	} else {
                                            	${"day{$num}row"}++;
                                        	}
                                    	}
                                	}
                            	} else {
                                	if ($rsv > 0){
                                    	if ($dateFlg == true){
											if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                                echo '<td class="gray" rowspan="4">×</td>';
                                            } else {
                                                echo '<td  class="date" rowspan="4">'
                                             		 .$this->Html->link($rsv,
                                             			array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
                                                    					 		  'AtndTime' => h($AtndTime))),$class).'</td>';
                                            }
                                    	} else {
											if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                                echo '<td class="date" rowspan="4">×</td>';
                                            } else {
                                                echo '<td  class="date" rowspan="4">'
                                             		 .$this->Html->link($rsv,
                                             			array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
                                                    					 		  'AtndTime' => h($AtndTime))),$class).'</td>';
                                            }
                                    	}
                                    	${"day{$num}row"}=0;
                                    	${"day{$num}row"}++;
                                	} else {
                                    	if (${"day{$num}row"} == 0 || ${"day{$num}row"} == 4){
                                        	echo '<td class="none"></td>';
                                    	} else {
                                        	${"day{$num}row"}++;
                                    	}
                                	}
                            	}
                        	} else {
                             	if ($measure->PlanDate == $date){
                                	if (date_format($measure->TimeFrame_ST, 'H:i') == $time){
                                    	$Reservnumber = $reservnumber;
                                    	$TimeFrame_ST = $measure->TimeFrame_ST;
                                    	$AtndTime = $measure->schoolopen->AtndTime;
                                    	if (isset($measure->student->MeasDate)){
                                        	$rsv++;
                                    	} else {
                                        	if ($dateFlg == true){
												if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                                	echo '<td class="gray" rowspan="4">×</td>';
                                            	} else {
                                                	echo '<td class="gray" rowspan="4">'.$this->Html->link($reservnumber, $link_A, $class).'</td>';
                                            	}
                                        	} else {
												if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                                	echo '<td class="date" rowspan="4">×</td>';
                                            	} else {
                                                	//echo '<td class="date" rowspan="4">'.$this->Html->link($reservnumber, $link_A, $class).'</td>';
                                                	echo '<td class="date" rowspan="4">'.$this->Html->link(0, $link_A, $class).'</td>';
                                            	}
                                        	}
                                        	${"day{$num}row"}=0;
                                        	${"day{$num}row"}++;
                                    		break;
                                		}
                            		}
                        		}
                        	}
                    		$i++;
                    	endforeach;
                	} else {
                    	echo '<td  class="none"></td>';
                	}
                }
//予約日付のループ終了
            echo '</tr>';
            }
        echo '</tbody>';
//		}
///////////////////////////////////////////////////////////////////////////////////////////////////////////

//スクールスター ここから/////////////////////////////////////////////////////////////////////////////////////////////////////////
/*
if ($current_school->EcFlg == COMMON_FLG['FALSE']){
    echo '<tbody>';
    if ($startTime != null){
        $time = $startTime->TimeFrame_ST_format;
        $endTime = date('H:i', strtotime($endTime->TimeFrame_ST_format));
    } else {
        $time = null;
    }
    $row = 0;
    $day1row = 0; $day2row = 0; $day3row = 0; $day4row = 0; $day5row = 0; $day6row = 0; $day7row = 0;
    for ( $time = $time; $time <= $endTime; $time = date('H:i', strtotime($time.'+15minute')) ){
        echo '<tr>';
        if ($row == 0 || $row == 4){

            // 開始時間に3600秒足してその枠の終了時間として使用する
            $time_ed = date('H:i', strtotime($time) + 3600);
            echo '<td class="time" rowspan="4">'.$time.'～' .$time_ed .'</td>';

            $row=0;
            $row++;
        } else {
            $row++;
        }
        
//予約日付のループ開始
        for ( $num=1; $num<=7; $num++ ){
            if (isset( ${"date{$num}"} )){
                $date    = ${"date{$num}"};
                $dateFlg = ${"date{$num}FLG"};
        
                $i = 0;
                $rsv = 0;
                
                foreach ($measures as $measure):
                    $date_ST = date('Y-m-d H:i', strtotime($measure->TimeFrame_ST));
                    $date_ED = date('Y-m-d H:i', strtotime($measure->TimeFrame_ED) - 900);
                    
                    $link = ['action' => 'planDateSave',
                              '?' => ['SchCode' => $this->request->getQuery('SchCode'),
                                      'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                                      'TransferFLG' => $this->request->getQuery('TransferFLG')]];
                    $link_A = array_merge( $link, array( 'TimeFrame_ST' => h($measure->TimeFrame_ST),
                                                              'AtndTime' => h($measure->schoolopen->AtndTime)) );
                    $class = ['class' => 'adef'];
                    
                    if (count($measuresArray) -1 == $i){
                        if ($measure->PlanDate == $date){
                            if (date_format($measure->TimeFrame_ST, 'H:i') == $time){
                                $Reservnumber = $reservnumber;
                                if (isset($measure->student->MeasDate)){
                                    $rsv++;
                                    if ($dateFlg == true){
                                        if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                            echo '<td class="gray" rowspan="4">×</td>';
                                        } else {
                                            echo '<td class="gray" rowspan="4">'.$this->Html->link($Reservnumber-$rsv, $link_A, $class).'</td>';
                                        }
                                    } else {
                                        if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                            echo '<td class="date" rowspan="4">×</td>';
                                        } else {
                                            echo '<td class="date" rowspan="4">'.$this->Html->link($Reservnumber-$rsv, $link_A, $class).'</td>';
                                        }
                                    }
                                    ${"day{$num}row"}=0;
                                    ${"day{$num}row"}++;
                                    break;
                                } else {
                                    if ($dateFlg == true){
                                        if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                            echo '<td class="gray" rowspan="4">×</td>';
                                        } else {
                                            echo '<td class="gray" rowspan="4">'.$this->Html->link($Reservnumber-$rsv, $link_A, $class).'</td>';
                                        }
                                    } else {
                                        if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                            echo '<td class="date" rowspan="4">×</td>';
                                        } else {
                                            echo '<td class="date" rowspan="4">'.$this->Html->link($Reservnumber-$rsv, $link_A, $class).'</td>';
                                           }
                                    }
                                    ${"day{$num}row"}=0;
                                       ${"day{$num}row"}++;
                                    break;
                                }
                            } else {
                                if ($rsv > 0){
                                    if ($dateFlg == true){
                                        if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                            echo '<td class="gray" rowspan="4">×</td>';
                                        } else {
                                            echo '<td  class="date" rowspan="4">'
                                              .$this->Html->link($Reservnumber-$rsv,
                                                 array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
                                                                           'AtndTime' => h($AtndTime))),$class).'</td>';
                                        }
                                    } else {
                                        if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                            echo '<td class="date" rowspan="4">×</td>';
                                        } else {
                                            echo '<td  class="date" rowspan="4">'
                                              .$this->Html->link($Reservnumber-$rsv,
                                                 array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
                                                                           'AtndTime' => h($AtndTime))),$class).'</td>';
                                        }
                                    }
                                    ${"day{$num}row"}=0;
                                    ${"day{$num}row"}++;
                                } else {
                                    if (${"day{$num}row"} == 0 || ${"day{$num}row"} == 4){
                                        echo '<td class="none"></td>';
                                    } else {
                                        ${"day{$num}row"}++;
                                    }
                                }
                            }
                        } else {
                            if ($rsv > 0){
                                if ($dateFlg == true){
                                    if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                        echo '<td class="gray" rowspan="4">×</td>';
                                    } else {
                                        echo '<td  class="date" rowspan="4">'
                                              .$this->Html->link($Reservnumber-$rsv,
                                                 array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
                                                                           'AtndTime' => h($AtndTime))),$class).'</td>';
                                    }
                                } else {
                                    if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                        echo '<td class="date" rowspan="4">×</td>';
                                    } else {
                                        echo '<td  class="date" rowspan="4">'
                                              .$this->Html->link($Reservnumber-$rsv,
                                                 array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
                                                                           'AtndTime' => h($AtndTime))),$class).'</td>';
                                    }
                                }
                                ${"day{$num}row"}=0;
                                ${"day{$num}row"}++;
                            } else {
                                if (${"day{$num}row"} == 0 || ${"day{$num}row"} == 4){
                                    echo '<td class="none"></td>';
                                } else {
                                    ${"day{$num}row"}++;
                                }
                            }
                        }
                    } else {
                         if ($measure->PlanDate == $date){
                            if (date_format($measure->TimeFrame_ST, 'H:i') == $time){
                                $Reservnumber = $reservnumber;
                                $TimeFrame_ST = $measure->TimeFrame_ST;
                                $AtndTime = $measure->schoolopen->AtndTime;
                                if (isset($measure->student->MeasDate)){
                                    $rsv++;
                                } else {
                                    if ($dateFlg == true){
                                        if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                            echo '<td class="gray" rowspan="4">×</td>';
                                        } else {
                                            echo '<td class="gray" rowspan="4">'.$this->Html->link($reservnumber, $link_A, $class).'</td>';
                                        }
                                    } else {
                                        if ($Reservnumber == $rsv || $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                            echo '<td class="date" rowspan="4">×</td>';
                                        } else {
                                            echo '<td class="date" rowspan="4">'.$this->Html->link($reservnumber, $link_A, $class).'</td>';
                                        }
                                    }
                                    ${"day{$num}row"}=0;
                                    ${"day{$num}row"}++;
                                    break;
                                }
                            }
                        }
                    }
                    $i++;
                endforeach;
            } else {
                echo '<td  class="none"></td>';
            }
        }
//予約日付のループ終了
    echo '</tr>';
    }
echo '</tbody>';
}
/
//スクールスター ここまで/////////////////////////////////////////////////////////////////////////////////////////////////////////

//佐藤栄学園 ここから/////////////////////////////////////////////////////////////////////////////////////////////////////////
/*
        if ($current_school->EcFlg == COMMON_FLG['TRUE']){
            echo '<tbody>';
            if ($startTime != null){
                $time = $startTime->TimeFrame_ST_format;
                $endTime = date('H:i', strtotime($endTime->TimeFrame_ST_format));
            } else {
                $time = null;
            }
            $row = 0;
            $day1row = 0; $day2row = 0; $day3row = 0; $day4row = 0; $day5row = 0; $day6row = 0; $day7row = 0;
            for ( $time = $time; $time <= $endTime; $time = date('H:i', strtotime($time.'+15minute')) ){
                echo '<tr>';
                if ($row == 0 || $row == 4){

					// 開始時間に3600秒足してその枠の終了時間として使用する
					$time_ed = date('H:i', strtotime($time) + 3600);

                    echo '<td class="time" rowspan="4">'.$time.'～' .$time_ed .'</td>';
                    $row=0;
                    $row++;
                } else {
                    $row++;
                }
                
                for ( $num=1; $num<=7; $num++ ){
					if (isset(${"date{$num}"})){
						$date    = ${"date{$num}"};
						$dateFlg = ${"date{$num}FLG"};
                
                    	$i = 0;
                    	$rsv = 0;
                    	
                    	foreach ($measures as $measure):
                    		
	                        $date_ST = date('Y-m-d H:i', strtotime($measure->TimeFrame_ST));
	                    	$date_ED = date('Y-m-d H:i', strtotime($measure->TimeFrame_ED));
                        	
                        	$link = ['action' => 'planDateSave',
                                      '?' => ['SchCode' => $this->request->getQuery('SchCode'),
                                              'UpperGradeFLG' => $this->request->getQuery('UpperGradeFLG'),
                                              'TransferFLG' => $this->request->getQuery('TransferFLG')]];
                            $link_A = array_merge( $link, array( 'TimeFrame_ST' => h($measure->TimeFrame_ST),
                                              						'AtndTime' => h($measure->schoolopen->AtndTime)) );
                    		$class = ['class' => 'adef'];
                        	
                        	if (count($measuresArray) -1 == $i){
                            	if ($measure->PlanDate == $date){
                                	if (date_format($measure->TimeFrame_ST, 'H:i') == $time){
                                    	if (isset($measure->student->MeasDate)){
	                                        $rsv++;
	                                        if ($dateFlg == true && date('Y-m-d H:i:s', strtotime($measure->TimeFrame_ST)) > date('Y-m-d H:i:s')){
	                                            echo '<td class="gray" rowspan="4">'.$this->Html->link($rsv, $link_A, $class).'</td>';
											} else if ($dateFlg == true && $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
	                                            echo '<td class="gray" rowspan="4">'.$rsv.'</td>';
											} else if ($date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
	                                            echo '<td class="date" rowspan="4">'.$rsv.'</td>';
	                                        } else {
	                                            echo '<td class="date" rowspan="4">'.$this->Html->link($rsv, $link_A, $class).'</td>';
	                                        }
	                                        ${"day{$num}row"}=0;
	                                        ${"day{$num}row"}++;
	                                        break;
                                    	} else {
	                                        if ($dateFlg == true && date('Y-m-d H:i:s', strtotime($measure->TimeFrame_ST)) > date('Y-m-d H:i:s')){
	                                            echo '<td class="gray" rowspan="4">'.$this->Html->link(0, $link_A, $class).'</td>';
											} else if ($dateFlg == true && $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
	                                            echo '<td class="gray" rowspan="4">0</td>';
											} else if ($date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
	                                            echo '<td class="date" rowspan="4">0</td>';
	                                        } else {
	                                            echo '<td class="date" rowspan="4">'.$this->Html->link(0, $link_A, $class).'</td>';
	                                        }
	                                        ${"day{$num}row"}=0;
	                                        ${"day{$num}row"}++;
	                                        break;
	                                    }
                                	} else {
                                    	if ($rsv > 0){
	                                    	if ($dateFlg == true && date('Y-m-d H:i:s', strtotime($measure->TimeFrame_ST)) > date('Y-m-d H:i:s')){
	                                        	echo '<td class="gray" rowspan="4">'
	                                            	 .$this->Html->link($rsv, 
	                                             		array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
	                                                    						  'AtndTime' => h($AtndTime))),$class).'</td>';
											} else if ($dateFlg == true && $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){ 
	                                    		echo '<td class="gray" rowspan="4">'.$rsv.'</td>';
											} else if ($date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
	                                    		echo '<td class="date" rowspan="4">'.$rsv.'</td>';
	                                    	} else {
	                                        	echo '<td class="date" rowspan="4">'
	                                            	 .$this->Html->link($rsv, 
	                                             		array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
	                                                    						  'AtndTime' => h($AtndTime))),$class).'</td>';
	                                    	}
                                        	${"day{$num}row"}=0;
                                        	${"day{$num}row"}++;
                                    	} else {
                                        	if (${"day{$num}row"} == 0 || ${"day{$num}row"} == 4) {
                                            	echo '<td class="none"></td>';
                                        	} else {
                                            	${"day{$num}row"}++;
                                        	}
                                    	}
                                	}
                            	} else {
                                	if ($rsv > 0){
                                    	if ($dateFlg == true && date('Y-m-d H:i:s', strtotime($measure->TimeFrame_ST)) > date('Y-m-d H:i:s')) {
                                        	echo '<td class="gray" rowspan="4">'
                                            	 .$this->Html->link($rsv,
                                             		array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
                                                    						  'AtndTime' => h($AtndTime))), $class).'</td>';
										} else if ($dateFlg == true && $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                        	echo '<td class="gray" rowspan="4">'.$rsv.'</td>';
										} else if ($date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
                                        	echo '<td class="date" rowspan="4">'.$rsv.'</td>';
                                    	} else {
                                        	echo '<td  class="date" rowspan="4">'
                                            	 .$this->Html->link($rsv,
                                             		array_merge( $link, array('TimeFrame_ST' => h($TimeFrame_ST),
                                                    						  'AtndTime' => h($AtndTime))),$class).'</td>';
                                    	}
                                    	${"day{$num}row"}=0;
                                    	${"day{$num}row"}++;
                                	} else {
                                    	if (${"day{$num}row"} == 0 || ${"day{$num}row"} == 4){
                                        	echo '<td class="none"></td>';
                                    	} else {
                                        	${"day{$num}row"}++;
                                    	}
                                	}
                            	}
                        	} else {
                            	 if ($measure->PlanDate == $date){
                                 	if (date_format($measure->TimeFrame_ST, 'H:i') == $time){
	                                    $TimeFrame_ST = $measure->TimeFrame_ST;
	                                    $AtndTime = $measure->schoolopen->AtndTime;
	                                    if (isset($measure->student->MeasDate)){
	                                        $rsv++;
	                                    } else {
	                                        if ($dateFlg == true && date('Y-m-d H:i:s', strtotime($measure->TimeFrame_ST)) > date('Y-m-d H:i:s')){
	                                            echo '<td class="gray" rowspan="4">'.$this->Html->link(0, $link_A, $class).'</td>';
											} else if ($dateFlg == true && $date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
	                                            echo '<td class="gray" rowspan="4">0</td>';
											} else if ($date_ST < date('Y-m-d H:i') && $date_ED < date('Y-m-d H:i')){
	                                            echo '<td class="date" rowspan="4">0</td>';
	                                        } else {
	                                            echo '<td class="date" rowspan="4">'.$this->Html->link(0, $link_A, $class).'</td>';
	                                        }
	                                        ${"day{$num}row"}=0;
	                                        ${"day{$num}row"}++;
	                                        break;
	                                    }
                                	}
                            	}
                        	}
                    		$i++;
                    	endforeach;
                	} else {
                    	echo '<td  class="none"></td>';
                	}
            	}
            	echo '</tr>';
            }
        	echo '</tbody>';
        }
*/
//佐藤栄学園 ここまで/////////////////////////////////////////////////////////////////////////////////////////////////////////
    echo '</table>';
?>

    <div class="form_button">
        <?php
        // 戻るボタン
        echo $this->Form->button('戻る', [
            'name' => 'backBtn',
            'id' => 'backBtn',
            'value' => 1
        ]);

        // フォーム終了
        echo $this->Form->end(); ?>
    </div>

    <div class="header_info">
        <!--<?php $CONTACT = ($current_school->EcFlg == COMMON_FLG['TRUE']) ? CONTACT['NAME'] : CONTACT['SCHOOLSTAR_NAME'] ?>-->
        <?php $CONTACT = '' ?>
        <?= $CONTACT ?>
    </div>
</section>
