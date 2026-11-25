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
			{pattern: /^#!\/Search$/, eventName: "loadSearch"}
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
	
	function VacationRentalSearch(opts) {
		if (!(this instanceof VacationRentalSearch)) {
			return new VacationRentalSearch(opts);
		}
				
		this.reset.call(this);
		this.date = opts.firstDate;
		this.init.call(this, opts);
		
		return this;
	}
	
	VacationRentalSearch.prototype = {
		reset: function () {
			this.$container = null;
			this.container = null;
			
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
			
			this.container = document.getElementById("pjVrSearchContainer_" + this.opts.cid);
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
					self.loadSearch.call(self);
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
			}).on("click.vr", ".pjVrBtnSearchReset", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				self.loadSearch.call(self);
			}).on("click.vr", "#pjDrawSearch_ClearMap", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				if(pjDrawSearch_Maps != null)
				{
					pjDrawSearch_Maps.clearOverlays();	
				}
			}).on("click.vr", ".pjVrProduct, .pjVrMapProduct", function (e) {
				if (e && e.preventDefault) {
					e.preventDefault();
				}
				var hash = pjQ.$(this).attr('data-hash');
				var listing_page = pjQ.$(this).attr('data-listing_page');
				if(listing_page != '')
				{
					window.location.href = listing_page + hash;	
				}
			});
			
			//Custom events
			pjQ.$(window).on("loadSearch", this.$container, function (e) {
				self.loadSearch.call(self);
			});
			
			if (window.location.hash.length === 0) {
				this.loadSearch.call(this);
			} else {
				onHashChange.call(null);
			}
			
			return this;
		},
		loadSearch: function () {
			var self = this,
				index = this.opts.index,
				params = { "locale": this.opts.locale,
							"hide": this.opts.hide,
							"index": this.opts.index,
						 };
			pjQ.$.get([this.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionSearch", "&session_id=", self.opts.session_id, "&search_form=1"].join(""), params).done(function (data) {
				self.$container.html(data);
				pjDrawSearch_Maps = null;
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
						pjQ.$.get([self.opts.folder, "index.php?controller=pjFrontPublic&action=pjActionSearch", "&session_id=", self.opts.session_id, "&search_form=1", "&", $frmSearch.serialize()].join(""), params).done(function (data) {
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
	window.VacationRentalSearch = VacationRentalSearch;	
})(window);