<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return "Hiển thị danh sách người dùng";
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return "Hiển thị form thêm người dùng";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return "Lưu người dùng mới";
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return "Hiển thị chi tiết người dùng: " . $id;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return "Hiển thị form sửa người dùng: " . $id;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return "Cập nhật người dùng: " . $id;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return "Xóa người dùng: " . $id;
    }
}
