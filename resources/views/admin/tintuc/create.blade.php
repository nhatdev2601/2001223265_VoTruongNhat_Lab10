@extends('admin.layout')

@section('title', 'Thêm bài viết')

@section('content')
<h2 class="mb-4">Thêm bài viết mới</h2>

<form>
  <div class="mb-3">
    <label class="form-label">Tiêu đề</label>
    <input type="text" class="form-control" placeholder="Nhập tiêu đề...">
  </div>

  <div class="mb-3">
    <label class="form-label">Tóm tắt</label>
    <textarea class="form-control" rows="2" placeholder="Nhập tóm tắt..."></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Nội dung</label>
    <textarea class="form-control" rows="5" placeholder="Nhập nội dung..."></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Hình ảnh</label>
    <input type="file" class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Danh mục</label>
    <select class="form-select">
      <option selected disabled>-- Chọn danh mục --</option>
      <option>Công nghệ</option>
      <option>Giải trí</option>
      <option>Kinh doanh</option>
    </select>
  </div>

  <button type="submit" class="btn btn-success">Lưu bài viết</button>
  <a href="{{ route('admin.tintuc.index') }}" class="btn btn-secondary">Hủy</a>
</form>
@endsection
