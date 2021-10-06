 jQuery(document).ready(function ($) {

    var lastId,
    topMenu = $("#top-navigation"),
    topMenuHeight = topMenu.outerHeight(),
	// All list items
	menuItems = topMenu.find("a"),
	// Anchors corresponding to menu items
	scrollItems = menuItems.map(function () {
		var href = $(this).attr("href");
		if(href.indexOf("#") === 0){
			var item = $($(this).attr("href"));
			if (item.length) {
				return item;
			}
		}
	});
	$(window).scroll(function () {
		//Display or hide scroll to top button
		var windowTop=$(this).scrollTop();
		if ($(this).scrollTop() > 100) {
			$('.scrollup').fadeIn();
		} else {
			$('.scrollup').fadeOut();
		}
		var topMenuFixed=70;
		var windowHeight=$(window).height();
		var documentHeight=$(document).height();
		//console.log($(this).scrollTop()+" "+windowHeight+" "+documentHeight+" "+(windowHeight+topMenuFixed));
		if ($(this).scrollTop() > topMenuFixed && documentHeight>(windowHeight+topMenuFixed)) {
			$('.navbar').addClass('navbar-fixed-top');
		}
		else {
			$('.navbar').removeClass('navbar-fixed-top');
		}
		var thumbnail = $(".thumbnail");
		$.each(thumbnail, function(ind, elm){
			if((windowTop+400) > $(this).offset().top){
				//alert(ind+": "+$(this).offset().top+": "+windowTop);
				$(this).addClass();
			}
			/*else {
				$('.thumbnail').removeClass('animated fadeInDown');
			}*/
		});
		//alert($(".thumbnail").offset().top);
		//var topThumbnail=$(".thumbnail").offset().top;
		/*if(windowTop>(topThumbnail+50)){
			thumbnail.addClass('animated fadeInDown');
		}
		else {
			$('.thumbnail').removeClass('animated fadeInDown');
		}*/

		// Get container scroll position
		var fromTop = $(this).scrollTop() + topMenuHeight + 10;

		// Get id of current scroll item
		var cur = scrollItems.map(function () {
			if ($(this).offset().top < fromTop)
				return this;
		});
	});
});
