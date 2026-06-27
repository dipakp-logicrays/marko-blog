<?php

declare(strict_types=1);

use Marko\Database\Connection\ConnectionInterface;
use Marko\Database\Migration\Migration;

return new class extends Migration {
    public function up(
        ConnectionInterface $connection,
    ): void {
        $this->execute($connection, <<<'SQL'
            CREATE TABLE `permissions` (`id` INT NOT NULL AUTO_INCREMENT, `key` VARCHAR(255) NOT NULL UNIQUE, `label` VARCHAR(255) NOT NULL, `group` VARCHAR(255) NOT NULL, `created_at` VARCHAR(255) NULL, PRIMARY KEY (`id`));
            SQL);
    }

    public function down(
        ConnectionInterface $connection,
    ): void {
        $this->execute($connection, <<<'SQL'
            DROP TABLE `permissions`;
            SQL);
    }
};
