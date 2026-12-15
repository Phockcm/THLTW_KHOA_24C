@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng — Sneaker Zone')

@section('content')
	<div class="shell" style="padding:2.5rem 0 4.5rem;">
		@include('admin.partials.nav', ['heading' => 'Quản lý đơn hàng'])

		<div class="sz-panel" style="overflow-x:auto;">
			<table class="sz-table">
				<thead>
					<tr>
						<th>Mã đơn</th>
						<th>Khách hàng</th>
						<th>Tổng tiền</th>
						<th>Cập nhật trạng thái</th>
					</tr>
				</thead>
				<tbody>
					@forelse($orders as $order)
						<tr>
							<td>
								<strong>{{ $order->code }}</strong>
								<div class="data" style="font-size:0.8rem; opacity:0.7;">{{ $order->created_at?->format('d/m/Y H:i') }}</div>
							</td>
							<td>
								{{ $order->shipping_name }}<br />
								<small class="data">{{ $order->shipping_phone }} · {{ $order->details->count() }} SP</small>
							</td>
							<td><strong>{{ number_format((float) $order->total, 0, ',', '.') }}đ</strong></td>
							<td>
								<form action="{{ route('admin.orders.status', $order) }}" method="POST" style="display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
									@csrf
									@method('PATCH')
									<select name="status" class="sz-select" style="width:auto; padding:0.4rem 0.65rem;">
										@foreach(['pending' => 'Chờ xác nhận', 'confirmed' => 'Đã xác nhận', 'shipping' => 'Đang giao', 'completed' => 'Hoàn thành', 'cancelled' => 'Đã hủy (hoàn kho)'] as $val => $lbl)
											<option value="{{ $val }}" @selected($order->status === $val)>{{ $lbl }}</option>
										@endforeach
									</select>
									<select name="payment_status" class="sz-select" style="width:auto; padding:0.4rem 0.65rem;">
										@foreach(['unpaid' => 'Chưa TT', 'paid' => 'Đã TT', 'refunded' => 'Hoàn tiền'] as $val => $lbl)
											<option value="{{ $val }}" @selected($order->payment_status === $val)>{{ $lbl }}</option>
										@endforeach
									</select>
									<button type="submit" class="button button--primary button--sm">Lưu</button>
									<a href="{{ route('admin.pos.receipt', $order->code) }}" class="button button--outline button--sm">In bill</a>
								</form>
							</td>
						</tr>
					@empty
						<tr><td colspan="4">Chưa có đơn hàng nào.</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
@endsection
