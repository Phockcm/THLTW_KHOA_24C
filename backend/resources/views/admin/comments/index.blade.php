@extends('layouts.admin')

@section('title', 'Quản lý bình luận — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		@include('admin.partials.nav', ['heading' => $showTrashed ? 'Bình luận đã xóa tạm' : 'Quản lý bình luận'])

		<div style="display:flex; gap:0.5rem; margin-bottom:1.5rem;">
			<a href="{{ route('admin.comments.index') }}" class="button {{ !$showTrashed ? 'button--primary' : 'button--outline' }} button--sm">Đang hoạt động</a>
			<a href="{{ route('admin.comments.index', ['trashed' => 1]) }}" class="button {{ $showTrashed ? 'button--primary' : 'button--outline' }} button--sm">Đã xóa tạm ({{ $trashedCount }})</a>
		</div>

		<div class="sz-panel" style="overflow-x:auto;">
			<table class="sz-table">
				<thead>
					<tr>
						<th>Người viết / Sản phẩm</th>
						<th>Nội dung</th>
						<th>Trạng thái</th>
						<th>Thao tác</th>
					</tr>
				</thead>
				<tbody>
					@forelse($comments as $comment)
						<tr>
							<td>
								<strong>{{ $comment->user?->name ?? 'Ẩn danh' }}</strong>
								<div class="data" style="font-size:0.8rem; opacity:0.7;">{{ $comment->product?->name }}</div>
							</td>
							<td>
								@if($comment->rating) <span style="color:#b57900;">{{ str_repeat('★', $comment->rating) }}</span> @endif
								{{ $comment->content }}
							</td>
							<td><span class="badge">{{ $comment->status ? 'Đang hiện' : 'Đang ẩn' }}</span></td>
							<td>
								<div style="display:flex; gap:0.4rem; align-items:center;">
									@if($showTrashed)
										<form action="{{ route('admin.comments.restore', $comment->id) }}" method="POST">@csrf @method('PATCH')<button class="button button--primary button--sm">Khôi phục</button></form>
										<form action="{{ route('admin.comments.force-delete', $comment->id) }}" method="POST">@csrf @method('DELETE')<button class="button button--ghost button--sm" style="color:#b42318;">Xóa hẳn</button></form>
									@else
										<form action="{{ route('admin.comments.toggle', $comment) }}" method="POST">
											@csrf @method('PATCH')
											<button type="submit" class="button button--outline button--sm">{{ $comment->status ? 'Ẩn' : 'Hiện' }}</button>
										</form>
										<form action="{{ route('admin.comments.destroy', $comment) }}" method="POST">
											@csrf @method('DELETE')
											<button type="submit" class="button button--ghost button--sm" style="color:#b42318;">Xóa tạm</button>
										</form>
									@endif
								</div>
							</td>
						</tr>
					@empty
						<tr><td colspan="4">{{ $showTrashed ? 'Không có mục nào đã xóa tạm.' : 'Chưa có bình luận nào.' }}</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
