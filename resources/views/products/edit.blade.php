@extends('layouts.app')

@section('content')
<h2>Sửa sản phẩm</h2>

<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')
    <x-input label="Tên sản phẩm" name="name" value="{{ $product->name }}" />
    <x-input label="Giá" name="price" type="number" value="{{ $product->price }}" />
    <x-input label="Tồn kho" name="stock" type="number" value="{{ $product->stock }}" />

    <div style="margin-bottom: 12px;">
        <label for="category_id" style="font-weight:bold;">Danh mục</label>
        <select name="category_id" id="category_id">
            @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ $product->category_id == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
            @endforeach
        </select>
        @error('category_id')
        <div style="color:red;">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Cập nhật</button>
</form>
@endsection