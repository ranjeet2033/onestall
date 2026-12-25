<?php

declare(strict_types=1);

namespace App\Services\Integration;

use App\Enums\InventoryLocationType;
use App\Enums\MediaType;
use App\Enums\ProductStatus;
use App\Enums\SellingChannel;
use App\Models\Brand;
use App\Models\CatalogImport;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\InventoryLocation;
use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\ProductSpecification;
use App\Models\ProductVariant;
use App\Models\Store;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogImportService
{
    /**
     * Generate standard CSV template string.
     */
    public function generateTemplateCsv(): string
    {
        $headers = ['sku', 'title', 'category', 'selling_price', 'mrp', 'quantity', 'weight_grams', 'barcode', 'description'];
        $sampleRows = [
            ['SKU-SHIRT-01', 'Classic Linen Casual Shirt', 'Apparel', '1299.00', '1999.00', '25', '450', '8901234567890', 'Premium breathable linen fabric'],
            ['SKU-TEA-02', 'Organic Darjeeling Green Tea 250g', 'Groceries', '349.00', '450.00', '50', '250', '8901234567891', 'Fresh first-flush Darjeeling green tea'],
        ];

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers);
        foreach ($sampleRows as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return (string) $csv;
    }

    /**
     * Handle uploaded CSV file, extract headers, and generate dry-run preview.
     *
     * @return array{import: CatalogImport, headers: array<string>, preview_rows: array<array>, auto_mapping: array<string, string>, total_rows: int}
     */
    public function uploadAndPreview(Store $store, UploadedFile $file): array
    {
        $path = $file->store('catalog_imports');

        $headers = [];
        $rows = [];
        $totalRows = 0;

        $handle = $this->openStream($path);
        if ($handle !== false) {
            $headers = fgetcsv($handle) ?: [];
            // Clean BOM from first header if present
            if (!empty($headers[0])) {
                $headers[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $headers[0]);
            }

            while (($data = fgetcsv($handle)) !== false) {
                if (count(array_filter($data)) > 0) {
                    $totalRows++;
                    if (count($rows) < 5) {
                        $rows[] = array_combine(
                            array_slice($headers, 0, count($data)),
                            array_slice($data, 0, count($headers))
                        );
                    }
                }
            }
            fclose($handle);
        }

        // Auto column mapping detection
        $autoMapping = $this->detectColumnMapping($headers);

        $catalogImport = CatalogImport::create([
            'seller_id' => $store->seller_id,
            'store_id' => $store->id,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'type' => 'products',
            'status' => 'pending',
            'total_rows' => $totalRows,
            'imported_rows' => 0,
            'failed_rows' => 0,
            'column_mapping' => $autoMapping,
            'errors' => [],
        ]);

        return [
            'import' => $catalogImport,
            'headers' => $headers,
            'preview_rows' => $rows,
            'auto_mapping' => $autoMapping,
            'total_rows' => $totalRows,
        ];
    }

    /**
     * Process catalog import from file.
     *
     * @param array<string, string>|null $customMapping
     * @return array{success: bool, imported: int, failed: int, errors: array}
     */
    public function processImport(CatalogImport $import, ?array $customMapping = null, bool $isDryRun = false): array
    {
        $handle = $this->openStream($import->file_path);
        if (!$handle) {
            $import->update(['status' => 'failed', 'errors' => ['File not found on storage.']]);
            return ['success' => false, 'imported' => 0, 'failed' => 0, 'errors' => ['File not found.']];
        }

        $mapping = $customMapping ?? $import->column_mapping ?? [];
        $store = $import->store;
        $seller = $import->seller;

        $inventoryLocation = InventoryLocation::firstOrCreate(
            ['store_id' => $store->id, 'seller_id' => $seller->id],
            [
                'name' => "{$store->name} Stock",
                'type' => InventoryLocationType::STORE,
                'is_active' => true,
            ]
        );

        $import->update(['status' => 'processing']);

        $importedCount = 0;
        $failedCount = 0;
        $errors = [];
        $rowNumber = 1;

        $headers = fgetcsv($handle) ?: [];
        if (!empty($headers[0])) {
            $headers[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $headers[0]);
        }

        while (($data = fgetcsv($handle)) !== false) {
            $rowNumber++;
            if (count(array_filter($data)) === 0) {
                continue;
            }

            $row = [];
            foreach ($headers as $idx => $header) {
                $row[$header] = $data[$idx] ?? '';
            }

            // Extract mapped attributes
            $sku = trim((string) ($this->getMappedValue($row, $mapping, 'sku') ?: ''));
            $title = trim((string) ($this->getMappedValue($row, $mapping, 'title') ?: ''));
            $categoryName = trim((string) ($this->getMappedValue($row, $mapping, 'category') ?: 'General'));
            $brandName = trim((string) ($this->getMappedValue($row, $mapping, 'brand') ?: ''));
            $sellingPrice = (float) ($this->getMappedValue($row, $mapping, 'selling_price') ?: 0.0);
            $mrp = (float) ($this->getMappedValue($row, $mapping, 'mrp') ?: $sellingPrice);
            $costPriceRaw = $this->getMappedValue($row, $mapping, 'cost_price');
            $costPrice = is_numeric($costPriceRaw) ? (float) $costPriceRaw : null;
            $qty = (int) ($this->getMappedValue($row, $mapping, 'quantity') ?: 0);
            $weight = $this->parseWeightGrams($row, $mapping);
            $taxRaw = $this->getMappedValue($row, $mapping, 'tax_percent');
            $taxPercent = is_numeric($taxRaw) ? (float) $taxRaw : null;
            $hsnCode = trim((string) ($this->getMappedValue($row, $mapping, 'hsn_code') ?: ''));
            $description = (string) ($this->getMappedValue($row, $mapping, 'description') ?: '');
            $dimensions = $this->extractDimensions($row);
            $variantMeta = $this->extractVariantMeta($row);
            $specs = $this->extractSpecifications($row);
            $imageUrls = $this->extractImageUrls($row, $mapping);

            // Validation checks
            if (empty($title)) {
                $errors[] = "Row {$rowNumber}: Product title is required.";
                $failedCount++;
                continue;
            }
            if ($sellingPrice <= 0) {
                $errors[] = "Row {$rowNumber} ({$title}): Selling price must be greater than zero.";
                $failedCount++;
                continue;
            }
            if ($mrp < $sellingPrice) {
                $mrp = $sellingPrice; // Auto fix or warn
            }

            if (empty($sku)) {
                $sku = 'SKU-' . strtoupper(Str::slug(substr($title, 0, 10))) . '-' . Str::random(4);
            }

            if ($isDryRun) {
                $importedCount++;
                continue;
            }

            try {
                DB::transaction(function () use (
                    $seller, $title, $categoryName, $brandName, $description, $sku,
                    $sellingPrice, $mrp, $costPrice, $weight, $taxPercent, $hsnCode,
                    $qty, $inventoryLocation, $dimensions, $variantMeta, $specs, $imageUrls
                ) {
                    // Category resolution
                    $category = Category::firstOrCreate(
                        ['name' => $categoryName],
                        [
                            'slug' => Str::slug($categoryName),
                            'is_active' => true,
                            'commission_percent' => 10.00,
                        ]
                    );

                    // Brand resolution (when provided)
                    $brandId = null;
                    if ($brandName !== '') {
                        $brand = Brand::firstOrCreate(
                            ['slug' => Str::slug($brandName)],
                            [
                                'name' => $brandName,
                                'seller_id' => $seller->id,
                                'is_verified' => false,
                            ]
                        );
                        $brandId = $brand->id;
                    }

                    // Product resolution (preserve non-empty description/brand/category across multi-variant rows)
                    $existingProduct = Product::where('seller_id', $seller->id)
                        ->where('title', $title)
                        ->first();

                    $cleanDesc = trim($description);
                    $shortDesc = $cleanDesc !== '' ? Str::limit(trim(strip_tags($cleanDesc)), 220) : null;

                    if ($existingProduct) {
                        $updates = ['status' => ProductStatus::ACTIVE];
                        if ($categoryName !== 'General') {
                            $updates['category_id'] = $category->id;
                        }
                        if ($brandId !== null) {
                            $updates['brand_id'] = $brandId;
                        }
                        if ($cleanDesc !== '') {
                            $updates['description'] = $description;
                            $updates['short_desc'] = $shortDesc;
                        }
                        if ($taxPercent !== null) {
                            $updates['tax_percent'] = $taxPercent;
                        }
                        if ($hsnCode !== '') {
                            $updates['hsn_code'] = $hsnCode;
                        }
                        $existingProduct->update($updates);
                        $product = $existingProduct;
                    } else {
                        $productSlug = Str::slug($title);
                        if (Product::where('slug', $productSlug)->exists()) {
                            $productSlug .= '-' . Str::random(4);
                        }

                        $product = Product::create([
                            'seller_id' => $seller->id,
                            'category_id' => $category->id,
                            'brand_id' => $brandId,
                            'title' => $title,
                            'slug' => $productSlug,
                            'short_desc' => $shortDesc,
                            'description' => $description,
                            'hsn_code' => $hsnCode !== '' ? $hsnCode : null,
                            'tax_percent' => $taxPercent ?? 0,
                            'status' => ProductStatus::ACTIVE,
                            'selling_channel' => $seller->selling_channel ?? SellingChannel::BOTH,
                        ]);
                    }

                    // Variant resolution
                    $hasDefault = $product->variants()->where('is_default', true)->exists();
                    $variant = ProductVariant::updateOrCreate(
                        ['product_id' => $product->id, 'sku' => $sku],
                        [
                            'name' => $variantMeta['name'],
                            'attributes' => !empty($variantMeta['attributes']) ? $variantMeta['attributes'] : null,
                            'selling_price' => $sellingPrice,
                            'mrp' => $mrp,
                            'cost_price' => $costPrice,
                            'weight_grams' => $weight,
                            'length' => $dimensions['length'],
                            'width' => $dimensions['width'],
                            'height' => $dimensions['height'],
                            'is_active' => true,
                        ]
                    );
                    if (!$hasDefault && !$variant->is_default) {
                        $variant->update(['is_default' => true]);
                    }

                    // Specifications resolution
                    foreach ($specs as $spec) {
                        ProductSpecification::updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'group' => $spec['group'],
                                'key' => $spec['key'],
                            ],
                            ['value' => $spec['value']]
                        );
                    }

                    // Media resolution (deduplicated)
                    if (!empty($imageUrls)) {
                        $existingPaths = $product->media()->pluck('path')->all();
                        $sortOrder = (int) ($product->media()->max('sort_order') ?? -1) + 1;
                        foreach ($imageUrls as $url) {
                            if (!in_array($url, $existingPaths, true)) {
                                ProductMedia::create([
                                    'product_id' => $product->id,
                                    'type' => MediaType::IMAGE,
                                    'path' => $url,
                                    'sort_order' => $sortOrder++,
                                ]);
                                $existingPaths[] = $url;
                            }
                        }
                    }

                    // Stock inventory assignment
                    Inventory::updateOrCreate(
                        [
                            'variant_id' => $variant->id,
                            'location_id' => $inventoryLocation->id,
                        ],
                        [
                            'quantity_on_hand' => $qty,
                            'low_stock_threshold' => 5,
                        ]
                    );
                });

                $importedCount++;
            } catch (\Throwable $e) {
                $failedCount++;
                $errors[] = "Row {$rowNumber} ({$sku}): " . $e->getMessage();
            }
        }
        fclose($handle);

        $import->update([
            'status' => $failedCount > 0 && $importedCount === 0 ? 'failed' : 'completed',
            'imported_rows' => $importedCount,
            'failed_rows' => $failedCount,
            'errors' => array_slice($errors, 0, 50),
        ]);

        if ($importedCount > 0 && !$isDryRun) {
            Cache::forget('storefront.deals_8');
            Cache::forget('storefront.bestsellers_8');
            Cache::forget('storefront.recommended_12');
        }

        return [
            'success' => $importedCount > 0,
            'imported' => $importedCount,
            'failed' => $failedCount,
            'errors' => $errors,
        ];
    }

    /**
     * Helper to open stream from disk with fallback.
     */
    protected function openStream(string $path)
    {
        if (Storage::exists($path)) {
            $stream = Storage::readStream($path);
            if ($stream) {
                return $stream;
            }
        }

        $fullPath = Storage::path($path);
        if (file_exists($fullPath)) {
            return fopen($fullPath, 'r');
        }

        return false;
    }

    /**
     * Helper to auto-map CSV column names to standard fields.
     */
    protected function detectColumnMapping(array $headers): array
    {
        $mapping = [];
        $candidates = [
            'sku' => ['sku', 'sku_id', 'item_code', 'code', 'product_sku', 'barcode'],
            'title' => ['title', 'name', 'product_name', 'item_name', 'product'],
            'category' => ['category', 'category_name', 'cat', 'department'],
            'brand' => ['brand', 'attr_brand', 'brand_name', 'manufacturer'],
            'selling_price' => ['selling_price', 'price', 'sale_price', 'unit_price', 'rate'],
            'mrp' => ['mrp', 'maximum_retail_price', 'retail_price', 'list_price'],
            'cost_price' => ['cost_price', 'purchase_price', 'wholesale_price'],
            'quantity' => ['quantity', 'qty', 'stock', 'stock_quantity', 'inventory', 'balance'],
            'weight_grams' => ['weight_grams', 'weight', 'weight_g', 'grams', 'packaging_weight_(in_kg)'],
            'tax_percent' => ['tax_percent', 'gst_%', 'gst', 'tax'],
            'hsn_code' => ['hsn_code', 'hsn'],
            'description' => ['description', 'desc', 'short_description', 'details'],
            'image_url' => ['image_url', 'image', 'image_1', 'img', 'img_url', 'photo', 'thumbnail', 'main_image', 'picture'],
        ];

        foreach ($candidates as $field => $matches) {
            foreach ($headers as $header) {
                $clean = strtolower(trim(str_replace([' ', '-'], '_', (string) $header)));
                if ($clean === $field || in_array($clean, $matches, true)) {
                    $mapping[$field] = $header;
                    break;
                }
            }
        }

        return $mapping;
    }

    protected function getMappedValue(array $row, array $mapping, string $field): mixed
    {
        $mappedHeader = $mapping[$field] ?? $field;
        return $row[$mappedHeader] ?? $row[$field] ?? null;
    }

    protected function parseWeightGrams(array $row, array $mapping): int
    {
        $mappedHeader = (string) ($mapping['weight_grams'] ?? 'weight_grams');
        $raw = $this->getMappedValue($row, $mapping, 'weight_grams');
        if (!is_numeric($raw) || (float) $raw <= 0) {
            return 500;
        }
        $val = (float) $raw;
        if (stripos($mappedHeader, 'kg') !== false || $val < 20) {
            return (int) round($val * 1000);
        }
        return (int) round($val);
    }

    /**
     * @return array{length: ?float, width: ?float, height: ?float}
     */
    protected function extractDimensions(array $row): array
    {
        $dims = ['length' => null, 'width' => null, 'height' => null];
        foreach ($row as $header => $value) {
            $clean = strtolower(trim((string) $header));
            if (!is_numeric($value)) {
                continue;
            }
            if (str_contains($clean, 'length')) {
                $dims['length'] = (float) $value;
            } elseif (str_contains($clean, 'breadth') || str_contains($clean, 'width')) {
                $dims['width'] = (float) $value;
            } elseif (str_contains($clean, 'height')) {
                $dims['height'] = (float) $value;
            }
        }
        return $dims;
    }

    /**
     * @return array{name: string, attributes: array<string, string>}
     */
    protected function extractVariantMeta(array $row): array
    {
        $parts = [];
        $attrs = [];
        foreach ($row as $header => $value) {
            $clean = strtolower(trim(str_replace([' ', '-'], '_', (string) $header)));
            $val = trim((string) $value);
            if ($val === '') {
                continue;
            }
            if (in_array($clean, ['size', 'variant', 'variant_name'], true)) {
                $attrs['size'] = $val;
                $parts[] = $val;
            } elseif (in_array($clean, ['colour', 'color'], true)) {
                $attrs['color'] = $val;
                $parts[] = $val;
            }
        }
        return [
            'name' => !empty($parts) ? implode(' / ', $parts) : 'Standard',
            'attributes' => $attrs,
        ];
    }

    /**
     * @return array<int, array{group: string, key: string, value: string}>
     */
    protected function extractSpecifications(array $row): array
    {
        $specs = [];
        foreach ($row as $header => $value) {
            $val = trim((string) $value);
            if ($val === '') {
                continue;
            }
            if (str_starts_with(strtolower(trim((string) $header)), 'attr_')) {
                $key = trim(str_replace('_', ' ', substr(trim((string) $header), 5)));
                if ($key !== '' && strtolower($key) !== 'brand') {
                    $specs[] = ['group' => 'Specifications', 'key' => ucwords($key), 'value' => $val];
                }
            }
        }
        return $specs;
    }

    /**
     * @return array<int, string>
     */
    protected function extractImageUrls(array $row, array $mapping): array
    {
        $urls = [];
        $mappedRaw = (string) ($this->getMappedValue($row, $mapping, 'image_url') ?: '');
        if (trim($mappedRaw) !== '') {
            foreach (preg_split('/[\r\n,|]+/', $mappedRaw) ?: [] as $part) {
                $candidate = trim($part);
                if (filter_var($candidate, FILTER_VALIDATE_URL)) {
                    $urls[] = $candidate;
                }
            }
        }
        foreach ($row as $header => $value) {
            if (preg_match('/^image[\s_-]*\d+$/i', trim((string) $header))) {
                $candidate = trim((string) $value);
                if (filter_var($candidate, FILTER_VALIDATE_URL)) {
                    $urls[] = $candidate;
                }
            }
        }
        return array_values(array_unique($urls));
    }
}
