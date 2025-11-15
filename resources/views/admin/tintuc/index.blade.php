@extends('admin.layout')

@section('title', 'Danh sách bài viết')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Danh sách bài viết</h2>
  <a href="{{ route('admin.tintuc.create') }}" class="btn btn-primary">+ Thêm bài viết</a>
</div>

<table class="table table-bordered align-middle">
  <thead class="table-light">
    <tr>
      <th>ID</th>
      <th>Tiêu đề</th>
      <th>Ngày đăng</th>
      <th>Hình ảnh</th>
      <th>Thao tác</th>
    </tr>
  </thead>
  <tbody>
    @foreach($dsTin as $tin)
    <tr>
      <td>{{ $tin->id }}</td>
      <td>{{ $tin->tieude }}</td>
      <td>{{ \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y') }}</td>
      <td>
        <img src="{{ asset('images/news/' . ($tin->hinhanh ?? 'no-image.jpg')) }}" width="80" class="rounded">
      </td>
      <td>
        <a href="{{ route('admin.tintuc.edit', $tin->id) }}" class="btn btn-sm btn-warning">Sửa</a>
        <button class="btn btn-sm btn-danger" disabled>Xóa</button>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="mt-3">
  {{ $dsTin->links() }}
</div>
@endsection
