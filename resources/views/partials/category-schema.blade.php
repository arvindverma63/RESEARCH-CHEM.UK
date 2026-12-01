{{--
    Structured data (JSON-LD) for a category listing page: CollectionPage + ItemList + BreadcrumbList.
    Invisible to visitors; built from the same product list the page already renders.

    Expects: $items (array of products with 'slug' and 'name'), $catName, $catUrl, $catDesc.
--}}
@php
    $listItems = [];
    foreach ($items as $item) {
        if (empty($item['slug'])) {
            continue;
        }
        $listItems[] = [
            '@type' => 'ListItem',
            'position' => count($listItems) + 1,
            'url' => route('products.show', $item['slug']),
            'name' => $item['name'] ?? $item['slug'],
        ];
    }

    $categorySchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                '@id' => $catUrl . '#webpage',
                'url' => $catUrl,
                'name' => $catName,
                'description' => $catDesc,
                'isPartOf' => ['@id' => url('/') . '/#website'],
                'mainEntity' => ['@id' => $catUrl . '#itemlist'],
                'breadcrumb' => ['@id' => $catUrl . '#breadcrumb'],
            ],
            [
                '@type' => 'ItemList',
                '@id' => $catUrl . '#itemlist',
                'numberOfItems' => count($listItems),
                'itemListElement' => $listItems,
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $catUrl . '#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $catName, 'item' => $catUrl],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">
@json($categorySchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT)
</script>
