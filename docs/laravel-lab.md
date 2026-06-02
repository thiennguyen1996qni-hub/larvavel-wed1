**Lập trình web 2 - Laravel — Tài liệu thực hành (Lab)**

**Mục tiêu**
- Hiểu luồng xử lý: Browser → Route → Controller → View / JSON
- Tạo controller bằng Artisan, tạo view và hiển thị dữ liệu
- Khai báo route: custom route và resource route
- Sử dụng `dd()` và `dump()` để in giá trị trong quá trình debug
- Đẩy thay đổi lên Git

1) Luồng xử lý trong Laravel
- Khi mở một URL: Browser gửi request → `routes/web.php` chọn route → gọi `Controller@action` → trả về `View` (HTML) hoặc `JSON` (API).

2) Tạo Controller bằng Artisan
- Ví dụ tạo `DemoController`:

```bash
php artisan make:controller DemoController
```

- Tạo controller trong `app/Http/Controllers/DemoController.php` rồi thêm các action:

```php
public function index() {
    return view('demoindex');
}

public function index2() {
    $data = "ABC";
    return view('demoindex2', compact('data'));
}

public function index3() {
    return response()->json(['status' => true, 'data' => []]);
}
```

3) Tạo View
- Tạo file `resources/views/demoindex.blade.php`:

```html
<h1>Họ tên sinh viên</h1>
```

- Truyền dữ liệu vào view (`demoindex2.blade.php`): sử dụng `{{ $data }}` để hiển thị.

4) Khai báo Route trong `routes/web.php`
- Custom Route (gọi action cụ thể):

```php
use App\Http\Controllers\DemoController;

Route::get('/demo', [DemoController::class, 'index']);
Route::get('/demo2', [DemoController::class, 'index2']);
Route::get('/demo3', [DemoController::class, 'index3']);
Route::get('/demo4/{id}', [DemoController::class, 'index4']);
Route::get('/demo5/{id?}', [DemoController::class, 'index5']);
Route::get('/demo6/{p1}/{p2}', [DemoController::class, 'index6']);
```

- Route Resource (tạo nhiều route CRUD tự động):

```php
use App\Http\Controllers\Admin\CategoryController;

Route::prefix('admin')->group(function () {
    Route::resource('category', CategoryController::class);
});
```

5) Sử dụng `dd()` và `dump()`
- `dump($var)` in ra biến nhưng tiếp tục chạy chương trình.
- `dd($var)` (dump and die) in ra rồi dừng thực thi.
- Ví dụ trong controller:

```php
public function index5($id = null) {
    dump($id);
    // hoặc
    dd($id);
    return view('demoindex5', compact('id'));
}
```

6) Đẩy thay đổi lên Git (tóm tắt)

```bash
git add .
git commit -m "Add demo controller and views"
git push
```

7) Thực hành / Bài tập gợi ý
- Tạo các action: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy` trong controller tương ứng với Route Resource và thử truy cập các URL:
  - `/admin/category`
  - `/admin/category/create`
  - `/admin/category/1`
  - `/admin/category/1/edit`
- Sửa và dùng `git` để commit + push các thay đổi.

---

File này đã được tạo trong project tại: `docs/laravel-lab.md`.
