@extends('dashboard')
@section('suadanhmuc')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Chỉnh Sửa Danh Mục</h3>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('capnhat.danhmuc', ['id' => $danhmuc->id]) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="danhmuc">Tên Danh mục</label>
                <input type="text" class="form-control" id="Ten" name="Ten" value="{{ $danhmuc->Ten }}" placeholder="Tên Danh mục">
            </div>

            <div class="form-group">
                <label for="danhmuc">Danh Mục</label>
                <select class="form-control" name="id_DanhMucCha" id="id_DanhMucCha">
                    <option value="0">---ROOT---</option>
                    @foreach($danhmuccha as $key => $val)
                    <option value="{{ $val->id }}" {{ $danhmuc->id_DanhMucCha == $val->id ? 'selected' : '' }} {{ in_array($val->id, $descendantIds) ? 'disabled' : '' }}>
                        @php
                        $str = '';
                        for($i = 1; $i < $val->level; $i++) {
                            $str .= '- ';
                            }
                            echo $str;
                            @endphp
                            {{ $val->Ten }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="danhmuc">Mô tả</label>
                <textarea name="MoTa" class="form-control">{{ $danhmuc->MoTa }}</textarea>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </div>
    </form>
</div>
@endsection