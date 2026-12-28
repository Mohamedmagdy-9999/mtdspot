<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ProductImport implements ToCollection, WithHeadingRow
{
    /** Columns of the file template, in order. */
    const COLUMNS = [
        'name_ar', 'name_en', 'category', 'supplier', 'supplier_price', 'price', 'discount', 'stock',
        'expire_date', 'desc_ar', 'desc_en', 'image_link_1', 'image_link_2', 'image_link_3', 'image_link_4',
        'color_family', 'light_bulb_type', 'main_material', 'note', 'manufacturer_txt', 'package_content_ar',
        'product_measures', 'product_weight', 'short_description', 'short_description_ar',
    ];

    public $created = 0;
    public $errors = [];

    public function collection(Collection $rows)
    {
        $tableColumns = array_flip(Schema::getColumnListing('products'));
        $categories = Category::all();
        $suppliers = Supplier::all();

        foreach ($rows as $index => $row) {
            // Excel row number: rows start at 0 and row 1 is the heading
            $line = $index + 2;
            $row = $row->map(function ($value) {
                return is_string($value) ? trim($value) : $value;
            });

            if ($row->filter(function ($value) { return $value !== null && $value !== ''; })->isEmpty()) {
                continue;
            }

            $category = $this->find($categories, $row->get('category'), ['name_en', 'name_ar']);
            $supplier = $this->find($suppliers, $row->get('supplier'), ['name', 'sheet_name']);

            $problems = [];
            if (!$row->get('name_ar') && !$row->get('name_en')) {
                $problems[] = 'name is empty';
            }
            if (!is_numeric($row->get('price'))) {
                $problems[] = 'price is not a number';
            }
            if (!$category) {
                $problems[] = 'category "' . $row->get('category') . '" was not found';
            }
            if (!$supplier) {
                $problems[] = 'supplier "' . $row->get('supplier') . '" was not found';
            }
            if ($problems) {
                $this->errors[] = 'Row ' . $line . ': ' . implode(', ', $problems);
                continue;
            }

            $data = $row->only(self::COLUMNS)->except(['category', 'supplier'])->toArray();
            $data['name_ar'] = $row->get('name_ar') ?: $row->get('name_en');
            $data['name_en'] = $row->get('name_en') ?: $row->get('name_ar');
            $data['desc_ar'] = (string) $row->get('desc_ar');
            $data['desc_en'] = (string) $row->get('desc_en');
            $data['supplier_price'] = $row->get('supplier_price') ?? 0;
            $data['category_id'] = $category->id;
            $data['supplier_id'] = $supplier->id;
            $data['images'] = '';
            if (is_numeric($data['expire_date'] ?? null)) {
                $data['expire_date'] = Date::excelToDateTimeObject($data['expire_date'])->format('Y-m-d');
            }

            try {
                // Only write columns that this database really has
                Product::create(array_intersect_key($data, $tableColumns));
                $this->created++;
            } catch (\Throwable $e) {
                report($e);
                $this->errors[] = 'Row ' . $line . ': could not be saved (see the server log)';
            }
        }
    }

    public function summary()
    {
        return trans('main.import_summary', ['created' => $this->created, 'skipped' => count($this->errors)]);
    }

    private function find(Collection $items, $value, array $fields)
    {
        if ($value === null || $value === '') {
            return null;
        }
        $value = mb_strtolower($value);

        return $items->first(function ($item) use ($value, $fields) {
            foreach ($fields as $field) {
                if (mb_strtolower(trim((string) $item->$field)) === $value) {
                    return true;
                }
            }

            return false;
        });
    }
}
