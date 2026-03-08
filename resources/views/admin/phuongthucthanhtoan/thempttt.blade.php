@extends('dashboard')
@section('themhtvc')
<div class="d-flex justify-content-center">
    <div class="card card-primary" style="width: 50%;">
        <div class="card-header text-center">
            <h3 class="card-title">Thêm Phương Thức Thanh Toán</h3>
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

        <form action="{{ route('them.pttt') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Tên</label>
                    <input type="text" class="form-control" id="Ten" name="Ten" placeholder="Tên">
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Thêm</button>
            </div>
        </form>
    </div>
</div>

@endsection