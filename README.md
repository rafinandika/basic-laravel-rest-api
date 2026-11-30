# Basic Laravel REST API

Starter repository Laravel untuk mempercepat pengembangan aplikasi REST API menggunakan Laravel, PHP, dan MySQL.

Repository ini mempertahankan struktur dan fitur bawaan Laravel, dengan beberapa utility tambahan untuk membantu proses pengolahan data, response API, validasi, dan operasi database.

## Tech Stack

- PHP 8.5+
- Laravel 13
- MySQL 8.4+
- Laravel Sanctum
- Composer

## 1. Installation

Clone repository:

```bash
git clone <repository-url>
cd basic-laravel-rest-api
```

Install dependencies:

```bash
composer install
```

Buat file environment:

```bash
copy .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Sesuaikan konfigurasi database pada `.env`:

```env
APP_NAME="Basic Laravel REST API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=basic_laravel_rest_api
DB_USERNAME=root
DB_PASSWORD=

FRONTEND_URL=http://localhost:5173
```

Jalankan migration:

```bash
php artisan migrate
```

Jalankan aplikasi:

```bash
php artisan serve
```

API tersedia di:

```text
http://localhost:8000/api
```

## 2. Project Structure

Struktur tambahan yang digunakan:

```text
app/
├── Helpers/
│   ├── ApiResponse.php
│   └── DataHelper.php
│
├── Http/
│   ├── Controllers/
│   └── Requests/
│       └── ExampleRequest.php
│
├── Models/
│
└── Services/
    └── ExampleService.php

bootstrap/
└── app.php

config/
└── cors.php

routes/
└── api.php
```

Struktur bawaan Laravel lainnya tetap dipertahankan.

## 3. API Response Helper

File: `app/Helpers/ApiResponse.php`

Utility untuk menghasilkan format JSON response yang konsisten.

### Success Response

```php
use App\Helpers\ApiResponse;

return ApiResponse::success(
    $data,
    'Data berhasil diambil'
);
```

Custom HTTP status:

```php
return ApiResponse::success(
    $data,
    'Data berhasil dibuat',
    201
);
```

### Error Response

```php
return ApiResponse::error(
    'Data tidak ditemukan',
    404
);
```

### Validation Error

```php
return ApiResponse::validationError(
    $validator->errors()
);
```

Contoh response berhasil:

```json
{
    "success": true,
    "message": "Data berhasil diambil",
    "data": []
}
```

Contoh response gagal:

```json
{
    "success": false,
    "message": "Data tidak ditemukan",
    "errors": null
}
```

## 4. Data Collection Helper

File: `app/Helpers/DataHelper.php`

Utility untuk membantu operasi data menggunakan Laravel Collection.

Contoh data:

```php
$data = [
    ['name' => 'Andi', 'age' => 25, 'status' => 'active'],
    ['name' => 'Budi', 'age' => 20, 'status' => 'inactive'],
    ['name' => 'Citra', 'age' => 23, 'status' => 'active'],
];
```

### Collection

```php
$collection = DataHelper::collection($data);
```

### Filter

```php
$active = DataHelper::filter(
    $data,
    fn ($item) => $item['status'] === 'active'
);
```

### Search

```php
$result = DataHelper::search(
    $data,
    'name',
    'an'
);
```

### Sort

```php
$sorted = DataHelper::sort(
    $data,
    'age',
    'desc'
);
```

### Group By

```php
$grouped = DataHelper::group(
    $data,
    'status'
);
```

### Map / Transform

```php
$result = DataHelper::map(
    $data,
    fn ($item) => [
        'name' => strtoupper($item['name']),
        'age' => $item['age'],
    ]
);
```

### Unique

```php
$result = DataHelper::unique(
    $data,
    'status'
);
```

### Pluck

```php
$names = DataHelper::pluck(
    $data,
    'name'
);
```

**Catatan:** DataHelper menerima array sebagai input. Untuk data Eloquent atau Collection yang sudah tersedia, gunakan method Collection Laravel secara langsung.

Dokumentasi: https://laravel.com/docs/13.x/collections

## 5. Example Service

File: `app/Services/ExampleService.php`

Contoh penggunaan Service untuk memisahkan proses pengolahan data dari Controller.

### Dependency Injection

```php
use App\Services\ExampleService;

class ExampleController extends Controller
{
    public function __construct(
        protected ExampleService $service
    ) {}

