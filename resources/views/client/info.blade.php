@extends('layouts.app')

@section('title', 'Thông tin tài khoản | Bộ Tứ Siêu Đẳng Pâtisserie')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/info.css') }}">
@endsection

@section('content')
<main class="account-page">
    <div class="container">
        <header class="account-header">
            <p class="eyebrow">TÀI KHOẢN CÁ NHÂN</p>
            <h1>Thông tin tài khoản</h1>
        </header>

        <div class="account-card" id="accountCard">
            <div class="loading-spinner">
                <div class="spinner"></div>
                <p>Đang tải thông tin tài khoản...</p>
            </div>
        </div>
    </div>
</main>

<div class="modal-overlay" id="editProfileModal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="editProfileTitle">Chỉnh sửa thông tin cá nhân</h3>
            <button type="button"
                    class="modal-close"
                    onclick="closeEditModal()"
                    aria-label="Đóng form thông tin cá nhân">✕</button>
        </div>

        <form id="editProfileForm" class="modal-body">
            <div class="form-group">
                <label for="editFullName">Họ và tên *</label>
                <input type="text"
                       id="editFullName"
                       class="form-control"
                       autocomplete="name"
                       required>
            </div>

            <div class="form-group">
                <label for="editPhone">Số điện thoại</label>
                <input type="tel"
                       id="editPhone"
                       class="form-control"
                       autocomplete="tel"
                       minlength="9"
                       maxlength="20">
            </div>

            <div class="form-group">
                <label for="editDob">Ngày sinh</label>
                <input type="date"
                       id="editDob"
                       class="form-control"
                       max="{{ now('Asia/Ho_Chi_Minh')->toDateString() }}"
                       aria-describedby="editDobHint">
                <small id="editDobHint">Bạn có thể nhập ngày, tháng, năm hoặc chọn từ lịch.</small>
            </div>

            <div class="form-group">
                <label for="editGender">Giới tính</label>
                <select id="editGender" class="form-control">
                    <option value="">Chọn giới tính</option>
                    <option value="Nam">Nam</option>
                    <option value="Nữ">Nữ</option>
                    <option value="Khác">Khác</option>
                </select>
            </div>

            <div class="form-group">
                <label for="editCity">Tỉnh/Thành phố</label>
                <select id="editCity"
                        class="form-control"
                        aria-describedby="deliveryAreaHint">
                    <option value="TP. Hồ Chí Minh">TP. Hồ Chí Minh</option>
                </select>
                <small id="deliveryAreaHint">
                    Bộ Tứ Siêu Đẳng chỉ giao bánh trong nội thành TP. Hồ Chí Minh.
                </small>
            </div>

            <div class="form-group">
                <label for="editDistrict">Khu vực / quận cũ</label>
                <select id="editDistrict" class="form-control">
                    <option value="">Chọn khu vực</option>
                </select>
            </div>

            <div class="form-group">
                <label for="editWard">Phường</label>
                <select id="editWard" class="form-control" disabled>
                    <option value="">Chọn khu vực trước</option>
                </select>
            </div>

            <div class="form-group">
                <label for="editAddress">Địa chỉ mặc định</label>
                <textarea id="editAddress"
                          class="form-control"
                          rows="3"
                          placeholder="Số nhà, tên đường, hẻm"
                          autocomplete="street-address"></textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:20px;">
                <button type="button"
                        class="btn btn-outline"
                        onclick="closeEditModal()">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="changePasswordModal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Đổi mật khẩu</h3>
            <button type="button"
                    class="modal-close"
                    onclick="closePasswordModal()"
                    aria-label="Đóng form đổi mật khẩu">✕</button>
        </div>

        <form id="changePasswordForm" class="modal-body">
            <div class="form-group">
                <label for="oldPassword">Mật khẩu hiện tại *</label>
                <input type="password"
                       id="oldPassword"
                       class="form-control"
                       autocomplete="current-password"
                       required>
            </div>

            <div class="form-group">
                <label for="newPassword">Mật khẩu mới *</label>
                <input type="password"
                       id="newPassword"
                       class="form-control"
                       autocomplete="new-password"
                       minlength="6"
                       required>
            </div>

            <div class="form-group">
                <label for="confirmNewPassword">Xác nhận mật khẩu mới *</label>
                <input type="password"
                       id="confirmNewPassword"
                       class="form-control"
                       autocomplete="new-password"
                       minlength="6"
                       required>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:20px;">
                <button type="button"
                        class="btn btn-outline"
                        onclick="closePasswordModal()">Hủy</button>
                <button type="submit" class="btn btn-primary">Cập nhật mật khẩu</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
    <script src="{{ asset('js/info.js') }}"></script>
@endsection