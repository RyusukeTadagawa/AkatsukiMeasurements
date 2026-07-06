/* マイメニュー開閉 */
$(document).ready(function(){
	$(function(){
		$('.list').hide();
		$('.mypage').click(function() {
			if($(this).next('.list').is(':visible')) {
				$(this).next('.list').slideUp(300);
			} else {
				$(this).next('.list').slideDown(300).siblings('.list').slideUp(300);
			}
		});
	});
});

/* 入力値リセット */
$(function(){
    $('button.reset').click(function(){
        $('input[type="text"], textarea, input[type="radio"], input[type="checkbox"], input[type="password"], select').val("").removeAttr('checked').removeAttr('selected');
    })
});

/* 寮・お届け先表示制御 */
function change() {
    radio = document.getElementsByName('SendDiv')
    if (radio[1].checked) {
        document.getElementById('drm_frm').style.display = "none";
        document.getElementById('send_frm').style.display = "none";

        $('select[name="DrmCode"], input[name="SendZip1"],input[name="SendZip2"], select[name="Sendprefid"], input[name="SendCity"], input[name="SendAddr1"], input[name="SendAddr2"], input[name="SendSamakata"], input[name="SendTel1"], input[name="SendTel2"], input[name="SendTel3"]').val("")
    }
    else if (radio[2].checked) {
        document.getElementById('drm_frm').style.display = "block";
        document.getElementById('send_frm').style.display = "block";
    }
}

/* 採寸方法表示制御 */
function change_method() {
    radio = document.getElementsByName('MeasuringMethod')

    if (radio[1].checked) {
		$("#calendar_control").show();
        //$('input[name="AtndTime"]').val("")
    }
    else if (radio[2].checked) {
		$("#calendar_control").hide();
    }
}

// add 20220815 採寸予約枠を男女で分ける
function change_sex1() {
      document.imputform.AtndTime.value = "";
}
function change_sex2() {
      document.imputform.AtndTime.value = "";
      alert("性別変更する場合、再度採寸予約をしてください。");
}
// add 20220815 採寸予約枠を男女で分ける

/* 寮・お届け先表示制御(画面読み込み時) */
$(function () {
    window.addEventListener('DOMContentLoaded', function() {
        radio = document.getElementsByName('SendDiv')
        if (radio.length != 0) {
        if (radio[1].checked) {
            document.getElementById('drm_frm').style.display = "none";
            document.getElementById('send_frm').style.display = "none";

            $('select[name="DrmCode"], input[name="SendZip1"],input[name="SendZip2"], select[name="Sendprefid"], input[name="SendCity"], input[name="SendAddr1"], input[name="SendAddr2"], input[name="SendSamakata"], input[name="SendTel1"], input[name="SendTel2"], input[name="SendTel3"]').val("")
        }
        else if (radio[2].checked) {
            document.getElementById('drm_frm').style.display = "block";
            document.getElementById('send_frm').style.display = "block";
        }
        }
    })
});

/* 採寸方法表示制御(画面読み込み時) */
$(function () {
    window.addEventListener('DOMContentLoaded', function() {

        radio = document.getElementsByName('MeasuringMethod')
        if (radio.length != 0) {
	    if (radio[1].checked) {
			$("#calendar_control").show();
	    }
	    else if (radio[2].checked) {
			$("#calendar_control").hide();
	    }
        }
    })
});

/* お届け先表示制御 */
$(function () {
    $('select[name="DrmCode"]').change(function() {
        if ($('select[name="DrmCode"] option:selected').val() == "")
            $('#send_frm').css('display','block');
        else $('#send_frm').css('display','none');
            $('input[name="SendZip1"],input[name="SendZip2"], select[name="Sendprefid"], input[name="SendCity"], input[name="SendAddr1"], input[name="SendAddr2"], input[name="SendSamakata"], input[name="SendTel1"], input[name="SendTel2"], input[name="SendTel3"]').val("");
    });
});

