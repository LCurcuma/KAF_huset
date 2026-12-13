<?php

require_once __DIR__ . '/classes/CartStorage.php';

header('Content-Type: application/json; charset=UTF-8');

function cartResponse($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    cartResponse(405, ['error' => 'Method not allowed.']);
}

$request = json_decode(file_get_contents('php://input'), true);
if (!is_array($request)) {
    cartResponse(400, ['error' => 'Invalid request data.']);
}

$action = $request['action'] ?? '';

try {
    if ($action === 'add') {
        $source = (string) ($request['source'] ?? '');
        if (!in_array($source, ['kaffe', 'kage'], true)) {
            cartResponse(400, ['error' => 'This product type cannot be added to the cart.']);
        }

        $productIndex = filter_var($request['index'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($request['quantity'] ?? 1, FILTER_VALIDATE_INT);
        if ($productIndex === false || $productIndex === null || $productIndex < 0 || $quantity === false || $quantity < 1 || $quantity > 99) {
            cartResponse(400, ['error' => 'Invalid product or quantity.']);
        }

        $catalogPath = __DIR__ . '/data/popup-' . $source . '.json';
        $catalog = json_decode(file_get_contents($catalogPath), true);
        if (!is_array($catalog) || !isset($catalog[$productIndex])) {
            cartResponse(404, ['error' => 'Product was not found.']);
        }

        $product = $catalog[$productIndex];
        $title = (string) ($product['titel'] ?? '');
        if ($title === '') {
            cartResponse(400, ['error' => 'Product is missing a name.']);
        }

        $id = $source . ':' . $title;
        $unitPrice = CartStorage::unitPrice($product['pris'] ?? '');
        $description = $product['tekst'] ?? '';
        if (is_array($description)) {
            $description = implode(' ', $description);
        }

        $items = CartStorage::update(function ($items) use ($product, $source, $id, $title, $unitPrice, $description, $quantity) {
            foreach ($items as &$item) {
                $sameProduct = ($item['source'] ?? '') === $source && ($item['titel'] ?? '') === $title;
                $legacyCoffee = $source === 'kaffe' && !isset($item['source']) && ($item['id'] ?? '') === $title;
                if ($sameProduct || $legacyCoffee) {
                    $item['id'] = $id;
                    $item['source'] = $source;
                    $item['antal'] = min(99, (int) ($item['antal'] ?? 0) + $quantity);
                    unset($item);
                    return $items;
                }
            }
            unset($item);

            $items[] = [
                'id' => $id,
                'source' => $source,
                'titel' => $title,
                'pris' => (string) ($product['pris'] ?? ''),
                'unit_price' => $unitPrice,
                'billede' => (string) ($product['billede'] ?? ''),
                'tekst' => (string) $description,
                'antal' => $quantity,
            ];
            return $items;
        });
    } elseif ($action === 'set_quantity') {
        $id = (string) ($request['id'] ?? '');
        $quantity = filter_var($request['quantity'] ?? null, FILTER_VALIDATE_INT);
        if ($id === '' || $quantity === false || $quantity < 1 || $quantity > 99) {
            cartResponse(400, ['error' => 'Invalid cart quantity.']);
        }

        $items = CartStorage::update(function ($items) use ($id, $quantity) {
            foreach ($items as &$item) {
                if (($item['id'] ?? '') === $id) {
                    $item['antal'] = $quantity;
                    break;
                }
            }
            unset($item);
            return $items;
        });
    } elseif ($action === 'remove') {
        $id = (string) ($request['id'] ?? '');
        if ($id === '') {
            cartResponse(400, ['error' => 'Invalid cart item.']);
        }

        $items = CartStorage::update(function ($items) use ($id) {
            return array_values(array_filter($items, function ($item) use ($id) {
                return ($item['id'] ?? '') !== $id;
            }));
        });
    } else {
        cartResponse(400, ['error' => 'Unknown cart action.']);
    }

    cartResponse(200, [
        'items' => $items,
        'total' => CartStorage::total($items),
        'total_display' => CartStorage::formatPrice(CartStorage::total($items)),
    ]);
} catch (Throwable $error) {
    cartResponse(500, ['error' => 'Could not update the cart.']);
}
