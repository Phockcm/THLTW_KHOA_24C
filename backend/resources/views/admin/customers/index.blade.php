@extends('layouts.admin')

@section('title', 'Quản lý khách hàng — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		@include('admin.partials.nav', ['heading' => $showTrashed ? 'Khách hàng đã xóa tạm' : 'Quản lý khách hàng'])

		<div style="display:flex; gap:0.5rem; margin-bottom:1.5rem;">
			<a href="{{ route('admin.customers.index') }}" class="button {{ !$showTrashed ? 'button--primary' : 'button--outline' }} button--sm">Đang hoạt động</a>
			<a href="{{ route('admin.customers.index', ['trashed' => 1]) }}" class="button {{ $showTrashed ? 'button--primary' : 'button--outline' }} button--sm">Đã xóa tạm ({{ $trashedCount }})</a>
		</div>

		@if(!$showTrashed)
			<form action="{{ route('admin.customers.store') }}" method="POST" class="sz-panel" style="margin-bottom:1.75rem; display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:0.75rem; align-items:end;">
				@csrf
				<div><label class="label">Họ tên *</label><input type="text" name="full_name" class="sz-input" required /></div>
				<div><label class="label">Số ĐT *</label><input type="text" name="phone" class="sz-input" required /></div>
				<div><label class="label">Email</label><input type="email" name="email" class="sz-input" /></div>
				<div><label class="label">Địa chỉ *</label><input type="text" name="address" class="sz-input" required /></div>
				<button type="submit" class="button button--primary button--md">+ Thêm khách</button>
			</form>
		@endif

		<div class="sz-panel" style="overflow-x:auto;">
			<table class="sz-table">
				<thead>
					<tr>
						<th>Khách hàng</th>
						<th>Liên hệ &amp; Địa chỉ</th>
						<th>Số đơn</th>
						<th>Thao tác</th>
					</tr>
				</thead>
				<tbody>
					@forelse($customers as $c)
						<tr>
							<td><strong>{{ $c->full_name }}</strong></td>
							<td>
								@if($showTrashed)
									{{ $c->phone }} · {{ $c->address }}
								@else
									<form action="{{ route('admin.customers.update', $c) }}" method="POST" style="display:flex; gap:0.4rem; flex-wrap:wrap;">
										@csrf @method('PATCH')
										<input type="text" name="full_name" value="{{ $c->full_name }}" class="sz-input" style="width:140px; padding:0.35rem 0.5rem;" required />
										<input type="text" name="phone" value="{{ $c->phone }}" class="sz-input" style="width:115px; padding:0.35rem 0.5rem;" required />
										<input type="text" name="address" value="{{ $c->address }}" class="sz-input" style="width:180px; padding:0.35rem 0.5rem;" required />
										<button type="submit" class="button button--outline button--sm">Lưu</button>
									</form>
								@endif
							</td>
							<td>{{ $c->orders_count }}</td>
							<td>
								@if($showTrashed)
									<div style="display:flex; gap:0.4rem;">
										<form action="{{ route('admin.customers.restore', $c->id) }}" method="POST">@csrf @method('PATCH')<button class="button button--primary button--sm">Khôi phục</button></form>
										<form action="{{ route('admin.customers.force-delete', $c->id) }}" method="POST">@csrf @method('DELETE')<button class="button button--ghost button--sm" style="color:#b42318;">Xóa hẳn</button></form>
									</div>
								@else
									<form action="{{ route('admin.customers.destroy', $c) }}" method="POST">
										@csrf @method('DELETE')
										<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa tạm</button>
									</form>
								@endif
							</td>
						</tr>
					@empty
						<tr><td colspan="4">{{ $showTrashed ? 'Không có mục nào đã xóa tạm.' : 'Chưa có khách hàng nào.' }}</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
