USE `sipp-dishub`; 
CREATE TABLE IF NOT EXISTS `web_push_subscriptions` ( 
    `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT, 
    `user_id` bigint(20) unsigned NOT NULL, 
    `endpoint` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL, 
    `public_key` text COLLATE utf8mb4_unicode_ci DEFAULT NULL, 
    `auth_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL, 
    `content_encoding` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL, 
    `created_at` timestamp NULL DEFAULT NULL, 
    `updated_at` timestamp NULL DEFAULT NULL, 
    PRIMARY KEY (`id`), 
    UNIQUE KEY `web_push_subscriptions_endpoint_unique` (`endpoint`), 
    KEY `web_push_subscriptions_user_id_foreign` (`user_id`), 
    CONSTRAINT `web_push_subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; 

INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES ('2026_05_26_100000_create_web_push_subscriptions_table', (SELECT IFNULL(MAX(batch) + 1, 1) FROM migrations AS m));