    public function index()
    {
        $data = $this->service->getAll('products');

        return ApiResponse::success($data);
    }
}
```

### Available Methods

| Method | Fungsi |
|---|---|
| `getAll($table)` | Mengambil seluruh data |
| `find($table, $id)` | Mengambil data berdasarkan ID |
| `create($table, $data)` | Menambahkan data |
| `update($table, $id, $data)` | Memperbarui data |
| `delete($table, $id)` | Menghapus data |
| `paginate($table, $perPage)` | Mengambil data dengan pagination |
| `transaction($callback)` | Menjalankan database transaction |
| `bulkInsert($table, $data)` | Memasukkan banyak data |
| `count($table)` | Menghitung jumlah data |
| `sum($table, $column)` | Menghitung total nilai kolom |

Contoh:

```php
$products = $service->getAll('products');

$product = $service->find('products', 1);

$id = $service->create('products', [
    'name' => 'Product A',
]);

$service->update('products', $id, [
    'name' => 'Product B',
]);

$service->delete('products', $id);
```

**Catatan keamanan:** Nama tabel dan kolom harus berasal dari kode tepercaya, bukan input bebas pengguna. Service ini merupakan contoh pola Query Builder, bukan pengganti Eloquent.

## 6. Database Operations

Laravel sudah menyediakan berbagai fitur database yang dapat digunakan langsung.

### Query Builder

```php
use Illuminate\Support\Facades\DB;

$data = DB::table('products')
    ->where('status', 'active')
    ->orderBy('name')
    ->get();
```

### Eloquent

```php
$data = Product::where('status', 'active')
    ->orderBy('name')
    ->get();
```

### Pagination

```php
$data = DB::table('products')
    ->paginate(10);
```

### Filtering

```php
$query = DB::table('products');

if ($request->filled('search')) {
    $query->where(
        'name',
        'like',
        '%' . $request->search . '%'
    );
}

$data = $query->paginate(10);
```

### Aggregation

```php
$total = DB::table('products')->count();

$sum = DB::table('orders')->sum('total');

$average = DB::table('products')->avg('price');

$minimum = DB::table('products')->min('price');

$maximum = DB::table('products')->max('price');
```

### Bulk Insert

```php
DB::table('products')->insert([
    ['name' => 'Product A', 'price' => 10000],
    ['name' => 'Product B', 'price' => 20000],
]);
```

### Database Transaction

```php
DB::transaction(function () use ($data) {
    // Insert data
    // Update data
    // Other database operations
});
```

Laravel akan melakukan rollback otomatis jika terjadi exception dalam transaction.

Dokumentasi: https://laravel.com/docs/13.x/database

## 7. Form Request Validation

File: `app/Http/Requests/ExampleRequest.php`

Contoh validasi request:

```php
use Illuminate\Foundation\Http\FormRequest;

class ExampleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email'],
        ];
    }
}
```

Penggunaan di Controller:

```php
public function store(ExampleRequest $request)
{
    $validated = $request->validated();

    // Process data

    return ApiResponse::success(
        $validated,
        'Data berhasil dibuat',
        201
    );
}
```

Sesuaikan validation rules dengan kebutuhan setiap resource.

## 8. CORS Configuration

File: `config/cors.php`

Frontend URL dikonfigurasi melalui environment variable:

```env
FRONTEND_URL=http://localhost:5173
```

Konfigurasi ini mengizinkan request dari frontend yang ditentukan, untuk route API dan Sanctum CSRF cookie.

Sesuaikan `FRONTEND_URL` dengan alamat frontend yang digunakan.

## 9. API Routing

File: `routes/api.php`

Contoh route:

```php
use Illuminate\Support\Facades\Route;

Route::get('/example', function () {
    return response()->json([
        'message' => 'API is running',
    ]);
});
```

Cek daftar route:

```bash
php artisan route:list --path=api
```

Sanctum sudah dipasang melalui `php artisan install:api`. Endpoint bawaan `/api/user` tersedia untuk mengambil informasi user terautentikasi.

Dokumentasi: https://laravel.com/docs/13.x/sanctum

## 10. Testing

Menjalankan seluruh test:

```bash
php artisan test
```

Memeriksa syntax file PHP:

```bash
php -l app/Helpers/ApiResponse.php
```

Membersihkan cache konfigurasi dan aplikasi:

```bash
php artisan optimize:clear
```

## 11. Development Notes

- Utamakan fitur native Laravel sebelum membuat utility tambahan.
- Gunakan Controller untuk menangani HTTP request dan response.
- Gunakan Form Request untuk validasi input.
- Gunakan Eloquent atau Query Builder untuk operasi database.
- Gunakan Service ketika terdapat business logic yang perlu dipisahkan.
- Gunakan Collection Laravel untuk manipulasi data.
- Gunakan Database Transaction untuk operasi yang melibatkan beberapa perubahan database.
- Sesuaikan struktur dan implementasi dengan kebutuhan aplikasi atau instruksi tes.
- Jangan memaksakan seluruh utility digunakan pada setiap endpoint.

## License

Project ini merupakan starter repository untuk kebutuhan pengembangan dan pembelajaran menggunakan Laravel.
