<?php

$cartSnapshot = function (): array {
    $cart  = cart();
    $items = [];
    $count = 0;
    foreach ($cart as $item) {
        $count += (int) $item['quantity'];

        $thumb   = '';
        $product = page($item['id']);
        if ($product) {
            $file = $product->wine_image()->toFile()
                ?? $product->set_image()->toFile()
                ?? $product->images()->first();
            if ($file) {
                try {
                    $thumb = $file->resize(240)->url();
                } catch (\Throwable $e) {
                    $thumb = $file->url();
                }
            }
        }

        $items[] = [
            'key'          => $item['key'],
            'id'           => $item['id'],
            'title'        => $item['title'] ?? '',
            'quantity'     => (int) $item['quantity'],
            'thumb'        => $thumb,
            'sumFormatted' => formatPrice((float) $item['sum']),
        ];
    }
    return [
        'items'        => $items,
        'count'        => $count,
        'sum'          => $cart->getSum(),
        'sumFormatted' => formatPrice($cart->getSum()),
    ];
};

$jsonResponse = fn (array $data, int $code = 200) =>
    new \Kirby\Http\Response(json_encode($data), 'application/json', $code);

return [
    'languages' => true,

    'ww.merx' => [
        'currency' => 'EUR',
        'currencySymbol' => '€',
        'successPage' => 'success',
        'ordersPage' => 'orders',
        'production' => false,
    ],

    'debug' => true,

    'routes' => [
        [
            'pattern' => 'cart',
            'method'  => 'GET',
            'action'  => fn () => $jsonResponse($cartSnapshot()),
        ],
        [
            'pattern' => 'cart/add',
            'method'  => 'POST',
            'action'  => function () use ($cartSnapshot, $jsonResponse) {
                $id       = get('id');
                $quantity = max(1, (int) (get('quantity') ?: 1));
                $product  = $id ? page($id) : null;

                if (!$product || !in_array((string) $product->intendedTemplate(), ['wine', 'set', 'rebpacht'], true)) {
                    return $jsonResponse(['error' => 'not_found'], 404);
                }

                try {
                    cart()->add(['id' => $id, 'quantity' => $quantity]);
                } catch (\Throwable $e) {
                    return $jsonResponse(['error' => $e->getMessage()], 400);
                }

                return $jsonResponse($cartSnapshot());
            },
        ],
        [
            'pattern' => 'cart/update',
            'method'  => 'POST',
            'action'  => function () use ($cartSnapshot, $jsonResponse) {
                $key      = get('key');
                $quantity = (int) get('quantity');
                if ($key) {
                    cart()->update([['key' => $key, 'quantity' => $quantity]]);
                }
                return $jsonResponse($cartSnapshot());
            },
        ],
        [
            'pattern' => 'cart/remove',
            'method'  => 'POST',
            'action'  => function () use ($cartSnapshot, $jsonResponse) {
                $key = get('key');
                if ($key) {
                    cart()->remove($key);
                }
                return $jsonResponse($cartSnapshot());
            },
        ],
    ],
];
