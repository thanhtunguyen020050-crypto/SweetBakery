<?php

declare(strict_types=1);

namespace App\Services\Client;

use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

class ChatbotService
{
    public function __construct(
        private ChatbotData $data,
        private ChatbotGemini $gemini
    ) {
    }

    public function reply(string $message, array $context, ?array $account): array
    {
        // Tra cứu đơn hàng qua Laravel, dựa trên tài khoản đã đăng nhập.
        $plain = Str::ascii(mb_strtolower($message));
        $asksAboutDeliveryArea = preg_match(
        '/(?:\b(?:co\s+(?:giao|ship)|(?:giao|ship)\s+(?:hang|banh|den|toi|ve|o\s+dau|duoc\s+khong|duoc\s+ko)|'
        . 'khu\s+vuc\s+giao|pham\s+vi\s+giao|(?:giao|ship)\s+(?:ngoai\s+tinh|noi\s+thanh|toan\s+quoc))\b'
        . '|^(?:giao|ship)\s+\S)/',
        trim($plain)
    ) === 1;

        $asksAboutAnOrder = preg_match(
            '/\b(?:ma\s+don|don\s+hang|don\s+cua|don\s+nay|don\s+minh|don\s+toi|don\s+da|'
            . 'don\s+gan\s+nhat|da\s+giao|giao\s+chua|dang\s+giao|tinh\s+trang\s+don|trang\s+thai\s+don)\b/',
            $plain
        ) === 1;

        if ($asksAboutDeliveryArea && !$asksAboutAnOrder) {
            return $this->result(
                'Bộ Tứ Siêu Đẳng hiện chỉ giao bánh trong khu vực nội thành TP. Hồ Chí Minh. '
                . 'Tiệm chưa hỗ trợ giao ngoài khu vực này. '
                . 'Nếu chưa chắc địa chỉ của mình có thuộc phạm vi giao bánh, '
                . 'bạn vui lòng liên hệ tiệm để xác nhận trước khi đặt nhé.'
            );
        }
        if (preg_match('/\b(don hang|ma don|don cua|thanh toan|huy don|giao hang|don gan nhat)\b/', $plain)) {
            return $this->orders($account);
        }

        $intent = $this->gemini->understand(
            $this->redact($message),
            array_slice($context['turns'] ?? [], -8)
        );

        if ($intent['intent'] === 'orders') {
            return $this->orders($account);
        }

        if ($intent['intent'] === 'promotions') {
            return $this->promotions($intent['budget']);
        }

        if ($intent['intent'] === 'help') {
            return $this->result(
                'Mình có thể tìm bánh, xem ưu đãi và tra cứu đơn của bạn. '
                . 'Để mua bánh, bạn vào trang Sản phẩm, chọn bánh và size, '
                . 'thêm vào Giỏ hàng rồi tiếp tục Thanh toán. '
                . 'Bạn thích hương vị nào và muốn chọn trong ngân sách bao nhiêu? '
                . 'Nếu cần hỏi chính sách cụ thể, bạn vui lòng dùng trang Liên hệ nhé.'
            );
        }

        $search = $intent['search'];
        $codes = $intent['follow_up'] ? ($context['codes'] ?? []) : [];
        $budget = $intent['budget'] > 0 ? $intent['budget'] : null;
        $requestedSize = $this->normalizeSize(trim($intent['size']));

        if ($intent['follow_up'] && !$codes && $search === '') {
            $search = $context['search'] ?? '';
        }

        $items = $this->data->products($search, $budget, $codes);
        $products = [];

        foreach ($items as $item) {
            if (
                ($item['TrangThai'] ?? '') !== 'Đang bán'
                || !empty($item['isSynthetic'])
                || empty($item['MaSP'])
                || empty($item['TenSP'])
            ) {
                continue;
            }

            $sizes = [];

            foreach ($item['KichThuoc'] ?? [] as $size) {
                $price = $size['Gia'] ?? null;
                $name = (string) ($size['Ten'] ?? '');

                if (!is_numeric($price) || (float) $price <= 0) {
                    continue;
                }

                if ($budget !== null && (float) $price > $budget) {
                    continue;
                }

                if ($requestedSize !== '' && !$this->matchesSize($name, $requestedSize)) {
                    continue;
                }

                $sizes[] = [
                    'name' => mb_substr($name, 0, 60),
                    'price' => (float) $price,
                ];
            }

            if ($sizes === []) {
                continue;
            }

            $image = $item['HinhAnh'] ?? '';

            if (is_array($image)) {
                $image = $image[0] ?? '';
            }

            $image = is_string($image)
                ? preg_replace('#^(\.\./)+assets/#', '/assets/', $image)
                : '';

            if ($image !== '' && !preg_match('#^(https?://|/(?!/))#i', $image)) {
                $image = preg_match('#^[\w./ -]+$#u', $image) && !str_contains($image, '..')
                    ? '/assets/' . $image
                    : '';
            }

            $products[] = [
                'code' => (string) $item['MaSP'],
                'name' => mb_substr((string) $item['TenSP'], 0, 160),
                'sizes' => array_slice($sizes, 0, 12),
                'image' => $image,
                'url' => route('details', ['code' => $item['MaSP']], false),
            ];

            if (count($products) === 3) {
                break;
            }
        }

        $text = $products
            ? 'Mình tìm được những chiếc bánh đang bán dưới đây. Bạn có thể xem size và giá của từng bánh.'
            : 'Mình chưa tìm thấy bánh đang bán phù hợp. Bạn thử đổi tên bánh, hương vị, kích thước hoặc ngân sách nhé.';

        if ($products && $requestedSize !== '') {
            $text = $budget === null
                ? 'Mình tìm được bánh có đúng kích thước bạn hỏi.'
                : 'Mình tìm được bánh có đúng kích thước và trong ngân sách bạn đưa ra.';
        }

        return $this->result($text, $products, [
            'codes' => array_column($products, 'code'),
            'turn' => [
                'intent' => 'products',
                'codes' => array_column($products, 'code'),
                'names' => array_column($products, 'name'),
                'budget' => $budget,
            ],
        ]);
    }

