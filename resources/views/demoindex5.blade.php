<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Xin chào bạn đến với hệ thống {{ $data }}</h1>
    @if(is_null($id))
        <h2>Không có id</h2>
    @else
        <h2>ID: {{ $id }}</h2>
    @endif
</body>
</html>
