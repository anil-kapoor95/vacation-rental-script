(function (window, undefined){
	"use strict";
	
	pjQ.$.ajaxSetup({
		xhrFields: {
			withCredentials: true
		}
	});
	
	var document = window.document,
		validate = (pjQ.$.fn.validate !== undefined),
		routes = [
			{pattern: /^#!\/Featured$/, eventName: "loadFeatured"}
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
			pjQ.$(window).trigger("loadFeatured");
		}
	}
	
	pjQ.$(window).on("hashchange", function (e) {
    	onHashChange.call(null);
    });
	
	function VacationRentalFeatured(opts) {
		if (!(this instanceof VacationRentalFeatured)) {
			return new VacationRentalFeatured(opts);
		}
				
		this.reset.call(this);
		this.date = opts.firstDate;
		this.init.call(this, opts);
		
		return this;
	}
	
	VacationRentalFeatured.prototype = {
		reset: function () {
			this.$container = null;
			this.container = null;
			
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
			
			this.container = document.getElementById("pjVrFeaturedContainer_" + this.opts.cid);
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
				window.location.href = self.opts.listing_page + '#!/' + hash;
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
								pjQ.$.post(self.opts.folder + "index.php?controller=pjListings&action=pjActionGetPrice", $frm.serialize()).done(function(data) {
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
			}).on("click.vr", ".pjVrFeaturedProduct", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var detail = pjQ.$(this).attr('data-detail');
				if (detail) {
					window.top.location.href = detail;
					return;
				}
				var hash = pjQ.$(this).attr('data-hash');
				var listing_page = pjQ.$(this).attr('data-listing_page');
				if(listing_page != '')
				{
					window.location.href = listing_page + hash;	
				}
			});
			
			//Custom events
			pjQ.$(window).on("loadFeatured", this.$container, function (e) {
				self.loadFeatured.call(self);
			});
			
			if (window.location.hash.length === 0) {
				this.loadFeatured.call(this);
			} else {
				onHashChange.call(null);
			}
			
			return this;
		},
		loadFeatured: function () {
			var self = this,
				index = this.opts.index,
				params = { "locale": this.opts.locale,
							"hide": this.opts.hide,
							"index": this.opts.index,
							"search_form": this.opts.search_form,
						 };
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionFeatured", "&session_id=", self.opts.session_id].join(""), params).done(function (data) {
				self.$container.html(data);
				self.bindSearch.call(self);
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
						self.listing_search = 1;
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
						
						var $listing_page = self.opts.listing_page;
						if($frmSearch.attr('data-listing_page') != '')
						{
							$listing_page = $frmSearch.attr('data-listing_page');
						}
						window.location.href = $listing_page + hashParams.join("");
						
						return false;
				    }
				})
			}
		}
	};
	
	// expose
	window.VacationRentalFeatured = VacationRentalFeatured;	
})(window);