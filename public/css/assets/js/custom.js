$(document).ready(function () {

	// WOW JS
	new WOW().init();

	// scroll function for header background on scroll //
	$(window).scroll(function () {
		var scroll = $(window).scrollTop();
		//>=, not <=
		if (scroll > 0) {
			//clearHeader, not clearheader - caps H
			$("body").addClass("scrolled");
		} else {
			$("body").removeClass("scrolled");
		}
	});

	// Hamburger Click
	$('.hamburger').click(function () {
		$('#btlr-web-header').toggleClass('menu-btn-clicked');
		$('body').toggleClass('overflow-hidden');
	})

	// Toggle State
	$('.category-item .add-service-btn').click(function () {
		$(this).parents('.category-item').addClass('active');
	})
	$('.category-item .remove-service-btn').click(function () {
		$(this).parents('.category-item').removeClass('active');
	})

	$('.simple-card .add-service-btn').click(function () {
		$(this).parents('.simple-card').addClass('active');
	})
	$('.simple-card .remove-service-btn').click(function () {
		$(this).parents('.simple-card').removeClass('active');
	})

	$('.user-card').click(function () {
		$(this).toggleClass('active');
	})

	// Scrollspy on step 1
	function updateActiveButton() {
		var scrollPos = $(window).scrollTop();
		var btlrWebHeaderHeight = $(".btlr-web-header").outerHeight();
		var categoryBtnsBoxHeight = $(".category-btns-box").outerHeight();
		var offsetThreshold = btlrWebHeaderHeight + categoryBtnsBoxHeight; // Dynamic Offset

		$(".single-btn").each(function () {
			var sectionID = $(this).attr("href"); // Get section ID from href

			if (sectionID.startsWith("#") && $(sectionID).length) {
				console.log('Entering section check');
				var sectionOffset = $(sectionID).offset().top - offsetThreshold; // Adjusted Offset
				var sectionHeight = $(sectionID).outerHeight();

				if (scrollPos >= sectionOffset && scrollPos < sectionOffset + sectionHeight) {
					$(".single-btn").removeClass("active"); // Remove active from all
					$(this).addClass("active"); // Add active to the correct one
				}
			}
		});
	}

	// Run function on scroll
	$(window).on("scroll", function () {
		updateActiveButton();
	});

	// Run function on page load (handles refresh scenario)
	updateActiveButton();




	// Bootstrap Tooltip
	var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
	var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
		return new bootstrap.Tooltip(tooltipTriggerEl)
	})

	$('.salon-and-spa-services-slider, .general-cleaning-services-slider, .handyman-and-maintinance-services-slider').slick({
		infinite: true,
		slidesToShow: 4,
		slidesToScroll: 1,
		arrows: true,
		dots: true,
		autoplay: true,
		autoplaySpeed: 3000,
		speed: 1000,
		responsive: [
			{
				breakpoint: 1200,
				settings: {
					slidesToShow: 3,
				}
			},
			{
				breakpoint: 992,
				settings: {
					slidesToShow: 2,
				}
			},
			{
				breakpoint: 768,
				settings: {
					slidesToShow: 2,
					arrows: false,
				}
			},
			{
				breakpoint: 576,
				settings: {
					slidesToShow: 1,
					arrows: false,
					variableWidth: true,
					dots: false,
				}
			}
		]
	});

	$('.inline-calendar').slick({
		infinite: true,
		slidesToShow: 12,
		slidesToScroll: 12,
		arrows: true,
		dots: false,
		responsive: [
			{
				breakpoint: 1200,
				settings: {
					slidesToShow: 7,
					slidesToScroll: 7,
				}
			},
			{
				breakpoint: 480,
				settings: {
					slidesToShow: 6,
					slidesToScroll: 6
				}
			}
		]
	});

	// simple slider
	$('.simple-slider').slick({
		infinite: false,
		slidesToShow: 4,
		slidesToScroll: 1,
		arrows: false,
		dots: false,
		responsive: [
			{
				breakpoint: 1200,
				settings: {
					slidesToShow: 3,
				}
			},
			{
				breakpoint: 768,
				settings: {
					slidesToShow: 2,
				}
			},
			{
				breakpoint: 576,
				settings: {
					variableWidth: true,
					slidesToShow: 2,
				}
			}
		]
	});

	// Simple calendar
	var currentDate = new Date();
	function generateCalendar(d) {
		function monthDays(month, year) {
			var result = [];
			var days = new Date(year, month, 0).getDate();
			for (var i = 1; i <= days; i++) {
				result.push(i);
			}
			return result;
		}
		Date.prototype.monthDays = function () {
			var d = new Date(this.getFullYear(), this.getMonth() + 1, 0);
			return d.getDate();
		};
		var details = {
			// totalDays: monthDays(d.getMonth(), d.getFullYear()),
			totalDays: d.monthDays(),
			weekDays: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
			months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
		};
		var start = new Date(d.getFullYear(), d.getMonth()).getDay();
		var cal = [];
		var day = 1;
		for (var i = 0; i <= 6; i++) {
			cal.push(['<tr>']);
			for (var j = 0; j < 7; j++) {
				if (i === 0) {
					cal[i].push('<td>' + details.weekDays[j] + '</td>');
				} else if (day > details.totalDays) {
					cal[i].push('<td>&nbsp;</td>');
				} else {
					if (i === 1 && j < start) {
						cal[i].push('<td>&nbsp;</td>');
					} else {
						cal[i].push('<td class="day">' + day++ + '</td>');
					}
				}
			}
			cal[i].push('</tr>');
		}
		cal = cal.reduce(function (a, b) {
			return a.concat(b);
		}, []).join('');
		$('table.calendar-table').append(cal);
		$('#simple-calendar-month').text(details.months[d.getMonth()]);
		$('#simple-calendar-year').text(d.getFullYear());
		$('td.day').mouseover(function () {
			$(this).addClass('hover');
		}).mouseout(function () {
			$(this).removeClass('hover');
		});
	}
	$('#simple-calendar-left').click(function () {
		$('table.calendar-table').text('');
		if (currentDate.getMonth() === 0) {
			currentDate = new Date(currentDate.getFullYear() - 1, 11);
			generateCalendar(currentDate);
		} else {
			currentDate = new Date(currentDate.getFullYear(), currentDate.getMonth() - 1)
			generateCalendar(currentDate);
		}
	});
	$('#simple-calendar-right').click(function () {
		$('table.calendar-table').html('<tr></tr>');
		if (currentDate.getMonth() === 11) {
			currentDate = new Date(currentDate.getFullYear() + 1, 0);
			generateCalendar(currentDate);
		} else {
			currentDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1)
			generateCalendar(currentDate);
		}
	});
	generateCalendar(currentDate);


	// slick slider in BS modal
	$('#reschedule-bookings-modal').on('shown.bs.modal', function () {
		$('.inline-calendar').slick('setPosition');
		$('.simple-slider').slick('setPosition');
	});

	// Home banner search dropdown 1
	$(".banner-search-col.inner1").on("click", function (event) {
		event.stopPropagation(); // Prevents click from bubbling up
		$(".banner-search-dropdown.service-dropdown").toggle();
	});
	$(document).on("click", function () {
		$(".banner-search-dropdown.service-dropdown").hide();
	});
	$(".banner-search-dropdown.service-dropdown").on("click", function () {
		$(this).hide();
	});


	// Home banner search dropdown 2
	$(".banner-search-col.inner2").on("click", function (event) {
		event.stopPropagation(); // Prevents click from bubbling up
		$(".banner-search-dropdown.locations-dropdown").toggle();
	});
	$(document).on("click", function () {
		$(".banner-search-dropdown.locations-dropdown").hide();
	});
	$(".banner-search-dropdown.locations-dropdown").on("click", function () {
		$(this).hide();
	});


});


// OTP FIELDS
document.addEventListener("DOMContentLoaded", function () {
	function OTPInput() {
		const inputs = document.querySelectorAll('#otp > input');
		for (let i = 0; i < inputs.length; i++) {
			inputs[i].addEventListener('input', function () {
				if (this.value.length > 1) {
					this.value = this.value[0]; //    
				}
				if (this.value !== '' && i < inputs.length - 1) {
					inputs[i + 1].focus(); //   
				}
			});

			inputs[i].addEventListener('keydown', function (event) {
				if (event.key === 'Backspace') {
					this.value = '';
					if (i > 0) {
						inputs[i - 1].focus();
					}
				}
			});
		}
	}

	OTPInput();

	const validateBtn = document.getElementById('validateBtn');
	validateBtn.addEventListener('click', function () {
		let otp = '';
		document.querySelectorAll('#otp > input').forEach(input => otp += input.value);
		alert(`Entered OTP: ${otp}`);
	});
});