/* お届け先表示制御(画面読み込み時) */
$(function () {
    window.addEventListener('DOMContentLoaded', function() {
        if ($('select[name="DrmCode"] option:selected').val() != "") {
            $('#send_frm').css('display','none');
            $('input[name="SendZip1"],input[name="SendZip2"], select[name="Sendprefid"], input[name="SendCity"], input[name="SendAddr1"], input[name="SendAddr2"], input[name="SendSamakata"], input[name="SendTel1"], input[name="SendTel2"], input[name="SendTel3"]').val("");
        }
    })
});

/* 郵便番号検索 */
$(function(){
    $('button.search').click(function(){
        var csrf = $('input[name=_csrfToken]').val();
        //Ajax設定
        $.ajax({
            type: "POST",
            url: "../students/zip_search",
            beforeSend: function(xhr){
                xhr.setRequestHeader('X-CSRF-Token', csrf);
            },
            data: {"zip" : $('input[name="Zip1"]').val()+"-"+$('input[name="Zip2"]').val()}
        //通信成功時
        }).success(function($postal) {
            //住所が存在しない場合
            if ($postal == '') {
                $('.zip_error').css('display','block');
                $('select[name="prefid"]').val("");
                $('input[name="City"]').val("");
                $('input[name="Addr1"]').val("");
            //住所が存在する場合
            } else {
                $('.zip_error').css('display','none');
                var postal = $postal.split(',');
                $('select[name="prefid"]').val(postal[0]);
                $('input[name="City"]').val(postal[1]);
                $('input[name="Addr1"]').val(postal[2]);
            }
        //通信失敗時時
        }).error(function(XMLHttpRequest, textStatus, errorThrown) {
            alert('error');
            console.log("XMLHttpRequest : " + XMLHttpRequest.status);
            console.log("textStatus     : " + textStatus);
            console.log("errorThrown    : " + errorThrown.message);
        });
    });
});

/* 届先郵便番号検索 */
$(function(){
    $('button.send_search').click(function(){
        var csrf = $('input[name=_csrfToken]').val();
        //Ajax設定
        $.ajax({
            type: "POST",
            url: "../students/zip_search",
            beforeSend: function(xhr){
                xhr.setRequestHeader('X-CSRF-Token', csrf);
            },
            data: {"zip" : $('input[name="SendZip1"]').val()+"-"+$('input[name="SendZip2"]').val()}
        //通信成功時
        }).success(function($postal) {
            //住所が存在しない場合
            if ($postal == '') {
                $('.sendzip_error').css('display','block');
                $('select[name="Sendprefid"]').val("");
                $('input[name="SendCity"]').val("");
                $('input[name="SendAddr1"]').val("");
            //住所が存在する場合
            } else {
                $('.sendzip_error').css('display','none');
                var postal = $postal.split(',');
                $('select[name="Sendprefid"]').val(postal[0]);
                $('input[name="SendCity"]').val(postal[1]);
                $('input[name="SendAddr1"]').val(postal[2]);
            }
        //通信失敗時時
        }).error(function(XMLHttpRequest, textStatus, errorThrown) {
            alert('error');
            console.log("XMLHttpRequest : " + XMLHttpRequest.status);
            console.log("textStatus     : " + textStatus);
            console.log("errorThrown    : " + errorThrown.message);
        });
    });
});

/* サイズ2検索 */
$(function(){
    $('select[name="MeasSize1"]').change(function(){
        var csrf = $('input[name=_csrfToken]').val();
        var param = location.search;
        //Ajax設定
        $.ajax({
            type: "POST",
            url: "../orders/size_check" + param,
            beforeSend: function(xhr){
                xhr.setRequestHeader('X-CSRF-Token', csrf);
            },
            data: {"MeasSize1" : $('select[name="MeasSize1"]').val()},
        //通信成功時
        }).success(function($selectMeasSize2) {
            $("select[name='MeasSize2'] option").remove();
            $.each($selectMeasSize2, function(key, value) {
//2021.03.05 OrdersControllerから返却する際に、array_valuesを付与して返却するように修正
// 元々key, value共にサイズ情報（ＳやＭ）が入っていたのが、keyに連番、valueにサイズ情報が入るようになったため、
// 以下の設定時にvalueを両方に設定するように修正
                $('select[name="MeasSize2"]').append('<option value="' + key.trim() + '">' + value.trim() + "</option>");
//                $('select[name="MeasSize2"]').append('<option value="' + value + '">' + value + "</option>");
            });
        //通信失敗時時
        }).error(function(XMLHttpRequest, textStatus, errorThrown) {
            alert('error');
            console.log("XMLHttpRequest : " + XMLHttpRequest.status);
            console.log("textStatus     : " + textStatus);
            console.log("errorThrown    : " + errorThrown.message);
        });
    });
});

