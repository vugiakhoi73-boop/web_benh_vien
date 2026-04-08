<?php
define('DB_HOST',    'sql100.infinityfree.com');
define('DB_USER',    'if0_41362044');
define('DB_PASS',    'jg1dWOjwliikL');
define('DB_NAME',    'if0_41362044_db_yte');
define('DB_CHARSET', 'utf8mb4');

class DB {
    private static ?DB $i = null;
    private mysqli $c;

    private function __construct() {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->c = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->c->set_charset(DB_CHARSET);
    }

    public static function get(): DB {
        if (!self::$i) self::$i = new DB();
        return self::$i;
    }

    public function all(string $sql, array $p = []): array {
        return $this->run($sql, $p)->fetch_all(MYSQLI_ASSOC);
    }

    public function one(string $sql, array $p = []): ?array {
        $rows = $this->all($sql, $p);
        return $rows[0] ?? null;
    }

    public function exec(string $sql, array $p = []): int {
        $stmt = $this->stmt($sql, $p);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    public function insert(string $sql, array $p = []): int {
        $this->exec($sql, $p);
        return (int)$this->c->insert_id;
    }

    public function val(string $sql, array $p = []): mixed {
        $row = $this->one($sql, $p);
        return $row ? array_values($row)[0] : null;
    }

    private function run(string $sql, array $p): mysqli_result {
        $stmt = $this->stmt($sql, $p);
        $stmt->execute();
        return $stmt->get_result();
    }

    private function stmt(string $sql, array $p): mysqli_stmt {
        $stmt = $this->c->prepare($sql);
        if ($p) {
            $t = implode('', array_map(fn($v) => is_int($v) ? 'i' : (is_float($v) ? 'd' : 's'), $p));
            $stmt->bind_param($t, ...$p);
        }
        return $stmt;
    }
}

function db(): DB { return DB::get(); }