    private function normalizeSize(string $value): string
    {
        return trim(preg_replace('/\s+/', ' ', Str::ascii(mb_strtolower($value))));
    }

    private function matchesSize(string $name, string $requestedSize): bool
    {
        $name = $this->normalizeSize($name);

        // Khớp "16 cm" với tên lưu trong database như "Trung (16cm)".
        if (preg_match('/^(\d+)\s*cm$/', $requestedSize, $matches)) {
            return preg_match('/\b' . $matches[1] . '\s*cm\b/', $name) === 1;
        }

        // Khớp "nhỏ" với tên lưu trong database như "Nhỏ (12cm)".
        return $name === $requestedSize || str_starts_with($name, $requestedSize . ' (');
    }

    private function orders(?array $account): array
    {
        if (empty($account['MaKH']) || data_get($account, 'TaiKhoan.Quyen.MaQ') !== 'KH') {
            return $this->result(
                'Bạn vui lòng đăng nhập bằng tài khoản khách hàng để xem đơn của mình tại trang Đăng nhập.'
            );
        }

        $orders = $this->data->latestOrders((string) $account['MaKH']);
        $lines = [];

        foreach ($orders as $order) {
            if (($order['MaKH'] ?? '') !== $account['MaKH'] || !empty($order['isSynthetic'])) {
                continue;
            }

            $date = $this->date($order['NgayDat'] ?? null);

            $lines[] = ($order['MaDH'] ?? '') . ' · '
                . ($date ? $date->format('d/m/Y') : 'Chưa có ngày đặt')
                . "\n" . ($order['TrangThaiDonHang'] ?? 'Chưa có trạng thái')
                . ' · ' . ($order['TrangThaiThanhToan'] ?? 'Chưa có trạng thái thanh toán')
                . "\nTổng thanh toán: " . $this->money($order['TongThanhToan'] ?? 0);
        }

        return $this->result(
            $lines
                ? "Các đơn gần nhất thuộc tài khoản của bạn:\n\n"
                    . implode("\n\n", $lines)
                    . "\n\nMình chỉ hỗ trợ tra cứu. Để xử lý đơn, bạn vui lòng dùng trang Đơn hàng hoặc liên hệ cửa hàng."
                : 'Tài khoản của bạn chưa có đơn hàng thực tế để tra cứu.'
        );
    }

