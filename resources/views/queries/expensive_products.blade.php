@extends('layouts.app')

@section('content')
<h2>Danh sách sản phẩm có giá > 100.000đ</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
        <th>Danh mục</th>
    </tr>
    @foreach($products as $p)
    <tr>
        <td>{{ $p->name }}</td>
        <td>{{ number_format($p->price) }} đ</td>
        <td>{{ $p->category->name }}</td>
    </tr>
    @endforeach
</table>
@endsection