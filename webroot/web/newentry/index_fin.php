<!doctype html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>オンライン＠購買部 / 会員登録(完了ページ)</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="img/common/favicon.ico">
<link rel="stylesheet" href="css/style.css?v=3.0.17">
<link rel="stylesheet" href="css/slick.css?v=3.0.17">
<link rel="stylesheet" href="css/default.css?v=3.0.17">
<!-- for original theme CSS -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script>window.jQuery || document.write('<script src="js/vendor/jquery-1.11.3.min.js?v=3.0.17"><\/script>')</script>


</head>
<body id="page_entry_complete" class="registration_page">
<div id="wrapper">
    <header id="header">
        <div class="container-fluid inner">
	        <p id="btn_menu"><a class="nav-trigger" href="#nav">Menu<span></span></a></p>
        </div>
    </header>

    <div id="contents" class="theme_main_only">
        <div class="container-fluid inner">
            <div id="main">
                <div id="main_middle">

				    <div id="complete_box" class="container-fluid">
				        <div id="deliveradd_input" class="row">
				            <div id="complete_box__body" class="col-sm-10 col-sm-offset-1">
				                <div id="complete_box__message" class="complete_message">
				                    <h2 class="heading01">会員登録ありがとうございます</h2>
				                    <p id="complete_box__attention">
				                        会員登録が完了いたしました。<br />
				                        ご入力いただいたメールアドレス宛てに、ご連絡が届いておりますので、<br />内容をご確認の上、ショッピングをお楽しみくださいませ。<br />
				                        今後ともご愛顧賜りますようよろしくお願い申し上げます。
				                    </p>
				                </div>
				                <div id="complete_box__footer" class="row no-padding">
				                    <div id="complete_box__button_menu" class="btn_group col-sm-offset-4 col-sm-4">
				                        <p id="complete_box__top_button">
				                            <a href="https://koubai.jgscorp.com/" class="btn btn-info btn-block" onclick="window_open()">トップページへ</a>
				                        </p>
				                    </div>
				                </div>
				            </div><!-- /.col -->
				        </div><!-- /.row -->
				    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="drawer" class="drawer sp">
    </div>

</div>

<div class="overlay"></div>

<script src="js/vendor/bootstrap.custom.min.js?v=3.0.17"></script>
<script src="js/vendor/slick.min.js?v=3.0.17"></script>
<script src="js/function.js?v=3.0.17"></script>
<script src="js/eccube.js?v=3.0.17"></script>
<script>

function window_open() {
    window.open("https://koubai.jgscorp.com/",'_parent');
}

$(function () {
    $('#drawer').append($('.drawer_block').clone(true).children());
    $.ajax({
        url: 'img/common/svg.html',
        type: 'GET',
        dataType: 'html',
    }).done(function(data){
        $('body').prepend(data);
    }).fail(function(data){
    });
});
</script>
</body>
</html>
