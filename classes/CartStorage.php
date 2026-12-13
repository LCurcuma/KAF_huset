<?php

class CartStorage
{
    private static function filePath()
    {
        return __DIR__ . '/../data/kurv.json';
    }

    private static function readFromHandle($handle)
    {
        rewind($handle);
        $decoded = json_decode(stream_get_contents($handle), true);
        return is_array($decoded) ? array_values($decoded) : [];
    }

    public static function read()
    {
        $handle = fopen(self::filePath(), 'c+');
        if ($handle === false) {
            return [];
        }

        flock($handle, LOCK_SH);
        $items = self::readFromHandle($handle);
        flock($handle, LOCK_UN);
        fclose($handle);

        return $items;
    }

    public static function update($callback)
    {
        $handle = fopen(self::filePath(), 'c+');
        if ($handle === false || !flock($handle, LOCK_EX)) {
            if ($handle !== false) {
                fclose($handle);
            }
            throw new RuntimeException('Could not lock cart storage.');
        }

        try {
            $items = self::readFromHandle($handle);
            $items = call_user_func($callback, $items);
            if (!is_array($items)) {
                throw new RuntimeException('Cart update must return an array.');
            }

            $json = json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            if ($json === false) {
                throw new RuntimeException('Could not encode cart data.');
            }

            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, $json) === false) {
                throw new RuntimeException('Could not save cart data.');
            }
            fflush($handle);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }

        return $items;
    }

    public static function unitPrice($price)
    {
        return (int) preg_replace('/[^0-9]/', '', (string) $price);
    }

    public static function total($items)
    {
        $total = 0;
        foreach ($items as $item) {
            $total += (int) ($item['unit_price'] ?? 0) * (int) ($item['antal'] ?? 0);
        }
        return $total;
    }

    public static function formatPrice($amount)
    {
        return number_format((int) $amount, 0, ',', '.') . ' kr.';
    }
}
