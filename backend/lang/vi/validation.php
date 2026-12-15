<?php

return [
    'required' => 'Trường :attribute không được để trống.',
    'email' => 'Trường :attribute phải là địa chỉ email hợp lệ.',
    'unique' => ':attribute này đã tồn tại trong hệ thống.',
    'confirmed' => 'Xác nhận :attribute không khớp.',
    'min' => [
        'numeric' => 'Trường :attribute phải lớn hơn hoặc bằng :min.',
        'string' => 'Trường :attribute phải có ít nhất :min ký tự.',
        'array' => 'Trường :attribute phải có ít nhất :min mục.',
    ],
    'max' => [
        'numeric' => 'Trường :attribute không được lớn hơn :max.',
        'string' => 'Trường :attribute không được vượt quá :max ký tự.',
    ],
    'integer' => 'Trường :attribute phải là số nguyên.',
    'numeric' => 'Trường :attribute phải là số.',
    'exists' => ':attribute đã chọn không tồn tại.',
    'in' => 'Giá trị :attribute không hợp lệ.',
    'image' => 'Trường :attribute phải là tệp hình ảnh hợp lệ.',
    'lte' => [
        'numeric' => 'Trường :attribute phải nhỏ hơn hoặc bằng :value.',
    ],
    'current_password' => 'Mật khẩu hiện tại không chính xác.',

    'attributes' => [
        'name' => 'họ tên',
        'full_name' => 'họ tên',
        'email' => 'email',
        'password' => 'mật khẩu',
        'current_password' => 'mật khẩu hiện tại',
        'phone' => 'số điện thoại',
        'address' => 'địa chỉ',
        'shipping_name' => 'tên người nhận',
        'shipping_phone' => 'số điện thoại nhận hàng',
        'shipping_address' => 'địa chỉ nhận hàng',
        'code' => 'mã',
        'coupon_code' => 'mã giảm giá',
        'price' => 'giá gốc',
        'sale_price' => 'giá khuyến mãi',
        'stock' => 'tồn kho',
        'quantity' => 'số lượng',
        'content' => 'nội dung',
        'rating' => 'đánh giá sao',
        'thumbnail_file' => 'ảnh sản phẩm',
    ],
];
