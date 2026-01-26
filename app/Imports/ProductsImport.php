<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    protected $userId;

    public function __construct($userId = null)
    {
        $this->userId = $userId ?: 1;
    }

    protected function tryParseExpiration($value)
    {
        try {
            return Carbon::parse($value);
        } catch (\Exception $e) {
            // try translate Indonesian month names to English then parse
            $map = [
                'Januari' => 'January', 'Februari' => 'February', 'Maret' => 'March', 'April' => 'April',
                'Mei' => 'May', 'Juni' => 'June', 'Juli' => 'July', 'Agustus' => 'August',
                'September' => 'September', 'Oktober' => 'October', 'November' => 'November', 'Desember' => 'December',
            ];
            $translated = strtr($value, $map);
            try {
                return Carbon::parse($translated);
            } catch (\Exception $e2) {
                return null;
            }
        }
    }

    /**
     * Map each row to a Product model
     */
    public function model(array $row)
    {
        try {
            Log::info('Processing import row', ['row_data' => $row, 'user_id' => $this->userId]);

            // Skip empty rows
            if (empty($row['name'])) {
                Log::warning('Skipping row: name is empty', ['row' => $row]);
                return null;
            }

            // Expected headings: name, category_id (or category_name), expiration_date, status, price
            $today = Carbon::today();
            $year = $today->year;
            $month = $today->month;
            $randomNumber = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            $product_code = 'BRG-' . $year . $month . $randomNumber;

            // Normalize expiration_date if provided
            $expiration = null;
            if (!empty($row['expiration_date'])) {
                $expiration = $this->tryParseExpiration($row['expiration_date']);
                if (!$expiration) {
                    Log::warning('Failed to parse expiration_date', ['value' => $row['expiration_date']]);
                }
            }

            // Determine category_id: accept numeric id or category name
            $category_id = null;
            if (isset($row['category_id'])) {
                $raw = trim((string) $row['category_id']);
                if ($raw === '') {
                    $category_id = null;
                } elseif (is_numeric($raw)) {
                    $category_id = (int) $raw;
                } else {
                    // treat as category name; find or create
                    $cat = Category::firstOrCreate(['name' => $raw]);
                    $category_id = $cat->id;
                }
            }

            if (empty($category_id)) {
                Log::warning('Skipping row: category_id is empty or invalid', ['row' => $row]);
                return null;
            }

            $product = new Product([
                'product_code' => strtoupper($product_code),
                'name' => $row['name'],
                'category_id' => $category_id,
                'barcode' => strtoupper($product_code),
                'image' => '',  // default empty string for image since it cannot be null
                'user_id' => $this->userId,
                'date_product_add' => $today,
                'expiration_date' => $expiration,
                'status' => $row['status'] ?? 'active',
                'price' => isset($row['price']) ? $this->normalizePrice($row['price']) : 0,
            ]);

            Log::info('Product created (before save)', ['product' => $product->toArray()]);
            return $product;
        } catch (\Exception $e) {
            Log::error('Error in model method during import', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'row_data' => $row,
            ]);
            throw $e; // re-throw so controller can catch it
        }
    }

    protected function normalizePrice($value)
    {
        if ($value === null) {
            return 0;
        }
        $s = (string) $value;
        // remove currency symbol and spaces
        $s = str_ireplace(['rp', ' ', '\t'], '', $s);
        // remove dot as thousand separator
        $s = str_replace('.', '', $s);
        // replace comma with dot as decimal separator
        $s = str_replace(',', '.', $s);
        // remove any non-digit or dot leftover
        $s = preg_replace('/[^0-9\.]/', '', $s);
        if ($s === '') {
            return 0;
        }
        return (float) $s;
    }
}