/* サイズ2検索(サイズ違い項目) */
$(function(){
    $('select[name="MeasSize1_other"]').change(function(){
        var csrf = $('input[name=_csrfToken]').val();
        var param = location.search;
        //Ajax設定
        $.ajax({
            type: "POST",
            url: "../orders/size_check" + param,
            beforeSend: function(xhr){
                xhr.setRequestHeader('X-CSRF-Token', csrf);
            },
            data: {"MeasSize1" : $('select[name="MeasSize1_other"]').val()},
        //通信成功時
        }).success(function($selectMeasSize2) {
            $("select[name='MeasSize2_other'] option").remove();
            $.each($selectMeasSize2, function(key, value) {
//2021.03.05 OrdersControllerから返却する際に、array_valuesを付与して返却するように修正
// 元々key, value共にサイズ情報（ＳやＭ）が入っていたのが、keyに連番、valueにサイズ情報が入るようになったため、
// 以下の設定時にvalueを両方に設定するように修正
                $('select[name="MeasSize2_other"]').append('<option value="' + key.trim() + '">' + value.trim() + "</option>");
//                $('select[name="MeasSize2_other"]').append('<option value="' + value + '">' + value + "</option>");
            });
        //通信失敗時時
        }).error(function(XMLHttpRequest, textStatus, errorThrown) {
            alert('error');
            console.log("XMLHttpRequest : " + XMLHttpRequest.status);
            console.log("textStatus     : " + textStatus);
            console.log("errorThrown    : " + errorThrown.message);
        });
    });
});

/* 股下区分検索 */
$(function(){
    $('select[name="MeasSize1"]').change(function(){
        var csrf = $('input[name=_csrfToken]').val();
        var param = location.search;
        //Ajax設定
        $.ajax({
            type: "POST",
            url: "../orders/leg_check" + param,
            beforeSend: function(xhr){
                xhr.setRequestHeader('X-CSRF-Token', csrf);
            },
            data: {"MeasSize1" : $('select[name="MeasSize1"]').val()},
        //通信成功時
        }).success(function($MeasLeg) {
            if ($MeasLeg == 0 || $MeasLeg == null || $MeasLeg == "" || $('select[name="MeasSize1"] option:selected').val() == "EO") {
                $('#MeasLeg').css('display','none');
                $('input[name="MeasLeg"]').val("");
            } else {
                $('#MeasLeg').css('display','table-row');
            }
        //通信失敗時時
        }).error(function(XMLHttpRequest, textStatus, errorThrown) {
            alert('error');
            console.log("XMLHttpRequest : " + XMLHttpRequest.status);
            console.log("textStatus     : " + textStatus);
            console.log("errorThrown    : " + errorThrown.message);
        });
    });
});

/* 股下区分検索(サイズ違い項目) */
$(function(){
    $('select[name="MeasSize1_other"]').change(function(){
        var csrf = $('input[name=_csrfToken]').val();
        var param = location.search;
        //Ajax設定
        $.ajax({
            type: "POST",
            url: "../orders/leg_check" + param,
            beforeSend: function(xhr){
                xhr.setRequestHeader('X-CSRF-Token', csrf);
            },
            data: {"MeasSize1" : $('select[name="MeasSize1_other"]').val()},
        //通信成功時
        }).success(function($MeasLeg) {
            if ($MeasLeg == 0 || $MeasLeg == null || $MeasLeg == "" || $('select[name="MeasSize1_other"] option:selected').val() == "EO") {
                $('#MeasLeg_other').css('display','none');
                $('input[name="MeasLeg_other"]').val("");
            } else {
                $('#MeasLeg_other').css('display','table-row');
            }
        //通信失敗時時
        }).error(function(XMLHttpRequest, textStatus, errorThrown) {
            alert('error');
            console.log("XMLHttpRequest : " + XMLHttpRequest.status);
            console.log("textStatus     : " + textStatus);
            console.log("errorThrown    : " + errorThrown.message);
        });
    });
});

