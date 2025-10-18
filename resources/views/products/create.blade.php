@extends('layouts.app')

@section('content')
<h2>Thêm sản phẩm mới</h2>

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <x-input label="Tên sản phẩm" name="name" />
    <x-input label="Giá" name="price" type="number" />
    <x-input label="Tồn kho" name="stock" type="number" />

    <div style="margin-bottom: 12px;">
        <label for="category_id" style="font-weight:bold;">Danh mục</label>
        <select name="category_id" id="category_id">
            <option value="">-- Chọn danh mục --</option>
            @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
            @endforeach
        </select>
        @error('category_id')
        <div style="color:red;">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Lưu</button>
</form>
@endsection