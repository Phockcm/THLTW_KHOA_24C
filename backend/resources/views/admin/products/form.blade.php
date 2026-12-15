@extends('layouts.admin')

@section('title', ($product->exists ? 'Sửa sản phẩm' : 'Thêm sản phẩm').' — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem; max-width:860px;">
		@include('admin.partials.nav', ['heading' => $product->exists ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới'])

		<form
			action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
			method="POST"
			enctype="multipart/form-data"
			class="sz-panel"
		>
			@csrf
			@if($product->exists) @method('PUT') @endif

			<div class="sz-grid sz-grid--2" style="gap:1rem;">
				<div class="sz-form-group">
					<label for="name">Tên sản phẩm *</label>
					<input id="name" type="text" name="name" class="sz-input" required value="{{ old('name', $product->name) }}" />
					@error('name') <p class="sz-error">{{ $message }}</p> @enderror
				</div>
				<div class="sz-form-group">
					<label for="sku">Mã SKU *</label>
					<input id="sku" type="text" name="sku" class="sz-input" required value="{{ old('sku', $product->sku) }}" />
					@error('sku') <p class="sz-error">{{ $message }}</p> @enderror
				</div>
			</div>

			<div class="sz-grid sz-grid--2" style="gap:1rem;">
				<div class="sz-form-group">
					<label for="category_id">Danh mục *</label>
					<select id="category_id" name="category_id" class="sz-select" required>
						@foreach($categories as $cat)
							<option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
						@endforeach
					</select>
				</div>
				<div class="sz-form-group">
					<label for="brand_id">Thương hiệu *</label>
					<select id="brand_id" name="brand_id" class="sz-select" required>
						@foreach($brands as $brand)
							<option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
						@endforeach
					</select>
				</div>
			</div>

			<div class="sz-grid sz-grid--3" style="gap:1rem;">
				<div class="sz-form-group">
					<label for="price">Giá gốc (VNĐ) *</label>
					<input id="price" type="number" name="price" class="sz-input" required min="0" value="{{ old('price', $product->price) }}" />
					@error('price') <p class="sz-error">{{ $message }}</p> @enderror
				</div>
				<div class="sz-form-group">
					<label for="sale_price">Giá khuyến mãi</label>
					<input id="sale_price" type="number" name="sale_price" class="sz-input" min="0" value="{{ old('sale_price', $product->sale_price) }}" />
					@error('sale_price') <p class="sz-error">{{ $message }}</p> @enderror
				</div>
				<div class="sz-form-group">
					<label for="stock">Tồn kho *</label>
					<input id="stock" type="number" name="stock" class="sz-input" required min="0" value="{{ old('stock', $product->stock) }}" />
				</div>
			</div>

			<div class="sz-grid sz-grid--3" style="gap:1rem;">
				<div class="sz-form-group">
					<label for="gender">Giới tính</label>
					<select id="gender" name="gender" class="sz-select">
						<option value="unisex" @selected(old('gender', $product->gender) === 'unisex')>Unisex</option>
						<option value="nam" @selected(old('gender', $product->gender) === 'nam')>Nam</option>
						<option value="nữ" @selected(old('gender', $product->gender) === 'nữ')>Nữ</option>
					</select>
				</div>
				<div class="sz-form-group">
					<label for="color">Màu sắc</label>
					<input id="color" type="text" name="color" class="sz-input" value="{{ old('color', $product->color) }}" />
				</div>
				<div class="sz-form-group">
					<label for="size">Size (cách nhau dấu phẩy)</label>
					<input id="size" type="text" name="size" class="sz-input" value="{{ old('size', $product->size) }}" />
				</div>
			</div>

			<div class="sz-form-group">
				<label for="thumbnail_file">Ảnh sản phẩm (JPG/PNG/WEBP, tối đa 4MB)</label>
				<input id="thumbnail_file" type="file" name="thumbnail_file" accept="image/*" class="sz-input" />
				@error('thumbnail_file') <p class="sz-error">{{ $message }}</p> @enderror
				@if($product->exists)
					<div style="margin-top:0.65rem;">
						<img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" style="width:90px; height:90px; object-fit:cover; border-radius:6px;" />
					</div>
				@endif
			</div>

			<div class="sz-form-group">
				<label for="short_description">Mô tả ngắn</label>
				<input id="short_description" type="text" name="short_description" class="sz-input" value="{{ old('short_description', $product->short_description) }}" />
			</div>

			<div class="sz-form-group">
				<label for="description">Mô tả chi tiết</label>
				<textarea id="description" name="description" rows="4" class="sz-textarea">{{ old('description', $product->description) }}</textarea>
			</div>

			<div style="display:flex; gap:1.5rem; margin-bottom:1.5rem;">
				<label style="display:flex; align-items:center; gap:0.45rem;">
					<input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) />
					Sản phẩm nổi bật
				</label>
				<label style="display:flex; align-items:center; gap:0.45rem;">
					<input type="checkbox" name="status" value="1" @checked(old('status', $product->status ?? true)) />
					Đang bán
				</label>
			</div>

			<div style="display:flex; gap:0.75rem;">
				<button type="submit" class="button button--primary button--md">
					<span class="button__label">{{ $product->exists ? 'Lưu thay đổi' : 'Tạo sản phẩm' }}</span>
				</button>
				<a href="{{ route('admin.products.index') }}" class="button button--outline button--md">Quay lại</a>
			</div>
		</form>
	</div>
@endsection
