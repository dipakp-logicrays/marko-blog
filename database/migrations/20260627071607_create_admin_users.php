<?php

declare(strict_types=1);

use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Migration\Migration;

return new class extends Migration {
    public function up(
        ConnectionInterface $connection,
    ): void {
        $this->execute($connection, <<<'SQL'
            CREATE TABLE `admin_users` (`id` INT NOT NULL AUTO_INCREMENT, `email` VARCHAR(255) NOT NULL UNIQUE, `password` VARCHAR(255) NOT NULL, `name` VARCHAR(255) NOT NULL, `remember_token` VARCHAR(255) NULL, `is_active` VARCHAR(255) NOT NULL DEFAULT '1', `created_at` VARCHAR(255) NULL, `updated_at` VARCHAR(255) NULL, PRIMARY KEY (`id`));
            SQL);
    }

    public function down(
        ConnectionInterface $connection,
    ): void {
        $this->execute($connection, <<<'SQL'
            DROP TABLE `admin_users`;
            SQL);
    }
};
