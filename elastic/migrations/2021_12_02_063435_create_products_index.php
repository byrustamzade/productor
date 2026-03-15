<?php
declare(strict_types=1);

use ElasticAdapter\Indices\Mapping;
use ElasticAdapter\Indices\Settings;
use ElasticMigrations\Facades\Index;
use ElasticMigrations\MigrationInterface;

final class CreateProductsIndex implements MigrationInterface
{
    /**
     * Run the migration.
     */
    public function up(): void
    {
        Index::createIfNotExists('products', function (Mapping $mapping, Settings $settings) {

            $settings->analysis([
                'analyzer' => [
                    'default' => [
                        'tokenizer' => 'standard',
                        'filter' => [
                            'lowercase',
                            'asciifolding'
                        ]
                    ]
                ]
            ]);

            $mapping->long('id');
            $mapping->text('name', ['fields' => ['keyword' => ['type' => 'keyword', 'ignore_above' => 750]]]);
            $mapping->text('slug', ['fields' => ['keyword' => ['type' => 'keyword', 'ignore_above' => 750]]]);
            $mapping->text('long_description', ['fields' => ['keyword' => ['type' => 'keyword']]]);
            $mapping->text('short_description', ['fields' => ['keyword' => ['type' => 'keyword']]]);
            $mapping->text('code', ['fields' => ['keyword' => ['type' => 'keyword', 'ignore_above' => 750]]]);
            $mapping->text('brand', ['fields' => ['keyword' => ['type' => 'keyword']]]);
            $mapping->text('categories', ['fields' => ['keyword' => ['type' => 'keyword']]]);
            $mapping->text('category_slugs', ['fields' => ['keyword' => ['type' => 'keyword']]]);
            $mapping->text('genders', ['fields' => ['keyword' => ['type' => 'keyword']]]);
            $mapping->text('company', ['fields' => ['keyword' => ['type' => 'keyword', 'ignore_above' => 750]]]);
            $mapping->text('company_id', ['fields' => ['keyword' => ['type' => 'keyword', 'ignore_above' => 750]]]);
            $mapping->long('quantity');
            $mapping->float('price');
            $mapping->long('position');
        });
    }

    /**
     * Reverse the migration.
     */
    public function down(): void
    {
        Index::dropIfExists('products');
    }
}
