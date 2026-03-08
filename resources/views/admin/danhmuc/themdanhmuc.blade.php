@extends('dashboard')
@section('themdanhmuc')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Thêm Danh Mục</h3>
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

    <form method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="danhmuc">Tên Danh mục</label>
                <input type="text" class="form-control" id="Ten" name="Ten" value="{{ old('Ten') }}" placeholder="Tên Danh mục">
            </div>

            <div class="form-group">
                <label for="danhmuccha">Danh Mục</label>
                <select class="form-control" name="id_DanhMucCha" id="id_DanhMucCha">
                    <option value="0">---ROOT---</option>
                    @foreach($danhmuc as $key => $val)
                    <option value="{{ $val->id }}" {{ old('id_DanhMucCha') == $val->id ? 'selected' : '' }}>
                        @php
                        $str = '';
                        for($i = 1; $i < $val->level; $i++) {
                            $str .= '- ';
                            }
                            @endphp
                            {{ $str }}{{ $val->Ten }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="mota">Mô tả</label>
                <textarea name="MoTa" class="form-control">{{ old('MoTa') }}</textarea>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Thêm</button>
        </div>
    </form>
</div>
@endsection