/* 別寸表示制御 */
$(function () {
    $('select[name="MeasSize1"]').change(function() {
        if ($('select[name="MeasSize1"] option:selected').val() == "EO")
            $('#EO').css('display','table-row');
        else $('#EO').css('display','none');
            $('#EO input').val("");
    });
});

/* 別寸表示制御(サイズ違い項目) */
$(function () {
    $('select[name="MeasSize1_other"]').change(function() {
        if ($('select[name="MeasSize1_other"] option:selected').val() == "EO")
            $('#EO_other').css('display','table-row');
        else $('#EO_other').css('display','none');
            $('#EO_other input').val("");
    });
});

/* サイズ違い追加ボタン */
$(function(){
    $('button.otherSizeButton').click(function(){
        $('#otherSize').css('display','table-row');
        $('#otherCnt').css('display','table-row');
    });
});

/* サイズ違い削除ボタン */
$(function(){
    $('button.otherSizeDelete').click(function(){
        $('select[name="MeasSize1_other"]').val("");
        $("select[name='MeasSize2_other'] option").remove();
        $('input[name="MeasLeg_other"]').val("");
        $('#otherSize').css('display','none');
        $('#otherCnt').css('display','none');
        $('#MeasLeg_other').css('display','none');
        $('#EO_other').css('display','none');
    });
});

/* EO選択時 サイズ2表示制御 */
$(function () {
    $('select[name="MeasSize1"]').change(function() {
        if ($('select[name="MeasSize1"] option:selected').val() == "EO") {
            $('#separated').css('display','none');
            $('#meassize2').css('display','none');
        } else {
            $('#separated').css('display','inline-block');
            $('#meassize2').css('display','inline-block');
        }
    });
});

/* EO選択時(サイズ違い商品) サイズ2表示制御 */
$(function () {
    $('select[name="MeasSize1_other"]').change(function() {
        if ($('select[name="MeasSize1_other"] option:selected').val() == "EO") {
            $('#separated-other').css('display','none');
            $('#meassize2-other').css('display','none');
        } else {
            $('#separated-other').css('display','inline-block');
            $('#meassize2-other').css('display','inline-block');
        }
    });
});

$(function () {
    window.addEventListener('DOMContentLoaded', function() {
        if ($('select[name="MeasSize1"] option:selected').val() == "EO") {
            $('#separated').css('display','none');
            $('#meassize2').css('display','none');
            $('#EO').css('display','table-row');
        } else {
            $('#separated').css('display','inline-block');
            $('#meassize2').css('display','inline-block');
            
//2019.09.25 NISHI
//障害No.101 サイズEO以外のエラー時に別寸項目が表示されないようにした。
            $('#EO').css('display','none');
//2019.09.25 NISHI
        }
    })
});

$(function () {
    window.addEventListener('DOMContentLoaded', function() {
        if ($('select[name="MeasSize1_other"] option:selected').val() == "EO") {
            $('#separated-other').css('display','none');
            $('#meassize2-other').css('display','none');
            $('#EO_other').css('display','table-row');
        } else {
            $('#separated-other').css('display','inline-block');
            $('#meassize2-other').css('display','inline-block');
//2019.09.25 NISHI
//障害No.101 サイズEO以外のエラー時に別寸項目が表示されないようにした。
            $('#EO_other').css('display','none');
//2019.09.25 NISHI
        }
    })
});

// ■ボタンダブルクリック回避
// 決定ボタン
$(function(){
    $('#submitBtn').click(function(){
        $(this).css('pointer-events','none');
    })
});
// 戻るボタン
$(function(){
    $('#backBtn').click(function(){
        $(this).css('pointer-events','none');
    })
});
// 受付ボタン
$(function(){
    $('#receptionBtn').click(function(){
        $(this).css('pointer-events','none');
    })
});
// 決済ボタン
$(function(){
    $('#settlementBtn').click(function(){
        $(this).css('pointer-events','none');
    })
});