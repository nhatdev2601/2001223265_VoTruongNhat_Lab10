<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Quản trị tin tức')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container-fluid">
      <a class="navbar-brand" href="{{ route('admin.tintuc.index') }}">Admin Panel</a>
      <div>
        <a href="{{ route('tin.index') }}" class="btn btn-outline-light btn-sm">← Trang người dùng</a>
      </div>
    </div>
  </nav>

  <div class="container mb-5">
    @yield('content')
  </div>

  <footer class="bg-light py-3 text-center small text-muted">
    © Lab 10 – Trang quản trị
  </footer>
</body>
</html>
