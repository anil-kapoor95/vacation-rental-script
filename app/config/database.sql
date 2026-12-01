DROP TABLE IF EXISTS `vacationrentals_rating_types`;
CREATE TABLE IF NOT EXISTS `vacationrentals_rating_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `listing_id` int(10) unsigned NOT NULL,
  `status` enum('T','F') NOT NULL DEFAULT 'T',
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `vacationrentals_user_types`;
CREATE TABLE IF NOT EXISTS `vacationrentals_user_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `listing_id` int(10) unsigned NOT NULL,
  `status` enum('T','F') NOT NULL DEFAULT 'T',
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `vacationrentals_ratings`;
CREATE TABLE IF NOT EXISTS `vacationrentals_ratings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `listing_id` int(10) unsigned NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `overall` varchar(255) DEFAULT NULL,
  `pros` text,
  `cons` text,
  `likes` int(11) NOT NULL,
  `dislikes` int(11) NOT NULL,
  `ip` varchar(50) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `status` enum('T','F') NOT NULL DEFAULT 'T',
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `listing_id` (`listing_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `vacationrentals_votes`;
CREATE TABLE `vacationrentals_votes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `listing_id` int(10) unsigned NOT NULL,
  `rating_id` int(11) DEFAULT NULL,
  `user_ip` varchar(20) DEFAULT NULL,
  `vote_value` enum('up','down') DEFAULT NULL,
  `voted_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `listing_id` (`listing_id`),
  KEY `rating_id` (`rating_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `vacationrentals_ratings_user_types`;
CREATE TABLE IF NOT EXISTS `vacationrentals_ratings_user_types` (
 `rating_id` int(10) unsigned NOT NULL,
 `user_type_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`rating_id`,`user_type_id`),
  KEY `rating_id` (`rating_id`),
  KEY `user_type_id` (`user_type_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `vacationrentals_ratings_rating_types`;
CREATE TABLE IF NOT EXISTS `vacationrentals_ratings_rating_types` (
 `rating_id` int(10) unsigned NOT NULL,
 `rating_type_id` int(10) unsigned NOT NULL,
 `rate` int(2) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`rating_id`,`rating_type_id`),
  KEY `rating_id` (`rating_id`),
  KEY `rating_type_id` (`rating_type_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;


DROP TABLE IF EXISTS `vacationrentals_notifications`;
CREATE TABLE IF NOT EXISTS `vacationrentals_notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `foreign_id` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `recipient` enum('client','admin', 'owner') DEFAULT NULL,
  `transport` enum('email','sms') DEFAULT NULL,
  `variant` varchar(30) DEFAULT NULL,
  `is_active` tinyint(1) unsigned DEFAULT '1',
  `is_general` tinyint(1) unsigned DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `recipient` (`foreign_id`,`recipient`,`transport`,`variant`,`is_general`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;

INSERT IGNORE INTO `vacationrentals_notifications` (`id`, `foreign_id`, `recipient`, `transport`, `variant`, `is_active`, `is_general`) VALUES
(NULL, 0, 'admin', 'email', 'new_user', 1, 1),
(NULL, 0, 'admin', 'email', 'new_property', 1, 1),
(NULL, 0, 'admin', 'email', 'new_reservation', 1, 1),
(NULL, 0, 'admin', 'email', 'reservation_payment', 1, 1),
(NULL, 0, 'admin', 'email', 'reservation_cancelled', 1, 1),
(NULL, 0, 'admin', 'email', 'property_payment', 1, 1),
(NULL, 0, 'admin', 'sms', 'new_user', 1, 1),
(NULL, 0, 'admin', 'sms', 'new_property', 1, 1),
(NULL, 0, 'admin', 'sms', 'new_reservation', 1, 1),
(NULL, 0, 'admin', 'sms', 'reservation_payment', 1, 1),
(NULL, 0, 'admin', 'sms', 'reservation_cancelled', 1, 1),
(NULL, 0, 'admin', 'sms', 'property_payment', 1, 1),

(NULL, 0, 'owner', 'email', 'welcome_msg', 1, 1),
(NULL, 0, 'owner', 'email', 'property_payment', 1, 1),
(NULL, 0, 'owner', 'email', 'password_reminder', 1, 1),
(NULL, 0, 'owner', 'sms', 'property_payment', 1, 1),

(NULL, 0, 'client', 'email', 'new_reservation', 1, 0),
(NULL, 0, 'client', 'email', 'reservation_cancelled', 1, 0),
(NULL, 0, 'client', 'email', 'reservation_payment', 1, 0),
(NULL, 0, 'client', 'sms', 'new_reservation', 1, 0),
(NULL, 0, 'client', 'sms', 'reservation_cancelled', 1, 0),
(NULL, 0, 'client', 'sms', 'reservation_payment', 1, 0),

(NULL, 0, 'owner', 'email', 'new_reservation', 1, 0),
(NULL, 0, 'owner', 'email', 'reservation_cancelled', 1, 0),
(NULL, 0, 'owner', 'email', 'reservation_payment', 1, 0),
(NULL, 0, 'owner', 'sms', 'new_reservation', 1, 0),
(NULL, 0, 'owner', 'sms', 'reservation_cancelled', 1, 0),
(NULL, 0, 'owner', 'sms', 'reservation_payment', 1, 0);

DROP TABLE IF EXISTS `vacationrentals_listing_views`;
CREATE TABLE IF NOT EXISTS `vacationrentals_listing_views` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `listing_id` int(10) UNSIGNED NOT NULL,
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `listing_id` (`listing_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `vacationrentals_extras`;
CREATE TABLE IF NOT EXISTS `vacationrentals_extras` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('property','community') DEFAULT NULL,
  `status` enum('T','F') NOT NULL DEFAULT 'T',
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;

INSERT INTO `vacationrentals_extras` (`id`, `type`, `status`) VALUES
(1, 'property', 'T'),
(2, 'property', 'T'),
(3, 'property', 'T'),
(4, 'property', 'T'),
(5, 'property', 'T'),
(6, 'property', 'T'),
(7, 'property', 'T'),
(8, 'property', 'T'),
(9, 'property', 'T'),
(10, 'property', 'T'),
(11, 'property', 'T'),
(12, 'property', 'T'),
(13, 'property', 'T'),
(14, 'property', 'T'),
(15, 'property', 'T'),
(16, 'property', 'T'),
(17, 'property', 'T'),
(18, 'property', 'T'),
(19, 'property', 'T'),
(20, 'property', 'T'),
(21, 'property', 'T'),
(22, 'property', 'T'),
(23, 'property', 'T'),
(24, 'property', 'T'),
(25, 'property', 'T'),
(26, 'property', 'T'),
(27, 'property', 'T'),
(28, 'property', 'T'),
(29, 'property', 'T'),
(30, 'property', 'T'),
(31, 'property', 'T'),
(32, 'property', 'T'),
(33, 'property', 'T'),
(34, 'community', 'T'),
(35, 'community', 'T'),
(36, 'community', 'T'),
(37, 'community', 'T'),
(38, 'community', 'T'),
(39, 'community', 'T'),
(40, 'community', 'T'),
(41, 'community', 'T'),
(42, 'community', 'T'),
(43, 'community', 'T'),
(44, 'community', 'T'),
(45, 'community', 'T'),
(46, 'community', 'T'),
(47, 'community', 'T'),
(48, 'community', 'T'),
(49, 'community', 'T'),
(50, 'community', 'T'),
(51, 'community', 'T'),
(52, 'community', 'T'),
(53, 'community', 'T'),
(54, 'community', 'T');

INSERT INTO `vacationrentals_plugin_base_multi_lang` (`id`, `foreign_id`, `model`, `locale`, `field`, `content`, `source`) VALUES
(NULL, 1, 'pjExtra', 1, 'name', 'Air conditioning', 'script'),
(NULL, 2, 'pjExtra', 1, 'name', 'Office / Den', 'script'),
(NULL, 3, 'pjExtra', 1, 'name', 'Washer', 'script'),
(NULL, 4, 'pjExtra', 1, 'name', 'Central heat', 'script'),
(NULL, 5, 'pjExtra', 1, 'name', 'Dining room', 'script'),
(NULL, 6, 'pjExtra', 1, 'name', 'Dryer', 'script'),
(NULL, 7, 'pjExtra', 1, 'name', 'Fireplace', 'script'),
(NULL, 8, 'pjExtra', 1, 'name', 'Breakfast nook', 'script'),
(NULL, 9, 'pjExtra', 1, 'name', 'Laundry area - inside', 'script'),
(NULL, 10, 'pjExtra', 1, 'name', 'High / Vaulted ceiling', 'script'),
(NULL, 11, 'pjExtra', 1, 'name', 'Dishwasher', 'script'),
(NULL, 12, 'pjExtra', 1, 'name', 'Laundry area - garage', 'script'),
(NULL, 13, 'pjExtra', 1, 'name', 'Walk-in closet', 'script'),
(NULL, 14, 'pjExtra', 1, 'name', 'Refrigerator', 'script'),
(NULL, 15, 'pjExtra', 1, 'name', 'Balcony, Deck or Patio', 'script'),
(NULL, 16, 'pjExtra', 1, 'name', 'Hardwood floor', 'script'),
(NULL, 17, 'pjExtra', 1, 'name', 'Stove / Oven', 'script'),
(NULL, 18, 'pjExtra', 1, 'name', 'Yard', 'script'),
(NULL, 19, 'pjExtra', 1, 'name', 'Tile floor', 'script'),
(NULL, 20, 'pjExtra', 1, 'name', 'Microwave', 'script'),
(NULL, 21, 'pjExtra', 1, 'name', 'Swimming pool', 'script'),
(NULL, 22, 'pjExtra', 1, 'name', 'Family room', 'script'),
(NULL, 23, 'pjExtra', 1, 'name', 'Granite countertop', 'script'),
(NULL, 24, 'pjExtra', 1, 'name', 'Jacuzzi / Whirlpool', 'script'),
(NULL, 25, 'pjExtra', 1, 'name', 'Living Room', 'script'),
(NULL, 26, 'pjExtra', 1, 'name', 'Stainless steel appliances', 'script'),
(NULL, 27, 'pjExtra', 1, 'name', 'Sauna', 'script'),
(NULL, 28, 'pjExtra', 1, 'name', 'Bonus / Rec room', 'script'),
(NULL, 29, 'pjExtra', 1, 'name', 'Attic', 'script'),
(NULL, 30, 'pjExtra', 1, 'name', 'Cable- ready', 'script'),
(NULL, 31, 'pjExtra', 1, 'name', 'Loft layout', 'script'),
(NULL, 32, 'pjExtra', 1, 'name', 'Basement', 'script'),
(NULL, 33, 'pjExtra', 1, 'name', 'High- speed internet', 'script'),
(NULL, 34, 'pjExtra', 1, 'name', 'Garage parking', 'script'),
(NULL, 35, 'pjExtra', 1, 'name', 'Fitness center', 'script'),
(NULL, 36, 'pjExtra', 1, 'name', 'Gated property', 'script'),
(NULL, 37, 'pjExtra', 1, 'name', 'Covered parking', 'script'),
(NULL, 38, 'pjExtra', 1, 'name', 'Swimming pool(s)', 'script'),
(NULL, 39, 'pjExtra', 1, 'name', 'Secured entry', 'script'),
(NULL, 40, 'pjExtra', 1, 'name', 'Guest parking', 'script'),
(NULL, 41, 'pjExtra', 1, 'name', 'Sauna / Spa', 'script'),
(NULL, 42, 'pjExtra', 1, 'name', 'Elevator', 'script'),
(NULL, 43, 'pjExtra', 1, 'name', 'Business center', 'script'),
(NULL, 44, 'pjExtra', 1, 'name', 'Tennis court(s)', 'script'),
(NULL, 45, 'pjExtra', 1, 'name', 'New property (<5 years)', 'script'),
(NULL, 46, 'pjExtra', 1, 'name', 'Clubhouse', 'script'),
(NULL, 47, 'pjExtra', 1, 'name', 'Golf course', 'script'),
(NULL, 48, 'pjExtra', 1, 'name', 'Small building', 'script'),
(NULL, 49, 'pjExtra', 1, 'name', 'Laundry on-site', 'script'),
(NULL, 50, 'pjExtra', 1, 'name', 'Lake', 'script'),
(NULL, 51, 'pjExtra', 1, 'name', 'Vintage building', 'script'),
(NULL, 52, 'pjExtra', 1, 'name', 'Storage space(s)', 'script'),
(NULL, 53, 'pjExtra', 1, 'name', 'Playground', 'script'),
(NULL, 54, 'pjExtra', 1, 'name', 'Wheelchair access', 'script');

DROP TABLE IF EXISTS `vacationrentals_listings`;
CREATE TABLE IF NOT EXISTS `vacationrentals_listings` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `owner_id` int(11) NOT NULL,
  `type_id` int(10) UNSIGNED NOT NULL,
  `country_id` int(10) UNSIGNED DEFAULT NULL,
  `address_map` tinyint(1) UNSIGNED NOT NULL DEFAULT '0',
  `address_postcode` varchar(255) DEFAULT NULL,
  `address_content` text DEFAULT NULL,
  `address_google` text DEFAULT NULL,
  `address_city` varchar(255) DEFAULT NULL,
  `address_state` varchar(255) DEFAULT NULL,
  `listing_refid` varchar(50) DEFAULT NULL,
  `listing_bedrooms` smallint(5) UNSIGNED DEFAULT NULL,
  `listing_bathrooms` smallint(5) UNSIGNED DEFAULT NULL,
  `listing_floor_area` int(11) UNSIGNED DEFAULT NULL,
  `listing_adults` smallint(5) UNSIGNED DEFAULT NULL,
  `listing_children` smallint(5) UNSIGNED DEFAULT NULL,
  `listing_deposit` decimal(9,2) UNSIGNED DEFAULT NULL,
  `contact_show` tinyint(1) UNSIGNED NOT NULL DEFAULT '0',
  `contact_phone` varchar(255) DEFAULT NULL,
  `contact_mobile` varchar(255) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_fax` varchar(255) DEFAULT NULL,
  `contact_url` varchar(255) DEFAULT NULL,
  `personal_title` enum('mr','mrs','miss','ms','dr','prof','rev','other') DEFAULT NULL,
  `personal_fname` varchar(255) DEFAULT NULL,
  `personal_lname` varchar(255) DEFAULT NULL,
  `personal_age` varchar(255) DEFAULT NULL,
  `personal_gender` varchar(255) DEFAULT NULL,
  `views` int(100) UNSIGNED NOT NULL DEFAULT '0',
  `created` datetime NOT NULL,
  `modified` datetime DEFAULT NULL,
  `last_extend` enum('free','paid') DEFAULT NULL,
  `status` enum('T','F','E') NOT NULL DEFAULT 'F',
  `active_until` enum('unlimited','set_date') DEFAULT NULL,
  `expire` date DEFAULT NULL,
  `is_featured` enum('F','T') NOT NULL DEFAULT 'F',
  `featured_until` enum('unlimited','set_date') DEFAULT NULL,
  `featured_expire` date DEFAULT NULL,
  `lat` varchar(255) DEFAULT NULL,
  `lng` varchar(255) DEFAULT NULL,
  `o_accept_bookings` tinyint(1) UNSIGNED DEFAULT '1',
  `o_disable_payments` tinyint(1) UNSIGNED DEFAULT '0',
  `o_min_booking_lenght` smallint(5) UNSIGNED DEFAULT '1',
  `o_max_booking_lenght` smallint(5) UNSIGNED DEFAULT '10',
  `o_book_pending` tinyint(1) UNSIGNED DEFAULT '1',
  `o_default_status_if_paid` tinyint(1) UNSIGNED DEFAULT NULL,
  `o_default_status_if_not_paid` tinyint(1) UNSIGNED DEFAULT NULL,
  `o_price_based_on` tinyint(1) UNSIGNED DEFAULT '1',
  `o_deposit_payment` decimal(16,2) UNSIGNED DEFAULT '10.00',
  `o_security_payment` decimal(16,2) UNSIGNED DEFAULT '0',
  `o_tax_payment` decimal(16,2) UNSIGNED DEFAULT '0.00',
  `o_tax_type` tinyint(1) UNSIGNED DEFAULT '1',
  `o_require_all_within_days` smallint(5) UNSIGNED DEFAULT NULL,
  `o_allow_paypal` tinyint(1) UNSIGNED DEFAULT '1',
  `o_allow_authorize` tinyint(1) UNSIGNED DEFAULT '0',
  `o_allow_creditcard` tinyint(1) UNSIGNED DEFAULT '0',
  `o_allow_bank` tinyint(1) UNSIGNED DEFAULT '0',
  `o_allow_cash` tinyint(1) UNSIGNED DEFAULT '0',
  `o_thankyou_page` varchar(255) DEFAULT NULL,
  `o_cancel_page` varchar(255) DEFAULT NULL,
  `o_authorize_merchant_id` varchar(255) DEFAULT NULL,
  `o_authorize_transkey` varchar(255) DEFAULT NULL,
  `o_authorize_hash` varchar(255) DEFAULT NULL,
  `o_authorize_tz` int(10) DEFAULT NULL,
  `o_paypal_address` varchar(255) DEFAULT NULL,
  `o_bank_account` tinytext,
  PRIMARY KEY (`id`),
  UNIQUE KEY `listing_refid` (`listing_refid`),
  KEY `type_id` (`type_id`),
  KEY `country_id` (`country_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;

ALTER TABLE `vacationrentals_listings` AUTO_INCREMENT=2;

DROP TABLE IF EXISTS `vacationrentals_listings_extras`;
CREATE TABLE IF NOT EXISTS `vacationrentals_listings_extras` (
  `listing_id` int(10) unsigned NOT NULL,
  `extra_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`listing_id`,`extra_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `vacationrentals_options`;
CREATE TABLE IF NOT EXISTS `vacationrentals_options` (
  `foreign_id` int(10) unsigned NOT NULL DEFAULT '0',
  `key` varchar(255) NOT NULL DEFAULT '',
  `tab_id` tinyint(3) unsigned DEFAULT NULL,
  `value` text,
  `label` text,
  `type` enum('string','text','int','float','enum','bool') NOT NULL DEFAULT 'string',
  `order` int(10) unsigned DEFAULT NULL,
  `is_visible` tinyint(1) unsigned DEFAULT '1',
  `style` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`foreign_id`,`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `vacationrentals_options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`) VALUES
(1, 'o_per_page', 1, '3', NULL, 'int', 1, 1, NULL),
(1, 'o_floor', 1, 'sq.f.|sq.m.::sq.m.', NULL, 'enum', 2, 1, NULL),
(1, 'o_layout', 1, 'layout_1_list|layout_1_grid|layout_2_list|layout_2_grid|layout_3_list::layout_1_list', 'Layout 1 - List|Layout 1 - Grid|Layout 2 - List|Layout 2 - Grid|Layout 3 - List', 'enum', 4, 0, NULL),
(1, 'o_theme', 1, 'theme1|theme2|theme3|theme4|theme5|theme6|theme7|theme8|theme9|theme10|theme11::theme11', 'Theme 1|Theme 2|Theme 3|Theme 4|Theme 5|Theme 6|Theme 7|Theme 8|Theme 9|Theme 10|Theme 11', 'enum', 5, 0, NULL),
(1, 'o_limit_featured_results', 1, '5', NULL, 'int', 7, 1, NULL),
(1, 'o_sort_by', 1, 'popularity|created_asc|created_desc|random::popularity', 'Popularity|Date added ASC|Date added DESC|Random', 'enum', 16, 1, NULL),
(1, 'o_general_thankyou_page', 1, 'https://phpjabbers.com', NULL, 'string', 17, 1, NULL),
(1, 'o_general_cancel_page', 1, 'https://phpjabbers.com', NULL, 'string', 18, 1, NULL),
(1, 'o_hide_language_selector', 1, '1|0::0', NULL, 'bool', 19, 1, NULL),
(1, 'o_allow_add_property', 2, 'Yes|No::No', NULL, 'enum', 1, 1, NULL),
(1, 'o_is_active_owner', 2, 'Yes|No::Yes', NULL, 'enum', 2, 1, NULL),
(1, 'o_paypal_address', 2, 'paypal@domain.com', NULL, 'string', 4, 1, NULL),
(1, 'o_email_new_user_subject', 3, 'New user has been registered.', NULL, 'string', 1, 1, NULL),
(1, 'o_email_new_user', 3, 'New user named {Name} with email {Email} has been registered.', NULL, 'text', 2, 1, NULL),
(1, 'o_email_new_property_subject', 3, 'New property has been added.', NULL, 'string', 3, 1, NULL),
(1, 'o_email_new_property', 3, 'New property with following Ref.ID: {RefID} has been added.', NULL, 'text', 4, 1, NULL),
(1, 'o_email_new_reservation_subject', 3, 'New reservation has been received.', NULL, 'string', 5, 1, NULL),
(1, 'o_email_new_reservation', 3, 'New reservation with following ID: {ReservationID} has been received.', NULL, 'text', 6, 1, NULL),
(1, 'o_email_reservation_cancelled_subject', 3, 'A reservation has been cancelled.', NULL, 'string', 7, 1, NULL),
(1, 'o_email_reservation_cancelled', 3, 'A reservation with following ID: {ReservationID} has been cancelled.', NULL, 'text', 8, 1, NULL),
(1, 'o_email_password_reminder_subject', 3, 'Password reminder.', NULL, 'string', 9, 1, NULL),
(1, 'o_email_password_reminder', 3, 'Dear {Name},\r\n\r\nYour login email is: {Email}\r\nYour password is: {Password}', NULL, 'text', 10, 1, NULL),
(1, 'o_email_welcome_msg_subject', 3, 'Welcome message.', NULL, 'string', 11, 1, NULL),
(1, 'o_email_welcome_msg', 3, 'Dear {Name},\r\n\r\nYou have been registered successfully. Now you''re able to submit your vacation properties.', NULL, 'text', 12, 1, NULL),
(1, 'o_sms_new_user', 4, 'New user has been registered.', NULL, 'text', 1, 1, NULL),
(1, 'o_sms_new_property', 4, 'New property has been added.', NULL, 'text', 2, 1, NULL),
(1, 'o_sms_new_reservation', 4, 'New reservation has been received.', NULL, 'text', 3, 1, NULL),
(1, 'o_sms_reservation_cancelled', 4, 'A reservation has been cancelled.', NULL, 'text', 4, 1, NULL),
(1, 'o_default_map_address', 5, 'London', NULL, 'string', 1, 1, NULL),
(1, 'o_default_map_lat', 5, '51.5073509', NULL, 'string', 2, 1, NULL),
(1, 'o_default_map_lng', 5, '-0.1277583', NULL, 'string', 3, 1, NULL),
(1, 'o_default_map_zoom', 5, '8', NULL, 'int', 4, 1, NULL),
(1, 'o_multi_lang', 99, '1|0::1', NULL, 'enum', NULL, 0, NULL),
(1, 'o_fields_index', 99, 'd874fcc5fe73b90d770a544664a3775d', NULL, 'string', NULL, 0, NULL),
(1, 'o_listing_page', 99, 'preview.php', NULL, 'string', 6, 0, NULL),
(1, 'o_js_listing_page', 99, 'js_preview.php', NULL, 'string', 6, 0, NULL),
(1, 'o_seo_url', 99, 'Yes|No::No', NULL, 'enum', 13, 1, NULL),
(1, 'o_lang_store', 99, 'url|session::session', 'URL|Session', 'enum', 13, 1, NULL);

DROP TABLE IF EXISTS `vacationrentals_payments`;
CREATE TABLE IF NOT EXISTS `vacationrentals_payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `listing_id` int(10) unsigned DEFAULT NULL,
  `owner_id` int(10) UNSIGNED DEFAULT NULL,
  `txn_id` varchar(255) DEFAULT NULL,
  `processed_on` datetime DEFAULT NULL,
  `date_from` date DEFAULT NULL,
  `date_to` date DEFAULT NULL,
  `price` decimal(9,2) unsigned DEFAULT NULL,
  `status` ENUM('not_paid', 'paid') DEFAULT 'not_paid',
  `payment_method` VARCHAR(255) DEFAULT NULL,
  `days` smallint(3) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `listing_id` (`listing_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


DROP TABLE IF EXISTS `vacationrentals_periods`;
CREATE TABLE IF NOT EXISTS `vacationrentals_periods` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `days` smallint(5) unsigned DEFAULT NULL,
  `price` decimal(16,2) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;

INSERT INTO `vacationrentals_periods` (`id`, `days`, `price`) VALUES
(1, 10, 49.00),
(2, 20, 79.00),
(3, 30, 99.00),
(4, 40, 109.00),
(5, 50, 119.00);

DROP TABLE IF EXISTS `vacationrentals_prices`;
CREATE TABLE IF NOT EXISTS `vacationrentals_prices` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `listing_id` int(10) unsigned NOT NULL,
  `date_from` date DEFAULT NULL,
  `date_to` date DEFAULT NULL,
  `price` decimal(16,2) unsigned DEFAULT NULL,
  `weekend_price` decimal(16,2) unsigned DEFAULT NULL,
  `weekly_price` decimal(16,2) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `listing_id` (`listing_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


DROP TABLE IF EXISTS `vacationrentals_reservations`;
CREATE TABLE IF NOT EXISTS `vacationrentals_reservations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) DEFAULT NULL,
  `locale_id` int(10) UNSIGNED NOT NULL,
  `listing_id` int(10) UNSIGNED NOT NULL,
  `date_from` date DEFAULT NULL,
  `date_to` date DEFAULT NULL,
  `adults` smallint(5) UNSIGNED DEFAULT 0,
  `children` smallint(5) UNSIGNED DEFAULT 0,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `notes` text,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `ip` varchar(15) DEFAULT NULL,
  `amount` decimal(16,2) UNSIGNED DEFAULT NULL,
  `deposit` decimal(16,2) UNSIGNED DEFAULT NULL,
  `tax` decimal(16,2) UNSIGNED DEFAULT NULL,
  `security` decimal(16,2) UNSIGNED DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `cc_type` varchar(255) DEFAULT NULL,
  `cc_num` blob,
  `cc_exp` blob,
  `cc_code` blob,
  `txn_id` varchar(255) DEFAULT NULL,
  `processed_on` datetime DEFAULT NULL,
  `status` enum('Confirmed','Pending','Cancelled') DEFAULT NULL,
  `provider_id` TINYINT(1) UNSIGNED DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uuid` (`uuid`),
  KEY `listing_id` (`listing_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `vacationrentals_feeds`;
CREATE TABLE `vacationrentals_feeds` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `listing_id` int(10) UNSIGNED NOT NULL,
  `provider_id` int(10) UNSIGNED NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `vacationrentals_types`;
CREATE TABLE IF NOT EXISTS `vacationrentals_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `status` enum('T','F') NOT NULL DEFAULT 'T',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;

INSERT INTO `vacationrentals_types` (`id`, `status`) VALUES
(1, 'T'),
(2, 'T'),
(3, 'T'),
(4, 'T'),
(5, 'T');

INSERT INTO `vacationrentals_plugin_base_multi_lang` (`id`, `foreign_id`, `model`, `locale`, `field`, `content`, `source`) VALUES
(NULL, 1, 'pjType', 1, 'name', 'House', 'script'),
(NULL, 2, 'pjType', 1, 'name', 'Flat / Apartment', 'script'),
(NULL, 3, 'pjType', 1, 'name', 'Commercial property ', 'script'),
(NULL, 4, 'pjType', 1, 'name', 'Land', 'script'),
(NULL, 5, 'pjType', 1, 'name', 'Other', 'script');

DROP TABLE IF EXISTS `vacationrentals_users_notifications`;
CREATE TABLE IF NOT EXISTS `vacationrentals_users_notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `notification_id` tinyint(3) unsigned DEFAULT NULL,
  `type` enum('email','sms') DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`notification_id`,`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `vacationrentals_passwords`;
CREATE TABLE `vacationrentals_passwords` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `listing_id` int(10) UNSIGNED DEFAULT NULL,
  `owner_id` int(10) UNSIGNED DEFAULT NULL,
  `format` enum('ical','xml','csv') NOT NULL DEFAULT 'ical',
  `password` varchar(255) DEFAULT NULL,
  `type` enum('next','last') NOT NULL DEFAULT 'next',
  `period` enum('1','2','3','4','5','6') NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `vacationrentals_plugin_base_cron_jobs` (`name`, `controller`, `action`, `interval`, `period`, `is_active`) VALUES
('Import reservations from feeds for properties', 'pjCron', 'pjActionIndex', 30, 'minute', 1);

INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, NULL, 'pjAdmin_pjActionIndex');

INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, NULL, 'pjAdminListings');
SET @level_1_id := (SELECT LAST_INSERT_ID());

	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminListings_pjActionIndex');
	SET @level_2_id := (SELECT LAST_INSERT_ID());
	
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminListings_pjActionCreate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminListings_pjActionUpdate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminListings_pjActionDeleteListing');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminListings_pjActionDeleteListingBulk');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminListings_pjActionPayment');
	    
INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, NULL, 'pjAdminReservations');
SET @level_1_id := (SELECT LAST_INSERT_ID());

	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminReservations_pjActionIndex');
	SET @level_2_id := (SELECT LAST_INSERT_ID());
	
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminReservations_pjActionCreate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminReservations_pjActionUpdate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminReservations_pjActionDeleteReservation');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminReservations_pjActionDeleteReservationBulk');
	    
    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminReservations_pjActionScheduler');
    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminReservations_pjActionExport');
    
INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, NULL, 'pjAdminOwners');
SET @level_1_id := (SELECT LAST_INSERT_ID());

	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminOwners_pjActionIndex');
	SET @level_2_id := (SELECT LAST_INSERT_ID());
	
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminOwners_pjActionCreate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminOwners_pjActionUpdate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminOwners_pjActionDeleteOwner');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminOwners_pjActionDeleteOwnerBulk');

INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, NULL, 'pjAdminOptions');
SET @level_1_id := (SELECT LAST_INSERT_ID());

	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminOptions_pjActionIndex');
	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminOptions_pjActionSubmissions');
	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminOptions_pjActionNotifications');
	
	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminTypes_pjActionIndex');
	SET @level_2_id := (SELECT LAST_INSERT_ID());
		
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminTypes_pjActionCreate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminTypes_pjActionUpdate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminTypes_pjActionDeleteType');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminTypes_pjActionDeleteTypeBulk');
	    
    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminExtras_pjActionIndex');
	SET @level_2_id := (SELECT LAST_INSERT_ID());
		
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminExtras_pjActionCreate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminExtras_pjActionUpdate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminExtras_pjActionDeleteExtra');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminExtras_pjActionDeleteExtraBulk');
	    
	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminUserTypes_pjActionIndex');
	SET @level_2_id := (SELECT LAST_INSERT_ID());
		
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminUserTypes_pjActionCreate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminUserTypes_pjActionUpdate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminUserTypes_pjActionDeleteUserType');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminUserTypes_pjActionDeleteUserTypeBulk');
	    
    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminRatingTypes_pjActionIndex');
	SET @level_2_id := (SELECT LAST_INSERT_ID());
		
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminRatingTypes_pjActionCreate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminRatingTypes_pjActionUpdate');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminRatingTypes_pjActionDeleteRatingType');
	    INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminRatingTypes_pjActionDeleteRatingTypeBulk');	 
	    
	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjPayments_pjActionIndex');
	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminOptions_pjActionPaymentsReceived'); 
	SET @level_2_id := (SELECT LAST_INSERT_ID());
		
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminOptions_pjActionGetPaymentReceived');
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminOptions_pjActionDeletePaymentReceived');
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminOptions_pjActionDeletePaymentReceivedBulk');
		INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_2_id, 'pjAdminOptions_pjActionUpdatePaymentsReceived');
		
	INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, @level_1_id, 'pjAdminOptions_pjActionMapSettings');

INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, NULL, 'pjAdminOptions_pjActionPreview');
INSERT INTO `vacationrentals_plugin_auth_permissions` (`id`, `parent_id`, `key`) VALUES (NULL, NULL, 'pjAdminOptions_pjActionInstall');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'script_name', 'backend', 'Label / Script name', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Vacation Rental Script', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pass', 'backend', 'Password', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'email', 'backend', 'E-Mail', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnSave', 'backend', 'Save', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Save', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuUsers', 'backend', 'Menu Users', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Users', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuOptions', 'backend', 'Menu Options', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Options', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuLogout', 'backend', 'Menu Logout', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Logout', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblChoose', 'backend', 'Choose', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Choose', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnSearch', 'backend', 'Search', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Search', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'adminLogin', 'backend', 'Admin Login', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Admin Login', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnLogin', 'backend', 'Login', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Login', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuInstall', 'backend', 'Menu Install', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Install', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuDashboard', 'backend', 'Menu Dashboard', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Dashboard', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuBrowseProperty', 'backend', 'Menu Browse properties', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuAddProperty', 'backend', 'Menu Add property', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuReservations', 'backend', 'Menu Reservations', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuPreview', 'backend', 'Menu Preview', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Preview', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuExtras', 'backend', 'Menu Extras', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extras', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuTypes', 'backend', 'Menu Types', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Types', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuProperties', 'backend', 'Menu Properties', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnAdd', 'backend', 'Button Add', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCountry', 'backend', 'Country', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Country', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDelete', 'backend', 'Delete', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Delete', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblExtra', 'backend', 'Extra', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extra', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblExtraType', 'backend', 'Extra type', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extra type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblType', 'backend', 'Type', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblName', 'backend', 'Name', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Name', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblRole', 'backend', 'Role', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Role', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblStatus', 'backend', 'Status', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Status', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblIsActive', 'backend', 'Is Active', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Is confirmed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblUpdateUser', 'backend', 'Update user', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Update user', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblAddUser', 'backend', 'Add user', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add user', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblValue', 'backend', 'Value', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Value', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblOption', 'backend', 'Option', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Option', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDays', 'backend', 'Days', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'days', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallPhp1Title', 'backend', 'Install (PHP) Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Follow these steps to put the property listing on your .php web page using PHP include code:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallPhp2Title', 'backend', 'Install (PHP) Search', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Follow these steps to put the property search form on your .php web page using PHP include code:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallPhp3Title', 'backend', 'Install (PHP) Featured', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Follow these steps to put the featured property listing on your .php web page using PHP include code:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallPhp1_1', 'backend', 'Install (Step 1)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 1. Copy and paste the code below at the very top of your .php page. It should be line 1 of your .php web page.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallPhp1_2', 'backend', 'Install (Step 2)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 2. Copy and paste the code below into your html code, where properties will be displayed.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallPhp1_3', 'backend', 'Install (Step 3)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 3. Copy and paste the code below at the very bottom of your .php web page after all the other code.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallPhp1_4', 'backend', 'Install (Step 1)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 1. Create a file named ".htaccess" in the same directory where your .php page with property listing is. Then copy and paste the following code into the file.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallPhp1_5', 'backend', 'Install (Step 5)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', '(Optional) If you are experiencing problems with styling (CSS) put the following code into the HEAD part of your web page.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSearch_1', 'backend', 'Install Search (Step 1)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 1. Copy and paste the code below at the very top of your .php page. It should be line 1 of your .php web page.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSearch_2', 'backend', 'Install Search (Step 2)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 2. Copy and paste the code below into your html code, where the search form will be displayed.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSearch_3', 'backend', 'Install Search (Step 3)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 3. Copy and paste the code below at the very bottom of your .php web page after all the other code.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallFeat_1', 'backend', 'Install Featured (Step 1)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 1. Copy and paste the code below at the very top of your .php page. It should be line 1 of your .php web page.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallFeat_2', 'backend', 'Install Featured (Step 2)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 2. Copy and paste the code below into your html code, where featured properties will be displayed.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallFeat_3', 'backend', 'Install Featured (Step 3)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 3. Copy and paste the code below at the very bottom of your .php web page after all the other code.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallFeat_4', 'backend', 'Install Featured (Step 4)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', '(Optional) If you want to show the search form on the featured listings page, replace the code from Step 3 under "Featured listings" tab with this one.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblAddReservation', 'backend', 'Add reservation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationName', 'backend', 'Reservation / Name', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Name', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationEmail', 'backend', 'Reservation / Email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationPhone', 'backend', 'Reservation / Phone', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Phone', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationNotes', 'backend', 'Reservation / Notes', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Notes', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationSecurity', 'backend', 'Reservation / Security', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Security', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationDeposit', 'backend', 'Reservation / Deposit', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Deposit', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationTax', 'backend', 'Reservation / Tax', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Tax', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationFrom', 'backend', 'Reservation / From', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'From', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationTo', 'backend', 'Reservation / To', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'To', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationPayment', 'backend', 'Reservation / Payment', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Payment method', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationAmount', 'backend', 'Reservation / Amount', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Amount', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationStatus', 'backend', 'Reservation / Status', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Status', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationListing', 'backend', 'Reservation / Listing', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationCCType', 'backend', 'Reservation / CC Type', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationCCNum', 'backend', 'Reservation / CC Number', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Number', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationCCCode', 'backend', 'Reservation / CC Code', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Code', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationCCExp', 'backend', 'Reservation / CC Expiration date', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Expiration date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblUpdateReservation', 'backend', 'Update reservation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Update reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingRefid', 'backend', 'Listing / RefID', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reference ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingStatus', 'backend', 'Listing / Status', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Publish', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingType', 'backend', 'Listing / Type', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingFeatured', 'backend', 'Listing / Featured', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Make Featured', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuLocales', 'backend', 'Menu Languages', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Languages', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblYes', 'backend', 'Yes', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Yes', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblNo', 'backend', 'No', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingSummary', 'backend', 'Listing / Summary', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Summary', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingDetails', 'backend', 'Listing / Details', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Details', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingExtras', 'backend', 'Listing / Extras', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extras', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPhotos', 'backend', 'Listing / Photos', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Photos', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingContact', 'backend', 'Listing / Contact', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Contact', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAddress', 'backend', 'Listing / Address', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Address', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPrices', 'backend', 'Listing / Pricesq', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Prices', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingBooking', 'backend', 'Listing / Booking', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Booking', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingTerms', 'backend', 'Listing / Terms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Terms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingCreated', 'backend', 'Listing / Added on', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Added on', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingModified', 'backend', 'Listing / Last update on', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Last update on', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingViews', 'backend', 'Listing / Views', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Views', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblNotYet', 'backend', 'Not yet', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Not yet', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingExpire', 'backend', 'Listing / Expire date', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Expire date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingFloorArea', 'backend', 'Listing / Floor Area', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Floor area', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingChildren', 'backend', 'Listing / Children', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Children', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAdults', 'backend', 'Listing / Adults', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Adults', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingBathrooms', 'backend', 'Listing / Bathrooms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bathrooms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingBedrooms', 'backend', 'Listing / Bedrooms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bedrooms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingFirstName', 'backend', 'Listing / First Name', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'First Name', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingLastName', 'backend', 'Listing / Last Name', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Last Name', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingMobile', 'backend', 'Listing / Cell phone', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Cell phone', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPhone', 'backend', 'Listing / Phone', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Phone', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingEmail', 'backend', 'Listing / Email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingFax', 'backend', 'Listing / Fax', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Fax', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingUrl', 'backend', 'Listing / Url', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Website', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingTitle', 'backend', 'Listing / Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Title', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingContactShow', 'backend', 'Listing / Show contacts', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Show contact details', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingShowMap', 'backend', 'Listing / Show on map', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Show on map', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingZip', 'backend', 'Listing / Zip', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Zip', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingCountry', 'backend', 'Listing / Country', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Country', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingState', 'backend', 'Listing / State', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'State', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingCity', 'backend', 'Listing / City', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'City', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPriceFrom', 'backend', 'Listing / Price from', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'From', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPriceTo', 'backend', 'Listing / Price to', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'To', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPriceTitle', 'backend', 'Listing / Price title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Price', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingDescription', 'backend', 'Listing / Description', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Description', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingConfirmEmail', 'backend', 'Listing / Confirm email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Confirmation email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPaymentEmail', 'backend', 'Listing / Payment email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Payment email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingConfirmTokens', 'backend', 'Listing / Confirm Tokens', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'These are the supported tokens which can be used in the email message<br> {Name} - customer''s name<br> {Email} - customer''s e-mail<br> {Phone} - phone number<br> {Notes} - additional notes<br> {CCType} - CC type<br> {CCNum} - CC number<br> {CCExp} - CC exp. date<br> {CCSec} - CC security code<br> {PaymentMethod} - payment method<br> {StartDate} - start date<br> {EndDate} - end date<br> {Price} - price<br> {Deposit} - deposit<br> {Security} - security amount<br> {Tax} - tax<br> {Total} - total price<br> {ListingID} - property ID<br> {ListingRefID} - property ref.ID<br> {ReservationID} - reservation ID<br> {ReservationUUID} - reservation unique ID<br> {CancelURL} - cancel reservation URL', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPaymentTokens', 'backend', 'Listing / Payment Tokens', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'These are the supported tokens which can be used in the email message<br> {Name} - customer''s name<br> {Email} - customer''s e-mail<br> {Phone} - phone number<br> {Notes} - additional notes<br> {CCType} - CC type<br> {CCNum} - CC number<br> {CCExp} - CC exp. date<br> {CCSec} - CC security code<br> {PaymentMethod} - payment method<br> {StartDate} - start date<br> {EndDate} - end date<br> {Price} - price<br> {Deposit} - deposit<br> {Security} - security amount<br> {Tax} - tax<br> {Total} - total price<br> {ListingID} - property ID<br> {ListingRefID} - property ref.ID<br> {ReservationID} - reservation ID<br> {ReservationUUID} - reservation unique ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAcceptBookings', 'backend', 'Listing / Accept bookings', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Accept bookings:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAcceptBookingsText', 'backend', 'Listing / Accept Bookings Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You can disable the booking form on the property page details page.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingBookItNow', 'backend', 'Listing / Disable payments', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Disable payments:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingBookItNowText', 'backend', 'Listing / Disable payments text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You can disable payments and only let people fill in the booking form.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingMinimumBookingLength', 'backend', 'Listing / Minimum booking length', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Minimum booking length', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingMinimumBookingLengthText', 'backend', 'Listing / Minimum booking length text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'set minimum number of days/nights visitors must book.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingMaximumBookingLength', 'backend', 'Listing / Maximum booking length', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Maximum booking length:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingMaximumBookingLengthText', 'backend', 'Listing / Maximum Booking Length Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'set maximum number of days/nights visitors may book.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingCalculatePriceBasedOnNumber', 'backend', 'Listing / Calculate Price Based On Number', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Book days or nights:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingCalculatePriceBasedOnNumberText', 'backend', 'Listing / Calculate Price Based On Number Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Price will be calculated based on the number of selected days or nights.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAllowPayments', 'backend', 'Listing / Allow Payments', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Allow payments at:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAllowPaymentsText', 'backend', 'Listing / Allow Payments Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Check only the payment methods that you want to include at the front-end.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAllowPaypalPayments', 'backend', 'Listing / Allow Paypal Payments', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'PayPal payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAllowAuthorizePayments', 'backend', 'Listing / Allow Authorize Payments', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Authorize.net payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAllowCreditCardPayments', 'backend', 'Listing / Allow Credit Card Payments', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Collect CC details', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingDepositPayment', 'backend', 'Listing / Deposit Payment', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Deposit payment:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingDepositPaymentText', 'backend', 'Listing / Deposit Payment Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'If you''d like to charge the full amount, just enter 100.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingSecurityPayment', 'backend', 'Listing / Security Payment', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Security deposit payment:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingSecurityPaymentText', 'backend', 'Listing / Security Payment Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'If you do not want the system to collect security deposit, just enter 0.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingTaxPayment', 'backend', 'Listing / Tax Payment', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Tax payment:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingTaxPaymentText', 'backend', 'Listing / Tax Payment Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'If there is no tax for payments, just enter 0. You can also add a fixed tax value or % of the total price.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingRequireAllWithinDays', 'backend', 'Listing / Require All Within Days', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Require 100%, if the reservations is within X days:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingRequireAllWithinDaysText', 'backend', 'Listing / Require All Within Days Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Example: if today is 10th and you enter "5" in the box, when someone makes reservation for 14th, then the full payment will be required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAuthorizeMerchantId', 'backend', 'Listing / Authorize Merchant Id', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Authorize.net merchant ID:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAuthorizeMerchantIdText', 'backend', 'Listing / Authorize Merchant Id Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'This is your authorize.net merchant ID.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAuthorizeTransKey', 'backend', 'Listing / Authorize Trans Key', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Authorize.net transaction key:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAuthorizeTransKeyText', 'backend', 'Listing / Authorize Trans Key Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'This is your Authorize.net transaction key.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAuthorizeTZone', 'backend', 'Listing / Authorize Time Zone', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Authorize.net time zone:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAuthorizeTZoneText', 'backend', 'Listing / Authorize Time Zone Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Enter the time zone that your Authorize.Net account uses.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPaypalAddress', 'backend', 'Listing / Paypal Address', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Paypal address:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPaypalAddressText', 'backend', 'Listing / Paypal Address Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Enter the email address associated with your PayPal account.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingDefaultStatusIfPaid', 'backend', 'Listing / Default Status If Paid', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Booking status if paid:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingDefaultStatusIfPaidText', 'backend', 'Listing / Default Status If Paid Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'set the default reservation status should be if payment is made.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingDefaultStatusIfNotPaid', 'backend', 'Listing / Default Status If Not Paid', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Booking status if not paid:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingDefaultStatusIfNotPaidText', 'backend', 'Listing / Default Status If Not Paid Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'set the default reservation status should be if payment is not made.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingThankYouPageLocation', 'backend', 'Listing / Thank You Page Location', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', '"Thank you" page location.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingThankYouPageLocationText', 'backend', 'Listing / Thank You Page Location Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Enter the full URL of the page that people will be redirected to after paying.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblSure', 'backend', 'Listing / Are you sure', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Are you sure you want to delete selected record(s)?', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAllowBankPayments', 'backend', 'Listing / Allow Bank Account Payments', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bank Account payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingBankAccount', 'backend', 'Listing / Bank Account', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bank Account', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingBankAccountText', 'backend', 'Listing / Bank Account Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Enter your bank account information which people will see when making a reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallListing', 'backend', 'Install / Listing tab', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Listing', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSearch', 'backend', 'Install / Search tab', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Search form', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallFeatured', 'backend', 'Install / Featured tab', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Featured listings', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallOptional', 'backend', 'Install / Optional tab', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Optional', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingLat', 'backend', 'Listing / Latitude', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Latitude', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingLng', 'backend', 'Listing / Longitude', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Longitude', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnGoogleMapsApi', 'backend', 'Listing / Google Maps Api', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Get from Google Maps API using the address.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashProperties', 'backend', 'Dashboard / Properties', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashReservations', 'backend', 'Dashboard / Reservations', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashUsers', 'backend', 'Dashboard / Users', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'users', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashViews', 'backend', 'Dashboard / Views', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'views', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashLatestReservations', 'backend', 'Dashboard / Latest Reservations', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Latest Reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashNights', 'backend', 'Dashboard / Nights', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Nights', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashTopUsers', 'backend', 'Dashboard / Top Users', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Top Users', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashLastLogin', 'backend', 'Dashboard / Last login', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'last login', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashMostPopular', 'backend', 'Dashboard / Most Popular', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Most Popular', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_menu_home', 'frontend', 'front_menu_home', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Home', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_menu_search', 'frontend', 'front_menu_search', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Search', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_menu_add', 'frontend', 'front_menu_add', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_menu_back', 'frontend', 'front_menu_back', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', '&laquo; Back', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_menu_back_no', 'frontend', 'front_menu_back_no', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Back', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_empty', 'frontend', 'front_index_empty', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No properties found', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_bedrooms', 'frontend', 'front_index_bedrooms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bedrooms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_bathrooms', 'frontend', 'front_index_bathrooms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bathrooms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_type', 'frontend', 'front_index_type', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_floor', 'frontend', 'front_index_floor', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Floor area', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_details', 'frontend', 'front_index_details', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'View details', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_refid', 'frontend', 'front_view_refid', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reference ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_type', 'frontend', 'front_view_type', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_bedrooms', 'frontend', 'front_view_bedrooms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bedrooms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_bathrooms', 'frontend', 'front_view_bathrooms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bathrooms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_adults', 'frontend', 'front_view_adults', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Adults', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_children', 'frontend', 'front_view_children', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Children', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_floor_area', 'frontend', 'front_view_floor_area', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Floor area', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_extra', 'frontend', 'front_view_extra', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Feature set', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_description', 'frontend', 'front_view_description', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property description', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_na', 'frontend', 'front_view_na', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Not available', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_contact', 'frontend', 'front_view_contact', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Contact details', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_postcode', 'frontend', 'front_view_postcode', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Post code', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_address', 'frontend', 'front_view_address', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Address', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_country', 'frontend', 'front_view_country', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Country', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_state', 'frontend', 'front_view_state', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'State', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_city', 'frontend', 'front_view_city', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'City', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_name', 'frontend', 'front_view_name', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Name', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_phone', 'frontend', 'front_view_phone', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Phone', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_mobile', 'frontend', 'front_view_mobile', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Cell phone', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_email', 'frontend', 'front_view_email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'E-Mail', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_fax', 'frontend', 'front_view_fax', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Fax', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_url', 'frontend', 'front_view_url', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Website', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_map', 'frontend', 'front_view_map', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Map', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_price_quotes', 'frontend', 'front_view_price_quotes', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Prices', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_price_from', 'frontend', 'front_view_price_from', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'From', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_price_to', 'frontend', 'front_view_price_to', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'To', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_price_value', 'frontend', 'front_view_price_value', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Price', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_calendar', 'frontend', 'front_view_calendar', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Availability', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_terms', 'frontend', 'front_view_terms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Booking terms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_from', 'frontend', 'front_booking_from', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'From', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_to', 'frontend', 'front_booking_to', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'To', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_price', 'frontend', 'front_booking_price', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Total price for selected date range', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_name', 'frontend', 'front_booking_name', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Name', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_email', 'frontend', 'front_booking_email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'E-Mail', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_phone', 'frontend', 'front_booking_phone', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Phone', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_notes', 'frontend', 'front_booking_notes', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Additional requirements', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_submit', 'frontend', 'front_booking_submit', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Send request', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_captcha', 'frontend', 'front_booking_captcha', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Captcha', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_cc_type', 'frontend', 'front_booking_cc_type', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_cc_num', 'frontend', 'front_booking_cc_num', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Number', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_cc_code', 'frontend', 'front_booking_cc_code', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Security code', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_cc_exp', 'frontend', 'front_booking_cc_exp', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Expiration date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_pm_empty', 'frontend', 'front_booking_pm_empty', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', '-- Payment method --', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_pm', 'frontend', 'front_booking_pm', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Payment method', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_title', 'frontend', 'front_search_title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Search for properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_submit', 'frontend', 'front_search_submit', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Search', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_choose', 'frontend', 'front_search_choose', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', '-- All --', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_type', 'frontend', 'front_search_type', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_refid', 'frontend', 'front_search_refid', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reference ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_country', 'frontend', 'front_search_country', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Country', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_bedrooms', 'frontend', 'front_search_bedrooms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bedrooms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_bathrooms', 'frontend', 'front_search_bathrooms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bathrooms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_adults', 'frontend', 'front_search_adults', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Adults', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_children', 'frontend', 'front_search_children', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Children', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_floor_area', 'frontend', 'front_search_floor_area', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Floor area', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_to', 'frontend', 'front_search_to', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'to', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_above', 'frontend', 'front_search_above', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'above', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_date_from', 'frontend', 'front_search_date_from', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Available from', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_date_to', 'frontend', 'front_search_date_to', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Available to', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_login_title', 'frontend', 'front_login_title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Login your account', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_login_submit', 'frontend', 'front_login_submit', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Login', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_login_password', 'frontend', 'front_login_password', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_register_title', 'frontend', 'front_register_title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Create an account', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_register_submit', 'frontend', 'front_register_submit', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Register', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_register_password', 'frontend', 'front_register_password', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_register_password_repeat', 'frontend', 'front_register_password_repeat', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Confirm password', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_register_name', 'frontend', 'front_register_name', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Name', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_register_email', 'frontend', 'front_register_email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_featured_title', 'frontend', 'front_featured_title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Featured properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnAddPeriod', 'backend', 'Button Add Period & Price', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add period / price', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_payment_period', 'backend', 'Listing / Period', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Period', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_payment_price', 'backend', 'Listing / Price', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Price', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_payment_free', 'backend', 'Listing / FREE', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'FREE', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_payment_renew_free', 'backend', 'Listing / Extend your period for FREE', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extend your period for FREE', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_payment_renew_paypal', 'backend', 'Listing / Buy now', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Buy now', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_login_email', 'frontend', 'front_login_email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingOwner', 'backend', 'Listing / Owner', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingNotFound', 'backend', 'Listing / No properties found', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No properties found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationNotFound', 'backend', 'Reservation / No reservations found', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No reservations found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallPhp4Title', 'backend', 'Install (PHP) Optional', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Follow these steps to turn on the SEO URL module and have search engine friendly URLs for your properties.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPriceNotFound', 'backend', 'Listing / No prices added', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Prices are not added yet.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAddTitle', 'backend', 'Listing / Add property (Title)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add New Property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAddDesc', 'backend', 'Listing / Add property (Description)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Fill out the fields and click Save to continue. ', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnCancel', 'backend', 'Button Cancel', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Cancel', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblForgot', 'backend', 'Forgot password', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Forgot password', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'adminForgot', 'backend', 'Forgot password', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password reminder', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnSend', 'backend', 'Button Send', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Send', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingStatusTip', 'backend', 'Listing / Publish tooltip', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Publish the property permanently, hide it or publish until the expiration date set.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingExpireTip', 'backend', 'Listing / Expire date tooltip', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Set a date until the property will be published. Make sure Publish status is set based on exp. date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuProfile', 'backend', 'Menu Profile', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Profile', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoSubmissionsTitle', 'backend', 'Infobox / Submission Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Front-end Submissions', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoSubmissionsBody', 'backend', 'Infobox / Submission Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Allow website visitors to publish properties and set various options.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoTypesTitle', 'backend', 'Infobox / Types Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property Types', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoTypesBody', 'backend', 'Infobox / Types Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Manage property types: add, edit or delete property types.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoExtrasTitle', 'backend', 'Infobox / Extras Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extras', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoExtrasBody', 'backend', 'Infobox / Extras Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Manage extras: add, edit and delete extras.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoTypesCreateTitle', 'backend', 'Infobox / Add Type Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add Property Type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoTypesCreateBody', 'backend', 'Infobox / Add Type Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Write a name of the property type, than click Save.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoTypesUpdateTitle', 'backend', 'Infobox / Update Type Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Update Property Type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoTypesUpdateBody', 'backend', 'Infobox / Update Type Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Edit the property type, then click Save.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoExtrasCreateTitle', 'backend', 'Infobox / Add Extra Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add Extra', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoExtrasCreateBody', 'backend', 'Infobox / Add Extra Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add an extra, select type and click Save.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoExtrasUpdateTitle', 'backend', 'Infobox / Update Extra Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Update', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoExtrasUpdateBody', 'backend', 'Infobox / Update Extra Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Edit the feature, then click Save.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingPricesTitle', 'backend', 'Infobox / Listing Prices Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Rental Rates', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingPricesBody', 'backend', 'Infobox / Listing Prices Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Select date range and add price, then click Save to confirm.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingBookingsTitle', 'backend', 'Infobox / Listing Bookings Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Booking Options', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingBookingsBody', 'backend', 'Infobox / Listing Bookings Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Edit booking options and then click Save.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingContactTitle', 'backend', 'Infobox / Listing Contact Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Contact Details', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingContactBody', 'backend', 'Infobox / Listing Contact Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Fill out the fields and click Save to add contact details to the listing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingAddressTitle', 'backend', 'Infobox / Listing Address Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property Address', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingAddressBody', 'backend', 'Infobox / Listing Address Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Fill out the address information and click Save.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingExtendTitle', 'backend', 'Infobox / Extend exp.date Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extend exp.date ', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingExtendBody', 'backend', 'Infobox / Extend exp.date Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extend exp.date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingExtend', 'backend', 'Listing / Extend expiration date', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extend expiration date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingProperty', 'backend', 'Listing / Property', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_price_from', 'frontend', 'front_price_from', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'price from', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_properties_found', 'frontend', 'front_index_properties_found', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'properties found', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_property_found', 'frontend', 'front_index_property_found', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'property found', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_next_page', 'frontend', 'front_index_next_page', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'next page &raquo;', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_prev_page', 'frontend', 'front_index_prev_page', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', '&laquo; prev page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_booking_form', 'frontend', 'front_view_booking_form', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Make a reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_register_title_slogan', 'frontend', 'front_register_title_slogan', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'and manage your own properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_login_title_slogan', 'frontend', 'front_login_title_slogan', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'and manage your own properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_details', 'frontend', 'front_view_details', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'View Details', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuBackup', 'backend', 'Menu Backup', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Backup', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnBackup', 'backend', 'Button Backup', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Backup', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblBackupDatabase', 'backend', 'Backup / Database', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Backup database', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblBackupFiles', 'backend', 'Backup / Files', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Backup files', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridChooseAction', 'backend', 'Grid / Choose Action', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Choose Action', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridGotoPage', 'backend', 'Grid / Go to page', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Go to page:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridTotalItems', 'backend', 'Grid / Total items', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Total items:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridItemsPerPage', 'backend', 'Grid / Items per page', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Items per page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridPrevPage', 'backend', 'Grid / Prev page', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Prev page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridPrev', 'backend', 'Grid / Prev', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', '&laquo; Prev', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridNextPage', 'backend', 'Grid / Next page', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Next page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridNext', 'backend', 'Grid / Next', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Next &raquo;', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridDeleteConfirmation', 'backend', 'Grid / Delete confirmation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Delete confirmation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridConfirmationTitle', 'backend', 'Grid / Confirmation Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Are you sure you want to delete this entry?', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridActionTitle', 'backend', 'Grid / Action Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Action confirmation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridBtnOk', 'backend', 'Grid / Button OK', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'OK', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridBtnCancel', 'backend', 'Grid / Button Cancel', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Cancel', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridBtnDelete', 'backend', 'Grid / Button Delete', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Delete', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridEmptyResult', 'backend', 'Grid / Empty resultset', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No records found', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridActionEmptyTitle', 'backend', 'Grid / Action Empty Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No records selected', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'gridActionEmptyBody', 'backend', 'Grid / Action Empty Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You need to select at least a single record', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'multilangTooltip', 'backend', 'MultiLang / Tooltip', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Select a language by clicking on the corresponding flag and input the correct text.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblIp', 'backend', 'IP address', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'IP address', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblUserCreated', 'backend', 'User / Registration Date & Time', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Registration date/time', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationCreated', 'backend', 'Reservation / Date&Time made', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Date/Time reservation made', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_index_na', 'frontend', 'front_index_na', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'n/a', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'ResConfirmationTitle', 'backend', 'Reservation / Confirmation Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Update confirmation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'ResConfirmationText', 'backend', 'Reservation / Confirmation re-send', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Check of you''d like to re-send the confirmation message.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_allow_add_property', 'backend', 'Options / Allow users to add properties', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Hide "Add property" menu on the front-end', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_currency', 'backend', 'Options / Currency', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Currency', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_date_format', 'backend', 'Options / Date format', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Date format', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_floor', 'backend', 'Options / Floor metrics', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Floor metrics', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_is_active_owner', 'backend', 'Options / User account confirmed by default', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'User account confirmed by default', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_layout', 'backend', 'Options / Select layout', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Select layout', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_limit_featured_results', 'backend', 'Options / Featured properties', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Featured properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_listing_page', 'backend', 'Options / URL to the web page where listing is placed', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Enter web address for the web page where property listing is put.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_paypal_address', 'backend', 'Options / Paypal address', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Paypal address', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_per_page', 'backend', 'Options / Items per page', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Items per page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_seo_url', 'backend', 'Options / Use SEO Friendly URLs', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Use SEO Friendly URLs', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_timezone', 'backend', 'Options / Timezone', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Timezone', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_week_start', 'backend', 'Options / First day of the week', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'First day of the week', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'extra_type_arr_ARRAY_property', 'arrays', 'extra_type_arr_ARRAY_property', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property features', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'extra_type_arr_ARRAY_community', 'arrays', 'extra_type_arr_ARRAY_community', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Community features', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'u_statarr_ARRAY_T', 'arrays', 'u_statarr_ARRAY_T', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Active', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'u_statarr_ARRAY_F', 'arrays', 'u_statarr_ARRAY_F', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Inactive', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'filter_ARRAY_active', 'arrays', 'filter_ARRAY_active', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Active', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'filter_ARRAY_inactive', 'arrays', 'filter_ARRAY_inactive', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Inactive', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'filter_ARRAY_featured', 'arrays', 'filter_ARRAY_featured', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Featured', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'filter_ARRAY_non_featured', 'arrays', 'filter_ARRAY_non_featured', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Not featured', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'reservation_statuses_ARRAY_Confirmed', 'arrays', 'reservation_statuses_ARRAY_Confirmed', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Confirmed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'reservation_statuses_ARRAY_Pending', 'arrays', 'reservation_statuses_ARRAY_Pending', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Pending', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'reservation_statuses_ARRAY_Cancelled', 'arrays', 'reservation_statuses_ARRAY_Cancelled', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Cancelled', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'payment_methods_ARRAY_creditcard', 'arrays', 'payment_methods_ARRAY_creditcard', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Credit Card', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'cc_types_ARRAY_Visa', 'arrays', 'cc_types_ARRAY_Visa', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Visa', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'cc_types_ARRAY_MasterCard', 'arrays', 'cc_types_ARRAY_MasterCard', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'MasterCard', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'cc_types_ARRAY_Maestro', 'arrays', 'cc_types_ARRAY_Maestro', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Maestro', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'cc_types_ARRAY_AmericanExpress', 'arrays', 'cc_types_ARRAY_AmericanExpress', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'AmericanExpress', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, '_yesno_ARRAY_T', 'arrays', '_yesno_ARRAY_T', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Yes', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, '_yesno_ARRAY_F', 'arrays', '_yesno_ARRAY_F', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'publish_status_ARRAY_T', 'arrays', 'publish_status_ARRAY_T', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Active', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'publish_status_ARRAY_F', 'arrays', 'publish_status_ARRAY_F', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Hidden', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'publish_status_ARRAY_E', 'arrays', 'publish_status_ARRAY_E', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Based on expiration date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'personal_titles_ARRAY_mr', 'arrays', 'personal_titles_ARRAY_mr', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Mr.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'personal_titles_ARRAY_mrs', 'arrays', 'personal_titles_ARRAY_mrs', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Mrs.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'personal_titles_ARRAY_miss', 'arrays', 'personal_titles_ARRAY_miss', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Miss', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'personal_titles_ARRAY_ms', 'arrays', 'personal_titles_ARRAY_ms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Ms.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'personal_titles_ARRAY_dr', 'arrays', 'personal_titles_ARRAY_dr', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Dr.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'personal_titles_ARRAY_prof', 'arrays', 'personal_titles_ARRAY_prof', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Prof.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'personal_titles_ARRAY_rev', 'arrays', 'personal_titles_ARRAY_rev', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Rev.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'personal_titles_ARRAY_other', 'arrays', 'personal_titles_ARRAY_other', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Other', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_b_dn_ARRAY_1', 'arrays', 'listing_b_dn_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'days', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_b_dn_ARRAY_2', 'arrays', 'listing_b_dn_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'nights', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_b_statuses_ARRAY_1', 'arrays', 'listing_b_statuses_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Confirmed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_b_statuses_ARRAY_2', 'arrays', 'listing_b_statuses_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Pending', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_b_statuses_ARRAY_3', 'arrays', 'listing_b_statuses_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Cancelled', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-43200', 'arrays', 'timezones_ARRAY_-43200', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-12:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-39600', 'arrays', 'timezones_ARRAY_-39600', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-11:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-36000', 'arrays', 'timezones_ARRAY_-36000', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-10:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-32400', 'arrays', 'timezones_ARRAY_-32400', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-09:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-28800', 'arrays', 'timezones_ARRAY_-28800', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-08:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-25200', 'arrays', 'timezones_ARRAY_-25200', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-07:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-21600', 'arrays', 'timezones_ARRAY_-21600', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-06:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-18000', 'arrays', 'timezones_ARRAY_-18000', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-05:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-14400', 'arrays', 'timezones_ARRAY_-14400', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-04:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-10800', 'arrays', 'timezones_ARRAY_-10800', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-03:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-7200', 'arrays', 'timezones_ARRAY_-7200', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-02:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_-3600', 'arrays', 'timezones_ARRAY_-3600', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT-01:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_0', 'arrays', 'timezones_ARRAY_0', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_3600', 'arrays', 'timezones_ARRAY_3600', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+01:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_7200', 'arrays', 'timezones_ARRAY_7200', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+02:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_10800', 'arrays', 'timezones_ARRAY_10800', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+03:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_14400', 'arrays', 'timezones_ARRAY_14400', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+04:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_18000', 'arrays', 'timezones_ARRAY_18000', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+05:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_21600', 'arrays', 'timezones_ARRAY_21600', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+06:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_25200', 'arrays', 'timezones_ARRAY_25200', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+07:00', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_28800', 'arrays', 'timezones_ARRAY_28800', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+08:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_32400', 'arrays', 'timezones_ARRAY_32400', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+09:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_36000', 'arrays', 'timezones_ARRAY_36000', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+10:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_39600', 'arrays', 'timezones_ARRAY_39600', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+11:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_43200', 'arrays', 'timezones_ARRAY_43200', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+12:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'timezones_ARRAY_46800', 'arrays', 'timezones_ARRAY_46800', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'GMT+13:00', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AC01', 'arrays', 'error_titles_ARRAY_AC01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Country Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AC03', 'arrays', 'error_titles_ARRAY_AC03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Country Added', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AC04', 'arrays', 'error_titles_ARRAY_AC04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Error: Failed to add country.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AC08', 'arrays', 'error_titles_ARRAY_AC08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Country not found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AE01', 'arrays', 'error_titles_ARRAY_AE01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extra Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AE03', 'arrays', 'error_titles_ARRAY_AE03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extra Added', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AE04', 'arrays', 'error_titles_ARRAY_AE04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Error: Failed to add extra.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AE08', 'arrays', 'error_titles_ARRAY_AE08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extra not found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AT01', 'arrays', 'error_titles_ARRAY_AT01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property Type Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AT03', 'arrays', 'error_titles_ARRAY_AT03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property Type Added', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AT04', 'arrays', 'error_titles_ARRAY_AT04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Error: Failed to create type.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AT08', 'arrays', 'error_titles_ARRAY_AT08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Type not found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AR01', 'arrays', 'error_titles_ARRAY_AR01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservation Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AR03', 'arrays', 'error_titles_ARRAY_AR03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservation Added', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AR04', 'arrays', 'error_titles_ARRAY_AR04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Error: Failed to add reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AR08', 'arrays', 'error_titles_ARRAY_AR08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservation not found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AR09', 'arrays', 'error_titles_ARRAY_AR09', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Associate property not found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AR10', 'arrays', 'error_titles_ARRAY_AR10', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Associate property forbidden.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AU01', 'arrays', 'error_titles_ARRAY_AU01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'User Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AU03', 'arrays', 'error_titles_ARRAY_AU03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'User Added', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AU04', 'arrays', 'error_titles_ARRAY_AU04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Error: Failed to create user.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AU08', 'arrays', 'error_titles_ARRAY_AU08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'User not found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AO01', 'arrays', 'error_titles_ARRAY_AO01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Options Tab Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AO02', 'arrays', 'error_titles_ARRAY_AO02', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Submissions Tab Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AO03', 'arrays', 'error_titles_ARRAY_AO03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Installation Settings Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL01', 'arrays', 'error_titles_ARRAY_AL01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL08', 'arrays', 'error_titles_ARRAY_AL08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Error Occured', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL09', 'arrays', 'error_titles_ARRAY_AL09', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Error Occured', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL10', 'arrays', 'error_titles_ARRAY_AL10', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'System Notice', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_ALC01', 'arrays', 'error_titles_ARRAY_ALC01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Titles Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AB01', 'arrays', 'error_titles_ARRAY_AB01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Backup', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AB02', 'arrays', 'error_titles_ARRAY_AB02', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Backup Completed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AB03', 'arrays', 'error_titles_ARRAY_AB03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Error: Backup Failed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AB04', 'arrays', 'error_titles_ARRAY_AB04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Error: Backup Failed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AA10', 'arrays', 'error_titles_ARRAY_AA10', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Account not found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AA11', 'arrays', 'error_titles_ARRAY_AA11', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password Sent', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AA12', 'arrays', 'error_titles_ARRAY_AA12', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password has not been sent.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AA13', 'arrays', 'error_titles_ARRAY_AA13', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Profile Updated.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AC01', 'arrays', 'error_bodies_ARRAY_AC01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your changes to the country have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AC03', 'arrays', 'error_bodies_ARRAY_AC03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New country has been added to the list.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AC04', 'arrays', 'error_bodies_ARRAY_AC04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'An error occurred! Data has not been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AC08', 'arrays', 'error_bodies_ARRAY_AC08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Oops! The country you are looking for is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AE01', 'arrays', 'error_bodies_ARRAY_AE01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your changes to the entry has been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AE03', 'arrays', 'error_bodies_ARRAY_AE03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New extra has been added to the list.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AE04', 'arrays', 'error_bodies_ARRAY_AE04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'An error occurred! Data has not been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AE08', 'arrays', 'error_bodies_ARRAY_AE08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Oops! The extra you are looking for is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AT01', 'arrays', 'error_bodies_ARRAY_AT01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your changes to the property type have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AT03', 'arrays', 'error_bodies_ARRAY_AT03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New property type has been added to the list.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AT04', 'arrays', 'error_bodies_ARRAY_AT04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'An error occurred! Property type has not been added.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AT08', 'arrays', 'error_bodies_ARRAY_AT08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Oops! The type you are looking for is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AR01', 'arrays', 'error_bodies_ARRAY_AR01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'All changes made to the reservation have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AR03', 'arrays', 'error_bodies_ARRAY_AR03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your reservation has been added.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AR04', 'arrays', 'error_bodies_ARRAY_AR04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'An error occurred! Reservation has not been added.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AR08', 'arrays', 'error_bodies_ARRAY_AR08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Oops! The reservation you are looking for is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AR09', 'arrays', 'error_bodies_ARRAY_AR09', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'The property for this reservation has not been found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AR10', 'arrays', 'error_bodies_ARRAY_AR10', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'The property belongs to somebody else.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AU01', 'arrays', 'error_bodies_ARRAY_AU01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your changes to the user have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AU03', 'arrays', 'error_bodies_ARRAY_AU03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New user has been added.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AU04', 'arrays', 'error_bodies_ARRAY_AU04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'An error occurred! New user has not been added.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AU08', 'arrays', 'error_bodies_ARRAY_AU08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Oops! The user you are looking for is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AO01', 'arrays', 'error_bodies_ARRAY_AO01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your preferences have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AO02', 'arrays', 'error_bodies_ARRAY_AO02', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your submissions preferences have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AO03', 'arrays', 'error_bodies_ARRAY_AO03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your configuration settings have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL01', 'arrays', 'error_bodies_ARRAY_AL01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your changes to the property listing have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL08', 'arrays', 'error_bodies_ARRAY_AL08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property not found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL09', 'arrays', 'error_bodies_ARRAY_AL09', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You have no permision to edit this property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL10', 'arrays', 'error_bodies_ARRAY_AL10', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your plan has been extended.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_ALC01', 'arrays', 'error_bodies_ARRAY_ALC01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'All changes to the titles have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AB01', 'arrays', 'error_bodies_ARRAY_AB01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'We recommend you to regularly back up your database and files to prevent any loss of information.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AB02', 'arrays', 'error_bodies_ARRAY_AB02', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'All backup files have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AB03', 'arrays', 'error_bodies_ARRAY_AB03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No option was selected.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AB04', 'arrays', 'error_bodies_ARRAY_AB04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Backup has not being performed.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AA10', 'arrays', 'error_bodies_ARRAY_AA10', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Given email address is not associated with any account.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AA11', 'arrays', 'error_bodies_ARRAY_AA11', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'For further instructions please check your mailbox.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AA12', 'arrays', 'error_bodies_ARRAY_AA12', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'We''re sorry, please try again later.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AA13', 'arrays', 'error_bodies_ARRAY_AA13', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'All changes made to your profile have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_floor_measure_ARRAY_sqm', 'arrays', 'front_view_floor_measure_ARRAY_sq.m.', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'sq.m.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_view_floor_measure_ARRAY_sqf', 'arrays', 'front_view_floor_measure_ARRAY_sq.f.', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'sq.f.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_status_ARRAY_1', 'arrays', 'front_booking_status_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your request has been sent successfully. Thank you.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_status_ARRAY_2', 'arrays', 'front_booking_status_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your request has not been sent successfully. Please try again.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_status_ARRAY_3', 'arrays', 'front_booking_status_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Selected period is not available.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_status_ARRAY_4', 'arrays', 'front_booking_status_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Verification code is invalid. Please try again.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_status_ARRAY_5', 'arrays', 'front_booking_status_ARRAY_5', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Invalid dates. Please try again.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_status_ARRAY_6', 'arrays', 'front_booking_status_ARRAY_6', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Invalid date range. Please check your dates.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_status_ARRAY_8', 'arrays', 'front_booking_status_ARRAY_8', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Date range in the past is not allowed.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_status_ARRAY_9', 'arrays', 'front_booking_status_ARRAY_9', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Min booking length is %u %s', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_status_ARRAY_10', 'arrays', 'front_booking_status_ARRAY_10', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Max booking length is %u %s', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_status_ARRAY_11', 'arrays', 'front_booking_status_ARRAY_11', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Please wait while you are being redirected to secure payment gateway to complete the payment. ', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_name', 'arrays', 'front_sys_ARRAY_bf_name', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Name is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_email', 'arrays', 'front_sys_ARRAY_bf_email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'E-Mail is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_email_inv', 'arrays', 'front_sys_ARRAY_bf_email_inv', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'E-Mail is invalid.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_pm', 'arrays', 'front_sys_ARRAY_bf_pm', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Payment method is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_verify', 'arrays', 'front_sys_ARRAY_bf_verify', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Verification is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_note', 'arrays', 'front_sys_ARRAY_bf_note', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Additional requirements is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_log_email', 'arrays', 'front_sys_ARRAY_log_email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'E-Mail is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_log_email_inv', 'arrays', 'front_sys_ARRAY_log_email_inv', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'E-Mail is invalid.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_log_pass', 'arrays', 'front_sys_ARRAY_log_pass', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_reg_pass', 'arrays', 'front_sys_ARRAY_reg_pass', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_reg_repeat', 'arrays', 'front_sys_ARRAY_reg_repeat', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password confirmation field is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_reg_pass_diff', 'arrays', 'front_sys_ARRAY_reg_pass_diff', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password does not match the confirm password.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_reg_name', 'arrays', 'front_sys_ARRAY_reg_name', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Name is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_reg_email', 'arrays', 'front_sys_ARRAY_reg_email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'E-Mail is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_reg_email_inv', 'arrays', 'front_sys_ARRAY_reg_email_inv', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'E-Mail is invalid.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_1', 'arrays', 'months_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'January', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_2', 'arrays', 'months_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'February', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_3', 'arrays', 'months_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'March', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_4', 'arrays', 'months_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'April', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_5', 'arrays', 'months_ARRAY_5', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'May', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_6', 'arrays', 'months_ARRAY_6', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'June', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_7', 'arrays', 'months_ARRAY_7', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'July', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_8', 'arrays', 'months_ARRAY_8', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'August', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_9', 'arrays', 'months_ARRAY_9', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'September', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_10', 'arrays', 'months_ARRAY_10', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'October', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_11', 'arrays', 'months_ARRAY_11', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'November', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'months_ARRAY_12', 'arrays', 'months_ARRAY_12', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'December', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'days_ARRAY_0', 'arrays', 'days_ARRAY_0', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Sunday', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'days_ARRAY_1', 'arrays', 'days_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Monday', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'days_ARRAY_2', 'arrays', 'days_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Tuesday', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'days_ARRAY_3', 'arrays', 'days_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Wednesday', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'days_ARRAY_4', 'arrays', 'days_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Thursday', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'days_ARRAY_5', 'arrays', 'days_ARRAY_5', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Friday', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'days_ARRAY_6', 'arrays', 'days_ARRAY_6', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Saturday', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'day_names_ARRAY_0', 'arrays', 'day_names_ARRAY_0', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'S', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'day_names_ARRAY_1', 'arrays', 'day_names_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'M', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'day_names_ARRAY_2', 'arrays', 'day_names_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'T', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'day_names_ARRAY_3', 'arrays', 'day_names_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'W', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'day_names_ARRAY_4', 'arrays', 'day_names_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'T', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'day_names_ARRAY_5', 'arrays', 'day_names_ARRAY_5', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'F', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'day_names_ARRAY_6', 'arrays', 'day_names_ARRAY_6', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'S', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_1', 'arrays', 'short_months_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Jan', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_2', 'arrays', 'short_months_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Feb', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_3', 'arrays', 'short_months_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Mar', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_4', 'arrays', 'short_months_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Apr', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_5', 'arrays', 'short_months_ARRAY_5', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'May', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_6', 'arrays', 'short_months_ARRAY_6', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Jun', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_7', 'arrays', 'short_months_ARRAY_7', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Jul', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_8', 'arrays', 'short_months_ARRAY_8', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Aug', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_9', 'arrays', 'short_months_ARRAY_9', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Sep', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_10', 'arrays', 'short_months_ARRAY_10', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Oct', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_11', 'arrays', 'short_months_ARRAY_11', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Nov', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_months_ARRAY_12', 'arrays', 'short_months_ARRAY_12', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Dec', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_1', 'arrays', 'status_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You are not logged in.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_2', 'arrays', 'status_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Access denied. You have not requisite rights to access this area.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_3', 'arrays', 'status_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Empty resultset.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_7', 'arrays', 'status_ARRAY_7', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'The operation is not allowed in demo mode.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_123', 'arrays', 'status_ARRAY_123', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your hosting account does not allow uploading such a large image.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_999', 'arrays', 'status_ARRAY_999', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You have no permision to edit this property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_998', 'arrays', 'status_ARRAY_998', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You have no permision to edit this reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_997', 'arrays', 'status_ARRAY_997', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No reservation found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_996', 'arrays', 'status_ARRAY_996', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No property for the reservation found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9999', 'arrays', 'status_ARRAY_9999', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Registration Successful', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9998', 'arrays', 'status_ARRAY_9998', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your registration has been successful. Your account needs to be approved first.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9997', 'arrays', 'status_ARRAY_9997', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'This e-mail address already exists in the system.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'login_err_ARRAY_1', 'arrays', 'login_err_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Wrong username or password.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'login_err_ARRAY_2', 'arrays', 'login_err_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Access denied', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'login_err_ARRAY_3', 'arrays', 'login_err_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Account is disabled', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'login_err_ARRAY_4', 'arrays', 'login_err_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Invalid data', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lnkBack', 'backend', 'Link Back', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Back', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'payment_methods_ARRAY_bank', 'arrays', 'payment_methods_ARRAY_bank', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bank account', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_price_security', 'frontend', 'front_booking_price_security', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Security deposit', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_price_tax', 'frontend', 'front_booking_price_tax', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Tax payment', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_price_deposit', 'frontend', 'front_booking_price_deposit', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Deposit payment', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashProperty', 'backend', 'Dashboard / Property', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashReservation', 'backend', 'Dashboard / Reservation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashUser', 'backend', 'Dashboard / User', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'user', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashNight', 'backend', 'Dashboard / Night', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Night', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_address_not_found', 'backend', 'Listings / Address not found', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Address not found', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_exp_date_plus_30', 'backend', 'Listings / Expiration date +30 days', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Expiration date +30 days', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_view_reservations', 'backend', 'Listings / View reservations', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'View reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_image', 'backend', 'Listings / Image', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Image', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_ref_id', 'backend', 'Listings / Ref ID', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Ref ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_owner', 'backend', 'Listings / Owner', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_expire', 'backend', 'Listings / Expire', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Expire', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_publish', 'backend', 'Listings / Publish', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Publish', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_active', 'backend', 'Listings / Active', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Active', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_inactive', 'backend', 'Listings / Inactive', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Inactive', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_exp_date', 'backend', 'Listings / Exp.date', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Exp.date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_delete_selected', 'backend', 'Listings / Delete selected', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Delete selected', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_published', 'backend', 'Listings / Published', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Published', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_not_published', 'backend', 'Listings / Not published', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Not published', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_extend_exp_date', 'backend', 'Listings / Extend expiration date', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Extend expiration date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_delete_confirm', 'backend', 'Listings / Are you sure you want to delete selected properties?', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Are you sure you want to delete selected property(s)?', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_delete_confirmation', 'backend', 'Listings / Delete confirmation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Are you sure you want to delete selected entry(s)?', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_extra_property', 'backend', 'Extras / Type: property', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_extra_community', 'backend', 'Extras / Type: community', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Community', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnDelete', 'backend', 'Button Delete', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Delete', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'res_date_from', 'backend', 'Reservations / Date from', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Date from', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'res_date_to', 'backend', 'Reservations / Date to', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Date to', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'res_listing', 'backend', 'Reservations / Listing', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Listing', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnContinue', 'backend', 'Button Continue', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Continue', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_email_taken', 'backend', 'Users / Email already taken', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email address is already in use.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'revert_status', 'backend', 'Revert status', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Revert status', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblExport', 'backend', 'Export', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Export', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AU02', 'arrays', 'error_titles_ARRAY_AU02', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Oops! Failed to update user.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AU02', 'arrays', 'error_bodies_ARRAY_AU02', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'An error occurred when trying to update user.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL02', 'arrays', 'error_titles_ARRAY_AL02', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Oops! Failed to update property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL02', 'arrays', 'error_bodies_ARRAY_AL02', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'An error occurred when trying to update property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AR02', 'arrays', 'error_titles_ARRAY_AR02', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Oops! Failed to update reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AR02', 'arrays', 'error_bodies_ARRAY_AR02', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'An error occurred when trying to update reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AA14', 'arrays', 'error_titles_ARRAY_AA14', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Oops! Failed to update user profile.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AA14', 'arrays', 'error_bodies_ARRAY_AA14', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', ' An error occurred when trying to update user profile.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingSeo', 'backend', 'Listing / SEO', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'SEO', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingMetaTitle', 'backend', 'Listing / Meta title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Meta title', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingMetaKeywords', 'backend', 'Listing / Meta keywords', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Meta keywords', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingMetaDesc', 'backend', 'Listing / Meta description', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Meta description', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallPhp1_2a', 'backend', 'Install (Step 2a)', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Step 2a (Optional). Copy and paste the code below inside the &lt;head&gt; part of your page, where the meta tags will be printed.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_period_note', 'backend', 'Submissions / Period note', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You can create different periods for the properties to be posted on your website. Set different price for each period or 0 if you want to add a free period.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingGMapNote', 'backend', 'Listings / Google Maps note', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Click on the button to find address coordinates. You can also enter long/lat coordinates for your property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL41', 'arrays', 'error_titles_ARRAY_AL41', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Photos', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL41', 'arrays', 'error_bodies_ARRAY_AL41', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Upload as many images as you want for this property. You can resize, crop, rotate, watermark and complress the uploaded images. Drag & drop to change their order.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notify_email_ARRAY_1', 'arrays', 'notify_email_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New user registration', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notify_email_ARRAY_2', 'arrays', 'notify_email_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New property added', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notify_email_ARRAY_3', 'arrays', 'notify_email_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New reservation - all properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notify_email_ARRAY_4', 'arrays', 'notify_email_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New reservation - my properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notify_email_ARRAY_5', 'arrays', 'notify_email_ARRAY_5', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservation cancelled - all properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notify_email_ARRAY_6', 'arrays', 'notify_email_ARRAY_6', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservation cancelled - my properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblNotifyEmail', 'backend', 'User / Email notifications', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email notifications', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblNotifySms', 'backend', 'User / Sms notifications', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Sms notifications', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuNotifications', 'backend', 'Menu Notifications', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Notifications', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_email_new_user', 'backend', 'Notifications / New user registration', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New user registration', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_email_new_property', 'backend', 'Options / New property added', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New property added', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_email_new_reservation', 'backend', 'Options / New reservation received', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'New reservation received', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_email_reservation_cancelled', 'backend', 'Options / Reservation cancelled', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservation cancelled', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'tabEmails', 'backend', 'Tab / Emails', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Emails', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'tabSms', 'backend', 'Tab / Sms', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Sms', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AO04', 'arrays', 'error_bodies_ARRAY_AO04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Your preferences have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AO04', 'arrays', 'error_titles_ARRAY_AO04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Notifications Tab Updated', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoNotificationsEmailTitle', 'backend', 'Infobox / Email notifications title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email notifications', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoNotificationsSmsTitle', 'backend', 'Infobox / Sms notifications title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Sms notifications', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoNotificationsEmailBody', 'backend', 'Infobox / Email notifications body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Different email notifications will be sent when various events happen. You can edit each of the Users and set which emails to receive.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoNotificationsSmsBody', 'backend', 'Infobox / Sms notifications body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Different SMS notifications will be sent when various events happen. You can edit each of the Users and set which SMS messages to receive. Under SMS tab you need to input your API key for our SMS gateway.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblPhone', 'backend', 'Phone', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Phone', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_payment_paypal_title', 'frontend', 'front_payment_paypal_title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Vacation Rentals', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_payment_authorize_title', 'frontend', 'front_payment_authorize_title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Vacation Rentals', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_subject', 'backend', 'Notifications / Subject', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Subject', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_send_email', 'backend', 'opt_o_send_email', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Send email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_smtp_host', 'backend', 'opt_o_smtp_host', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'SMTP Host', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_smtp_port', 'backend', 'opt_o_smtp_port', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'SMTP Port', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_smtp_user', 'backend', 'opt_o_smtp_user', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'SMTP Username', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_smtp_pass', 'backend', 'opt_o_smtp_pass', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'SMTP Password', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashFeatured', 'backend', 'Dashboard / Featured properties', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Featured properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9996', 'arrays', 'status_ARRAY_9996', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Missing or empty parameters.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_bank', 'frontend', 'front_booking_bank', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Bank account', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblUserEmailTip', 'backend', 'User / Email notifications tip', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Select the email notifications to be sent to this user.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblUserSmsTip', 'backend', 'User / Sms notifications tip', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Select the SMS notifications to be sent to this user.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_body_new_user', 'backend', 'Notifications / Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Body\r\n<br />\r\n<br />Available tokens:\r\n<br />{Name}\r\n<br />{Email}', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_body_new_property', 'backend', 'Notifications / Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Body\r\n<br />\r\n<br />Available tokens:\r\n<br />{PropertyID}\r\n<br />{RefID}', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_body_new_reservation', 'backend', 'Notifications / Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Body\r\n<br />\r\n<br />Available tokens:\r\n<br />{ReservationID}', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL91', 'arrays', 'error_titles_ARRAY_AL91', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservation Terms and Confirmation emails', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL91', 'arrays', 'error_bodies_ARRAY_AL91', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email notifications will be sent to people who make a reservation after reservation form is completed or/and payment is made. Suppored tokens to be used in the email are: {Name} - customer''s name; {Email} - customer''s e-mail; {Phone} - phone number; {Notes} - additional notes; {CCType} - CC type; {CCNum} - CC number; {CCExp} - CC exp. date; {CCSec} - CC security code; {PaymentMethod} - payment method; {StartDate} - start date;{EndDate} - end date; {Price} - price; {Deposit} - deposit; {Security} - security amount; {Tax} - tax; {Total} - total price; {ListingID} - property ID; {ListingRefID} - property ref.ID; {ReservationID} - reservation ID; {ReservationUUID} - reservation unique ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingTermsTip', 'backend', 'Listings / Terms tooltip', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Enter terms and conditions policy for making a reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_state', 'frontend', 'front_search_state', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'State', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_sort_by', 'backend', 'Options / Property display order', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property display order', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_login_note', 'frontend', 'front_login_note', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Please enter your Email and Password, to log into your account.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_b_tax_type_ARRAY_1', 'arrays', 'listing_b_tax_type_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Amount', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_b_tax_type_ARRAY_2', 'arrays', 'listing_b_tax_type_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Percent', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_cc_code', 'arrays', 'front_sys_ARRAY_bf_cc_code', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Valid CC Security code is required', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_cc_num', 'arrays', 'front_sys_ARRAY_bf_cc_num', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Valid CC Number is required', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_cc_code_mis', 'arrays', 'front_sys_ARRAY_bf_cc_code_mis', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Security code is required', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_cc_num_mis', 'arrays', 'front_sys_ARRAY_bf_cc_num_mis', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Number is required', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_cc_exp', 'arrays', 'front_sys_ARRAY_bf_cc_exp', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Valid CC Expiration date is required', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_cc_exp_mis', 'arrays', 'front_sys_ARRAY_bf_cc_exp_mis', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Expiration date is required', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_cc_type', 'arrays', 'front_sys_ARRAY_bf_cc_type', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Valid CC Type is required', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_cc_type_mis', 'arrays', 'front_sys_ARRAY_bf_cc_type_mis', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CC Type is required', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_email_password_reminder', 'backend', 'Notifications / Password reminder', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password reminder', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_reg_verification', 'arrays', 'front_sys_ARRAY_reg_verification', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Captcha is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_body_forgot_password', 'backend', 'Notifications / Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Body\r\n<br />\r\n<br />Available tokens:\r\n<br />{Name}\r\n<br />{Email}\r\n<br />{Password}', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9901', 'arrays', 'status_ARRAY_9901', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9902', 'arrays', 'status_ARRAY_9902', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9903', 'arrays', 'status_ARRAY_9903', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Confirm password is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9904', 'arrays', 'status_ARRAY_9904', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Name is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9905', 'arrays', 'status_ARRAY_9905', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Captcha is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9906', 'arrays', 'status_ARRAY_9906', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email couldn''t be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9907', 'arrays', 'status_ARRAY_9907', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password couldn''t be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9908', 'arrays', 'status_ARRAY_9908', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Confirm password couldn''t be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9909', 'arrays', 'status_ARRAY_9909', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Name couldn''t be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9910', 'arrays', 'status_ARRAY_9910', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Captcha couldn''t be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9911', 'arrays', 'status_ARRAY_9911', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Captcha doesn''t match.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9912', 'arrays', 'status_ARRAY_9912', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email is not valid.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'status_ARRAY_9913', 'arrays', 'status_ARRAY_9913', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password and Confirm password doesn''t match.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationDateRangeValidation', 'backend', 'Reservation / Date range validation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Date range is not available', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationNumDaysValidation', 'backend', 'Reservation / Number of days validation ', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Number of days(nights) is out of range.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL20', 'arrays', 'error_titles_ARRAY_AL20', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Price warning', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL20', 'arrays', 'error_bodies_ARRAY_AL20', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Price''s overlap can lead to unexpected results.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingTermsSubject', 'backend', 'Listing / Terms subject', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Subject', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_map', 'frontend', 'front_search_map', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Search on map', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_clear_map', 'frontend', 'front_clear_map', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Clear map', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAuthorizeHashText', 'backend', 'Listing / Authorize MD5 Hash Text', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'This is your Authorize.net MD5 hash value.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAuthorizeHash', 'backend', 'Listing / Authorize MD5 Hash', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Authorize.net MD5 Hash value:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'res_uuid', 'backend', 'Reservations / Unique ID', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Unique ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_email_welcome_msg', 'backend', 'Notifications / Welcome message', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Welcome message', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_body_welcome_msg', 'backend', 'Notifications / Body', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Body\r\n<br />\r\n<br />Available tokens:\r\n<br />{Name}\r\n<br />{Email}\r\n<br />{Password}', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_city', 'frontend', 'front_search_city', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'City', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuMap', 'backend', 'Menu Map', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Map', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_lang_store', 'backend', 'Options / Selected language stored in', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Selected language stored in', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallConfig', 'backend', 'Install Config', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Install config', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallConfigLocale', 'backend', 'Install Config Locale', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Select default language:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallConfigLang', 'backend', 'Install Config Language', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Language icons', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_duplicate_ref_id', 'backend', 'Property / RefID', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property with such ID exists. Enter another unique ID.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoTermsTitle', 'backend', 'Infobox / Terms and Conditions', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Terms and Conditions', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoTermsDesc', 'backend', 'Infobox / Terms and Conditions', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Enter terms and conditions policy for making a reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoEmailsTitle', 'backend', 'Infobox / Confirmation emails', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Confirmation emails', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoConfirmationEmailsDesc', 'backend', 'Infobox / Confirmation emails', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email notifications will be sent to people who make a reservation after reservation form is completed or/and payment is made. Supported tokens to be used in the email are: \r\n<br/><br/>\r\n<table style="width:100%;">\r\n	<tr>\r\n		<td style="width: 47%;">\r\n			{Name} - customer''s name<br/>\r\n			{Email} - customer''s e-mail<br/>\r\n			{Phone} - phone number<br/>\r\n			{Notes} - additional notes<br/>\r\n			{ListingID} - property ID<br/>\r\n			{ListingRefID} - property ref.ID<br/>\r\n			{ReservationID} - reservation ID<br/>\r\n			{ReservationUUID} - reservation unique ID<br/>\r\n			{CancelURL} - cancel reservation URL<br/>\r\n			{StartDate} - start date<br/>\r\n			{EndDate} - end date\r\n		</td>\r\n		<td style="width: 50%;">\r\n			{Price} - price<br/>\r\n			{Deposit} - deposit<br/>\r\n			{Security} - security amount<br/>\r\n			{PaymentMethod} - payment method<br/>\r\n			{Tax} - tax<br/>\r\n			{Total} - total price<br/>\r\n			{CCType} - CC type<br/>\r\n			{CCNum} - CC number<br/>\r\n			{CCExp} - CC exp. date<br/>\r\n			{CCSec} - CC security code\r\n		</td>\r\n	</tr>\r\n</table>', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblTermsAndConditions', 'backend', 'Label / Terms & conditions', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Terms & conditions', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblSubject', 'backend', 'Label / Subject', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Subject', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblMessage', 'backend', 'Label / Message', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Message', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_hidden', 'backend', 'Label / Hidden', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Hidden', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblLatestReservation', 'backend', 'Label / Latest reservation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Latest reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblOn', 'backend', 'Label / on', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'on', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_time_format', 'backend', 'Options / Time format', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Time format', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnAddProperty', 'backend', 'Buttton /Add property', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingsTitle', 'backend', 'Infobox / List of properties', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'List of properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingsDesc', 'backend', 'Infobox / List of properties', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You can see below the list of properties. In order to add new property, click on the button "+ Add property". You can also click on the pencil icon on the corresponding entry to view or edit the property information.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnAddReservation', 'backend', 'Button / Add reservation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoReservationsTitle', 'backend', 'Infobox / List of reservations', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'List of reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoReservationsDesc', 'backend', 'Infobox / List of reservations', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You can find below the list of reservations made on the system. If you want to add new reservation, click on the button "+ Add reservation".', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoAddReservationTitle', 'backend', 'Infobox / Add reservation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoAddReservationDesc', 'backend', 'Infobox / Add reservation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Fill in the form below and click "Save" button to add new reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUpdateReservationTitle', 'backend', 'Infobox / Update reservation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Update reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUpdateReservationDesc', 'backend', 'Infobox / Update reservation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You can make change on the form below and click "Save" button to edit the reservation information.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUsersTitle', 'backend', 'Infobox / List of users', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'List of users', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUsersDesc', 'backend', 'Infobox / List of users', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You can see below the list of users. In order to add new user, you need to click on the button "+ Add user".', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnAddUser', 'backend', 'Button / + Add user', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', '+ Add user', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoAddUserTitle', 'backend', 'Infobox / Add user', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Add user', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoAddUserDesc', 'backend', 'Infobox / Add user', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'There are three types of users - Admin, Editor, and Owner. Admin will have permissions to access everything from the back-end panel. Editors can access to Properties and Reservations. Owners can only access to Properties and Reservation that are assigned to them. Please fill in the form below and click on the "Save" button to add new user.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUpdateUserTitle', 'backend', 'Infobox / Update user', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Update user', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUpdateUserDesc', 'backend', 'Infobox / Update user', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You can make any change on the form below and click "Save" button to update user information.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_theme', 'backend', 'Options / Theme', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallTheme', 'backend', 'Label / Choose theme', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Choose theme', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCurrentlyInUse', 'backend', 'Label / Currently in use', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Currently in use', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnUseThisTheme', 'backend', 'Label / Use this theme', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Use this theme', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'option_themes_ARRAY_1', 'arrays', 'option_themes_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme 1', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'option_themes_ARRAY_2', 'arrays', 'option_themes_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme 2', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'option_themes_ARRAY_3', 'arrays', 'option_themes_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme 3', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'option_themes_ARRAY_4', 'arrays', 'option_themes_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme 4', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'option_themes_ARRAY_5', 'arrays', 'option_themes_ARRAY_5', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme 5', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'option_themes_ARRAY_6', 'arrays', 'option_themes_ARRAY_6', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme 6', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'option_themes_ARRAY_7', 'arrays', 'option_themes_ARRAY_7', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme 7', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'option_themes_ARRAY_8', 'arrays', 'option_themes_ARRAY_8', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme 8', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'option_themes_ARRAY_9', 'arrays', 'option_themes_ARRAY_9', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme 9', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'option_themes_ARRAY_10', 'arrays', 'option_themes_ARRAY_10', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Theme 10', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallCode', 'backend', 'Label / Install code', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Copy and paste the code below into your html code, where properties will be displayed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuInstallPreview', 'backend', 'Menu / Install & Preview', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Install & Preview', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoThemeTitle', 'backend', 'Infobox / Preview front end', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Preview front end', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoThemeDesc', 'backend', 'Infobox / Preview front end', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'There are multiple color schemes available for the front end. Click on each of the thumbnails below to preview it. Click on "Use this theme" button for the theme you want to use.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblProperty', 'backend', 'Label / Property', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingDetailsTitle', 'backend', 'Infobox / Property details', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property details', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingDetailsDesc', 'backend', 'Infobox / Property details', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You can fill in the fields below to set the detail information for the selected property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingExtrasTitle', 'backend', 'Infobox / Property extras', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Property extras', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingExtrasDesc', 'backend', 'Infobox / Property extras', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'There are two types of extras that you can assign for the selected property - Property Features and Community Features. ', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingSEOTitle', 'backend', 'Infobox / SEO settings', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'SEO settings', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoListingSEODesc', 'backend', 'Infobox / SEO settings', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'For search engines it is important that your web pages have Meta tags. These Meta tags refer to your listing details page. They not only give relevant information to the search engines, but are usually used as snippets when the page appears in a search engine results page (as a result of a conducted search). So, use them to define before searchers that use Google, Yahoo or Bing what is this page for.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAllowCashPayments', 'backend', 'Label / Allow cash payments', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Allow cash payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'payment_methods_ARRAY_cash', 'arrays', 'payment_methods_ARRAY_cash', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Cash', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingEmails', 'backend', 'Label / Emails', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Emails', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_all_properties', 'frontend', 'Label / All properties', 'script', '2015-06-04 07:20:29');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'All properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_login_signup', 'frontend', 'Label / Login / Signup', 'script', '2015-06-04 07:21:25');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Login / Signup', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_days_ARRAY_0', 'arrays', 'short_days_ARRAY_0', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Su', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_days_ARRAY_1', 'arrays', 'short_days_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Mo', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_days_ARRAY_2', 'arrays', 'short_days_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Tu', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_days_ARRAY_3', 'arrays', 'short_days_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'We', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_days_ARRAY_4', 'arrays', 'short_days_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Th', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_days_ARRAY_5', 'arrays', 'short_days_ARRAY_5', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Fr', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'short_days_ARRAY_6', 'arrays', 'short_days_ARRAY_6', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Sa', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_location', 'frontend', 'Label / Location', 'script', '2015-06-04 09:01:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Location', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_button_full_details', 'frontend', 'Button / Full Details', 'script', '2015-06-04 09:45:01');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Full Details', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_period', 'frontend', 'Label / Period', 'script', '2015-06-04 12:04:52');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Period', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_sys_ARRAY_bf_period', 'arrays', 'front_sys_ARRAY_bf_period', 'script', '2015-06-05 05:17:42');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Period is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'price_per_ARRAY_1', 'arrays', 'price_per_ARRAY_1', 'script', '2015-06-08 12:29:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'per day', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'price_per_ARRAY_2', 'arrays', 'price_per_ARRAY_2', 'script', '2015-06-08 12:29:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'per night', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservations', 'backend', 'Label / reservations', 'script', '2015-06-11 10:34:57');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDulicatedUniqueID', 'backend', 'Label / Duplicated unique ID', 'script', '2015-06-11 10:45:05');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Duplicated unique ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_menu_map', 'frontend', 'Label / Map', 'script', '2015-06-11 11:44:52');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Map', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblQuickLinks', 'backend', 'Label / Quick links', 'script', '2015-06-12 03:53:11');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Quick links', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblFrom', 'backend', 'Label / from', 'script', '2015-06-12 03:56:23');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'from', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblFeaturedProperties', 'backend', 'Label / Featured properties', 'script', '2015-06-12 04:08:26');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Featured properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblActiveProperties', 'backend', 'Label / Active properties', 'script', '2015-06-12 04:09:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Active properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblPropertiesToExpire', 'backend', 'Label / Properties to expire', 'script', '2015-06-12 04:15:17');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Properties to expire', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblExpiredProperties', 'backend', 'Label / Expired properties', 'script', '2015-06-12 04:25:41');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Expired properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationsMadeToday', 'backend', 'Label / Reservations made today', 'script', '2015-06-12 04:29:11');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservations made today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblPendingReservations', 'backend', 'Label / Pending reservations', 'script', '2015-06-12 04:37:10');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Pending reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblUpcomingReservations', 'backend', 'Label / Upcoming reservations', 'script', '2015-06-12 04:37:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Upcoming reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblQuickPreview', 'backend', 'Label / Quick preview', 'script', '2015-06-12 04:39:07');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Quick preview', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCopyFrom', 'backend', 'Label / Copy from', 'script', '2015-06-12 04:53:08');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Copy from', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnCopy', 'backend', 'Button / Copy', 'script', '2015-06-12 04:53:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Copy', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCopyConfirmation', 'backend', 'Button / Copy confirmation', 'script', '2015-06-12 04:54:12');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Copy confirmation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCopyBookingsText', 'backend', 'Button / Copy bookings', 'script', '2015-06-12 05:31:13');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Are you sure that you want to copy booking options from the selected property to current property?', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCopyTermsText', 'backend', 'Button / Copy terms', 'script', '2015-06-12 04:56:13');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Are you sure that you want to copy booking terms from the selected property to current property?', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCopyEmailsText', 'backend', 'Button / Copy emails', 'script', '2015-06-12 04:56:43');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Are you sure that you want to copy email notifications from the selected property to current property?', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL11', 'arrays', 'error_titles_ARRAY_AL11', 'script', '2015-06-12 05:17:39');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Options copied', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL11', 'arrays', 'error_bodies_ARRAY_AL11', 'script', '2015-06-12 05:18:17');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Booking options have been copied.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL12', 'arrays', 'error_titles_ARRAY_AL12', 'script', '2015-06-12 05:18:44');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Terms copied', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL12', 'arrays', 'error_bodies_ARRAY_AL12', 'script', '2015-06-12 05:19:17');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Terms and conditions have been copied.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AL13', 'arrays', 'error_titles_ARRAY_AL13', 'script', '2015-06-12 05:19:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Emails copied', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AL13', 'arrays', 'error_bodies_ARRAY_AL13', 'script', '2015-06-12 05:20:05');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email notifications have been copied.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'buttons_ARRAY_yes', 'arrays', 'buttons_ARRAY_yes', 'script', '2015-06-12 05:31:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Yes', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'buttons_ARRAY_no', 'arrays', 'buttons_ARRAY_no', 'script', '2015-06-12 05:32:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_reset', 'frontend', 'Label / Reset', 'script', '2015-06-12 07:08:36');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reset', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnCopyBookings', 'backend', 'Button / Copy Bookings options from', 'script', '2015-06-12 11:48:59');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Copy Bookings options from', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnCopyEmails', 'backend', 'Button / Copy Emails from', 'script', '2015-06-12 11:52:26');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Copy Emails from', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnCopyTerms', 'backend', 'Button / Copy Terms from', 'script', '2015-06-12 11:52:53');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Copy Terms from', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'filter_ARRAY_expired', 'arrays', 'filter_ARRAY_expired', 'script', '2015-06-15 12:48:26');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Expired', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_search_results', 'frontend', 'Label / Search results', 'script', '2015-06-16 05:00:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Search results', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_price_per_day', 'frontend', 'Label / Price per day', 'script', '2015-06-17 12:24:08');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Price per day', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_price_per_night', 'frontend', 'Label / Price per night', 'script', '2015-06-17 12:24:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Price per night', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_website_seo', 'backend', 'Options / Enable SEO friendly links', 'script', '2015-07-16 05:18:59');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Enable SEO friendly links', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'enum_arr_ARRAY_popularity', 'arrays', 'enum_arr_ARRAY_popularity', 'script', '2015-07-31 03:58:53');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Popularity', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'enum_arr_ARRAY_created_asc', 'arrays', 'enum_arr_ARRAY_created_asc', 'script', '2015-07-31 03:59:24');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Date added ASC', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'enum_arr_ARRAY_created_desc', 'arrays', 'enum_arr_ARRAY_created_desc', 'script', '2015-07-31 03:59:44');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Date added DESC', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'enum_arr_ARRAY_random', 'arrays', 'enum_arr_ARRAY_random', 'script', '2015-07-31 04:00:13');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Random', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'enum_arr_ARRAY_Yes', 'arrays', 'enum_arr_ARRAY_Yes', 'script', '2015-07-31 04:02:48');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Yes', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'enum_arr_ARRAY_No', 'arrays', 'enum_arr_ARRAY_No', 'script', '2015-07-31 04:03:09');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'enum_arr_ARRAY_smtp', 'arrays', 'enum_arr_ARRAY_smtp', 'script', '2015-07-31 04:05:43');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'SMTP', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'enum_arr_ARRAY_mail', 'arrays', 'enum_arr_ARRAY_mail', 'script', '2015-07-31 04:06:20');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'PHP mail()', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblSendTo', 'backend', 'Label / Send to', 'script', '2015-09-21 08:37:48');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Send to', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_property_reserved', 'frontend', 'Label / Send to', 'script', '2015-10-13 04:29:58');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'The property was already reserved in this period.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_forgot_password', 'frontend', 'Label / Forgot password', 'script', '2015-10-13 04:52:16');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Forgot password', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'cancel_err_ARRAY_200', 'arrays', 'cancel_err_ARRAY_200', 'script', '2015-10-21 11:12:35');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'The reservation has been cancelled successfully.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'cancel_err_ARRAY_1', 'arrays', 'cancel_err_ARRAY_1', 'script', '2015-10-21 11:13:01');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Missing parameters', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'cancel_err_ARRAY_2', 'arrays', 'cancel_err_ARRAY_2', 'script', '2015-10-21 11:13:36');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservation with such ID does not exist.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'cancel_err_ARRAY_3', 'arrays', 'cancel_err_ARRAY_3', 'script', '2015-10-21 11:14:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Security hash did not match.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'cancel_err_ARRAY_4', 'arrays', 'cancel_err_ARRAY_4', 'script', '2015-10-21 11:15:12');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservation is already cancelled.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_button_confirm', 'frontend', 'Button / Confirm', 'script', '2015-10-21 11:19:22');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Confirm', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSeo', 'backend', 'Label / SEO', 'script', '2016-09-06 05:42:46');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'SEO', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSeoTitle', 'backend', 'Label / SEO settings', 'script', '2016-09-06 05:43:42');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'SEO settings', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSeoDesc', 'backend', 'Label / SEO settings', 'script', '2016-09-06 05:44:30');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'For search engines it is important that your web pages have Meta tags. These Meta tags refer to main listing page.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblMetaTitle', 'backend', 'Label / Meta title', 'script', '2016-09-06 05:51:11');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Meta title', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblMetaKeywords', 'backend', 'Label / Meta keywords', 'script', '2016-09-06 05:51:33');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Meta keywords', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblMetaDescription', 'backend', 'Label / Meta description', 'script', '2016-09-06 05:51:55');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Meta description', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_max', 'frontend', 'Label / Max', 'script', '2016-10-03 12:21:04');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Max', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_min', 'frontend', 'Label / Min', 'script', '2016-10-03 12:21:23');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Min', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblAll', 'backend', 'Label / All', 'script', '2016-10-04 06:37:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'All', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblIntegrateSearchForm', 'backend', 'Label / Integrate search form', 'script', '2016-10-04 10:10:10');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Integrate search form', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_google_map_api', 'backend', 'Options / Google Map API key', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Google Map API key', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AR21', 'arrays', 'error_titles_ARRAY_AR21', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Export reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AR21', 'arrays', 'error_bodies_ARRAY_AR21', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'You can export reservations in different formats. You can either download a file with reservation details or use a link for a feed which load all the reservations.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'export_formats_ARRAY_ical', 'arrays', 'export_formats_ARRAY_ical', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'iCal', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'export_formats_ARRAY_xml', 'arrays', 'export_formats_ARRAY_xml', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'XML', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'export_formats_ARRAY_csv', 'arrays', 'export_formats_ARRAY_csv', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'CSV', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'export_types_ARRAY_file', 'arrays', 'export_types_ARRAY_file', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'File', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'export_types_ARRAY_feed', 'arrays', 'export_types_ARRAY_feed', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Feed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'export_periods_ARRAY_next', 'arrays', 'export_periods_ARRAY_next', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Coming', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'export_periods_ARRAY_last', 'arrays', 'export_periods_ARRAY_last', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Created or Modified', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnExport', 'backend', 'Button / Export', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Export', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblFormat', 'backend', 'Label / Format', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Format', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationsMade', 'backend', 'Label / reservations made', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'reservations made', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblComingReservations', 'backend', 'Label / coming reservations ', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'coming reservations ', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationsFeedURL', 'backend', 'Label / Reservations Feed URL', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservations Feed URL', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnGetFeedURL', 'backend', 'Button / Get Feed URL', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Get Feed URL', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCalendar', 'backend', 'Label / Calendar', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Calendar', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoReservationFeedTitle', 'backend', 'Infobox / Reservations Feed URL', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservations Feed URL', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoReservationFeedDesc', 'backend', 'Infobox / Reservations Feed URL', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Use the URL below to have access to all reservations. Please, note that if you change the password the URL will change too as password is used in the URL itself so no one else can open it.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblEnterPassword', 'backend', 'Label / Enter password', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Enter password', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblNoAccessToFeed', 'backend', 'Label / No access to feed', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'No access to feed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'coming_arr_ARRAY_1', 'arrays', 'coming_arr_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'coming_arr_ARRAY_2', 'arrays', 'coming_arr_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Tomorrow', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'coming_arr_ARRAY_3', 'arrays', 'coming_arr_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'This week', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'coming_arr_ARRAY_4', 'arrays', 'coming_arr_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Next week', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'coming_arr_ARRAY_5', 'arrays', 'coming_arr_ARRAY_5', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'This month', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'coming_arr_ARRAY_6', 'arrays', 'coming_arr_ARRAY_6', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Next month', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'made_arr_ARRAY_1', 'arrays', 'made_arr_ARRAY_1', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'made_arr_ARRAY_2', 'arrays', 'made_arr_ARRAY_2', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Yesterday', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'made_arr_ARRAY_3', 'arrays', 'made_arr_ARRAY_3', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'This week', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'made_arr_ARRAY_4', 'arrays', 'made_arr_ARRAY_4', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Last week', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'made_arr_ARRAY_5', 'arrays', 'made_arr_ARRAY_5', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'This month', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'made_arr_ARRAY_6', 'arrays', 'made_arr_ARRAY_6', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Last month', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'tabReservations', 'backend', 'Tab / Reservations', 'script', '2016-10-05 08:49:32');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'tabExport', 'backend', 'Tab / Export', 'script', '2016-10-05 08:22:10');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Export', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingBookPending', 'backend', 'Label / Allow users to book Pending booking', 'script', '2016-10-25 08:31:09');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Allow users to book Pending bookings', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDeleteUserConfirmation', 'backend', 'Label / Delete user', 'script', '2016-10-31 04:47:09');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Delete user', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDeleteUserConfirmationDesc', 'backend', 'Label / Delete user', 'script', '2016-10-31 04:56:35');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'User has {PROPERTIES} properties. Properties will be assigned to the administrator. Please confirm you want to delete this user.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDeleteUserConfirmationDesc2', 'backend', 'Label / Delete user', 'script', '2016-10-31 05:00:46');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Are you sure that you want to delete this user?', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDeleteUserConfirmationDesc3', 'backend', 'Label / Delete user', 'script', '2016-10-31 05:01:09');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'User has {PROPERTIES} property. The property will be assigned to the administrator. Please confirm you want to delete this user.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblPeriod', 'backend', 'Label / Period', 'script', '2016-11-07 10:26:19');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Period', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_forgot_password_title', 'frontend', 'Forgot password', 'script', '2016-11-07 11:25:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Forgot password', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_forgot_password_note', 'frontend', 'Forgot password', 'script', '2016-11-07 11:36:41');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Please enter your email address to receive the password. ', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'forgot_error_ARRAY_9901', 'arrays', 'forgot_error_ARRAY_9901', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'forgot_error_ARRAY_9902', 'arrays', 'forgot_error_ARRAY_9902', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email cannot be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'forgot_error_ARRAY_9903', 'arrays', 'forgot_error_ARRAY_9903', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email does not exist in our system.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'forgot_error_ARRAY_9999', 'arrays', 'forgot_error_ARRAY_9999', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Password has been sent to your email address.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_btn_send', 'frontend', 'Label / Send', 'script', '2016-11-07 11:35:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Send', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_forgot_login', 'frontend', 'Label / Login', 'script', '2016-11-07 11:41:58');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Login', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblHomePage', 'backend', 'Label / Home page', 'script', '2017-02-17 04:52:09');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Home page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblMapPage', 'backend', 'Label / Map page', 'script', '2017-02-17 04:52:23');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Map page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblLoginPage', 'backend', 'Label / Login/Signup page', 'script', '2017-02-17 04:52:42');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Login/Signup page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_price_per_selected_range', 'frontend', 'front_booking_price', 'script', '2017-05-03 05:18:02');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Price per selected range', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_booking_total_price', 'frontend', 'Label / Total price', 'script', '2017-05-03 05:31:53');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Total price', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_price_of', 'frontend', 'Label / of', 'script', '2017-05-03 05:33:38');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'of', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_email_address', 'backend', 'Options / Email account for email notifications', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Email account for email notifications', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblOptionEmailTip', 'backend', 'Label / Email tooltip', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Set the email which users will see when they receive emails from the system. Go to Notifications tab to manage automated email notifications.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_button_cancel', 'frontend', 'Button / Cancel', 'script', '2017-07-10 08:59:20');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Cancel', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pj_field_required', 'backend', 'Label / This field is required.', 'script', '2017-07-18 05:37:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'This field is required.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pj_invalid_email', 'backend', 'Label / Please enter a valid email address.', 'script', '2017-07-27 10:12:19');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Please enter a valid email address.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pj_invalid_url', 'backend', 'Label / Please enter a valid URL.', 'script', '2017-07-27 10:07:56');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Please enter a valid URL.', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuGeneral', 'backend', 'Menu General', 'script', '2020-10-19 10:04:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'General', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoGeneralOptionsTitle', 'backend', 'Infobox / General Options', 'script', '2020-10-19 10:10:38');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'General Options', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoGeneralOptionsDesc', 'backend', 'Infobox / General Options', 'script', '2020-10-19 10:11:49');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Here you can set General Options for all properties.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuProperty', 'backend', 'Menu Property', 'script', '2020-10-19 11:15:24');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'alert_del_period_title', 'backend', 'Label / Delete Period', 'script', '2020-10-19 11:49:50');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete Period', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'alert_del_period_text', 'backend', 'Label / Are you sure that you want to delete this period?', 'script', '2020-10-19 11:50:10');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Are you sure that you want to delete this period?', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoNotificationsTitle', 'backend', 'Infobox / Notifications', 'script', '2020-10-20 06:56:53');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Notifications', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoNotificationsDesc', 'backend', 'Infobox / Notifications', 'script', '2020-10-20 06:58:15');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Email notifications will be sent to administrator or owner after new registration or reservation made. If you leave subject field blank no email will be sent.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'recipients_ARRAY_owner', 'arrays', 'recipients_ARRAY_owner', 'script', '2020-10-26 05:40:30');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'recipients_ARRAY_admin', 'arrays', 'recipients_ARRAY_admin', 'script', '2020-10-26 05:40:44');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Administrator', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_recipient', 'backend', 'Label / Messages sent to', 'script', '2020-10-26 05:41:55');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Messages sent to', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_msg_to_owner', 'backend', 'notifications_msg_to_owner', 'script', '2020-10-26 05:54:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Messages sent to Owners', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_msg_to_admin', 'backend', 'notifications_msg_to_admin', 'script', '2020-10-26 05:54:45');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Messages sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_msg_to_default', 'backend', 'notifications_msg_to_default', 'script', '2020-10-26 05:55:01');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Messages sent', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_send', 'backend', 'notifications_send', 'script', '2020-10-26 05:55:37');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Send', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_do_not_send', 'backend', 'notifications_do_not_send', 'script', '2020-10-26 05:55:53');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Do not send', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_new_user', 'arrays', 'notifications_titles_ARRAY_admin_new_user', 'script', '2020-10-26 07:22:42');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New user registration', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_new_user', 'arrays', 'notifications_subtitles_ARRAY_admin_new_user', 'script', '2020-10-26 07:23:35');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to owner when a new registration is made.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_is_active', 'backend', 'notifications_is_active', 'script', '2020-10-26 07:24:10');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Send this message', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_email_new_reservation', 'arrays', 'notifications_ARRAY_owner_email_new_reservation', 'script', '2020-10-26 07:26:29');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_email_reservation_cancelled', 'arrays', 'notifications_ARRAY_owner_email_reservation_cancelled', 'script', '2020-10-26 07:29:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_email_payment', 'arrays', 'notifications_ARRAY_owner_email_payment', 'script', '2020-10-26 07:34:57');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_email_password_reminder', 'arrays', 'notifications_ARRAY_owner_email_password_reminder', 'script', '2020-10-26 07:35:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Password reminder email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_email_welcome_msg', 'arrays', 'notifications_ARRAY_owner_email_welcome_msg', 'script', '2020-10-26 07:36:30');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Welcome email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_sms_new_reservation', 'arrays', 'notifications_ARRAY_owner_sms_new_reservation', 'script', '2020-10-26 07:38:07');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_sms_reservation_cancelled', 'arrays', 'reservation_cancelled', 'script', '2020-10-26 07:38:26');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_main_title', 'backend', 'notifications_main_title', 'script', '2020-10-26 08:00:36');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Notifications', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_main_subtitle', 'backend', 'notifications_main_subtitle', 'script', '2020-10-26 08:01:25');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Automated messages are sent both to owner and administrator(s) on specific events. Select message type to edit it - enable/disable or just change message text. For SMS notifications you need to enable SMS service. See more <a href="https://www.phpjabbers.com/web-sms/" target="_blank">here</a>.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_email_new_reservation', 'arrays', 'notifications_titles_ARRAY_owner_email_new_reservation', 'script', '2020-10-26 08:03:58');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received email sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_email_new_reservation', 'arrays', 'notifications_subtitles_ARRAY_owner_email_new_reservation', 'script', '2020-10-26 08:04:27');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to owner when a new reservation is made.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subject', 'backend', 'notifications_subject', 'script', '2020-10-26 08:05:02');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Subject', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_message', 'backend', 'notifications_message', 'script', '2020-10-26 08:05:13');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Message', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_tokens', 'backend', 'notifications_tokens', 'script', '2020-10-26 08:06:01');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Available Tokens', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_tokens_note', 'backend', 'notifications_tokens_note', 'script', '2020-10-26 08:06:16');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Personalize the message by including any of the available tokens and it will be replaced with corresponding data.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_email_reservation_cancelled', 'arrays', 'notifications_titles_ARRAY_owner_email_reservation_cancelled', 'script', '2020-10-26 08:14:53');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled email sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_email_reservation_cancelled', 'arrays', 'notifications_subtitles_ARRAY_owner_email_reservation_cancelled', 'script', '2020-10-26 08:15:46');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the owner when a client cancels a reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_email_payment', 'arrays', 'notifications_titles_ARRAY_owner_email_payment', 'script', '2020-10-26 08:28:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment email sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_email_payment', 'arrays', 'notifications_subtitles_ARRAY_owner_email_payment', 'script', '2020-10-26 08:29:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the owner when a payment is made for a new reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_email_password_reminder', 'arrays', 'notifications_titles_ARRAY_owner_email_password_reminder', 'script', '2020-10-26 08:29:41');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Password reminder email sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_email_password_reminder', 'arrays', 'notifications_subtitles_ARRAY_owner_email_password_reminder', 'script', '2020-10-26 08:30:45');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the owner when he requests for password recovery.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_email_welcome_msg', 'arrays', 'notifications_titles_ARRAY_owner_email_welcome_msg', 'script', '2020-10-26 08:31:17');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Welcome email sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_email_welcome_msg', 'arrays', 'notifications_subtitles_ARRAY_owner_email_welcome_msg', 'script', '2020-10-26 08:32:05');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the owner when a new registration has been made.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_sms_new_reservation', 'arrays', 'notifications_titles_ARRAY_owner_sms_new_reservation', 'script', '2020-10-26 08:46:17');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received SMS sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_sms_new_reservation', 'arrays', 'notifications_subtitles_ARRAY_owner_sms_new_reservation', 'script', '2020-10-26 08:47:01');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to owner when a new reservation is made.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_sms_reservation_cancelled', 'arrays', 'notifications_titles_ARRAY_owner_sms_reservation_cancelled', 'script', '2020-10-26 08:47:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled SMS sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_sms_reservation_cancelled', 'arrays', 'notifications_subtitles_ARRAY_owner_sms_reservation_cancelled', 'script', '2020-10-26 08:47:56');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the owner when a client cancels a reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_email_new_user', 'arrays', 'notifications_ARRAY_admin_email_new_user', 'script', '2020-10-26 09:00:13');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New owner registration email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_email_new_property', 'arrays', 'notifications_ARRAY_admin_email_new_property', 'script', '2020-10-26 09:37:24');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New property added email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_email_new_reservation', 'arrays', 'notifications_ARRAY_admin_email_new_reservation', 'script', '2020-10-26 09:37:45');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_email_reservation_cancelled', 'arrays', 'notifications_ARRAY_admin_email_reservation_cancelled', 'script', '2020-10-26 09:38:00');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_email_payment', 'arrays', 'notifications_ARRAY_admin_email_payment', 'script', '2020-10-26 09:38:21');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_sms_new_user', 'arrays', 'notifications_ARRAY_admin_sms_new_user', 'script', '2020-10-26 09:39:00');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New owner registration SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_sms_new_property', 'arrays', 'notifications_ARRAY_admin_sms_new_property', 'script', '2020-10-26 09:39:15');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New property added SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_sms_new_reservation', 'arrays', 'notifications_ARRAY_admin_sms_new_reservation', 'script', '2020-10-26 09:39:33');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_sms_reservation_cancelled', 'arrays', 'notifications_ARRAY_admin_sms_reservation_cancelled', 'script', '2020-10-26 09:39:51');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_email_new_user', 'arrays', 'notifications_titles_ARRAY_admin_email_new_user', 'script', '2020-10-26 09:41:19');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New owner registration email sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_email_new_user', 'arrays', 'notifications_subtitles_ARRAY_admin_email_new_user', 'script', '2020-10-26 09:42:54');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the administrator when new owner account is registered.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_email_new_property', 'arrays', 'notifications_titles_ARRAY_admin_email_new_property', 'script', '2020-10-26 09:43:30');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New property added email sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_email_new_property', 'arrays', 'notifications_subtitles_ARRAY_admin_email_new_property', 'script', '2020-10-26 09:43:59');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the administrator when a new property is added.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_email_new_reservation', 'arrays', 'notifications_titles_ARRAY_admin_email_new_reservation', 'script', '2020-10-26 09:44:54');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received email sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_email_new_reservation', 'arrays', 'notifications_subtitles_ARRAY_admin_email_new_reservation', 'script', '2020-10-26 09:45:41');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the administrator when a new reservation is made.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_email_reservation_cancelled', 'arrays', 'notifications_titles_ARRAY_admin_email_reservation_cancelled', 'script', '2020-10-26 09:46:00');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled email sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_email_reservation_cancelled', 'arrays', 'notifications_subtitles_ARRAY_admin_email_reservation_cancelled', 'script', '2020-10-26 09:46:39');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the administrator when a client cancels a reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_email_payment', 'arrays', 'notifications_titles_ARRAY_admin_email_payment', 'script', '2020-10-26 09:47:11');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment email send to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_email_payment', 'arrays', 'notifications_subtitles_ARRAY_admin_email_payment', 'script', '2020-10-26 09:47:44');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the administrator when a payment is made for a new reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_sms_new_user', 'arrays', 'notifications_titles_ARRAY_admin_sms_new_user', 'script', '2020-10-26 09:48:07');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New owner registration SMS send to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_sms_new_user', 'arrays', 'notifications_subtitles_ARRAY_admin_sms_new_user', 'script', '2020-10-26 09:48:45');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the administrator when new owner account is registered.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_sms_new_property', 'arrays', 'notifications_titles_ARRAY_admin_sms_new_property', 'script', '2020-10-26 09:49:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New property added SMS sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_sms_new_property', 'arrays', 'notifications_subtitles_ARRAY_admin_sms_new_property', 'script', '2020-10-26 09:49:37');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the administrator when  a new property is added.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_sms_new_reservation', 'arrays', 'notifications_titles_ARRAY_admin_sms_new_reservation', 'script', '2020-10-26 09:50:22');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received SMS sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_sms_new_reservation', 'arrays', 'notifications_subtitles_ARRAY_admin_sms_new_reservation', 'script', '2020-10-26 09:50:49');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the administrator when a new reservation is made.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_sms_reservation_cancelled', 'arrays', 'notifications_titles_ARRAY_admin_sms_reservation_cancelled', 'script', '2020-10-26 09:51:13');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled SMS sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_sms_reservation_cancelled', 'arrays', 'notifications_subtitles_ARRAY_admin_sms_reservation_cancelled', 'script', '2020-10-26 09:51:41');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the administrator when a client cancels a reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnAddType', 'backend', 'Button / Add Type', 'script', '2020-10-26 12:29:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add Type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnAdvancedSearch', 'backend', 'Button / Advanced search', 'script', '2020-10-30 08:30:59');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Advanced search', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingLocation', 'backend', 'Label / Location', 'script', '2020-10-30 08:37:43');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Location', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingGuests', 'backend', 'Listing / Guests', 'script', '2020-10-30 08:48:53');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Guests', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblTo', 'backend', 'Label / To', 'script', '2020-10-30 08:49:42');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'To', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingMakeActiveUntil', 'backend', 'Label / Make active until', 'script', '2020-11-02 03:58:50');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Make active until', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblUnlimited', 'backend', 'Label / Unlimited', 'script', '2020-11-02 03:59:30');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Unlimited', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblSetDate', 'backend', 'Label / Set date', 'script', '2020-11-02 03:59:54');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Set date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingMakeFeaturedUntil', 'backend', 'Label / Make featured until', 'script', '2020-11-02 04:02:47');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Make featured until', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUpdatePropertyTitle', 'backend', 'Infobox / Edit property', 'script', '2020-11-02 07:38:14');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Edit property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUpdatePropertyDesc', 'backend', 'Infobox / Edit property', 'script', '2020-11-02 07:39:12');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'You can make any changes on the form below to update property information.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingAmenities', 'backend', 'Label / Amenities', 'script', '2020-11-05 03:00:29');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Amenities', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingBookingOptions', 'backend', 'Label / Booking Options', 'script', '2020-11-05 03:01:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Booking Options', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPayments', 'backend', 'Label / Payments', 'script', '2020-11-05 03:02:01');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingEmailNotifications', 'backend', 'Label / Email notifications', 'script', '2020-11-05 03:02:44');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Email notifications', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingICalFeeds', 'backend', 'Label / iCal feeds', 'script', '2020-11-05 03:03:15');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'iCal feeds', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingReviews', 'backend', 'Label / Reviews', 'script', '2020-11-05 03:03:33');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reviews', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingTotalReservations', 'backend', 'Label / Total reservations', 'script', '2020-11-05 05:16:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Total reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblViewAll', 'backend', 'Label / view all', 'script', '2020-11-05 05:17:52');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'view all', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingBriefDescription', 'backend', 'Label / Brief description', 'script', '2020-11-05 08:31:32');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Brief description', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingFullDescription', 'backend', 'Label / Full description', 'script', '2020-11-05 08:34:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Full description', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingGoogleMapAddress', 'backend', 'Label / Google Map address', 'script', '2020-11-05 12:37:45');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Google Map address', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoPaymentsDesc', 'backend', 'Infobox / Payment description', 'script', '2020-11-05 14:03:20');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Choose payment gateways to be used to collect payment fees for reservations made for this property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCopyTermsFrom', 'backend', 'Label / copy terms', 'script', '2020-11-05 14:06:50');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Copy terms from another property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblUntil', 'backend', 'Label / until', 'script', '2020-11-06 02:41:11');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'until', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblExpireOn', 'backend', 'Label / expire on', 'script', '2020-11-06 02:44:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'expire on', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoPricesNotes', 'backend', 'Label / Price notes', 'script', '2020-11-06 04:50:08');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Select date range and add price, then click Save to confirm.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPricePerDay', 'backend', 'Label / Per day', 'script', '2020-11-06 04:53:12');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Per day', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPriceWeekendDay', 'backend', 'Label / Weekend day', 'script', '2020-11-06 04:53:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Weekend day', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPriceSpecialWeekly', 'backend', 'Label / Special weekly', 'script', '2020-11-06 04:54:38');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Special weekly', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingPriceNotes', 'backend', 'Label / Notes', 'script', '2020-11-06 04:54:57');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Notes', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pj_field_number', 'backend', 'Label / Please enter a valid number.', 'script', '2020-11-06 05:02:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Please enter a valid number.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnAddPrice', 'backend', 'Button / Add price', 'script', '2020-11-06 05:05:35');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add price', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'script_offline_payment_methods', 'backend', 'Label / Offline Payment Methods', 'script', '2020-11-06 08:02:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Offline Payment Methods', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'payment_methods_ARRAY_paypal', 'arrays', 'payment_methods_ARRAY_paypal', 'plugin', '2020-11-06 08:31:02');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'PayPal', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuOwners', 'backend', 'Menu / Owners', 'script', '2020-11-06 08:43:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Owners', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AOW01', 'arrays', 'error_titles_ARRAY_AOW01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Owner updated!', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AOW01', 'arrays', 'error_bodies_ARRAY_AOW01', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'All the changes made to this owner have been saved. ', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AOW03', 'arrays', 'error_titles_ARRAY_AOW03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Owner added!', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AOW03', 'arrays', 'error_bodies_ARRAY_AOW03', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'The owner has been added into the system.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AOW04', 'arrays', 'error_titles_ARRAY_AOW04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Owner not addeD!', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AOW04', 'arrays', 'error_bodies_ARRAY_AOW04', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'The owner could not be added into the system successfully.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AOW08', 'arrays', 'error_titles_ARRAY_AOW08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Owner not found!', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AOW08', 'arrays', 'error_bodies_ARRAY_AOW08', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'The owner you are looking for is missing. Please try again.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infobOwnersTitle', 'backend', 'Inbox / Owners', 'script', '2020-11-06 09:47:31');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Owners', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infobOwnersDesc', 'backend', 'Inbox / Owners', 'script', '2020-11-06 09:48:22');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add and manage owner. Set users as ''Inactive'' if you wish to temporarily restrict their access to the system without deleting them.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnAddOwner', 'backend', 'Button / Add owner', 'script', '2020-11-06 09:49:24');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoAddOwnerTitle', 'backend', 'Inbox / Add owner', 'script', '2020-11-06 10:11:20');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoAddOwnerDesc', 'backend', 'Inbox / Add owner', 'script', '2020-11-06 10:11:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Fill out the fields and click on ''Save'' button to add new owner to the system.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUpdateOwnerTitle', 'backend', 'Inbox / Update owner', 'script', '2020-11-06 10:19:54');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Update owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUpdateOwnerDesc', 'backend', 'Inbox / Add owner', 'script', '2020-11-06 10:20:35');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Review and update owner information.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'tabScheduler', 'backend', 'Tab / Scheduler', 'script', '2020-11-09 08:12:30');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Scheduler', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationID', 'backend', 'Label / Reservation ID', 'script', '2020-11-09 08:35:17');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDate', 'backend', 'Listings / Date', 'script', '2020-11-09 08:36:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Date', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'res_name_email', 'backend', 'Label / Name/Email', 'script', '2020-11-09 09:08:59');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Name/Email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'res_nights', 'backend', 'Label / Nights', 'script', '2020-11-09 09:09:38');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Nights', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'res_date_fromto', 'backend', 'Label / Date from/to', 'script', '2020-11-09 09:20:35');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Date from/to', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReservationGuests', 'backend', 'Label / Guests', 'script', '2020-11-09 11:04:25');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Guests', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_sms_property_payment', 'arrays', 'notifications_subtitles_ARRAY_admin_sms_property_payment', 'script', '2020-11-12 02:39:56');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the Admin when the owner makes a payment to extend expiration date for a particular property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'recipients_ARRAY_client', 'arrays', 'recipients_ARRAY_client', 'script', '2020-11-12 03:38:26');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Client', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_msg_to_client', 'backend', 'notifications_msg_to_client', 'script', '2020-11-12 04:31:14');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Messages sent to Client', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_client_email_new_reservation', 'arrays', 'notifications_ARRAY_client_email_new_reservation', 'script', '2020-11-12 04:35:35');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_client_email_reservation_cancelled', 'arrays', 'notifications_ARRAY_client_email_reservation_cancelled', 'script', '2020-11-12 04:35:51');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_client_email_reservation_payment', 'arrays', 'notifications_ARRAY_client_email_reservation_payment', 'script', '2020-11-12 04:36:25');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_client_sms_new_reservation', 'arrays', 'notifications_ARRAY_client_sme_new_reservation', 'script', '2020-11-12 04:36:47');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_client_sms_reservation_cancelled', 'arrays', 'notifications_ARRAY_client_sms_reservation_cancelled', 'script', '2020-11-12 04:37:04');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_client_sms_reservation_payment', 'arrays', 'notifications_ARRAY_client_sms_reservation_payment', 'script', '2020-11-12 04:37:21');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_sms_reservation_payment', 'arrays', 'notifications_ARRAY_owner_sms_reservation_payment', 'script', '2020-11-12 04:38:52');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_email_reservation_payment', 'arrays', 'notifications_ARRAY_owner_email_reservation_payment', 'script', '2020-11-12 04:39:16');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_email_reservation_payment', 'arrays', 'notifications_titles_ARRAY_owner_email_reservation_payment', 'script', '2020-11-12 04:56:58');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment email sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_email_reservation_payment', 'arrays', 'notifications_subtitles_ARRAY_owner_email_reservation_payment', 'script', '2020-11-12 04:57:23');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the owner when a payment is made for a new reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_sms_reservation_payment', 'arrays', 'notifications_titles_ARRAY_owner_sms_reservation_payment', 'script', '2020-11-12 04:58:00');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment SMS sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_sms_reservation_payment', 'arrays', 'notifications_subtitles_ARRAY_owner_sms_reservation_payment', 'script', '2020-11-12 04:58:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the owner when a payment is made for a new reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_client_email_new_reservation', 'arrays', 'notifications_titles_ARRAY_client_email_new_reservation', 'script', '2020-11-12 04:59:38');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received email sent to Client', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_client_email_new_reservation', 'arrays', 'notifications_subtitles_ARRAY_client_email_new_reservation', 'script', '2020-11-12 05:00:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to client when a new reservation is made.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_client_sms_new_reservation', 'arrays', 'notifications_titles_ARRAY_client_sms_new_reservation', 'script', '2020-11-12 05:02:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New reservation received SMS sent to Client', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_client_sms_new_reservation', 'arrays', 'notifications_subtitles_ARRAY_client_sms_new_reservation', 'script', '2020-11-12 05:02:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to client when a new reservation is made.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_client_email_reservation_cancelled', 'arrays', 'notifications_titles_ARRAY_client_email_reservation_cancelled', 'script', '2020-11-12 05:02:22');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled email sent to Client', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_client_email_reservation_cancelled', 'arrays', 'notifications_subtitles_ARRAY_client_email_reservation_cancelled', 'script', '2020-11-12 05:03:08');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the client when he cancels a reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_client_sms_reservation_cancelled', 'arrays', 'notifications_titles_ARRAY_client_sms_reservation_cancelled', 'script', '2020-11-12 05:03:30');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation cancelled SMS sent to Client', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_client_sms_reservation_cancelled', 'arrays', 'notifications_subtitles_ARRAY_client_sms_reservation_cancelled', 'script', '2020-11-12 05:03:51');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the client when he cancels a reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_client_email_reservation_payment', 'arrays', 'notifications_titles_ARRAY_client_email_reservation_payment', 'script', '2020-11-12 05:04:35');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment email sent to Client', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_client_email_reservation_payment', 'arrays', 'notifications_subtitles_ARRAY_client_email_reservation_payment', 'script', '2020-11-12 05:05:57');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the client when he has made payment for a new reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_client_sms_reservation_payment', 'arrays', 'notifications_titles_ARRAY_client_sms_reservation_payment', 'script', '2020-11-12 05:06:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment SMS sent to Client', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_client_sms_reservation_payment', 'arrays', 'notifications_subtitles_ARRAY_client_sms_reservation_payment', 'script', '2020-11-12 05:06:41');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the client when he has made payment for a new reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnImport', 'backend', 'Button / Import', 'script', '2020-11-12 06:54:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Import', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoAddICalFeed', 'backend', 'Infobox / Add iCal feed', 'script', '2020-11-12 06:55:22');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add iCal feed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblFeedURL', 'backend', 'Label / Feed URL', 'script', '2020-11-12 06:55:52');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Feed URL', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pj_field_url', 'backend', 'Label / Please enter a valid URL.', 'script', '2020-11-12 06:57:23');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Please enter a valid URL.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pj_feed_error_msg', 'backend', 'Label / Feed error msg', 'script', '2020-11-12 06:58:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'iCal feed was not loaded. Please, make sure you specify a valid iCal feed URL', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_feeds_provider', 'backend', 'Labe / Provider', 'script', '2020-11-12 07:49:36');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Provider', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_feed_upcoming_reservations', 'backend', 'Labe / Upcoming reservations ', 'script', '2020-11-12 07:49:57');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Upcoming reservations ', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_feeds_import_title', 'backend', 'vr_feeds_import_title', 'script', '2020-11-12 08:08:04');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Import data', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_feeds_import_desc', 'backend', 'vr_feeds_import_desc', 'script', '2020-11-12 08:08:23');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Import all data from this feed?', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_feeds_import_success_desc', 'backend', 'vr_feeds_import_success_desc', 'script', '2020-11-12 08:08:41');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Import data success!', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_feeds_import_error_desc', 'backend', 'vr_feeds_import_error_desc', 'script', '2020-11-12 08:09:04');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Import data error!', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_feeds_import_standard_title', 'backend', 'vr_feeds_import_standard_title', 'script', '2020-11-12 08:09:49');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'iCal feed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_feeds_import_standard_desc', 'backend', 'vr_feeds_import_standard_desc', 'script', '2020-11-12 08:10:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Supported iCal feeds are Airbnb, VRBO, Homeway, Tripadvisor, Booking.com. Your iCal feed was not recognized and will only work if it’s a standard iCal format. Contact us if you require another iCal feed to be supported', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'feed_providers_ARRAY_1', 'arrays', 'feed_providers_ARRAY_1', 'script', '2020-11-12 08:11:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Standard iCal', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'feed_providers_ARRAY_2', 'arrays', 'feed_providers_ARRAY_2', 'script', '2020-11-12 08:11:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Airbnb', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'feed_providers_ARRAY_3', 'arrays', 'feed_providers_ARRAY_3', 'script', '2020-11-12 08:11:27');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'VRBO', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'feed_providers_ARRAY_4', 'arrays', 'feed_providers_ARRAY_4', 'script', '2020-11-12 08:11:37');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Homeway', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'feed_providers_ARRAY_5', 'arrays', 'feed_providers_ARRAY_5', 'script', '2020-11-12 08:11:47');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Tripadvisor', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'feed_providers_ARRAY_6', 'arrays', 'feed_providers_ARRAY_6', 'script', '2020-11-12 08:11:59');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Booking.com', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_feed_url_empty', 'backend', 'vr_feed_url_empty', 'script', '2020-11-12 08:29:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'The feed URL is empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblAvailable', 'backend', 'Label / Available', 'script', '2020-11-12 09:43:54');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Available', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblPending', 'backend', 'Label / Pending', 'script', '2020-11-12 09:44:41');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Pending', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblConfirmed', 'backend', 'Label / Confirmed', 'script', '2020-11-12 09:45:01');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Confirmed', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'script_online_payment_gateway', 'backend', 'Label / Online payments', 'script', '2020-11-09 14:41:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Online payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'script_offline_payment', 'backend', 'Label / Offline payments', 'script', '2020-11-09 14:41:46');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Offline payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnSendEmailNotification', 'backend', 'Button / Send email notification', 'script', '2020-11-10 13:41:14');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Send email notification', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'btnSendSMSNotification', 'backend', 'Button / Send SMS notification', 'script', '2020-11-10 13:41:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Send SMS notification', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoSchedulerTitle', 'backend', 'Infobox / Schedule', 'script', '2020-11-11 04:56:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Scheduler', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoSchedulerDesc', 'backend', 'Infobox / Schedule', 'script', '2020-11-11 04:56:55');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'You can see below the schedule of all properties.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_email_reservation_payment', 'arrays', 'notifications_ARRAY_admin_email_reservation_payment', 'script', '2020-11-12 02:19:38');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_sms_reservation_payment', 'arrays', 'notifications_ARRAY_admin_sms_reservation_payment', 'script', '2020-11-12 02:20:05');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_email_property_payment', 'arrays', 'notifications_ARRAY_owner_email_property_payment', 'script', '2020-11-12 02:25:16');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Extend expiration date payment email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_owner_sms_property_payment', 'arrays', 'notifications_ARRAY_owner_sms_property_payment', 'script', '2020-11-12 02:26:20');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Extend expiration date payment SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_email_property_payment', 'arrays', 'notifications_titles_ARRAY_owner_email_property_payment', 'script', '2020-11-12 02:29:21');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Extend expiration date payment email sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_email_property_payment', 'arrays', 'notifications_subtitles_ARRAY_owner_email_property_payment', 'script', '2020-11-12 02:30:20');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the owner when the owner makes a payment to extend expiration date for a particular property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_owner_sms_property_payment', 'arrays', 'notifications_titles_ARRAY_owner_sms_property_payment', 'script', '2020-11-12 02:31:19');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Extend expiration date payment SMS sent to Owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_owner_sms_property_payment', 'arrays', 'notifications_subtitles_ARRAY_owner_sms_property_payment', 'script', '2020-11-12 02:31:37');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the owner when the owner makes a payment to extend expiration date for a particular property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_email_property_payment', 'arrays', 'notifications_ARRAY_admin_email_property_payment', 'script', '2020-11-12 02:35:51');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Extend expiration date payment email', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_ARRAY_admin_sms_property_payment', 'arrays', 'notifications_ARRAY_admin_sms_property_payment', 'script', '2020-11-12 02:37:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Extend expiration date payment SMS', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_email_property_payment', 'arrays', 'notifications_titles_ARRAY_admin_email_property_payment', 'script', '2020-11-12 02:38:46');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Extend expiration date payment email sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_email_property_payment', 'arrays', 'notifications_subtitles_ARRAY_admin_email_property_payment', 'script', '2020-11-12 02:39:16');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the Admin when the owner makes a payment to extend expiration date for a particular property.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_sms_property_payment', 'arrays', 'notifications_titles_ARRAY_admin_sms_property_payment', 'script', '2020-11-12 02:39:39');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Extend expiration date payment SMS sent to Admin', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_email_confirmation', 'backend', 'vr_email_confirmation', 'script', '2020-11-13 01:55:07');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Email confirmation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_sms_confirmation', 'backend', 'vr_sms_confirmation', 'script', '2020-11-13 01:55:19');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'SMS confirmation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblEmailNotificationNotSet', 'backend', 'Label / Email notification is not set.', 'script', '2020-11-13 03:23:23');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Email notification is not set.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblSmsNotificationNotSet', 'backend', 'Label / SMS notification is not set.', 'script', '2020-11-13 03:48:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'SMS notification is not set.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_total', 'backend', 'Dash / Total', 'script', '2020-11-13 09:51:13');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Total', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_you_have', 'backend', 'Dash / You have', 'script', '2020-11-13 10:18:43');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'You have', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_views_today', 'backend', 'Dash / views today', 'script', '2020-11-13 10:19:11');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'views today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_view_all', 'backend', 'Dash / View All', 'script', '2020-11-13 10:19:38');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'View All', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_reservations', 'backend', 'Label / Reservations', 'script', '2020-11-13 10:27:44');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_ref_id', 'backend', 'Label / Ref ID', 'script', '2020-11-13 10:28:22');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Ref ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_reservations_made', 'backend', 'Label / reservations made', 'script', '2020-11-13 10:39:44');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'reservations made', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_view_all_reservations', 'backend', 'Label / View All Reservations', 'script', '2020-11-13 10:40:20');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'View All Reservations', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdmin_pjActionIndex', 'backend', 'pjAdmin_pjActionIndex', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Dashboard', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminListings', 'backend', 'pjAdminListings', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Properties menu', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminListings_pjActionIndex', 'backend', 'pjAdminListings_pjActionIndex', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Properties list', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminListings_pjActionCreate', 'backend', 'pjAdminListings_pjActionCreate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminListings_pjActionUpdate', 'backend', 'pjAdminListings_pjActionUpdate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Update property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminListings_pjActionDeleteListing', 'backend', 'pjAdminListings_pjActionDeleteListing', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete single property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminListings_pjActionDeleteListingBulk', 'backend', 'pjAdminListings_pjActionDeleteListingBulk', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete multiple properties', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminListings_pjActionPayment', 'backend', 'pjAdminListings_pjActionPayment', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Extend expiration date', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminReservations', 'backend', 'pjAdminReservations', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservations menu', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminReservations_pjActionIndex', 'backend', 'pjAdminReservations_pjActionIndex', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservations list', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminReservations_pjActionCreate', 'backend', 'pjAdminReservations_pjActionCreate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminReservations_pjActionUpdate', 'backend', 'pjAdminReservations_pjActionUpdate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Update reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminReservations_pjActionDeleteReservation', 'backend', 'pjAdminReservations_pjActionDeleteReservation', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete single reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminReservations_pjActionDeleteReservationBulk', 'backend', 'pjAdminReservations_pjActionDeleteReservationBulk', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete multiple reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminReservations_pjActionScheduler', 'backend', 'pjAdminReservations_pjActionScheduler', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Availability', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminReservations_pjActionExport', 'backend', 'pjAdminReservations_pjActionExport', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Export tab', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOwners', 'backend', 'pjAdminOwners', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Owners menu', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOwners_pjActionIndex', 'backend', 'pjAdminOwners_pjActionIndex', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Owners list', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOwners_pjActionCreate', 'backend', 'pjAdminOwners_pjActionCreate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOwners_pjActionUpdate', 'backend', 'pjAdminOwners_pjActionUpdate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Update owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOwners_pjActionDeleteOwner', 'backend', 'pjAdminOwners_pjActionDeleteOwner', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete single owner', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOwners_pjActionDeleteOwnerBulk', 'backend', 'pjAdminOwners_pjActionDeleteOwnerBulk', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete multiple owners', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions', 'backend', 'pjAdminOptions', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Options menu', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionIndex', 'backend', 'pjAdminOptions_pjActionIndex', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'General options', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionSubmissions', 'backend', 'pjAdminOptions_pjActionSubmissions', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionNotifications', 'backend', 'pjAdminOptions_pjActionNotifications', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Notifications', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminTypes_pjActionIndex', 'backend', 'pjAdminTypes_pjActionIndex', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Types list', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminTypes_pjActionCreate', 'backend', 'pjAdminTypes_pjActionCreate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminTypes_pjActionUpdate', 'backend', 'pjAdminTypes_pjActionUpdate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Update type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminTypes_pjActionDeleteType', 'backend', 'pjAdminTypes_pjActionDeleteType', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete single type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminTypes_pjActionDeleteTypeBulk', 'backend', 'pjAdminTypes_pjActionDeleteTypeBulk', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete multiple types', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminExtras_pjActionIndex', 'backend', 'pjAdminExtras_pjActionIndex', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Extras list', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminExtras_pjActionCreate', 'backend', 'pjAdminExtras_pjActionCreate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add extra', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminExtras_pjActionUpdate', 'backend', 'pjAdminExtras_pjActionUpdate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Update extra', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminExtras_pjActionDeleteExtra', 'backend', 'pjAdminExtras_pjActionDeleteExtra', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete single extra', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminExtras_pjActionDeleteExtraBulk', 'backend', 'pjAdminExtras_pjActionDeleteExtraBulk', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete multiple extras', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionPreview', 'backend', 'pjAdminOptions_pjActionPreview', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Preview menu', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionInstall', 'backend', 'pjAdminOptions_pjActionInstall', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Install menu', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoInstallTitle', 'backend', 'Infobox / Install instructions', 'script', '2020-11-17 03:18:39');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Install instructions', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoInstallDesc', 'backend', 'Infobox / Install instructions', 'script', '2020-11-17 03:18:57');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'In order to install the script on your website copy the code below and add it to your web page.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblPageURL', 'backend', 'Label / Page URL', 'script', '2020-11-17 04:57:02');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Page URL', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'script_change_labels', 'backend', 'Label / Change Labels', 'script', '2020-11-17 16:51:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Change Labels', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'script_preview_your_website', 'backend', 'Label / Open in new window', 'script', '2020-11-17 16:56:10');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Open in new window', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'script_install_your_website', 'backend', 'Label / Install your website', 'script', '2020-11-17 16:56:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Install your website', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminUserTypes_pjActionIndex', 'backend', 'pjAdminUserTypes_pjActionIndex', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'User types list', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminUserTypes_pjActionCreate', 'backend', 'pjAdminUserTypes_pjActionCreate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add user type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminUserTypes_pjActionUpdate', 'backend', 'pjAdminUserTypes_pjActionUpdate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Update user type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminUserTypes_pjActionDeleteUserType', 'backend', 'pjAdminUserTypes_pjActionDeleteUserType', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete single user type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminUserTypes_pjActionDeleteUserTypeBulk', 'backend', 'pjAdminUserTypes_pjActionDeleteUserTypeBulk', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete multiple user types', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminRatingTypes_pjActionIndex', 'backend', 'pjAdminRatingTypes_pjActionIndex', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Rating criteria list', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminRatingTypes_pjActionCreate', 'backend', 'pjAdminRatingTypes_pjActionCreate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add rating criteria', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminRatingTypes_pjActionUpdate', 'backend', 'pjAdminRatingTypes_pjActionUpdate', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Update rating criteria', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminRatingTypes_pjActionDeleteRatingType', 'backend', 'pjAdminRatingTypes_pjActionDeleteRatingType', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete single rating criteria', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminRatingTypes_pjActionDeleteRatingTypeBulk', 'backend', 'pjAdminRatingTypes_pjActionDeleteRatingTypeBulk', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete multiple rating criteria', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuRatingCriteria', 'backend', 'Menu / Rating criteria', 'script', '2020-11-18 13:13:31');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Rating criteria', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuUserTypes', 'backend', 'Menu / User types', 'script', '2020-11-18 13:14:13');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'User types', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoRatingTypesTitle', 'backend', 'Infobox / Rating criteria', 'script', '2020-11-18 14:02:30');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Rating criteria', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoRatingTypesBody', 'backend', 'Infobox / Rating criteria', 'script', '2020-11-18 14:04:24');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Below is a list of predefined rating criteria. If you want to add a new rating criterion, click on the button "+ Add rating criterion".', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblRatingCriterion', 'backend', 'Lable / Rating criterion', 'script', '2020-11-18 14:05:54');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Rating criterion', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoRatingTypeCreateTitle', 'backend', 'Infobox / Add Rating Criterion', 'script', '2020-11-18 14:07:50');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Add Rating Criterion', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoRatingTypeUpdateTitle', 'backend', 'Infobox / Update Rating Criterion', 'script', '2020-11-18 14:08:50');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Update Rating Criterion', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUserTypesTitle', 'backend', 'Infobox / User types', 'script', '2020-11-18 14:53:36');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'User types', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoUserTypesBody', 'backend', 'Infobox / User types', 'script', '2020-11-18 14:54:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Below is a list of all user types. Click on the pencil icon on the corresponding entry to view or update a user type.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblUserType', 'backend', 'Label / User type', 'script', '2020-11-18 15:06:15');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'User type', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_weekend_day_price', 'frontend', 'Label / Weekend day price', 'script', '2020-11-20 03:23:05');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Weekend day price', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_weekend_night_price', 'frontend', 'Label / Weekend night price', 'script', '2020-11-20 03:23:29');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Weekend night price', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_weekly_price', 'frontend', 'Label / Weekly price', 'script', '2020-11-20 03:24:25');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Weekly price', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingThankyouPage', 'backend', 'Listing / Thank you page', 'script', '2020-11-20 05:19:29');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Thank you page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingThankyouPageText', 'backend', 'Listing / Thank you page', 'script', '2020-11-20 05:20:19');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Enter the URL that clients will be redirected to after they make online payments.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingCancelPage', 'backend', 'Listing / Cancel page', 'script', '2020-11-20 06:05:27');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Cancel page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblListingCancelPageText', 'backend', 'Listing / Thank you page', 'script', '2020-11-20 06:05:55');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Enter the URL that clients will be redirected to when they cancel their online payments.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_cancel_heading', 'frontend', 'Label / Cancel Reservation', 'script', '2020-11-20 07:18:08');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Cancel Reservation', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_property_reviews', 'frontend', 'Label / Reviews', 'script', '2020-11-20 09:34:29');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reviews', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_rating_score', 'frontend', 'Label / Rating score', 'script', '2020-11-20 09:48:30');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Rating score', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_based_on', 'frontend', 'Label / Based on', 'script', '2020-11-20 14:01:19');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Based on', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_ratings', 'frontend', 'Label / ratings', 'script', '2020-11-20 14:01:33');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'ratings', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_rating', 'frontend', 'Label / rating', 'script', '2020-11-20 14:01:44');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'rating', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_score_breakdown', 'frontend', 'Label / Score breakdown', 'script', '2020-11-20 14:02:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Score breakdown', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_btn_post_a_rating', 'frontend', 'Label / Post a Rating', 'script', '2020-11-20 14:03:00');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Post a Rating', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_show_ratings_from', 'frontend', 'Label / Show ratings for', 'script', '2020-11-20 14:03:37');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Show ratings for', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_all_ratings', 'frontend', 'Label / All ratings', 'script', '2020-11-20 14:03:56');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'All ratings', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_no_ratings_found', 'frontend', 'Label / No ratings found.', 'script', '2020-11-20 14:06:29');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'No ratings found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_FR01', 'arrays', 'front_err_ARRAY_FR01', 'script', '2020-11-20 14:08:21');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'The review is not found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_FR02', 'arrays', 'front_err_ARRAY_FR02', 'script', '2020-11-20 14:08:37');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'The review is not active.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_thank_you', 'frontend', 'Label / Thank You', 'script', '2020-11-20 14:23:23');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Thank You', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_thank_you_desc', 'frontend', 'Label / Thank You', 'script', '2020-11-20 14:23:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_personal_details', 'frontend', 'Label / Personal details', 'script', '2020-11-20 14:25:36');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Personal details', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_your_name', 'frontend', 'Label / Your name', 'plugin', '2020-11-20 14:26:24');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Your name', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_your_email', 'frontend', 'Label / Your email', 'plugin', '2020-11-20 14:26:36');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Your email', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pj_field_email', 'backend', 'Label / Please enter a valid email.', 'script', '2020-11-20 14:27:21');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Please enter a valid email.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_overall', 'frontend', 'Label / Overall', 'plugin', '2020-11-20 14:27:59');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Overall', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_max_characters', 'frontend', 'Label / 200 characters', 'plugin', '2020-11-20 14:28:22');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', '200 characters', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_pros', 'frontend', 'Label / Pros', 'plugin', '2020-11-20 14:29:00');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Pros', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_cons', 'frontend', 'Label / Cons', 'plugin', '2020-11-20 14:29:10');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Cons', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_i_am', 'frontend', 'Label / I am', 'plugin', '2020-11-20 14:29:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'I am', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_btn_post_my_rating', 'frontend', 'Label / Post My Rating', 'plugin', '2020-11-20 14:30:16');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Post My Rating', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_btn_cancel', 'frontend', 'Label / Cancel', 'plugin', '2020-11-20 14:30:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Cancel', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_captcha', 'frontend', 'Label / Captcha', 'plugin', '2020-11-20 14:30:55');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Captcha', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pj_field_captcha', 'frontend', 'Label / Captcha is not correct.', 'plugin', '2020-11-20 14:41:48');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Captcha is not correct.', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR03', 'arrays', 'front_err_ARRAY_PR03', 'script', '2020-11-23 02:10:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Your email is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR04', 'arrays', 'front_err_ARRAY_PR04', 'script', '2020-11-23 02:10:58');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Your email cannot be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR01', 'arrays', 'front_err_ARRAY_PR01', 'script', '2020-11-23 02:12:10');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Your name is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR02', 'arrays', 'front_err_ARRAY_PR02', 'script', '2020-11-23 02:13:44');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Your name cannot be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR05', 'arrays', 'front_err_ARRAY_PR05', 'script', '2020-11-23 02:14:11');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Your email is not valid.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR06', 'arrays', 'front_err_ARRAY_PR06', 'script', '2020-11-23 02:14:26');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Overall is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR07', 'arrays', 'front_err_ARRAY_PR07', 'script', '2020-11-23 02:14:46');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Overall cannot be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR08', 'arrays', 'front_err_ARRAY_PR08', 'script', '2020-11-23 02:15:00');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Pros is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR09', 'arrays', 'front_err_ARRAY_PR09', 'script', '2020-11-23 02:15:12');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Pros cannot be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR10', 'arrays', 'front_err_ARRAY_PR10', 'script', '2020-11-23 02:15:26');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Cons is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR11', 'arrays', 'front_err_ARRAY_PR11', 'script', '2020-11-23 02:15:56');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Cons cannot be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR12', 'arrays', 'front_err_ARRAY_PR12', 'script', '2020-11-23 02:16:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'You need to select at least one options in I am field.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR13', 'arrays', 'front_err_ARRAY_PR13', 'script', '2020-11-23 02:16:40');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Captcha is missing.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR14', 'arrays', 'front_err_ARRAY_PR14', 'script', '2020-11-23 02:16:52');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Captcha cannot be empty.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_err_ARRAY_PR15', 'arrays', 'front_err_ARRAY_PR15', 'script', '2020-11-23 02:17:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Captcha is incorrect.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoPHPIncluded', 'backend', 'Infobox / PHP Included', 'script', '2020-11-23 05:34:41');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'PHP Included', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoJavascriptInstall', 'backend', 'Infobox / Javascript Integration Code', 'script', '2020-11-23 05:37:59');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Javascript Integration Code', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSeo_1', 'backend', 'SEO step 1', 'script', '2020-11-24 06:41:05');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Step 1. Webpage where your front end vacation rental script is', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSeo_2', 'backend', 'SEO step 2', 'script', '2020-11-24 06:42:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Step 2. Put the meta tag below between <head> and </head> tags on your web page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSeo_3', 'backend', 'SEO step 3', 'script', '2020-11-24 06:43:39');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Step 3. (SAME DOMAIN INSTALL ONLY) Create .htaccess file (or update existing one) in the folder where your web page is and put the data below in it', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallSeo_4', 'backend', 'SEO step 4', 'script', '2020-11-24 06:44:29');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Step 4. (CROSS-DOMAIN INSTALL ONLY) Create .htaccess file (or update existing one) in the folder where your web page is and put the data below in it', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblRatingScore', 'backend', 'Listing / Rating score', 'script', '2020-11-29 12:49:35');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Rating score', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReviewDateTime', 'backend', 'Labe / Date/time', 'script', '2020-11-29 12:55:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Date/time', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReviewUserType', 'backend', 'Labe / User type', 'script', '2020-11-29 13:00:54');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'User type', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblRating', 'backend', 'Labe / Rating', 'script', '2020-11-29 13:07:37');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Rating', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'review_statuses_ARRAY_T', 'arrays', 'review_statuses_ARRAY_T', 'script', '2020-11-29 13:12:36');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Show', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'review_statuses_ARRAY_F', 'arrays', 'review_statuses_ARRAY_F', 'script', '2020-11-29 13:13:20');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Hide', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoInstallSEO', 'backend', 'Infobox / Installed Js SEO', 'script', '2020-11-24 06:40:15');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'To better optimize your vacation rental please follow the steps below.', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashReservationsMadeToday', 'backend', 'Dash / Reservations Made Today', 'script', '2020-12-07 06:30:05');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservations Made Today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashReservationsStartToday', 'backend', 'Dash / Reservations with start day today', 'script', '2020-12-07 06:35:27');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservations with start day today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblDashReservationsEndToday', 'backend', 'Dash / Reservations with end day today', 'script', '2020-12-07 06:36:38');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservations with end day today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'tabAvailability', 'backend', 'Tab / Availability', 'script', '2020-12-07 06:38:07');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Availability', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuJSCode', 'backend', 'Menu / JS code', 'script', '2020-12-07 07:39:17');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'JS code', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuPHPIncludedCode', 'backend', 'Menu / PHP Include Code', 'script', '2020-12-07 07:39:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'PHP Include Code', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_thank_you_posted', 'frontend', 'Label / Review thank you message', 'script', '2020-12-07 09:34:21');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'front_back_to_ratings', 'frontend', 'Label / Back to Ratings', 'script', '2020-12-07 09:35:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Back to Ratings', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReviewNotFound', 'backend', 'Label / Review is not found.', 'script', '2020-12-07 10:56:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Review is not found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReviewOverall', 'backend', 'Label / Overall', 'plugin', '2020-12-07 11:18:51');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Overall', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReviewPros', 'backend', 'Label / Pros', 'plugin', '2020-12-07 11:25:58');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Pros', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReviewCron', 'backend', 'Label / Cron', 'plugin', '2020-12-07 11:26:13');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Cron', 'plugin');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblReviewCons', 'backend', 'Label / Cons', 'plugin', '2020-12-07 11:27:51');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Cons', 'plugin');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_today', 'backend', 'Dash / today', 'script', '2020-12-08 13:00:07');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_new_reservations', 'backend', 'Dash /  New Reservations', 'script', '2020-12-08 13:01:21');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'New Reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_this_month', 'backend', 'Dash / this month', 'script', '2020-12-08 13:12:00');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'this month', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_total_reservations', 'backend', 'Dash / Total Reservations', 'script', '2020-12-08 13:12:27');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Total Reservations', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_you_have_receive_reservation_today', 'backend', 'Dash / You received x reservations', 'script', '2020-12-08 13:28:03');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'You received %s reservation(s)', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_id', 'backend', 'Dash / ID', 'script', '2020-12-08 13:30:48');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'ID', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_client', 'backend', 'Dash / Client', 'script', '2020-12-08 13:31:31');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Client', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_dates', 'backend', 'Dash / Dates', 'script', '2020-12-08 13:32:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Dates', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_nights', 'backend', 'Dash / Nights', 'script', '2020-12-08 13:36:46');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Nights', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_days', 'backend', 'Dash / Days', 'script', '2020-12-08 13:37:38');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Days', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_reservations_arriving_today', 'backend', 'Dash / Reservations Arriving Today', 'script', '2020-12-08 13:45:14');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservations Arriving Today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_you_have_arriving_today', 'backend', 'Dash / arriving today', 'script', '2020-12-08 13:48:26');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'You have %s reservation(s) arriving today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_reservations_leaving_today', 'backend', 'Dash / Reservations Leaving Today', 'script', '2020-12-08 13:49:45');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservations Leaving Today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_you_have_leaving_today', 'backend', 'Dash / arriving today', 'script', '2020-12-08 13:50:02');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'You have %s reservation(s) leaving today', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_no_reservations_found', 'backend', 'Dash / No reservations found.', 'script', '2020-12-08 13:51:49');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'No reservations found.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_users', 'backend', 'Dash / Users', 'script', '2020-12-08 13:53:15');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Users', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'dash_properties', 'backend', 'Dash / Properties', 'script', '2020-12-08 13:53:34');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Properties', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuPayments', 'backend', 'Menu / Payments', 'script', '2020-12-10 05:49:43');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCopyNotificationsFrom', 'backend', 'Label / copy notifications', 'script', '2020-12-10 07:34:42');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Copy notifications from another property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCopyPricesFrom', 'backend', 'Label / copy prices', 'script', '2020-12-10 08:43:29');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Copy prices from another property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCopyBookingOptionsFrom', 'backend', 'Label / copy booking options', 'script', '2020-12-10 08:59:05');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Copy booking options from another property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_payment_payment_method', 'backend', 'Listing / Payment method', 'script', '2020-12-10 09:22:53');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Payment method', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'listing_payment_arr_ARRAY_100', 'arrays', 'listing_payment_arr_ARRAY_100', 'script', '2020-12-10 12:17:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Property has unlimited active.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_PM01', 'arrays', 'error_titles_ARRAY_PM01', 'script', '2020-12-11 02:39:05');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Request Received', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_PM01', 'arrays', 'error_bodies_ARRAY_PM01', 'script', '2020-12-11 02:41:02');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'We received your request for extending expiration date and will contact you soon.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_PM02', 'arrays', 'error_titles_ARRAY_PM02', 'script', '2020-12-11 02:41:12');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Request Received', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_PM02', 'arrays', 'error_bodies_ARRAY_PM02', 'script', '2020-12-11 02:41:38');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'We received your request for extending expiration date. Please wait while redirecting to payment gateway.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'menuPaymentsReceived', 'backend', 'Menu / Payments Received', 'script', '2020-12-11 04:53:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Payments Received', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionPaymentsReceived', 'backend', 'pjAdminOptions_pjActionPaymentsReceived', 'script', '2020-12-11 05:26:25');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Payments Received', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjPayments_pjActionIndex', 'backend', 'pjPayments_pjActionIndex', 'script', '2020-12-11 05:27:52');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'payment_statuses_ARRAY_paid', 'arrays', 'payment_statuses_ARRAY_paid', 'script', '2020-12-11 05:29:28');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Paid', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'payment_statuses_ARRAY_not_paid', 'arrays', 'payment_statuses_ARRAY_not_paid', 'script', '2020-12-11 05:29:26');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Not paid', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoPaymentsReceivedTitle', 'backend', 'Infobox / Payments Received', 'script', '2020-12-11 05:32:05');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Payments Received', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoPaymentsReceivedDesc', 'backend', 'Infobox / Payments Received', 'script', '2020-12-11 05:32:37');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'See a list of all payments received from property owners who list their properties.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionGetPaymentReceived', 'backend', 'pjAdminOptions_pjActionGetPaymentReceived', 'script', '2020-12-11 05:38:49');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Payments Received List', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionDeletePaymentReceived', 'backend', 'pjAdminOptions_pjActionDeletePaymentReceived', 'script', '2020-12-11 05:39:09');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete single received payment', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionDeletePaymentReceivedBulk', 'backend', 'pjAdminOptions_pjActionDeletePaymentReceivedBulk', 'script', '2020-12-11 05:39:23');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Delete multiple received payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionUpdatePaymentsReceived', 'backend', 'pjAdminOptions_pjActionUpdatePaymentsReceived', 'script', '2020-12-11 05:39:44');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Update received payments', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_email_reservation_payment', 'arrays', 'notifications_titles_ARRAY_admin_email_reservation_payment', 'script', '2021-01-07 03:59:25');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment email sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_email_reservation_payment', 'arrays', 'notifications_subtitles_ARRAY_admin_email_reservation_payment', 'script', '2021-01-07 04:01:18');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This message is sent to the administrator when a client makes payment for new reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_titles_ARRAY_admin_sms_reservation_payment', 'arrays', 'notifications_titles_ARRAY_admin_sms_reservation_payment', 'script', '2021-01-07 04:02:17');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Reservation payment SMS sent to Admin', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'notifications_subtitles_ARRAY_admin_sms_reservation_payment', 'arrays', 'notifications_subtitles_ARRAY_admin_sms_reservation_payment', 'script', '2021-01-07 04:02:50');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'This SMS is sent to the administrator when a client makes payment for new reservation.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblCopyContactFrom', 'backend', 'Label / copy contact', 'script', '2021-01-07 04:04:49');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Copy contact from another property', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallConfigHide', 'backend', 'Label / Hide language selector', 'script', '2021-01-07 12:43:13');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Hide language selector', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'pjAdminOptions_pjActionMapSettings', 'backend', 'pjAdminOptions_pjActionMapSettings', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Map', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_bodies_ARRAY_AO05', 'arrays', 'error_bodies_ARRAY_AO05', 'script', '2021-01-11 11:22:23');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'The map settings have been saved.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'error_titles_ARRAY_AO05', 'arrays', 'error_titles_ARRAY_AO05', 'script', '2021-01-11 11:22:49');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Map Settings Updated!', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoMapSettingsTitle', 'backend', 'Infobox / Map Settings', 'script', '2021-01-11 11:26:46');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Map Settings', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'infoMapSettingsDesc', 'backend', 'Infobox / Map Settings', 'script', '2021-01-11 11:27:55');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Use map below to set up default values. You can drag and drop the pin to select the default loading position.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_default_map_address', 'backend', 'Options / ', 'script', '2021-01-11 11:28:36');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Default address', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_default_map_lat', 'backend', 'Options / Default latitude', 'script', '2021-01-11 11:28:59');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Default latitude', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_default_map_lng', 'backend', 'Options / Default longitude', 'script', '2021-01-11 11:29:12');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Default longitude', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_default_map_zoom', 'backend', 'Options / Default zoom level', 'script', '2021-01-11 11:29:26');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Default zoom level', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_general_thankyou_page', 'backend', 'Options / General thank you page', 'script', '2021-01-15 05:06:32');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'General thank you page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_general_thankyou_page_text', 'backend', 'Options / General thank you page', 'script', '2021-01-15 05:08:06');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Enter the URL that clients will be redirected to after they make online payments. This is only in the case the owner did not enter the thank you page URL for their properties.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_general_cancel_page', 'backend', 'Options / General cancel page', 'script', '2021-01-15 05:08:32');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'General cancel page', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_general_cancel_page_text', 'backend', 'Options / General thank you page', 'script', '2021-01-15 05:09:04');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Enter the URL that clients will be redirected to when they cancel their online payments. This is only in the case the owner did not enter the cancel page URL for their properties.', 'script');


INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'vr_valid_price_msg', 'backend', 'Label / The value cannot be greater than 9999999999999.99.', 'script', '2021-01-25 11:47:11');
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'The value cannot be greater than 99999999999999.99.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'opt_o_hide_language_selector', 'backend', 'opt_o_hide_language_selector', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Hide language selector', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallJS1Title', 'backend', 'Install (JS) Title', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Follow these steps to integrate the property listing on your web page using JS code:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallJS2Title', 'backend', 'Install (JS) Search', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Follow these steps to integrate the property search form on your web page using JS code:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallJS3Title', 'backend', 'Install (JS) Featured', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Follow these steps to integrate the featured property listing on your web page using JS code:', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallJS4Title', 'backend', 'Install (JS) Optional', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjBaseField', '::LOCALE::', 'title', 'Follow these steps to turn on the SEO URL module and have search engine friendly URLs for your properties.', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallCodeJsSearch', 'backend', 'Label / Install code search', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Copy and paste the code below into your html code, where search form will be displayed', 'script');

INSERT INTO `vacationrentals_plugin_base_fields` VALUES (NULL, 'lblInstallCodeJsFeatured', 'backend', 'Label / Install code featured', 'script', NULL);
SET @id := (SELECT LAST_INSERT_ID());
INSERT INTO `vacationrentals_plugin_base_multi_lang` VALUES (NULL, @id, 'pjField', '::LOCALE::', 'title', 'Copy and paste the code below into your html code, where featured properties will be displayed', 'script');
