<?php

// 使用 Ramsey\Uuid 库生成 UUID
require_once 'vendor/autoload.php';

$uuid = Ramsey\Uuid\Uuid::uuid4();

echo $uuid->toString();

?>