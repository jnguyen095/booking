<?php

declare(strict_types=1);

// Bản dịch tiếng Việt cho thông báo lỗi xác thực dữ liệu (Validation) của CodeIgniter 4.
// Áp dụng tự động cho mọi $this->validate($rules) không có thông báo tùy chỉnh riêng.
return [
    // Core Messages
    'noRuleSets'      => 'Không có bộ quy tắc nào được chỉ định trong cấu hình Validation.',
    'ruleNotFound'    => '"{0}" không phải là một quy tắc hợp lệ.',
    'groupNotFound'   => '"{0}" không phải là một nhóm quy tắc xác thực.',
    'groupNotArray'   => 'Nhóm quy tắc "{0}" phải là một mảng.',
    'invalidTemplate' => '"{0}" không phải là một mẫu Validation hợp lệ.',

    // Rule Messages
    'alpha'                 => 'Trường {field} chỉ được chứa ký tự chữ cái.',
    'alpha_dash'            => 'Trường {field} chỉ được chứa chữ, số, gạch dưới và gạch ngang.',
    'alpha_numeric'         => 'Trường {field} chỉ được chứa chữ và số.',
    'alpha_numeric_punct'   => 'Trường {field} chỉ được chứa chữ, số, khoảng trắng và các ký tự ~ ! # $ % & * - _ + = | : .',
    'alpha_numeric_space'   => 'Trường {field} chỉ được chứa chữ, số và khoảng trắng.',
    'alpha_space'           => 'Trường {field} chỉ được chứa chữ cái và khoảng trắng.',
    'decimal'               => 'Trường {field} phải là một số thập phân.',
    'differs'               => 'Trường {field} phải khác với trường {param}.',
    'equals'                => 'Trường {field} phải chính xác là: {param}.',
    'exact_length'          => 'Trường {field} phải có độ dài chính xác {param} ký tự.',
    'field_exists'          => 'Trường {field} phải tồn tại.',
    'greater_than'          => 'Trường {field} phải là một số lớn hơn {param}.',
    'greater_than_equal_to' => 'Trường {field} phải là một số lớn hơn hoặc bằng {param}.',
    'hex'                   => 'Trường {field} chỉ được chứa ký tự thập lục phân.',
    'in_list'               => 'Trường {field} phải là một trong các giá trị: {param}.',
    'integer'               => 'Trường {field} phải là một số nguyên.',
    'is_natural'            => 'Trường {field} chỉ được chứa chữ số.',
    'is_natural_no_zero'    => 'Trường {field} chỉ được chứa chữ số và phải lớn hơn 0.',
    'is_not_unique'         => 'Trường {field} phải chứa giá trị đã tồn tại trong cơ sở dữ liệu.',
    'is_unique'             => 'Trường {field} phải chứa giá trị duy nhất (chưa tồn tại).',
    'less_than'             => 'Trường {field} phải là một số nhỏ hơn {param}.',
    'less_than_equal_to'    => 'Trường {field} phải là một số nhỏ hơn hoặc bằng {param}.',
    'matches'               => 'Trường {field} không khớp với trường {param}.',
    'max_length'            => 'Trường {field} không được vượt quá {param} ký tự.',
    'min_length'            => 'Trường {field} phải có ít nhất {param} ký tự.',
    'not_equals'            => 'Trường {field} không được là: {param}.',
    'not_in_list'           => 'Trường {field} không được là một trong các giá trị: {param}.',
    'numeric'               => 'Trường {field} chỉ được chứa số.',
    'regex_match'           => 'Trường {field} không đúng định dạng.',
    'required'              => 'Trường {field} là bắt buộc.',
    'required_with'         => 'Trường {field} là bắt buộc khi có {param}.',
    'required_without'      => 'Trường {field} là bắt buộc khi không có {param}.',
    'string'                => 'Trường {field} phải là một chuỗi hợp lệ.',
    'timezone'              => 'Trường {field} phải là một múi giờ hợp lệ.',
    'valid_base64'          => 'Trường {field} phải là một chuỗi base64 hợp lệ.',
    'valid_email'           => 'Trường {field} phải là một địa chỉ email hợp lệ.',
    'valid_emails'          => 'Trường {field} phải chứa toàn bộ địa chỉ email hợp lệ.',
    'valid_ip'              => 'Trường {field} phải là một địa chỉ IP hợp lệ.',
    'valid_url'             => 'Trường {field} phải là một URL hợp lệ.',
    'valid_url_strict'      => 'Trường {field} phải là một URL hợp lệ.',
    'valid_date'            => 'Trường {field} phải là một ngày hợp lệ.',
    'valid_json'            => 'Trường {field} phải là một chuỗi json hợp lệ.',

    // Credit Cards
    'valid_cc_number' => '{field} không phải là một số thẻ tín dụng hợp lệ.',

    // Files
    'uploaded' => '{field} không phải là một tệp tải lên hợp lệ.',
    'max_size' => '{field} có dung lượng quá lớn.',
    'is_image' => '{field} không phải là một tệp ảnh hợp lệ.',
    'mime_in'  => '{field} không có kiểu mime hợp lệ.',
    'ext_in'   => '{field} không có phần mở rộng tệp hợp lệ.',
    'max_dims' => '{field} không phải là ảnh, hoặc kích thước quá lớn.',
    'min_dims' => '{field} không phải là ảnh, hoặc kích thước quá nhỏ.',
];
