	$('.slider').slick({
		autoplay: false,//自動スライド有無
		infinite: true,//スライドのループ有無
		slidesToShow: 5,//スライドを画面に5枚表示
		slidesToScroll: 5,//1回のスクロールで5枚の写真を移動
		prevArrow: '<div class="slick-prev"></div>',//矢印部分PreviewのHTMLを変更
		nextArrow: '<div class="slick-next"></div>',//矢印部分NextのHTMLを変更
		dots: true,//下部ドットナビゲーションの表示
		responsive: [
			{
			breakpoint: 769,//モニター横幅が769px以下の場合
			settings: {
				slidesToShow: 3,//スライドを画面に3枚表示
				slidesToScroll: 3,//1回のスクロールで3枚の写真を移動
			}
		}
	]
	});