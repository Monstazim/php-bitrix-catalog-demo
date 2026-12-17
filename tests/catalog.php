<?php
declare(strict_types=1);
require __DIR__ . '/../src/Catalog.php';
$catalog = new Portfolio\Catalog(require __DIR__ . '/../src/demo-items.php');
$tests = [
    'default and pagination' => fn() => $catalog->search([])['total'] === 7 && array_column($catalog->search(['page'=>'2'])['items'], 'id') === [107],
    'category' => fn() => array_column($catalog->search(['category'=>'sensor'])['items'], 'id') === [101,103,107],
    'combined filters' => fn() => array_column($catalog->search(['category'=>'sensor','in_stock'=>'1'])['items'], 'id') === [101,107],
    'beyond last page' => fn() => $catalog->search(['page'=>'500'])['items'] === [],
    'unknown category' => fn() => rejects(fn() => $catalog->search(['category'=>'other'])),
    'array parameter' => fn() => rejects(fn() => $catalog->search(['category'=>[]])),
    'page zero' => fn() => rejects(fn() => $catalog->search(['page'=>'0'])),
    'limit cap' => fn() => rejects(fn() => $catalog->search(['per_page'=>'51'])),
    'invalid stock' => fn() => rejects(fn() => $catalog->search(['in_stock'=>'true'])),
];
function rejects(callable $fn): bool {
    try { $fn(); return false; } catch (InvalidArgumentException) { return true; }
}
foreach ($tests as $name => $test) {
    if (!$test()) { fwrite(STDERR, "FAIL $name\n"); exit(1); }
    echo "PASS $name\n";
}