    private function promotions(int $budget): array
    {
        $now = CarbonImmutable::now('Asia/Ho_Chi_Minh');
        $lines = [];

        foreach ($this->data->promotions() as $promo) {
            $start = $this->date($promo['NgayBatDau'] ?? null);
            $end = $this->date($promo['NgayKetThuc'] ?? null);

            if (
                !$start
                || !$end
                || $start > $now
                || $end->endOfDay() < $now
                || !empty($promo['isSynthetic'])
                || (isset($promo['TrangThai']) && $promo['TrangThai'] !== 'Đang hoạt động')
                || (array_key_exists('SoLuong', $promo) && (int) $promo['SoLuong'] <= 0)
                || ($promo['PhamViApDung'] ?? 'Toàn bộ') !== 'Toàn bộ'
            ) {
                continue;
            }

            $min = (float) ($promo['DonToiThieu'] ?? 0);

            if ($budget > 0 && $min > $budget) {
                continue;
            }

            $value = $promo['GiaTri'] ?? null;

            if (!is_numeric($value) || (float) $value <= 0 || empty($promo['MaKM'])) {
                continue;
            }

            $discount = ($promo['LoaiKM'] ?? '') === 'Phần trăm'
                ? $value . '%'
                : $this->money($value);

            $cap = !empty($promo['GiaTriToiDa'])
                ? ', tối đa ' . $this->money($promo['GiaTriToiDa'])
                : '';

            $lines[] = $promo['MaKM'] . ': giảm ' . $discount . $cap
                . ', đơn từ ' . $this->money($min)
                . '. Hạn ' . $end->format('d/m/Y') . '.';

            if (count($lines) === 3) {
                break;
            }
        }

        return $this->result(
            $lines
                ? "Các ưu đãi đang còn hiệu lực, áp dụng toàn bộ sản phẩm:\n"
                    . implode("\n", $lines)
                    . "\nBạn cần đáp ứng điều kiện đơn tối thiểu. Mã được kiểm tra lại tại bước thanh toán."
                : 'Hiện mình chưa xác nhận được mã giảm giá phù hợp, còn hiệu lực và đủ điều kiện áp dụng.'
        );
    }

    private function date(mixed $value): ?CarbonImmutable
    {
        try {
            if ($value instanceof \MongoDB\BSON\UTCDateTime) {
                $value = $value->toDateTime();
            }

            return $value
                ? CarbonImmutable::parse($value, 'Asia/Ho_Chi_Minh')->setTimezone('Asia/Ho_Chi_Minh')
                : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function money(mixed $value): string
    {
        return number_format((float) $value, 0, ',', '.') . 'đ';
    }

    private function redact(string $value): string
    {
        $value = preg_replace(
            '/[\w.+-]+@[\w.-]+\.[a-z]{2,}|\b(?:AIza[\w-]+|sk-[\w-]+)|\b\+?\d[\d .-]{8,}\d\b/iu',
            '[đã ẩn]',
            $value
        );

        return mb_substr($value, 0, 1000);
    }

    private function result(string $message, array $products = [], array $context = []): array
    {
        return [
            'success' => true,
            'message' => $message,
            'products' => $products,
            'error' => null,
            '_context' => $context,
        ];
    }
}