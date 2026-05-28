USE `sipp-dishub`;
DROP TABLE IF EXISTS `web_push_subscriptions`;
DELETE FROM migrations WHERE migration LIKE '%web_push_subscriptions%';
