<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Repositories\UserRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\UTCDateTime;

final class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Tạo tài khoản Admin đầu tiên cho SweetBakery';

    public function handle(UserRepository $users): int
    {
        $employees = DB::connection('mongodb')
            ->getMongoDB()
            ->selectCollection('NhanViens');

        if ($employees->findOne(['TaiKhoan.Quyen.MaQ' => 'QT'])) {
            $this->error('Đã có tài khoản Admin.');
            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Họ và tên Admin'));
        $email = strtolower(trim((string) $this->ask('Email đăng nhập')));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Vui lòng nhập họ tên và email hợp lệ.');
            return self::FAILURE;
        }

        if ($users->findByEmail($email)) {
            $this->error('Email đã có tài khoản. Hãy dùng email riêng cho Admin.');
            return self::FAILURE;
        }

        $password = (string) $this->secret('Mật khẩu Admin (ít nhất 12 ký tự)', false);
        $confirmation = (string) $this->secret('Nhập lại mật khẩu', false);

        if (mb_strlen($password) < 12 || $password !== $confirmation) {
            $this->error('Mật khẩu quá ngắn hoặc hai lần nhập khác nhau.');
            return self::FAILURE;
        }

        $employees->insertOne([
            'MaNV' => 'QT' . strtoupper(bin2hex(random_bytes(5))),
            'HoTen' => $name,
            'Email' => $email,
            'ChucVu' => 'Admin',
            'TrangThai' => 'Đang làm việc',
            'NgayVaoLam' => new UTCDateTime(),
            'TaiKhoan' => [
                'Email' => $email,
                'MatKhau' => password_hash($password, PASSWORD_DEFAULT),
                'BiKhoa' => false,
                'Quyen' => ['MaQ' => 'QT', 'TenQ' => 'Admin'],
            ],
        ]);

        $this->info("Đã tạo tài khoản Admin: {$email}");
        return self::SUCCESS;
    }
}