<?php

declare(strict_types=1);

namespace App\Repositories\Client;

use App\Repositories\BaseRepository;

final class OrderRepository extends BaseRepository
{
    protected function collectionName(): string
    {
        return 'DonHangs';
    }

    protected function codeField(): string
    {
        return 'MaDH';
    }

    /** Đánh dấu đã thanh toán, chỉ khi đơn chưa thanh toán (tránh xử lý trùng). */
    public function markPaid(string $code, array $data): bool
    {
        $result = $this->collection->updateOne(
            ['MaDH' => $code, 'TrangThaiThanhToan' => ['$ne' => 'Đã thanh toán']],
            ['$set' => $data]
        );

        return $result->getModifiedCount() > 0;
    }

    /** Lấy tất cả đơn hàng theo bộ lọc (ví dụ: ['MaKH' => $maKH]) */
    public function find(array $filter = [], array $sort = ['NgayDat' => -1]): array
    {
        return $this->collection->find($filter, ['sort' => $sort])->toArray();
    }
}
