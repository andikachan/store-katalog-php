<?php

/**
 * Simple session-based shopping cart. No payment gateway —
 * items are later converted into a WhatsApp message / email order.
 */
class Cart
{
    public static function items(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function add(int $productId, string $name, float $price, int $qty, ?string $size, ?string $color, ?string $image): void
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $key = $productId . '-' . ($size ?? '') . '-' . ($color ?? '');
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$key] = [
                'product_id' => $productId,
                'name' => $name,
                'price' => $price,
                'qty' => $qty,
                'size' => $size,
                'color' => $color,
                'image' => $image,
            ];
        }
    }

    public static function updateQty(string $key, int $qty): void
    {
        if (isset($_SESSION['cart'][$key])) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$key]);
            } else {
                $_SESSION['cart'][$key]['qty'] = $qty;
            }
        }
    }

    public static function remove(string $key): void
    {
        unset($_SESSION['cart'][$key]);
    }

    public static function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    public static function total(): float
    {
        $total = 0;
        foreach (self::items() as $item) {
            $total += $item['price'] * $item['qty'];
        }
        return $total;
    }

    public static function count(): int
    {
        $count = 0;
        foreach (self::items() as $item) {
            $count += $item['qty'];
        }
        return $count;
    }
}
