<?php
declare(strict_types=1);

namespace Portfolio;

final class Catalog
{
    /** @param list<array{id:int,name:string,category:string,quantity:int}> $items */
    public function __construct(private array $items) {}

    /** @return array{items:array,total:int,page:int,per_page:int} */
    public function search(array $query): array
    {
        $category = $query['category'] ?? '';
        if (!is_string($category) || !in_array($category, ['', 'sensor', 'relay', 'controller'], true)) {
            throw new \InvalidArgumentException('Unknown category');
        }
        $stock = $query['in_stock'] ?? '0';
        if (!in_array($stock, ['0', '1'], true)) {
            throw new \InvalidArgumentException('in_stock must be 0 or 1');
        }
        $page = self::number($query, 'page', 1, 10000);
        $size = self::number($query, 'per_page', 6, 50);
        $items = array_values(array_filter($this->items, static fn(array $i): bool =>
            ($category === '' || $i['category'] === $category)
            && ($stock === '0' || $i['quantity'] > 0)
        ));
        usort($items, static fn(array $a, array $b): int => $a['id'] <=> $b['id']);
        return [
            'items' => array_slice($items, ($page - 1) * $size, $size),
            'total' => count($items), 'page' => $page, 'per_page' => $size,
        ];
    }

    private static function number(array $query, string $key, int $default, int $max): int
    {
        $value = $query[$key] ?? (string) $default;
        if (!is_string($value) || !preg_match('/\A[1-9][0-9]{0,4}\z/', $value) || (int) $value > $max) {
            throw new \InvalidArgumentException("$key must be an integer from 1 to $max");
        }
        return (int) $value;
    }
}
