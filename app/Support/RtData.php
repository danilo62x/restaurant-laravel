<?php

namespace App\Support;

/**
 * Canonical mock data for the Restaurant template — mirrors
 * restaurant/react src/data/{categories,menu,orders,query}.ts.
 *
 * Raw values (slugs, prices, numbers) live here; human labels render via the JS
 * i18n bundle (category names, item names/descriptions, option/add-on labels,
 * statuses…). The resolved arrays are serialized into the page (window.RT) so
 * the Alpine stores (rt-data: items/orders, rt-cart) read the same source.
 */
class RtData
{
    /** Curated Unsplash sets por tema (IDs verificados): comida → pratos gourmet, pessoas → avatares. */
    private const IMG = [
        'food' => ['1414235077428-338989a2e8c0', '1559339352-11d035aa65de', '1567620905732-2d1ec7ab7445', '1482049016688-2d3e1b311543', '1484980972926-edee96e0960d', '1546069901-ba9599a7e63c', '1473093226795-af9932fe5856', '1504754524776-8f4f37790ca0', '1513104890138-7c749659a591', '1529193591184-b1d58069ecdd', '1519984388953-d2406bc725e1', '1494390248081-4e521a5940db'],
        'people' => ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'],
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        $len = strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $h = ($h * 31 + ord($s[$i])) & 0xFFFFFFFF;
        }
        return $h;
    }

    private static function imgCategory(string $seed): string
    {
        $s = strtolower($seed);
        if (preg_match('/agent|client|user|person|team|member|author|testi|review|avatar|profile|staff/', $s)) return 'people';
        return 'food';
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** Photo URL relevante ao conteúdo (determinístico via slug + index). */
    public static function photoUrl(string $slug, int $i, int $w = 640, int $h = 480): string
    {
        $ids = self::IMG[self::imgCategory($slug)] ?? self::IMG['food'];
        return self::unsplash($ids[self::imgHash("{$slug}-{$i}") % count($ids)], $w, $h);
    }

    private static function img(string $seed): string
    {
        return self::photoUrl($seed, 0);
    }

    /** Menu categories, in tab/section order. @return list<array<string,mixed>> */
    public static function categories(): array
    {
        return [
            ['id' => 'entradas', 'slug' => 'entradas', 'icon' => 'utensils', 'order' => 1],
            ['id' => 'principais', 'slug' => 'principais', 'icon' => 'beef', 'order' => 2],
            ['id' => 'massas', 'slug' => 'massas', 'icon' => 'wheat', 'order' => 3],
            ['id' => 'pizzas', 'slug' => 'pizzas', 'icon' => 'pizza', 'order' => 4],
            ['id' => 'bebidas', 'slug' => 'bebidas', 'icon' => 'cup', 'order' => 5],
            ['id' => 'sobremesas', 'slug' => 'sobremesas', 'icon' => 'cake', 'order' => 6],
        ];
    }

    // ── Shared option / add-on presets ────────────────────────────────────────
    private static function optSize3(): array
    {
        return ['id' => 'size', 'required' => true, 'choices' => [
            ['id' => 'p', 'priceDelta' => 0],
            ['id' => 'm', 'priceDelta' => 6],
            ['id' => 'g', 'priceDelta' => 12],
        ]];
    }

    private static function optPizzaSize(): array
    {
        return ['id' => 'pizzaSize', 'required' => true, 'choices' => [
            ['id' => 'broto', 'priceDelta' => 0],
            ['id' => 'media', 'priceDelta' => 10],
            ['id' => 'grande', 'priceDelta' => 20],
        ]];
    }

    private static function optPastaPoint(): array
    {
        return ['id' => 'point', 'required' => false, 'choices' => [
            ['id' => 'normal', 'priceDelta' => 0],
            ['id' => 'aldente', 'priceDelta' => 0],
        ]];
    }

    private static function optMeatPoint(): array
    {
        return ['id' => 'meatPoint', 'required' => true, 'choices' => [
            ['id' => 'malpassado', 'priceDelta' => 0],
            ['id' => 'aoponto', 'priceDelta' => 0],
            ['id' => 'bempassado', 'priceDelta' => 0],
        ]];
    }

    private static function optIce(): array
    {
        return ['id' => 'ice', 'required' => false, 'choices' => [
            ['id' => 'comgelo', 'priceDelta' => 0],
            ['id' => 'semgelo', 'priceDelta' => 0],
        ]];
    }

    private static function addOn(string $id, float $price): array
    {
        return ['id' => $id, 'price' => $price];
    }

    /** Full menu (mirror restaurant/react src/data/menu.ts). @return list<array<string,mixed>> */
    public static function menu(): array
    {
        $bacon = self::addOn('bacon', 6);
        $cheese = self::addOn('cheese', 5);
        $egg = self::addOn('egg', 4);
        $catupiry = self::addOn('catupiry', 7);
        $borda = self::addOn('borda', 9);
        $farofa = self::addOn('farofa', 4);
        $scoop = self::addOn('scoop', 6);
        $calda = self::addOn('calda', 3);

        return [
            // --- Entradas ---
            ['id' => 1, 'slug' => 'bruschetta-tomate', 'category' => 'entradas', 'price' => 28.9, 'image' => self::img('bruschetta'), 'tags' => ['veg'], 'available' => true, 'rating' => 4.7, 'prepMinutes' => 12, 'options' => [], 'addOns' => [$cheese], 'related' => [3, 5]],
            ['id' => 2, 'slug' => 'bolinho-bacalhau', 'category' => 'entradas', 'price' => 36.5, 'image' => self::img('bacalhau'), 'tags' => [], 'available' => true, 'rating' => 4.8, 'prepMinutes' => 15, 'options' => [], 'addOns' => [], 'related' => [4, 1]],
            ['id' => 3, 'slug' => 'carpaccio-carne', 'category' => 'entradas', 'price' => 42.0, 'image' => self::img('carpaccio'), 'tags' => [], 'available' => true, 'rating' => 4.6, 'prepMinutes' => 10, 'options' => [], 'addOns' => [$cheese], 'related' => [1, 2]],
            ['id' => 4, 'slug' => 'tabua-frios', 'category' => 'entradas', 'price' => 58.0, 'image' => self::img('frios'), 'tags' => [], 'available' => true, 'rating' => 4.9, 'prepMinutes' => 8, 'options' => [], 'addOns' => [], 'related' => [3, 5]],
            ['id' => 5, 'slug' => 'dadinho-tapioca', 'category' => 'entradas', 'price' => 32.0, 'image' => self::img('tapioca'), 'tags' => ['veg', 'novo'], 'available' => true, 'rating' => 4.5, 'prepMinutes' => 14, 'options' => [], 'addOns' => [$catupiry], 'related' => [1, 2]],

            // --- Principais ---
            ['id' => 6, 'slug' => 'file-mignon-grelhado', 'category' => 'principais', 'price' => 78.9, 'image' => self::img('mignon'), 'tags' => [], 'available' => true, 'rating' => 4.9, 'prepMinutes' => 28, 'options' => [self::optMeatPoint()], 'addOns' => [$bacon, $farofa], 'related' => [7, 8]],
            ['id' => 7, 'slug' => 'salmao-grelhado', 'category' => 'principais', 'price' => 72.0, 'image' => self::img('salmao'), 'tags' => [], 'available' => true, 'rating' => 4.8, 'prepMinutes' => 24, 'options' => [], 'addOns' => [], 'related' => [6, 8]],
            ['id' => 8, 'slug' => 'frango-parmegiana', 'category' => 'principais', 'price' => 56.5, 'image' => self::img('parmegiana'), 'tags' => [], 'available' => true, 'rating' => 4.7, 'prepMinutes' => 26, 'options' => [], 'addOns' => [$cheese, $egg], 'related' => [6, 9]],
            ['id' => 9, 'slug' => 'picanha-fatiada', 'category' => 'principais', 'price' => 89.0, 'image' => self::img('picanha'), 'tags' => ['picante'], 'available' => true, 'rating' => 5.0, 'prepMinutes' => 30, 'options' => [self::optMeatPoint()], 'addOns' => [$bacon, $farofa], 'related' => [6, 7]],
            ['id' => 10, 'slug' => 'risoto-cogumelos', 'category' => 'principais', 'price' => 54.0, 'image' => self::img('risoto'), 'tags' => ['veg'], 'available' => false, 'rating' => 4.6, 'prepMinutes' => 22, 'options' => [], 'addOns' => [$cheese], 'related' => [11, 12]],

            // --- Massas ---
            ['id' => 11, 'slug' => 'spaghetti-carbonara', 'category' => 'massas', 'price' => 48.0, 'image' => self::img('carbonara'), 'tags' => [], 'available' => true, 'rating' => 4.8, 'prepMinutes' => 18, 'options' => [self::optPastaPoint()], 'addOns' => [$bacon, $cheese], 'related' => [12, 13]],
            ['id' => 12, 'slug' => 'lasanha-bolonhesa', 'category' => 'massas', 'price' => 52.0, 'image' => self::img('lasanha'), 'tags' => [], 'available' => true, 'rating' => 4.7, 'prepMinutes' => 20, 'options' => [], 'addOns' => [$cheese], 'related' => [11, 14]],
            ['id' => 13, 'slug' => 'fettuccine-alfredo', 'category' => 'massas', 'price' => 46.0, 'image' => self::img('alfredo'), 'tags' => ['veg'], 'available' => true, 'rating' => 4.5, 'prepMinutes' => 17, 'options' => [self::optPastaPoint()], 'addOns' => [$cheese], 'related' => [11, 12]],
            ['id' => 14, 'slug' => 'nhoque-quatro-queijos', 'category' => 'massas', 'price' => 50.0, 'image' => self::img('nhoque'), 'tags' => ['veg', 'novo'], 'available' => true, 'rating' => 4.6, 'prepMinutes' => 19, 'options' => [], 'addOns' => [$catupiry], 'related' => [12, 13]],

            // --- Pizzas ---
            ['id' => 15, 'slug' => 'pizza-margherita', 'category' => 'pizzas', 'price' => 49.0, 'image' => self::img('margherita'), 'tags' => ['veg'], 'available' => true, 'rating' => 4.8, 'prepMinutes' => 25, 'options' => [self::optPizzaSize()], 'addOns' => [$catupiry, $borda], 'related' => [16, 17]],
            ['id' => 16, 'slug' => 'pizza-calabresa', 'category' => 'pizzas', 'price' => 52.0, 'image' => self::img('calabresa'), 'tags' => ['picante'], 'available' => true, 'rating' => 4.7, 'prepMinutes' => 25, 'options' => [self::optPizzaSize()], 'addOns' => [$catupiry, $borda], 'related' => [15, 18]],
            ['id' => 17, 'slug' => 'pizza-quatro-queijos', 'category' => 'pizzas', 'price' => 56.0, 'image' => self::img('quatroqueijos'), 'tags' => ['veg'], 'available' => true, 'rating' => 4.9, 'prepMinutes' => 26, 'options' => [self::optPizzaSize()], 'addOns' => [$borda], 'related' => [15, 16]],
            ['id' => 18, 'slug' => 'pizza-portuguesa', 'category' => 'pizzas', 'price' => 54.0, 'image' => self::img('portuguesa'), 'tags' => [], 'available' => true, 'rating' => 4.6, 'prepMinutes' => 26, 'options' => [self::optPizzaSize()], 'addOns' => [$catupiry, $borda], 'related' => [16, 17]],

            // --- Bebidas ---
            ['id' => 19, 'slug' => 'suco-laranja', 'category' => 'bebidas', 'price' => 14.0, 'image' => self::img('suco'), 'tags' => ['veg'], 'available' => true, 'rating' => 4.7, 'prepMinutes' => 5, 'options' => [self::optSize3(), self::optIce()], 'addOns' => [], 'related' => [20, 21]],
            ['id' => 20, 'slug' => 'refrigerante-lata', 'category' => 'bebidas', 'price' => 8.0, 'image' => self::img('refri'), 'tags' => [], 'available' => true, 'rating' => 4.4, 'prepMinutes' => 2, 'options' => [], 'addOns' => [], 'related' => [19, 22]],
            ['id' => 21, 'slug' => 'agua-mineral', 'category' => 'bebidas', 'price' => 6.0, 'image' => self::img('agua'), 'tags' => [], 'available' => true, 'rating' => 4.5, 'prepMinutes' => 1, 'options' => [self::optIce()], 'addOns' => [], 'related' => [19, 20]],
            ['id' => 22, 'slug' => 'caipirinha', 'category' => 'bebidas', 'price' => 24.0, 'image' => self::img('caipirinha'), 'tags' => ['novo'], 'available' => true, 'rating' => 4.9, 'prepMinutes' => 6, 'options' => [self::optIce()], 'addOns' => [], 'related' => [19, 20]],

            // --- Sobremesas ---
            ['id' => 23, 'slug' => 'petit-gateau', 'category' => 'sobremesas', 'price' => 32.0, 'image' => self::img('gateau'), 'tags' => ['veg'], 'available' => true, 'rating' => 5.0, 'prepMinutes' => 14, 'options' => [], 'addOns' => [$scoop, $calda], 'related' => [24, 5]],
            ['id' => 24, 'slug' => 'cheesecake-frutas', 'category' => 'sobremesas', 'price' => 28.0, 'image' => self::img('cheesecake'), 'tags' => ['veg'], 'available' => true, 'rating' => 4.8, 'prepMinutes' => 8, 'options' => [], 'addOns' => [$calda], 'related' => [23, 5]],
        ];
    }

    public static function getItem(string $slug): ?array
    {
        foreach (self::menu() as $i) {
            if ($i['slug'] === $slug) {
                return $i;
            }
        }
        return null;
    }

    /** Ordered KDS flow. */
    public const ORDER_FLOW = ['received', 'preparing', 'ready', 'on_the_way', 'delivered'];

    /** Per-status icon + color (mirror STATUS_META). @return array<string,array<string,string>> */
    public static function statusMeta(): array
    {
        return [
            'received' => ['icon' => 'inbox', 'color' => '#0ba5ec'],
            'preparing' => ['icon' => 'flame', 'color' => '#f79009'],
            'ready' => ['icon' => 'check-circle', 'color' => '#12b76a'],
            'on_the_way' => ['icon' => 'bike', 'color' => '#465fff'],
            'delivered' => ['icon' => 'check', 'color' => '#475467'],
        ];
    }

    private static function minsAgo(int $m): string
    {
        $d = new \DateTime();
        $d->modify("-{$m} minutes");
        return $d->format('Y-m-d\TH:i:s.000\Z');
    }

    /** Seeded orders (mirror restaurant/react src/data/orders.ts). @return list<array<string,mixed>> */
    public static function orders(): array
    {
        return [
            ['code' => 'RT-4821', 'type' => 'delivery', 'status' => 'preparing', 'customer' => 'Marina Souza', 'phone' => '(11) 98888-1010', 'address' => 'Rua das Acácias, 245 — Pinheiros, SP', 'lines' => [
                ['itemId' => 15, 'nameKey' => 'pizza-margherita', 'qty' => 1, 'unitPrice' => 59, 'options' => ['pizzaSize' => 'media'], 'addOns' => ['borda'], 'note' => ''],
                ['itemId' => 19, 'nameKey' => 'suco-laranja', 'qty' => 2, 'unitPrice' => 14, 'options' => ['size' => 'p'], 'addOns' => [], 'note' => 'sem açúcar'],
            ], 'subtotal' => 87, 'deliveryFee' => 9.9, 'discount' => 0, 'total' => 96.9, 'createdAt' => self::minsAgo(8), 'etaMinutes' => 35, 'paymentMethod' => 'pix'],
            ['code' => 'RT-4822', 'type' => 'pickup', 'status' => 'received', 'customer' => 'Carlos Lima', 'phone' => '(11) 97777-2020', 'address' => null, 'lines' => [
                ['itemId' => 6, 'nameKey' => 'file-mignon-grelhado', 'qty' => 1, 'unitPrice' => 84.9, 'options' => ['meatPoint' => 'aoponto'], 'addOns' => ['bacon'], 'note' => ''],
                ['itemId' => 22, 'nameKey' => 'caipirinha', 'qty' => 1, 'unitPrice' => 24, 'options' => ['ice' => 'comgelo'], 'addOns' => [], 'note' => ''],
            ], 'subtotal' => 108.9, 'deliveryFee' => 0, 'discount' => 0, 'total' => 108.9, 'createdAt' => self::minsAgo(3), 'etaMinutes' => 30, 'paymentMethod' => 'card'],
            ['code' => 'RT-4823', 'type' => 'delivery', 'status' => 'ready', 'customer' => 'Ana Pereira', 'phone' => '(11) 96666-3030', 'address' => 'Av. Brasil, 1200 — Jardins, SP', 'lines' => [
                ['itemId' => 11, 'nameKey' => 'spaghetti-carbonara', 'qty' => 2, 'unitPrice' => 48, 'options' => ['point' => 'aldente'], 'addOns' => ['cheese'], 'note' => ''],
            ], 'subtotal' => 106, 'deliveryFee' => 9.9, 'discount' => 10.6, 'total' => 105.3, 'createdAt' => self::minsAgo(18), 'etaMinutes' => 40, 'paymentMethod' => 'pix'],
            ['code' => 'RT-4824', 'type' => 'delivery', 'status' => 'on_the_way', 'customer' => 'Roberto Dias', 'phone' => '(11) 95555-4040', 'address' => 'Rua Augusta, 980 — Consolação, SP', 'lines' => [
                ['itemId' => 16, 'nameKey' => 'pizza-calabresa', 'qty' => 1, 'unitPrice' => 62, 'options' => ['pizzaSize' => 'media'], 'addOns' => ['catupiry'], 'note' => 'bem assada'],
                ['itemId' => 20, 'nameKey' => 'refrigerante-lata', 'qty' => 2, 'unitPrice' => 8, 'options' => [], 'addOns' => [], 'note' => ''],
            ], 'subtotal' => 78, 'deliveryFee' => 9.9, 'discount' => 0, 'total' => 87.9, 'createdAt' => self::minsAgo(26), 'etaMinutes' => 45, 'paymentMethod' => 'cash'],
            ['code' => 'RT-4825', 'type' => 'pickup', 'status' => 'delivered', 'customer' => 'Juliana Castro', 'phone' => '(11) 94444-5050', 'address' => null, 'lines' => [
                ['itemId' => 23, 'nameKey' => 'petit-gateau', 'qty' => 2, 'unitPrice' => 38, 'options' => [], 'addOns' => ['scoop'], 'note' => ''],
            ], 'subtotal' => 76, 'deliveryFee' => 0, 'discount' => 0, 'total' => 76, 'createdAt' => self::minsAgo(55), 'etaMinutes' => 20, 'paymentMethod' => 'pix'],
            ['code' => 'RT-4826', 'type' => 'delivery', 'status' => 'received', 'customer' => 'Felipe Nunes', 'phone' => '(11) 93333-6060', 'address' => 'Rua Cardeal, 77 — Vila Mariana, SP', 'lines' => [
                ['itemId' => 9, 'nameKey' => 'picanha-fatiada', 'qty' => 1, 'unitPrice' => 89, 'options' => ['meatPoint' => 'malpassado'], 'addOns' => ['farofa'], 'note' => ''],
                ['itemId' => 17, 'nameKey' => 'pizza-quatro-queijos', 'qty' => 1, 'unitPrice' => 76, 'options' => ['pizzaSize' => 'grande'], 'addOns' => [], 'note' => ''],
            ], 'subtotal' => 165, 'deliveryFee' => 9.9, 'discount' => 0, 'total' => 174.9, 'createdAt' => self::minsAgo(1), 'etaMinutes' => 50, 'paymentMethod' => 'card'],
        ];
    }

    public static function getOrder(string $code): ?array
    {
        foreach (self::orders() as $o) {
            if ($o['code'] === $code) {
                return $o;
            }
        }
        return null;
    }

    // ── Dashboard series (mirror SALES_SERIES / TOP_ITEMS) ────────────────────

    /** @return array<string,mixed> */
    public static function salesSeries(): array
    {
        return [
            'categories' => ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'],
            'revenue' => [2840, 3120, 2980, 3450, 5210, 6890, 5640],
            'orders' => [42, 48, 45, 53, 78, 102, 88],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function topItems(): array
    {
        return [
            ['itemId' => 15, 'nameKey' => 'pizza-margherita', 'sold' => 186, 'revenue' => 10974],
            ['itemId' => 9, 'nameKey' => 'picanha-fatiada', 'sold' => 142, 'revenue' => 12638],
            ['itemId' => 11, 'nameKey' => 'spaghetti-carbonara', 'sold' => 128, 'revenue' => 6144],
            ['itemId' => 6, 'nameKey' => 'file-mignon-grelhado', 'sold' => 119, 'revenue' => 9389],
            ['itemId' => 16, 'nameKey' => 'pizza-calabresa', 'sold' => 104, 'revenue' => 5408],
        ];
    }
}
