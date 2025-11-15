@extends('layout')

@section('title', 'Danh sách tin tức')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Danh sách tin tức</h1>

    <form action="{{ route('tin.index') }}" method="GET" class="d-flex" style="max-width: 300px;">
      <input type="text" name="q" class="form-control form-control-sm me-2" 
             placeholder="Tìm theo tiêu đề..." value="{{ $keyword ?? '' }}">
      <button type="submit" class="btn btn-sm btn-primary">Tìm</button>
    </form>
  </div>

  @if($dsTin->isEmpty())
    <div class="alert alert-info">Chưa có bài viết phù hợp.</div>
  @else
    <div class="row g-4">
      @foreach($dsTin as $tin)
        <div class="col-md-6 col-lg-4">
          <x-news.card :tin="$tin" />
        </div>
      @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
      {{ $dsTin->links() }}
    </div>
  @endif
@endsection
