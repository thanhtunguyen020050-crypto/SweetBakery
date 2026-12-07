<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Helpers\DocumentSerializer;
use App\Http\Controllers\Controller;
use App\Repositories\Client\OrderRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

final class PaymentController extends Controller
{
    private const PAID = 'Đã thanh toán';

    private OrderRepository $orders;

    public function __construct()
    {
        $this->orders = new OrderRepository();
    }

    /** Tạo thông tin thanh toán (QR VietQR) cho một đơn hàng đã có trong DB. */
    public function create(Request $request)
    {
        $code = trim((string) $request->input('orderId', ''));
        $doc = $code !== '' ? $this->orders->findByCode($code) : null;
        if ($doc === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy đơn hàng'], 404);
        }
        $order = DocumentSerializer::document($doc);

        // Số tiền luôn lấy từ DB, không tin số tiền client gửi lên.
        $amount = (int) round((float) ($order['TongThanhToan'] ?? 0));
        $content = config('payment.transfer_prefix') . ' ' . $code;
        $bank = [
            'bankName' => config('payment.bank_name'),
            'accountNumber' => config('payment.account_number'),
            'accountName' => config('payment.account_name'),
            'content' => $content,
        ];

        $qr = sprintf(
            'https://img.vietqr.io/image/%s-%s-compact2.png?amount=%d&addInfo=%s&accountName=%s',
            config('payment.bank_code'),
            config('payment.account_number'),
            $amount,
            rawurlencode($content),
            rawurlencode((string) config('payment.account_name'))
        );

        return response()->json(['success' => true, 'data' => [
            'paymentId' => $code,
            'amount' => $amount,
            'qrCodeUrl' => $qr,
            'bank' => $bank,
        ]]);
    }

    /** Trình duyệt hỏi định kỳ: đơn đã nhận được tiền chưa? */
    public function status(string $code)
    {
        $doc = $this->orders->findByCode($code, ['TrangThaiThanhToan' => 1]);
        if ($doc === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy đơn hàng'], 404);
        }
        $paid = (($doc['TrangThaiThanhToan'] ?? '') === self::PAID);
        $status = $paid ? 'PAID' : 'PENDING';

        return response()->json(['success' => true, 'status' => $status, 'data' => ['status' => $status]]);
    }

    /** SePay gọi vào đây mỗi khi tài khoản nhận được tiền. */
    public function sepayWebhook(Request $request)
    {
        $expected = (string) config('payment.sepay_api_key');
        $given = trim((string) preg_replace('/^Apikey\s+/i', '', (string) $request->header('Authorization', '')));
        if ($expected === '' || !hash_equals($expected, $given)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $p = $request->all();
        if (strtolower((string) ($p['transferType'] ?? '')) !== 'in') {
            return response()->json(['success' => true, 'message' => 'Bỏ qua giao dịch tiền ra']);
        }

        $account = (string) ($p['accountNumber'] ?? '');
        if (config('payment.sepay_check_account') && $account !== '' && $account !== (string) config('payment.account_number')) {
            return response()->json(['success' => true, 'message' => 'Bỏ qua: sai tài khoản nhận']);
        }

        // Mã đơn dạng DH + 10 chữ số; ngân hàng có thể bỏ khoảng trắng nên tìm trên chuỗi đã gộp.
        $haystack = strtoupper(preg_replace('/\s+/', '', (string) ($p['code'] ?? '') . ' ' . (string) ($p['content'] ?? '')));
        if (!preg_match('/DH\d{10}/', $haystack, $m)) {
            return response()->json(['success' => true, 'message' => 'Không có mã đơn trong nội dung']);
        }
        $code = $m[0];

        $doc = $this->orders->findByCode($code);
        if ($doc === null) {
            return response()->json(['success' => true, 'message' => 'Không tìm thấy đơn hàng']);
        }
        $order = DocumentSerializer::document($doc);

        if (($order['TrangThaiThanhToan'] ?? '') === self::PAID) {
            return response()->json(['success' => true, 'message' => 'Đơn đã thanh toán trước đó']);
        }

        $received = (float) ($p['transferAmount'] ?? 0);
        $needed = (float) ($order['TongThanhToan'] ?? 0);
        if ($received + 0.5 < $needed) {
            Log::warning('SePay: chuyển thiếu tiền', ['order' => $code, 'received' => $received, 'needed' => $needed]);
            return response()->json(['success' => true, 'message' => 'Số tiền chưa đủ']);
        }

        $this->orders->markPaid($code, [
            'TrangThaiThanhToan' => self::PAID,
            'TrangThaiDonHang' => 'Chờ xác nhận',
            'NgayThanhToan' => new \MongoDB\BSON\UTCDateTime(),
            'NgayCapNhat' => new \MongoDB\BSON\UTCDateTime(),
            'ThanhToan' => [
                'Cong' => 'SePay',
                'MaGiaoDich' => (string) ($p['id'] ?? ''),
                'MaThamChieu' => (string) ($p['referenceCode'] ?? ''),
                'SoTien' => $received,
            ],
        ]);

        return response()->json(['success' => true]);
    }
}
