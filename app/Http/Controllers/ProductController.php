<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = [
            ['id' => 1, 'name' => 'Sản phẩm 1', 'price' => 240000],
            ['id' => 2, 'name' => 'Sản phẩm 2', 'price' => 350000]
        ];
        dump("Danh sách sản phẩm (dump):", $products);
        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->json(['message' => 'Hiển thị form tạo sản phẩm mới']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        dump("Dữ liệu gửi lên (dump):", $request->all());
        return response()->json([
            'status' => true,
            'message' => 'Lưu sản phẩm thành công',
            'data' => $request->all()
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        dd("Giá trị ID truyền vào (dd):", $id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return response()->json([
            'message' => "Hiển thị form chỉnh sửa sản phẩm ID: " . $id
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        dump("ID cần cập nhật:", $id);
        dump("Dữ liệu cập nhật:", $request->all());
        return response()->json([
            'status' => true,
            'message' => 'Cập nhật sản phẩm thành công',
            'id' => $id,
            'updated_data' => $request->all()
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return response()->json([
            'status' => true,
            'message' => 'Xóa sản phẩm thành công',
            'id' => $id
        ]);
    }
}
