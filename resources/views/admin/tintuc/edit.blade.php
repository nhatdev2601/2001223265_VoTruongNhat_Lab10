@extends('admin.layout')

@section('title', 'Chỉnh sửa bài viết')

@section('content')
<h2 class="mb-4">Chỉnh sửa: {{ $tin->tieude }}</h2>

<form>
  <div class="mb-3">
    <label class="form-label">Tiêu đề</label>
    <input type="text" class="form-control" value="{{ $tin->tieude }}">
  </div>

  <div class="mb-3">
    <label class="form-label">Tóm tắt</label>
    <textarea class="form-control" rows="2">{{ $tin->tomtat }}</textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Nội dung</label>
    <textarea class="form-control" rows="5">{{ $tin->noidung }}</textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Hình ảnh hiện tại</label><br>
    <img src="{{ asset('images/news/' . ($tin->hinhanh ?? 'no-image.jpg')) }}" width="120" class="rounded mb-2"><br>
    <input type="file" class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Danh mục</label>
    <select class="form-select">
      <option selected>Công nghệ</option>
      <option>Giải trí</option>
      <option>Kinh doanh</option>
    </select>
  </div>

  <button type="submit" class="btn btn-primary">Cập nhật</button>
  <a href="{{ route('admin.tintuc.index') }}" class="btn btn-secondary">Quay lại</a>
</form>
@endsection
