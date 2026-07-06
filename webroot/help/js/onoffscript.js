function smartRollover() {
	if(document.getElementsByTagName) {
		var images = document.getElementsByTagName("img");

		for(var i=0; i < images.length; i++) {
			if(images[i].getAttribute("src").match("_off."))
			{
				images[i].onmouseover = function() {
					this.setAttribute("src", this.getAttribute("src").replace("_off.", "_on."));
				}
				images[i].onmouseout = function() {
					this.setAttribute("src", this.getAttribute("src").replace("_on.", "_off."));
				}
			}
		}
	}
}

if(window.addEventListener) {
	window.addEventListener("load", smartRollover, false);
}
else if(window.attachEvent) {
	window.attachEvent("onload", smartRollover);
}

$(function(){
	$('.listdiv04').hide();
$('.spbtn').click(function() {
	if($(this).next('.listdiv04').is(':visible')) {
		$(this).next('.listdiv04').slideUp(300);
	} else {
		$(this).next('.listdiv04').slideDown(300).siblings('.listdiv04').slideUp(300);
	}
	});
});

$(document).click(function(event) {
	if (!$.contains($('.spmenu')[0], event.target)) {
		$('.listdiv04').slideUp(300);
	}
});

		$(function(){
			$("dd").hide()
			$("body").append("<div id='glayLayer'></div><div id='overLayer'></div>");
			
			$("#glayLayer").click(function(){
				$(this).hide();
				$("#overLayer").hide();
			});
			
			$("dt").click(function(){
				$("#glayLayer").show();
				$("#overLayer").fadeIn(300).html("<img src='images/close.png' class='close'>"+$("+dd",this).html()).css({
					"margin-top":"-"+$("#overLayer").height()/2+"px" , 

					"font-size":"16px" ,
					"padding":"10px" ,
					"line-height":"25px"
				});
				
				$("#overLayer img.close").click(function(){
					$("#glayLayer").hide();
					$("#overLayer").hide();
				});
				return false;
			});
			
		});