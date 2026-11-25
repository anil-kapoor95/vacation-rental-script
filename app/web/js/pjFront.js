(function (window, undefined){
	"use strict";
	
	pjQ.$.ajaxSetup({
		xhrFields: {
			withCredentials: true
		}
	});
	
	var document = window.document,
		validate = (pjQ.$.fn.validate !== undefined),
		datepicker = (pjQ.$.fn.datepicker !== undefined),
		dialog = (pjQ.$.fn.dialog !== undefined),
		spinner = (pjQ.$.fn.spinner !== undefined),
		routes = [
			{pattern: /^#!\/Properties$/, eventName: "loadProperties"},
			{pattern: /^#!\/Properties\/listing_search:(\d+)?\/date_from:([\d\-\.\/]+)?\/date_to:([\d\-\.\/]+)?\/location:(.*)?\/type_id:(\d+)?\/refid:(.*)?\/bedrooms_from:(\d+)?\/bedrooms_to:(\d+)?\/bathrooms_from:(\d+)?\/bathrooms_to:(\d+)?\/adults_from:(\d+)?\/adults_to:(\d+)?\/pjPage:(\d+)?$/, eventName: "loadProperties"},
			{pattern: /^#!\/Property\/id:(\d+)$/, eventName: "loadProperty"},
			{pattern: /^#!\/Property\/.*-(\d+)\.html$/, eventName: "loadProperty"},
			{pattern: /^#!\/Search$/, eventName: "loadSearch"},
			{pattern: /^#!\/Add$/, eventName: "loadAdd"},
			{pattern: /^#!\/Forgot$/, eventName: "loadForgot"},
		];
	
	function log() {
		if (window.console && window.console.log) {
			for (var x in arguments) {
				if (arguments.hasOwnProperty(x)) {
					window.console.log(arguments[x]);
				}
			}
		}
	}
	
	function assert() {
		if (window && window.console && window.console.assert) {
			window.console.assert.apply(window.console, arguments);
		}
	}
	
	function hashBang(value) {
		if (value !== undefined && value.match(/^#!\//) !== null) {
			if (window.location.hash == value) {
				return false;
			}
			window.location.hash = value;
			return true;
		}
		
		return false;
	}
	
	function onHashChange() {
		var i, iCnt, m;
		for (i = 0, iCnt = routes.length; i < iCnt; i++) {
			m = unescape(window.location.hash).match(routes[i].pattern);
			if (m !== null) {
				pjQ.$(window).trigger(routes[i].eventName, m.slice(1));
				break;
			}
		}
		if (m === null) {
			pjQ.$(window).trigger("loadProperties");
		}
	}
	
	pjQ.$(window).on("hashchange", function (e) {
    	onHashChange.call(null);
    });
	
	function VacationRental(opts) {
		if (!(this instanceof VacationRental)) {
			return new VacationRental(opts);
		}
				
		this.reset.call(this);
		this.date = opts.firstDate;
		this.init.call(this, opts);
		
		return this;
	}
	
	VacationRental.prototype = {
		reset: function () {
			this.$container = null;
			this.container = null;
			this.$reviewsContainer = null;			
			this.reviewsContainer = null;
			
			this.listing_id = null;
			
			this.listing_search = null;
			this.date_from = null;
			this.date_to = null;
			this.location = null;
			this.type_id = null;
			this.refid = null;
			this.bedrooms_from = null;
			this.bedrooms_to = null;
			this.bathrooms_from = null;
			this.bathrooms_to = null;
			this.adults_from = null;
			this.adults_to = null;
			this.pjPage = null;
			
			this.opts = {};
			
			return this;
		},
		disableButtons: function () {
			this.$container.find(".btn").attr("disabled", "disabled");
		},
		enableButtons: function () {
			this.$container.find(".btn").removeAttr("disabled");
		},
		
		init: function (opts) {
			var self = this;
			this.opts = opts;
			
			this.container = document.getElementById("pjVrContainer_" + this.opts.cid);
			this.$container = pjQ.$(this.container);
			
			this.$container.on("click.vr", ".pjVrSelectorLocale", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var locale = pjQ.$(this).data("id");
				self.opts.locale = locale;
				pjQ.$('.pjVrSelectorLocale').parent().removeClass('pjVrLanduageCurrent');
				pjQ.$(this).parent().addClass("pjVrLanduageCurrent")
				
				pjQ.$.get([self.opts.folder, "index.php?controller=pjFrontEnd&action=pjActionLocale", "&session_id=", self.opts.session_id].join(""), {
					"locale_id": locale
				}).done(function (data) {
					onHashChange.call(null);
				}).fail(function () {
					log("Deferred is rejected");
				});
				return false;
			}).on("click.vr", ".pjVrMenuItem", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var hash = pjQ.$(this).data("hash");
				hashBang('#!/' + hash);
				return false;
			}).on("focusin.vr", ".pjVrCalendarInput", function (e) {
				var minDate, maxDate,
					$this = pjQ.$(this),
					custom = {},
					o = {
						firstDay: $this.attr("data-fday"),
						dateFormat: $this.attr("data-dformat"),
						minDate: '0',
						dayNames: ($this.data("day")).split(","),
					    monthNames: ($this.data("months")).split(","),
					    monthNamesShort: ($this.data("shortmonths")).split(","),
					    dayNamesMin: ($this.data("daymin")).split(","),
						beforeShow: function(input, inst) {
							pjQ.$('#ui-datepicker-div').addClass("pjVrjQueryUI");
						},
						onClose: function (dateText){
							var $frm = pjQ.$('#frmVrBooking_' + self.opts.index);
							if($frm.length > 0)
							{
								if(pjQ.$(".pjVrCalendarInput[name='date_from']").val() != '' && pjQ.$(".pjVrCalendarInput[name='date_to']").val() != '')
								{
									pjQ.$("input[name='period']").valid();
								}
								pjQ.$.post(self.opts.folder + "index.php?controller=pjFrontPublic&action=pjActionGetPrice", $frm.serialize()).done(function(data) {
									pjQ.$('.pjVrPriceBox').html(data);
									var $reserved_msg = pjQ.$('#pjVrProperyReservedMsg');
									if($reserved_msg.length > 0)
									{
										$frm.find('.pjVrBtnPrimary').attr("disabled", true);
									}else{
										$frm.find('.pjVrBtnPrimary').removeAttr("disabled");
									}
								});
							}
						}
				};
				switch ($this.attr("name")) {
				case "date_from":
					if(pjQ.$(".pjVrCalendarInput[name='date_to']").val() != '')
					{
						maxDate = pjQ.$(".pjVrCalendarInput[name='date_to']").datepicker({
							firstDay: $this.attr("data-fday"),
							dateFormat: $this.attr("data-dformat")
						}).datepicker("getDate");
						pjQ.$(".pjVrCalendarInput[name='date_to']").datepicker("destroy").removeAttr("id");
						if (maxDate !== null) {
							custom.maxDate = maxDate;
						}
					}
					break;
				case "date_to":
					if(pjQ.$(".pjVrCalendarInput[name='date_from']").val() != '')
					{
						minDate = pjQ.$(".pjVrCalendarInput[name='date_from']").datepicker({
							firstDay: $this.attr("data-fday"),
							dateFormat: $this.attr("data-dformat")
						}).datepicker("getDate");
						pjQ.$(".pjVrCalendarInput[name='date_from']").datepicker("destroy").removeAttr("id");
						if (minDate !== null) {
							custom.minDate = minDate;
						}
					}
					break;
				}
				pjQ.$(this).datepicker(pjQ.$.extend(o, custom));
			}).on("click.vr", ".pjVrCalendarTrigger", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $dp = pjQ.$(this).next("input[type='text']");
				if ($dp.hasClass("hasDatepicker")) {
					$dp.datepicker("show");
				} else {
					$dp.trigger("focusin").datepicker("show");
				}
			}).on("click.vr", ".pjVrPaging", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var pjPage = pjQ.$(this).attr('data-page');
				var isSearch = pjQ.$(this).attr('data-search');
				var $frmSearch = pjQ.$('#pjVrSearchForm_' + self.opts.index);
				if($frmSearch.length > 0)
				{
					$frmSearch.find('input[name="pjPage"]').val(pjPage);
					if(isSearch == 'yes')
					{
						$frmSearch.find('input[name="listing_search"]').val(1);
						self.listing_search = 1;
					}else{
						$frmSearch.find('input[name="listing_search"]').val(0);
						self.listing_search = 0;
					}
					$frmSearch.submit();
				}
			}).on("click.vr", ".pjVrBtnSearchReset", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var action = pjQ.$(this).attr('data-action');
				if(action == 'pjActionProperties')
				{
					if(!hashBang('#!/Properties'))
					{
						self.loadProperties.call(self);
					}
				}else if(action = 'pjActionSearch'){
					if(!hashBang('#!/Search'))
					{
						self.loadSearch.call(self);
					}
				}
			}).on("click.vr", ".pjVrCalendarInlineAction", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var get = pjQ.$(this).attr('data-get'),
					listing_id = pjQ.$(this).attr('data-listing_id'),
					cdate = pjQ.$('#pjVrViewDate_' + self.opts.index).html(),
					date = self.calendarDate.call(self, get, cdate, 4);
				
				pjQ.$.get([self.opts.folder, "index.php?controller=pjListings&action=pjActionGetAvailability", "&listing_id=", listing_id, "&get=", get, "&date=", date].join("")).done(function (data) {
				        	   
					pjQ.$('#pjVrCalendar_' + self.opts.index).html(data);
					pjQ.$('#pjVrViewDate_' + self.opts.index).html(date);
					pjQ.$('[data-toggle="tooltip"]').tooltip(); 
				}).fail(function () {
					log("Deferred is rejected");
				});
			}).on("click.vr", ".pjVrProduct, .pjVrMapProduct", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var hash = pjQ.$(this).attr('data-hash');
				var listing_page = pjQ.$(this).attr('data-listing_page');
				self.listing_id = pjQ.$(this).attr('data-id');
				if(listing_page != '')
				{
					window.location.href = listing_page + hash;	
				}else{
					if(!hashBang(hash))
					{
						self.loadProperty.call(self);
					}	
				}
			}).on("click.vr", "#pjDrawSearch_ClearMap", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				if(pjDrawSearch_Maps != null)
				{
					pjDrawSearch_Maps.clearOverlays();	
				}
			});
			
			//Custom events
			pjQ.$(window).on("loadProperties", this.$container, function (e, listing_search, date_from, date_to, location, type_id, refid, bedrooms_from, bedrooms_to, bathrooms_from, bathrooms_to, adults_from, adults_to, pjPage) {
				self.listing_search = listing_search;
				self.date_from = date_from;
				self.date_to = date_to;
				self.location = location;
				self.type_id = type_id;
				self.refid = refid;
				self.bedrooms_from = bedrooms_from;
				self.bedrooms_to = bedrooms_to;
				self.bathrooms_from = bathrooms_from;
				self.bathrooms_to = bathrooms_to;
				self.adults_from = adults_from;
				self.adults_to = adults_to;
				self.pjPage = pjPage;
				self.loadProperties.call(self);
			}).on("loadProperty", this.container, function (e, listing_id) {
				self.listing_id = listing_id;
				self.loadProperty.call(self);
			}).on("loadSearch", this.$container, function (e) {
				self.loadSearch.call(self);
			}).on("loadAdd", this.$container, function (e) {
				self.loadAdd.call(self);
			}).on("loadForgot", this.$container, function (e) {
				self.loadForgot.call(self);
			});
			
			if (window.location.hash.length === 0) {
				this.loadProperties.call(this);
			} else {
				onHashChange.call(null);
			}
			
			return this;
		},
		calendarDate: function (get, date, num) {
			var d = date.split("-");
			var n = new Date(d[0], d[1] - 1, d[2]);
			switch (get) {
				case 'prev':
					var newDate = new Date(new Date(n).setMonth(n.getMonth() - num));
				break;
				case 'next':
				default:
					var newDate = new Date(new Date(n).setMonth(n.getMonth() + num));
				break;
			}		
			return newDate.getFullYear() + "-" + (newDate.getMonth() + 1) + "-" + newDate.getDate();
		},
		loadProperties: function () {
			var self = this,
				index = this.opts.index,
				params = {};
			params['locale'] = this.opts.locale;
			params['hide'] = this.opts.hide;
			params['index'] = this.opts.index;
			params['listing_search'] = self.listing_search;
			params['date_from'] = self.date_from;
			params['date_to'] = self.date_to;
			params['location'] = self.location;
			params['type_id'] = self.type_id;
			params['refid'] = self.refid;
			params['bedrooms_from'] = self.bedrooms_from;
			params['bedrooms_to'] = self.bedrooms_to;
			params['bathrooms_from'] = self.bathrooms_from;
			params['bathrooms_to'] = self.bathrooms_to;
			params['adults_from'] = self.adults_from;
			params['adults_to'] = self.adults_to;
			params['pjPage'] = self.pjPage;	
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionProperties", "&session_id=", self.opts.session_id].join(""), params).done(function (data) {
				self.$container.html(data);
				self.bindSearch.call(self);
				pjQ.$('html, body').animate({
			        scrollTop: self.$container.offset().top
			    }, 500);
			});
		},
		bindSearch: function(){
			var self = this,
				index = this.opts.index,
				params = { "locale": this.opts.locale,
							"hide": this.opts.hide,
							"index": this.opts.index,
						 };
			var $frmSearch = pjQ.$('#pjVrSearchForm_' + index);
			if($frmSearch.length > 0)
			{
				$frmSearch.validate({
					submitHandler: function(form){						
						self.listing_search = $frmSearch.find('input[name="listing_search"]').val();
						self.date_from = $frmSearch.find('input[name="date_from"]').val();
						self.date_to = $frmSearch.find('input[name="date_to"]').val();
						self.location = $frmSearch.find('input[name="location"]').val();
						self.type_id = $frmSearch.find('select[name="type_id"]').val();
						self.refid = $frmSearch.find('input[name="refid"]').val();
						self.bedrooms_from = $frmSearch.find('select[name="bedrooms_from"]').val();
						self.bedrooms_to = $frmSearch.find('select[name="bedrooms_to"]').val();
						self.bathrooms_from = $frmSearch.find('select[name="bathrooms_from"]').val();
						self.bathrooms_to = $frmSearch.find('select[name="bathrooms_to"]').val();
						self.adults_from = $frmSearch.find('select[name="adults_from"]').val();
						self.adults_to = $frmSearch.find('select[name="adults_to"]').val();
						self.pjPage = $frmSearch.find('input[name="pjPage"]').val();
						
						var hashParams = [];
						hashParams.push("#!/Properties");
						hashParams.push("/listing_search:" + self.listing_search);
						hashParams.push("/date_from:" + (self.date_from && self.date_from !== undefined ? encodeURIComponent(self.date_from) : ""));
						hashParams.push("/date_to:" + (self.date_to && self.date_to !== undefined ? encodeURIComponent(self.date_to) : ""));
						hashParams.push("/location:" + (self.location && self.location !== undefined ? encodeURIComponent(self.location) : ""));
						hashParams.push("/type_id:" + (self.type_id && self.type_id !== undefined ? encodeURIComponent(self.type_id) : ""));
						hashParams.push("/refid:" + (self.refid && self.refid !== undefined ? encodeURIComponent(self.refid) : ""));
						hashParams.push("/bedrooms_from:" + (self.bedrooms_from && self.bedrooms_from !== undefined ? encodeURIComponent(self.bedrooms_from) : ""));
						hashParams.push("/bedrooms_to:" + (self.bedrooms_to && self.bedrooms_to !== undefined ? encodeURIComponent(self.bedrooms_to) : ""));
						hashParams.push("/bathrooms_from:" + (self.bathrooms_from && self.bathrooms_from !== undefined ? encodeURIComponent(self.bathrooms_from) : ""));
						hashParams.push("/bathrooms_to:" + (self.bathrooms_to && self.bathrooms_to !== undefined ? encodeURIComponent(self.bathrooms_to) : ""));
						hashParams.push("/adults_from:" + (self.adults_from && self.adults_from !== undefined ? encodeURIComponent(self.adults_from) : ""));
						hashParams.push("/adults_to:" + (self.adults_to && self.adults_to !== undefined ? encodeURIComponent(self.adults_to) : ""));
						hashParams.push("/pjPage:" + (self.pjPage && self.pjPage !== undefined ? encodeURIComponent(self.pjPage) : ""));
						
						if(!hashBang(hashParams.join("")))
						{
							self.loadProperties.call(self);
						}
						return false;
				    }
				})
			}
		},
		loadProperty: function () {
			var self = this,
				index = this.opts.index,
				params = { "locale": this.opts.locale,
							"hide": this.opts.hide,
							"index": this.opts.index,
							"id": self.listing_id,
						 };
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionProperty", "&session_id=", self.opts.session_id].join(""), params).done(function (data) {
				self.$container.html(data);
				self.bindProperty.call(self);
				pjQ.$('html, body').animate({
			        scrollTop: self.$container.offset().top
			    }, 500);
			});
		},
		bindProperty: function(){
			var self = this,
				index = this.opts.index;
			if(pjQ.$('.pjVrFancybox').length > 0)
			{
				pjQ.$(".pjVrFancybox").fancybox({
					openEffect	: 'none',
					closeEffect	: 'none'
				});
			}
			if(pjQ.$('#pjVrCalendar_' + self.opts.index).length > 0)
			{
				pjQ.$('[data-toggle="tooltip"]').tooltip();
			}
			self.validateRequest.call(self);
			self.bindDetailsMap.call(self);
			self.bindReviewsSection.call(self);
		},
		validateRequest: function()
		{
			var self = this;
			if(pjQ.$('#frmVrBooking_' + self.opts.index).length > 0)
			{
				var $frm = pjQ.$('#frmVrBooking_' + self.opts.index);
				
				var $reCaptcha = self.$container.find('#g-recaptcha_' + self.opts.index);
				if ($reCaptcha.length > 0)
	            {
	                grecaptcha.render($reCaptcha.attr('id'), {
	                    sitekey: $reCaptcha.data('sitekey'),
	                    callback: function(response) {
	                        var elem = pjQ.$("input[name='recaptcha']");
	                        elem.val(response);
	                        elem.valid();
	                    }
	                });
	            }
				
				$frm.validate({
					rules:{
						"verification": {
							remote: self.opts.folder + "index.php?controller=pjFrontJs&action=pjActionCheckCaptcha&session_id=" + self.opts.session_id
						},
						"recaptcha": {
	                        remote: self.opts.folder + "index.php?controller=pjFrontJs&action=pjActionCheckReCaptcha&session_id=" + self.opts.session_id,
	                    },
						"period" : {
							required: function(){
								var from = $frm.find('input[name="date_from"]').val(),
									to = $frm.find('input[name="date_to"]').val();
								if(from == '' || to == '')
								{
									return true;
								}else{
									return false;
								}
							}
						},
					},
					ignore: "",
					onkeyup: false,
					errorElement: 'li',
					errorPlacement: function (error, element) {
						if(element.attr('name') == 'verification')
						{
							error.appendTo(element.parent().parent().next().find('ul'));
						}else{
							error.appendTo(element.next().find('ul'));
						}
					},
					highlight: function(ele, errorClass, validClass) {
		            	var element = pjQ.$(ele);
		            	if(element.attr('name') == 'verification')
						{
							element.parent().parent().parent().parent().addClass('has-error');
						}else{
							element.parent().parent().addClass('has-error');
						}
		            },
		            unhighlight: function(ele, errorClass, validClass) {
		            	var element = pjQ.$(ele);
		            	if(element.attr('name') == 'verification')
						{
							element.parent().parent().parent().parent().removeClass('has-error').addClass('has-success');
						}else{
							element.parent().parent().removeClass('has-error').addClass('has-success');
						}
		            },
		            submitHandler: function (form) {
						var $form = pjQ.$(form);
						$form.find('.btn').prop("disabled", true);
						pjQ.$.post([self.opts.folder, "index.php?controller=pjFrontEnd&action=pjActionSendRequest", '&session_id=', self.opts.session_id].join(""), $form.serialize()).done(function (data) {
							switch (data.code) {
								case 11:
									pjQ.$.post([self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionGetPaymentForm&booking_id=" + data.booking_id].join(""), $form.serialize()).done(function (resp) {
										pjQ.$('#pjVrPaymentForm').html(resp);
										pjQ.$('html,body').animate({
									          scrollTop: pjQ.$('#pjVrBookingForm_' + self.opts.index).offset().top
									    }, 1000);
										var $payment_form = self.$container.find("form[name='pjOnlinePaymentForm']").first();
										if ($payment_form.length > 0) {
											$payment_form.trigger('submit');
										}
									}).fail(function () {
										log("Deferred is rejected");
									});
									break;
								default:
									pjQ.$.post([self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionGetRequest&status=" + data.code + '&index=' + self.opts.index].join(""), $form.serialize()).done(function (resp) {
										var html = resp.split("--LIMITER--");
										if (pjQ.$('#pjVrCalendar_' + self.opts.index).length > 0) {
											pjQ.$('#pjVrCalendar_' + self.opts.index).html(html[0]);
										}
										if (pjQ.$('#pjVrBookingForm_' + self.opts.index).length > 0) {
											pjQ.$('#pjVrBookingForm_' + self.opts.index).html(html[1]);
											self.validateRequest.call(self);
										}
										pjQ.$('[data-toggle="tooltip"]').tooltip();
									}).fail(function () {
										log("Deferred is rejected");
									});
									break;
							}
						}).fail(function () {
							log("Deferred is rejected");
						});
						return false;
					}
				});
			}
		},
		bindDetailsMap: function(){
			var self = this,
				index = this.opts.index;
			if(pjQ.$('#property-view-map-canvas').length > 0)
			{
				if (typeof window.initializeVR == "undefined") {
					window.initializeVR = function () {
						self.handleDetailsMap.call(self);
					};
					pjQ.$.getScript(['//maps.googleapis.com/maps/api/js?key=', self.opts.google_api_key, '&libraries=drawing&callback=initializeVR'].join(''));
				} else {
					self.handleDetailsMap.call(self);
				}
			}
		},
		handleDetailsMap: function(){
			var self = this;
			var index = this.opts.index;
			
			if (document.getElementById("property-view-map-canvas")) {
				document.getElementById("property-view-map-canvas").style.display = '';
			}
			if (document.getElementById("property-view-map-header")) {
				document.getElementById("property-view-map-header").style.display = '';
			}
			var $mapCanvas = pjQ.$('#property-view-map-canvas');
			var map;
			var lat = parseFloat($mapCanvas.attr('data-lat'));
			var lng = parseFloat($mapCanvas.attr('data-lng'));
			var content = $mapCanvas.attr('data-content');
			var title = $mapCanvas.attr('data-title');
			var myLatlng = new google.maps.LatLng(lat, lng);
			map = new google.maps.Map(document.getElementById('property-view-map-canvas'), {
				zoom: 13,
				center: myLatlng,
				mapTypeId: google.maps.MapTypeId.ROADMAP
			});
			var infowindow = new google.maps.InfoWindow({
				content: content
			});
			var marker = new google.maps.Marker({
				position: myLatlng,
				map: map,
				title: title
			});
			google.maps.event.addListener(marker, 'click', function() {
				infowindow.open(map, marker);
			});
		},
		bindReviewsSection: function(){
			var self = this;

			self.reviewsContainer = document.getElementById("pjWrapperPHPReview");
			self.$reviewsContainer = pjQ.$(self.reviewsContainer);
			
			if(self.$reviewsContainer.length > 0)
			{
				self.loadReviews.call(self);
				
				self.$reviewsContainer.on('click.pr', '.pjRrPostRating', function(e){
					if (e && e.preventDefault) {
						e.preventDefault();
					}
					self.loadPost.call(self);
				}).on('click.pr', '.pjRrBackToReviews', function(e){
					if (e && e.preventDefault) {
						e.preventDefault();
					}
					self.reviews_scroll = true;
					self.loadReviews.call(self);
				}).on("change.pr", ".pjPrCheckType", function (e) {
					pjQ.$("input[name='iam']").valid();
					pjQ.$(this).parent().toggleClass('pjRrCustomInputChecked', pjQ.$(this).checked);
				}).on('change.pr', '.pjPrUserTypeFilter', function(e){
					if(pjQ.$(this).val() != '')
					{
						self.user_type_id = pjQ.$(this).val();
					}else{
						self.user_type_id = null;
					}
					self.page = 1;
					self.reviews_scroll = true;
					self.loadReviews.call(self);
				}).on("click.pr", ".pjPrVote", function (e) {
					if (e && e.preventDefault) {
						e.preventDefault();
					}
					
					pjQ.$('.pjPrVote').attr('disabled', true);
					var id = pjQ.$(this).attr('data-id'),
						direction = pjQ.$(this).attr('data-direction');
					self.disableButtons();
					var ajax_url = [self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionVote", "&id=", id, "&direction=", direction].join("");
					if(self.opts.session_id != '')
					{
						ajax_url += "&session_id=" + self.opts.session_id;
					}
					pjQ.$.get(ajax_url).done(function (data) {
						pjQ.$('#pjPrVoteUp_' + id).html(data.likes);
						pjQ.$('#pjPrVoteDown_' + id).html(data.dislikes);
						pjQ.$('.pjPrVote').attr('disabled', false);
						self.enableButtons();
					}).fail(function () {
						log("Deferred is rejected");
					});
				}).on('click.pr', '.pjRrPaging', function(e){
					if (e && e.preventDefault) {
						e.preventDefault();
					}
					self.page = pjQ.$(this).attr('data-page');
					self.reviews_scroll = true;
					self.loadReviews.call(self);
				});
			}
		},
		loadReviews: function () {
			var self = this,
				index = this.opts.index,
				params = {};
			params.index = this.opts.index;
			params.id = pjQ.$('#pjListingId_' + index).val();
			if(self.opts.session_id != '')
			{
				params.session_id = self.opts.session_id;
			}
			if(self.user_type_id != null)
			{
				params.user_type_id = self.user_type_id;
			}
			if(self.page != null)
			{
				params.pjPage = self.page;
			}
			self.disableButtons();
			pjQ.$.get([self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionReviews"].join(""), params).done(function (data) {
				self.$reviewsContainer.html(data);
				if(self.reviews_scroll == true)
				{
					pjQ.$('html, body').animate({
				        scrollTop: self.$reviewsContainer.offset().top
				    }, 500);	
				}
				self.enableButtons();
			}).fail(function () {
				
			});
		},
		loadPost: function () {
			var self = this,
				index = this.opts.index,
				params = {};
			params.index = this.opts.index;
			params.id = pjQ.$('#pjListingId_' + index).val();
			if(self.opts.session_id != '')
			{
				params.session_id = self.opts.session_id;
			}
			self.disableButtons();
			pjQ.$.get([self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionPost"].join(""), params).done(function (data) {
				self.$reviewsContainer.html(data);
				self.bindPost.call(self);
				pjQ.$('html, body').animate({
			        scrollTop: self.$reviewsContainer.offset().top
			    }, 500);
			}).fail(function () {
				
			});
		},
		bindPost: function(){
			var self = this,
				index = this.opts.index;
		
			if (validate) 
			{
				var $frmPost = pjQ.$('#pjPrPostRating_' + self.opts.index);
				
				var $reCaptcha = self.$container.find('#g-recaptcha_reviews_' + self.opts.index);
				if ($reCaptcha.length > 0)
	            {
	                grecaptcha.render($reCaptcha.attr('id'), {
	                    sitekey: $reCaptcha.data('sitekey'),
	                    callback: function(response) {
	                        var elem = pjQ.$("input[name='recaptcha_reviews']");
	                        elem.val(response);
	                        elem.valid();
	                    }
	                });
	            }
				
				var captcha_url = self.opts.folder + "index.php?controller=pjFrontJs&action=pjActionCheckCaptchaReviews";
				if(self.opts.session_id != '')
				{
					captcha_url += "&session_id=" + self.opts.session_id;
				}
				pjQ.$.validator.addMethod("email", 
				    function(value, element) {
						var re = /^(("[\w-\s]+")|([\w-]+(?:\.[\w-]+)*)|("[\w-\s]+")([\w-]+(?:\.[\w-]+)*))(@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$)|(@\[?((25[0-5]\.|2[0-4][0-9]\.|1[0-9]{2}\.|[0-9]{1,2}\.))((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\.){2}(25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\]?$)/i; 
				        return re.test(value);
				    }
				);
				$frmPost.validate({
					rules: {
						"iam" : {
							required: function(){
								var checked = true;
								$frmPost.find('.pjPrCheckType').each(function(){
				            		if(pjQ.$(this).is(':checked'))
				            		{
				            			checked = false;
				            		}
				            	});
								return checked;
							}
						},
						"captcha": {
							remote: self.opts.folder + "index.php?controller=pjFrontJs&action=pjActionCheckCaptchaReviews&session_id=" + self.opts.session_id
						},
						"recaptcha": {
	                        remote: self.opts.folder + "index.php?controller=pjFrontJs&action=pjActionCheckReCaptchaReviews&session_id=" + self.opts.session_id,
	                    },
					},
					ignore: "",
					onkeyup: false,
					errorElement: 'li',
					errorPlacement: function (error, element) {
						error.appendTo(element.next().find('ul'));
					},
					highlight: function(ele, errorClass, validClass) {
		            	var $element = pjQ.$(ele);
		            	$element.parent().addClass('has-error');
		            },
		            unhighlight: function(ele, errorClass, validClass) {
		            	var $element = pjQ.$(ele);
		            	$element.parent().removeClass('has-error').addClass('has-success');
		            },
		            submitHandler: function (form) {
						self.disableButtons.call(self);
						var $form = pjQ.$(form);
						var post_url = [self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionPost"].join("");
						if(self.opts.session_id != '')
						{
							post_url +=  "&session_id=" + self.opts.session_id;
						}
						pjQ.$.post(post_url, $form.serialize()).done(function (data) {
							if(data.status == 'OK')
							{
								self.rating_id = data.rating_id;
								self.err = data.code;
								self.loadRating.call(self);
							}else{
								pjQ.$('#pjRrPostError_' + self.opts.index).html(data.text).parent().show();
							}
						}).fail(function () {
							self.enableButtons.call(self);
						});
						return false;
					}
				});
				
				pjQ.$('a.pjRrStar').hover(
					function () {
						var star = pjQ.$(this).attr("data-star"),
							id = pjQ.$(this).parent().parent().attr('data-id');
						self.starHover.call(self, star, id);
					}, 
					function () {
						var id = pjQ.$(this).parent().parent().attr('data-id'),
							star = pjQ.$("#pjStartValue_" + id).val();
						self.starHover.call(self, star, id);
					}
				);
				pjQ.$('a.pjRrStar').on('click', function(e){
					if (e && e.preventDefault) {
						e.preventDefault();
					}
					var star = pjQ.$(this).attr("data-star"),
						id = pjQ.$(this).parent().parent().attr('data-id');
					pjQ.$("#pjStartValue_" + id).val(star);
				});
			}
		},
		loadRating: function () {
			var self = this,
				index = this.opts.index,
				params = {};
			params.index = this.opts.index;
			params.id = pjQ.$('#pjListingId_' + index).val();
			if(self.opts.session_id != '')
			{
				params.session_id = self.opts.session_id;
			}
			if(self.rating_id != null)
			{
				params.rating_id = self.rating_id;
			}
			if(self.err != null)
			{
				params.err = self.err;
			}
			self.disableButtons();
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionRating"].join(""), params).done(function (data) {
				
				if (data.code != undefined && data.status == 'ERR') {
					self.reviews_scroll = true
					self.loadReviews.call(self);
				}else{
					self.$reviewsContainer.html(data);
					self.bindPost.call(self);
					pjQ.$('html, body').animate({
				        scrollTop: self.$reviewsContainer.offset().top
				    }, 500);
				}
			}).fail(function () {
				
			});
		},
		starHover: function(star, id)
		{
			for(var i = 1; i <= 5; i++)
			{
				if(i <= star)
				{	
					pjQ.$('#pjRrStar_'+id+'_' + i).addClass('pjRrStarChecked');
				}else{
					pjQ.$('#pjRrStar_'+id+'_' + i).removeClass('pjRrStarChecked');
				}
			}
		},
		loadAdd: function () {
			var self = this,
				index = this.opts.index,
				params = { "locale": this.opts.locale,
							"hide": this.opts.hide,
							"index": this.opts.index,
						 };
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionAdd", "&session_id=", self.opts.session_id].join(""), params).done(function (data) {
				if (data.code != undefined && data.status == 'ERR') {
					if (!hashBang("#!/Properties")) 
					{
						self.loadProperties.call(self);
					}
				}else{
					self.$container.html(data);
					self.bindLogin.call(self);
					self.bindRegister.call(self);
					pjQ.$('html, body').animate({
				        scrollTop: self.$container.offset().top
				    }, 500);
				}
			});
		},
		bindLogin: function(){
			var self = this;
			var index = this.opts.index;
			var $frmLogin = pjQ.$('#frmVrLogin_' + self.opts.index);
			if($frmLogin.length > 0)
			{
				$frmLogin.validate({
					debug: true,
					onkeyup: false,
					errorElement: 'li',
					errorPlacement: function (error, element) {
						if(element.attr('name') == 'verification')
						{
							element.parent().parent().parent().parent().addClass('has-error');
							error.appendTo(element.parent().parent().next().find('ul'));
						}else{
							element.parent().addClass('has-error');
							error.appendTo(element.next().find('ul'));
						}
					},
					success: function(li, element) {
						if(li.parent().parent().hasClass('has-error'))
						{
							li.parent().parent().removeClass('has-error').addClass('has-success');
						}
						if(li.parent().parent().parent().hasClass('has-error'))
						{
							li.parent().parent().parent().removeClass('has-error').addClass('has-success');
						}
		            },
		            submitHandler: function(form)
		            {
		            	form.submit();
		            }
				});
			}
		},
		bindRegister: function(){
			var self = this;
			var index = this.opts.index;
			var params = { "locale": this.opts.locale,
							"hide": this.opts.hide,
							"index": this.opts.index
						};
			var $frm = pjQ.$('#frmVrRegister_' + self.opts.index);
			if($frm.length > 0)
			{
				var $reCaptcha = self.$container.find('#g-recaptcha_' + self.opts.index);
				if ($reCaptcha.length > 0)
	            {
	                grecaptcha.render($reCaptcha.attr('id'), {
	                    sitekey: $reCaptcha.data('sitekey'),
	                    callback: function(response) {
	                        var elem = pjQ.$("input[name='recaptcha']");
	                        elem.val(response);
	                        elem.valid();
	                    }
	                });
	            }
				$frm.validate({
					rules : {
						"verification": {
							remote: self.opts.folder + "index.php?controller=pjFrontJs&action=pjActionCheckCaptcha&session_id=" + self.opts.session_id
						},
						"recaptcha": {
	                        remote: self.opts.folder + "index.php?controller=pjFrontJs&action=pjActionCheckReCaptcha&session_id=" + self.opts.session_id,
	                    },
		                "register_password_repeat" : {
		                    equalTo : "#register_password"
		                }
		            },
					onkeyup: false,
					errorElement: 'li',
					errorPlacement: function (error, element) {
						if(element.attr('name') == 'verification')
						{
							element.parent().parent().parent().addClass('has-error');
							error.appendTo(element.parent().parent().next().find('ul'));
						}else{
							element.parent().addClass('has-error');
							error.appendTo(element.next().find('ul'));
						}
					},
					success: function(li, element) {
						if(li.parent().parent().hasClass('has-error'))
						{
							li.parent().parent().removeClass('has-error').addClass('has-success');
						}
						if(li.parent().parent().parent().hasClass('has-error'))
						{
							li.parent().parent().parent().removeClass('has-error').addClass('has-success');
						}
		            },
		            submitHandler: function(form)
		            {
		            	self.disableButtons.call(self);
						pjQ.$.get([self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionAdd", "&session_id=", self.opts.session_id, "&", $frm.serialize()].join(""), params).done(function (data) {
							self.enableButtons.call(self);
							var $registerMessage = pjQ.$('#pjVrRegisterMessage_' + self.opts.index);
							$registerMessage.html(data.text);
							$registerMessage.removeClass('alert-success alert-danger');
							if(data.status == 'OK')
							{
								$registerMessage.addClass('alert-success');
								$frm.find('input').val('');
								$frm.find('input[name="listing_register"]').val(1);
								var $captchaImg = pjQ.$('#pjVrCaptchaImage_' + self.opts.index);
								if($captchaImg.length > 0)
								{
									var rand = Math.floor((Math.random()*999999)+1); 
									$captchaImg.attr("src", self.opts.folder + 'index.php?controller=pjFrontJs&action=pjActionCaptcha&rand=' + rand + "&session_id=" + self.opts.session_id);
									$frm.find('input[name="verification"]').val("").removeData("previousValue");	
								}
								if ($reCaptcha.length > 0)
					            {
									grecaptcha.reset();
					            }
							}else{
								$registerMessage.addClass('alert-danger');
							}
							$registerMessage.show();
						});
		            	return false;
		            }
				});
			}
		},
		loadForgot: function () {
			var self = this,
				index = this.opts.index,
				params = { "locale": this.opts.locale,
							"hide": this.opts.hide,
							"index": this.opts.index,
						 };
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionForgot", "&session_id=", self.opts.session_id].join(""), params).done(function (data) {
				self.$container.html(data);
				self.bindForgot.call(self);
				pjQ.$('html, body').animate({
			        scrollTop: self.$container.offset().top
			    }, 500);
			});
		},
		bindForgot: function(){
			var self = this;
			var index = this.opts.index;
			var params = { "locale": this.opts.locale,
					"hide": this.opts.hide,
					"index": this.opts.index,
				 };
			var $frmForgot = pjQ.$('#frmVrForgot_' + self.opts.index);
			if($frmForgot.length > 0)
			{
				$frmForgot.validate({
					onkeyup: false,
					errorElement: 'li',
					errorPlacement: function (error, element) {
						if(element.attr('name') == 'verification')
						{
							element.parent().parent().parent().parent().addClass('has-error');
							error.appendTo(element.parent().parent().next().find('ul'));
						}else{
							element.parent().addClass('has-error');
							error.appendTo(element.next().find('ul'));
						}
					},
					success: function(li, element) {
						if(li.parent().parent().hasClass('has-error'))
						{
							li.parent().parent().removeClass('has-error').addClass('has-success');
						}
						if(li.parent().parent().parent().hasClass('has-error'))
						{
							li.parent().parent().parent().removeClass('has-error').addClass('has-success');
						}
		            },
		            submitHandler: function(form)
		            {
		            	self.disableButtons.call(self);
						pjQ.$.get([self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionForgot", "&session_id=", self.opts.session_id, "&", $frmForgot.serialize()].join(""), params).done(function (data) {
							self.enableButtons.call(self);
							var $message = pjQ.$('#pjVrForgotMessage_' + self.opts.index);
							$message.html(data.text);
							$message.removeClass('alert-success alert-danger');
							if(data.status == 'OK')
							{
								$message.addClass('alert-success');
								$frmForgot.find('input').val('');
								$frmForgot.find('input[name="forgot_password"]').val(1);
							}else{
								$message.addClass('alert-danger');
							}
							$message.show();
						});
		            	return false;
		            }
				});
			}
		},
		loadSearch: function () {
			var self = this,
				index = this.opts.index,
				params = { "locale": this.opts.locale,
							"hide": this.opts.hide,
							"index": this.opts.index,
						 };
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionSearch", "&session_id=", self.opts.session_id].join(""), params).done(function (data) {
				self.$container.html(data);
				pjDrawSearch_Maps = null;
				pjQ.$('html, body').animate({
			        scrollTop: self.$container.offset().top
			    }, 500);
				self.bindMapSearch.call(self);
			});
		},
		bindMapSearch: function(){
			var self = this,
			index = this.opts.index,
			params = { "locale": this.opts.locale,
						"hide": this.opts.hide,
						"index": this.opts.index,
					 };
			
			if(pjQ.$('#pjDrawSearch_Canvas').length > 0)
			{
				if (typeof window.initializeVR == "undefined") {
					window.initializeVR = function () {
						self.handleMapSearch.call(self);
					};
					pjQ.$.getScript(['//maps.googleapis.com/maps/api/js?key=', self.opts.google_api_key, '&libraries=drawing&callback=initializeVR'].join(''));
				} else {
					self.handleMapSearch.call(self);
				}
			}
			var $frmSearch = pjQ.$('#pjVrSearchForm_' + index);
			if($frmSearch.length > 0)
			{
				$frmSearch.validate({
					submitHandler: function(form){
						self.disableButtons.call(self);
						pjQ.$.get([self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionSearch", "&session_id=", self.opts.session_id, "&", $frmSearch.serialize()].join(""), params).done(function (data) {
							self.$container.html(data);
							pjDrawSearch_Maps = null;
							self.bindMapSearch.call(self);
							self.enableButtons.call(self);
						});
						return false;
				    }
				})
			}
		},
		handleMapSearch: function () {
			var self = this,
				index = this.opts.index,
				params = { "locale": this.opts.locale,
							"hide": this.opts.hide,
							"index": this.opts.index,
						 };
			if (pjDrawSearch_Maps == null) {
			    var json_str = pjQ.$('#pjDrawSearch_Json').val();
			    var map_opts = JSON.parse(json_str);
			    pjDrawSearch_Maps = new pjDrawSearch(map_opts);
			    pjDrawSearch_Maps.drawing();
				pjDrawSearch_Maps.draw();
			}
		},
	};
	
	// expose
	window.VacationRental = VacationRental;	
})(window);