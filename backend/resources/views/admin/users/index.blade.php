@extends('layouts.admin')

@section('title', 'Quản lý người dùng — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		@include('admin.partials.nav', ['heading' => $showTrashed ? 'Người dùng đã xóa tạm' : 'Quản lý người dùng'])

		<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
			<div style="display:flex; gap:0.5rem;">
				<a href="{{ route('admin.users.index') }}" class="button {{ !$showTrashed ? 'button--primary' : 'button--outline' }} button--sm">Đang hoạt động</a>
				<a href="{{ route('admin.users.index', ['trashed' => 1]) }}" class="button {{ $showTrashed ? 'button--primary' : 'button--outline' }} button--sm">Đã xóa tạm ({{ $trashedCount }})</a>
			</div>
		</div>

		@if(!$showTrashed)
			<form action="{{ route('admin.users.store') }}" method="POST" class="sz-panel" style="margin-bottom:1.75rem; display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:0.75rem; align-items:end;">
				@csrf
				<div><label class="label">Họ tên</label><input type="text" name="name" class="sz-input" required /></div>
				<div><label class="label">Email</label><input type="email" name="email" class="sz-input" required /></div>
				<div><label class="label">Mật khẩu</label><input type="password" name="password" class="sz-input" required /></div>
				<div>
					<label class="label">Vai trò</label>
					<select name="role" class="sz-select">
						<option value="customer">Khách hàng</option>
						<option value="staff">Nhân viên</option>
						<option value="admin">Quản trị viên</option>
					</select>
				</div>
				<button type="submit" class="button button--primary button--md">+ Tạo tài khoản</button>
			</form>
		@endif

		<div class="sz-panel" style="overflow-x:auto;">
			<table class="sz-table">
				<thead>
					<tr>
						<th>Tài khoản</th>
						<th>Vai trò &amp; Trạng thái</th>
						<th>Thao tác</th>
					</tr>
				</thead>
				<tbody>
					@forelse($users as $u)
						<tr>
							<td>
								<strong>{{ $u->name }}</strong>
								<div class="data" style="font-size:0.82rem; opacity:0.7;">{{ $u->email }}</div>
							</td>
							<td>
								@if($showTrashed)
									<span class="badge">{{ $u->roleLabel() }}</span>
								@else
									<form action="{{ route('admin.users.update', $u) }}" method="POST" style="display:flex; gap:0.45rem; flex-wrap:wrap; align-items:center;">
										@csrf @method('PATCH')
										<input type="text" name="name" value="{{ $u->name }}" class="sz-input" style="width:150px; padding:0.35rem 0.5rem;" required />
										<select name="role" class="sz-select" style="width:auto; padding:0.35rem;">
											@foreach(['customer' => 'Khách hàng', 'staff' => 'Nhân viên', 'admin' => 'Quản trị viên'] as $role => $roleText)
												<option value="{{ $role }}" @selected($u->role === $role)>{{ $roleText }}</option>
											@endforeach
										</select>
										<select name="is_active" class="sz-select" style="width:auto; padding:0.35rem;">
											<option value="1" @selected($u->is_active)>Hoạt động</option>
											<option value="0" @selected(!$u->is_active)>Bị khóa</option>
										</select>
										<button type="submit" class="button button--outline button--sm">Lưu</button>
									</form>
								@endif
							</td>
							<td>
								@if($showTrashed)
									<div style="display:flex; gap:0.4rem;">
										<form action="{{ route('admin.users.restore', $u->id) }}" method="POST">@csrf @method('PATCH')<button class="button button--primary button--sm">Khôi phục</button></form>
										<form action="{{ route('admin.users.force-delete', $u->id) }}" method="POST">@csrf @method('DELETE')<button class="button button--ghost button--sm" style="color:#b42318;">Xóa hẳn</button></form>
									</div>
								@else
									<form action="{{ route('admin.users.destroy', $u) }}" method="POST">
										@csrf @method('DELETE')
										<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa tạm</button>
									</form>
								@endif
							</td>
						</tr>
					@empty
						<tr><td colspan="3">{{ $showTrashed ? 'Không có mục nào đã xóa tạm.' : 'Không có người dùng nào.' }}</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
