START TRANSACTION;

-- 1) Theme 11 becomes the default (selected) theme
UPDATE `options` SET `value` = CONCAT(SUBSTRING_INDEX(`value`, '::', 1), '::theme11') WHERE `key` = 'o_theme' AND `value` LIKE '%theme11%';

-- 2) calendar tooltip text for a day without price (was hardcoded "N/A"); editable under System Options > Multi Lang
INSERT INTO `plugin_base_fields` (`id`, `key`, `type`, `label`, `source`, `modified`) SELECT NULL, 'front_calendar_na', 'frontend', 'Label / Calendar day without price', 'script', NOW() FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `plugin_base_fields` WHERE `key` = 'front_calendar_na');
INSERT INTO `plugin_base_multi_lang` (`id`, `foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT NULL, f.`id`, 'pjBaseField', '::LOCALE::', 'title', 'N/A', 'script' FROM `plugin_base_fields` f WHERE f.`key` = 'front_calendar_na' AND NOT EXISTS (SELECT 1 FROM `plugin_base_multi_lang` m WHERE m.`foreign_id` = f.`id` AND m.`model` = 'pjBaseField' AND m.`locale` = '::LOCALE::' AND m.`field` = 'title');

-- 3) refresh the label cache
UPDATE `plugin_base_options` SET `value` = MD5(UUID()) WHERE `key` = 'o_fields_index';

COMMIT;
