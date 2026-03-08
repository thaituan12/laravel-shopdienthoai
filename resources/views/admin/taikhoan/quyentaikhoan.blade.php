@extends('dashboard')
@section('quyentaikhoan')
<div class="container">
    <h2>Phân Quyền Người Dùng</h2>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('phanquyen.taikhoan') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="user_id">Người dùng</label>
            <select name="id_NguoiDung" id="id_NguoiDung" class="form-control">
                @foreach($user as $user)
                <option value="{{ $user->id }}">{{ $user->HoTen }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="role_id">Quyền</label>
            <select name="id_Quyen" id="id_Quyen" class="form-control">
                @foreach($role as $role)
                <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Phân quyền</button>
    </form>
</div>
@endsection