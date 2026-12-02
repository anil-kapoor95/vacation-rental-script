/*!
 * Vacation Rental Script v3.3
 * 
 * http://www.phpjabbers.com/vacation-rental-script/
 * 
 * Copyright 2015, PHPJabbers
 * 
 */
(function (window, undefined){
	"use strict";
	var document = window.document,
		validate = (pjQ.$.fn.validate !== undefined);
	
	function log() {
		if (window.console && window.console.log) {
			for (var x in arguments) {
				if (arguments.hasOwnYacht(x)) {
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
	
	function VacationRental(opts) {
		if (!(this instanceof VacationRental)) {
			return new VacationRental(opts);
		}
				
		this.reset.call(this);
		this.init.call(this, opts);
		
		return this;
	}
	
	VacationRental.inObject = function (val, obj) {
		var key;
		for (key in obj) {
			if (obj.hasOwnYacht(key)) {
				if (obj[key] == val) {
					return true;
				}
			}
		}
		return false;
	};
	
	VacationRental.size = function(obj) {
		var key,
			size = 0;
		for (key in obj) {
			if (obj.hasOwnYacht(key)) {
				size += 1;
			}
		}
		return size;
	};
	
	VacationRental.prototype = {
		reset: function () {
			this.$container = null;
			this.container = null;
			this.$reviewsContainer = null;			
			this.reviewsContainer = null;
			this.opts = {};
			
			this.user_type_id = null;
			this.page = 1;
			this.rating_id = null;
			this.reviews_scroll = false;
			
			return this;
		},
		
		init: function (opts) {
			var self = this;
			this.opts = opts;
			this.container = document.getElementById("pjWrapperVacationRental");
			this.$container = pjQ.$(this.container);
			
			self.reviewsContainer = document.getElementById("pjWrapperPHPReview");
			self.$reviewsContainer = pjQ.$(self.reviewsContainer);
			
			self.bindReviewsSection.call(self);
			
			pjQ.$("html").attr('dir', self.opts.direction);
			self.$container.show();
			
			this.$container.on("focusin.vr", ".pjVrCalendarInput", function (e) {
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
								self.loadPrice($frm);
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
			}).on("click.vr", ".pjVrProductThumb", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				pjQ.$('.pjVrProductThumb').removeClass('pjVrProductThumbCurrent');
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
			}).on("click.vr", ".pjVrVoucherApply", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $frm = pjQ.$('#frmVrBooking_' + self.opts.index),
					$grp = $frm.find('.pjVrVoucherGroup'),
					$inp = $grp.find('.pjVrVoucherCode'),
					code = pjQ.$.trim($inp.val()).toUpperCase();
				$inp.val(code);
				if (code === '') {
					self.voucherMsg($grp, $grp.attr('data-msg-empty'));
					return;
				}
				if (!/^[A-Z0-9_.\-]+$/.test(code)) {
					self.voucherMsg($grp, $grp.attr('data-msg-invalid'));
					return;
				}
				if (pjQ.$.trim($frm.find("input[name='date_from']").val()) == '' || pjQ.$.trim($frm.find("input[name='date_to']").val()) == '') {
					self.voucherMsg($grp, $grp.attr('data-msg-dates'));
					return;
				}
				self.voucherMsg($grp, '');
				$grp.find('.pjVrVoucherHidden').val(code);
				$grp.find('.pjVrVoucherApply').prop('disabled', true);
				self.loadPrice($frm);
			}).on("click.vr", ".pjVrVoucherRemove", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $frm = pjQ.$('#frmVrBooking_' + self.opts.index),
					$grp = $frm.find('.pjVrVoucherGroup');
				$grp.find('.pjVrVoucherHidden').val('');
				$grp.find('.pjVrVoucherCode').val('');
				self.voucherMsg($grp, '');
				self.voucherView($grp, false);
				$grp.addClass('pjVrVchOpen');
				if (pjQ.$.trim($frm.find("input[name='date_from']").val()) != '' && pjQ.$.trim($frm.find("input[name='date_to']").val()) != '') {
					self.loadPrice($frm);
				} else {
					pjQ.$('.pjVrPriceBox').empty();
				}
			}).on("click.vr keydown.vr", ".pjVrVchHead", function (e) {
				if (e.type === 'keydown' && e.which !== 13 && e.which !== 32) {
					return;
				}
				e.preventDefault();
				var $grp = pjQ.$(this).closest('.pjVrVoucherGroup');
				if (!$grp.hasClass('pjVrVchApplied')) {
					$grp.toggleClass('pjVrVchOpen');
					pjQ.$(this).attr('aria-expanded', $grp.hasClass('pjVrVchOpen'));
					if ($grp.hasClass('pjVrVchOpen')) {
						$grp.find('.pjVrVoucherCode').trigger('focus');
					}
				}
			}).on("keydown.vr", ".pjVrVoucherCode", function (e) {
				if (e && e.which === 13) {
					e.preventDefault();
					pjQ.$(this).closest('form').find('.pjVrVoucherApply').trigger('click');
				}
			}).on("input.vr", ".pjVrVoucherCode", function (e) {
				var $grp = pjQ.$(this).closest('.pjVrVoucherGroup');
				if ($grp.find('.pjVrVoucherFeedback').text() !== '') {
					self.voucherMsg($grp, '');
				}
			}).on("change.vr", 'select[name="payment_method"]', function (e) {
				pjQ.$('.vrCC').hide();
				pjQ.$('.vrBank').hide();
				if(pjQ.$(this).val() == 'creditcard')
				{
					pjQ.$('.vrCC').show();
				}
				if(pjQ.$(this).val() == 'bank')
				{
					pjQ.$('.vrBank').show();
				}
			}).on("change.vr", 'select[name="bedrooms_from"]', function (e) {
				if(pjQ.$('#vrSearchForm').length > 0)
				{
					var $bedrooms_to = pjQ.$('#vrSearchForm').find('select[name="bedrooms_to"]'),
						from_value = parseInt(pjQ.$(this).val(), 10);
					$bedrooms_to.find("option").prop('disabled', false);
					$bedrooms_to.find("option").each(function(e){
						var to_value = parseInt(pjQ.$(this).attr('value'), 10);
						if(from_value >= to_value)
						{
							pjQ.$(this).prop('disabled', true);
						}
					})
				}
			}).on("change.vr", 'select[name="bedrooms_to"]', function (e) {
				if(pjQ.$('#vrSearchForm').length > 0)
				{
					var $bedrooms_from = pjQ.$('#vrSearchForm').find('select[name="bedrooms_from"]'),
						to_value = parseInt(pjQ.$(this).val(), 10);
					$bedrooms_from.find("option").prop('disabled', false);
					$bedrooms_from.find("option").each(function(e){
						var from_value = parseInt(pjQ.$(this).attr('value'), 10);
						if(from_value >= to_value)
						{
							pjQ.$(this).prop('disabled', true);
						}
					})
				}
			}).on("change.vr", 'select[name="bathrooms_from"]', function (e) {
				if(pjQ.$('#vrSearchForm').length > 0)
				{
					var $bathrooms_to = pjQ.$('#vrSearchForm').find('select[name="bathrooms_to"]'),
						from_value = parseInt(pjQ.$(this).val(), 10);
					$bathrooms_to.find("option").prop('disabled', false);
					$bathrooms_to.find("option").each(function(e){
						var to_value = parseInt(pjQ.$(this).attr('value'), 10);
						if(from_value >= to_value)
						{
							pjQ.$(this).prop('disabled', true);
						}
					})
				}
			}).on("change.vr", 'select[name="bathrooms_to"]', function (e) {
				if(pjQ.$('#vrSearchForm').length > 0)
				{
					var $bathrooms_from = pjQ.$('#vrSearchForm').find('select[name="bathrooms_from"]'),
						to_value = parseInt(pjQ.$(this).val(), 10);
					$bathrooms_from.find("option").prop('disabled', false);
					$bathrooms_from.find("option").each(function(e){
						var from_value = parseInt(pjQ.$(this).attr('value'), 10);
						if(from_value >= to_value)
						{
							pjQ.$(this).prop('disabled', true);
						}
					})
				}
			}).on("change.vr", 'select[name="adults_from"]', function (e) {
				if(pjQ.$('#vrSearchForm').length > 0)
				{
					var $adults_to = pjQ.$('#vrSearchForm').find('select[name="adults_to"]'),
						from_value = parseInt(pjQ.$(this).val(), 10);
					$adults_to.find("option").prop('disabled', false);
					$adults_to.find("option").each(function(e){
						var to_value = parseInt(pjQ.$(this).attr('value'), 10);
						if(from_value >= to_value)
						{
							pjQ.$(this).prop('disabled', true);
						}
					})
				}
			}).on("change.vr", 'select[name="adults_to"]', function (e) {
				if(pjQ.$('#vrSearchForm').length > 0)
				{
					var $adults_from = pjQ.$('#vrSearchForm').find('select[name="adults_from"]'),
						to_value = parseInt(pjQ.$(this).val(), 10);
					$adults_from.find("option").prop('disabled', false);
					$adults_from.find("option").each(function(e){
						var from_value = parseInt(pjQ.$(this).attr('value'), 10);
						if(from_value >= to_value)
						{
							pjQ.$(this).prop('disabled', true);
						}
					})
				}
			}).on("click.vr", '.pjVrBtnSearch', function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $form = pjQ.$('#vrSearchForm');
				var serialized = $form.serializeArray();
				var dataSerialized={};
				pjQ.$.each(serialized, function (index, value) {
				    var data_name = serialized[index].name;
				    var data_value = serialized[index].value;
				    if (data_name != 'controller' && data_name != 'action') 
				    {
				    	dataSerialized[data_name] = data_value;
				    }
				});
				pjQ.$.ajax({ 
		             type: 'get',
		             url: [self.opts.folder, "index.php?controller=pjListings&action=pjActionSearch"].join(""), 
		             data: dataSerialized, 
		             success: function(data) { 
		            	 if(data == '100')
		            	 {
		            		 pjQ.$('.modal-dialog').css("z-index", "9999"); 
		            		 pjQ.$('#pjVrNoPropertiesModal').modal('show');
		            	 }else{
		            		 $form.submit();
		            	 }
		             },
		             error: function() {
		            	 log("Deferred is rejected");
		             }
		        });
				return false;
			}).on("click.vr", "#pjVrCaptchaImage", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var $captcha = pjQ.$(this);
				var $form = $captcha.closest("form");
				$captcha.attr("src", $captcha.attr("src").replace(/(&rand=)\d+/g, '\$1' + Math.ceil(Math.random() * 99999)));
				$form.find('input[name="verification"]').val("").removeData("previousValue");
			}).on("click.vr", "#pjDrawSearch_ClearMap", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				if(pjDrawSearch_Maps != null)
				{
					pjDrawSearch_Maps.clearOverlays();	
				}
			});
			
			if(pjQ.$('.pjVrFancybox').length > 0)
			{
				pjQ.$(".pjVrFancybox").fancybox({
					openEffect	: 'none',
					closeEffect	: 'none'
				});
			}
			
			self.validateRequest.call(self);
			
			if(pjQ.$('#pjVrCalendar_' + self.opts.index).length > 0)
			{
				pjQ.$('[data-toggle="tooltip"]').tooltip();
			}

			if(pjQ.$('#frmVrLogin_' + self.opts.index).length > 0)
			{
				var $frm = pjQ.$('#frmVrLogin_' + self.opts.index);
				$frm.validate({
					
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
		            }
				});
			}
			
			if(pjQ.$('#frmVrRegister_' + self.opts.index).length > 0)
			{
				var $frm = pjQ.$('#frmVrRegister_' + self.opts.index);
				var $reCaptcha = self.$container.find('#g-recaptcha_' + self.opts.index);
				if ($reCaptcha.length > 0)
	            {
					self.initReCaptcha.call(self);
	            }
				$frm.validate({
					rules : {
						"verification": {
							remote: self.opts.folder + "index.php?controller=pjFront&action=pjActionCheckCaptcha&session_id=" + self.opts.session_id
						},
						"recaptcha": {
	                        remote: self.opts.folder + "index.php?controller=pjFront&action=pjActionCheckReCaptcha&session_id=" + self.opts.session_id,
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
		            }
				});
			}
			if(pjQ.$('#frmVrForgot_' + self.opts.index).length > 0)
			{
				var $frm = pjQ.$('#frmVrForgot_' + self.opts.index);
				$frm.validate({
					onkeyup: false,
					errorElement: 'li',
					errorPlacement: function (error, element) {
						element.parent().addClass('has-error');
						error.appendTo(element.next().find('ul'));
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
		            }
				});
			}
		},
		initReCaptcha: function()
		{
			var self = this;
			var $reCaptcha = self.$container.find('#g-recaptcha_' + self.opts.index);
			setTimeout(function () {
		        if (typeof grecaptcha === 'undefined' || typeof grecaptcha.render ==='undefined') {
		        	self.initReCaptcha.call(self);
		        } else {
		        	grecaptcha.render($reCaptcha.attr('id'), {
	                    sitekey: $reCaptcha.data('sitekey'),
	                    callback: function(response) {
	                        var elem = pjQ.$("input[name='recaptcha']");
	                        elem.val(response);
	                        elem.valid();
	                    }
	                });
		        }
		    }.bind(this), 100);
		},
		validateRequest: function()
		{
			var self = this;
			if(pjQ.$('#frmVrBooking_' + self.opts.index).length > 0)
			{
				var $frm = pjQ.$('#frmVrBooking_' + self.opts.index);
				
				// dates that were carried over from the search may not be bookable: the message is already in the price box
				if (pjQ.$('#pjVrProperyReservedMsg').length > 0) {
					$frm.find('button[type="submit"]').prop('disabled', true);
				}
				
				var $reCaptcha = self.$container.find('#g-recaptcha_' + self.opts.index);
				if ($reCaptcha.length > 0)
	            {
					self.initReCaptcha.call(self);
	            }
				
				$frm.validate({
					rules:{
						"verification": {
							remote: self.opts.folder + "index.php?controller=pjFront&action=pjActionCheckCaptcha&session_id=" + self.opts.session_id
						},
						"recaptcha": {
	                        remote: self.opts.folder + "index.php?controller=pjFront&action=pjActionCheckReCaptcha&session_id=" + self.opts.session_id,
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
						var $form = pjQ.$(form),
							$vgrp = $form.find('.pjVrVoucherGroup');
						if ($vgrp.length > 0 && pjQ.$.trim($vgrp.find('.pjVrVoucherHidden').val()) === '' && pjQ.$.trim($vgrp.find('.pjVrVoucherCode').val()) !== '') {
							self.voucherMsg($vgrp, $vgrp.attr('data-msg-unapplied'));
							$vgrp.find('.pjVrVoucherCode').trigger('focus');
							return false;
						}
						if (pjQ.$('#pjVrProperyReservedMsg').length > 0) {
							pjQ.$('#pjVrProperyReservedMsg')[0].scrollIntoView({block: 'center'});
							return false;
						}
						$form.find('.btn').prop("disabled", true);
						pjQ.$.post([self.opts.folder, "index.php?controller=pjListings&action=pjActionSendRequest", '&session_id=', self.opts.session_id].join(""), $form.serialize()).done(function (data) {
							switch (data.code) {
								case 11:
									pjQ.$.post([self.opts.folder, "index.php?controller=pjListings&action=pjActionGetPaymentForm&booking_id=" + data.booking_id].join(""), $form.serialize()).done(function (resp) {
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
									pjQ.$.post([self.opts.folder, "index.php?controller=pjListings&action=pjActionGetRequest&status=" + data.code + (data.voucher_status ? '&voucher_status=' + data.voucher_status : '') + '&index=' + self.opts.index].join(""), $form.serialize()).done(function (resp) {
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
		voucherMsg: function ($grp, msg) {
			$grp.find('.pjVrVoucherFeedback').text(msg || '');
			$grp.toggleClass('has-error', !!msg);
			if (msg) {
				$grp.addClass('pjVrVchOpen');
			}
		},
		voucherView: function ($grp, applied, code, discount) {
			$grp.toggleClass('pjVrVchApplied', !!applied);
			$grp.find('.pjVrVoucherAppliedCode').text(applied ? code : '');
			$grp.find('.pjVrVoucherSaved').text(applied ? ($grp.attr('data-msg-saved') || '').replace('%s', discount || '') : '');
			$grp.find('.pjVrVoucherCode').prop('readonly', !!applied);
		},
		loadPrice: function ($frm) {
			var self = this,
				$grp = $frm.find('.pjVrVoucherGroup');
			pjQ.$.post(self.opts.folder + "index.php?controller=pjListings&action=pjActionGetPrice", $frm.serialize()).done(function (data) {
				pjQ.$('.pjVrPriceBox').html(data);
				if (pjQ.$('#pjVrProperyReservedMsg').length > 0) {
					$frm.find('.pjVrBtnPrimary').attr("disabled", true);
				} else {
					$frm.find('.pjVrBtnPrimary').removeAttr("disabled");
				}
				if ($grp.length > 0) {
					var $st = pjQ.$('.pjVrPriceBox .pjVrVoucherState'),
						asked = pjQ.$.trim($grp.find('.pjVrVoucherHidden').val()) !== '';
					if ($st.length > 0 && $st.attr('data-status') == 'OK') {
						$grp.find('.pjVrVoucherHidden').val($st.attr('data-code'));
						self.voucherView($grp, true, $st.attr('data-code'), $st.attr('data-discount'));
						self.voucherMsg($grp, '');
					} else if (asked) {
						// the voucher is not (or no longer) valid: free the field so another code can be entered
						$grp.find('.pjVrVoucherHidden').val('');
						self.voucherView($grp, false);
						self.voucherMsg($grp, $st.length > 0 ? $st.attr('data-message') : '');
					}
				}
			}).always(function () {
				$grp.find('.pjVrVoucherApply').prop('disabled', false);
			});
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
		disableButtons: function () {
			var self = this;
			self.$reviewsContainer.find(".btn").each(function (i, el) {
				pjQ.$(el).attr("disabled", "disabled");
			});
		},
		enableButtons: function () {
			var self = this;
			self.$reviewsContainer.find(".btn").removeAttr("disabled");
		},
		bindReviewsSection: function(){
			var self = this;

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
					var ajax_url = [self.opts.folder, "index.php?controller=pjListings&action=pjActionVote", "&id=", id, "&direction=", direction].join("");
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
			pjQ.$.get([self.opts.folder, "index.php?controller=pjListings&action=pjActionReviews"].join(""), params).done(function (data) {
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
			pjQ.$.get([self.opts.folder, "index.php?controller=pjListings&action=pjActionPost"].join(""), params).done(function (data) {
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
				var captcha_url = self.opts.folder + "index.php?controller=pjFront&action=pjActionCheckCaptchaReviews";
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
							remote: self.opts.folder + "index.php?controller=pjFront&action=pjActionCheckCaptchaReviews&session_id=" + self.opts.session_id
						},
						"recaptcha": {
	                        remote: self.opts.folder + "index.php?controller=pjFront&action=pjActionCheckReCaptchaReviews&session_id=" + self.opts.session_id,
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
						var post_url = [self.opts.folder, "index.php?controller=pjListings&action=pjActionPost"].join("");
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
			pjQ.$.get([this.opts.folder, "index.php?controller=pjListings&action=pjActionRating"].join(""), params).done(function (data) {
				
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
		}
	};
	
	window.VacationRental = VacationRental;	
})(window);