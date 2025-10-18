@extends('layouts.app')

@section('content')
<h2>Danh mục và số lượng sản phẩm</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Tên danh mục</th>
        <th>Số lượng sản phẩm</th>
    </tr>
    @foreach($categories as $c)
    <tr>
        <td>{{ $c->name }}</td>
        <td>{{ $c->products_count }}</td>
    </tr>
    @endforeach
</table>
@endsection