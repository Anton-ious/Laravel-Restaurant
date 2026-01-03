@extends('layouts.admin-layout')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h2 class="mb-0">Dashboard</h2>
    <p class="text-muted mb-0">Overview and quick actions</p>
  </div>
  <div>
    <a href="{{ route('meals.create') }}" class="btn btn-primary me-2">Add Meal</a>
    <a href="{{ route('categories.create') }}" class="btn btn-outline-secondary">Add Category</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-md-6">
    <div class="card shadow-sm">
      <div class="card-body d-flex align-items-center">
        <div class="me-3 display-6">🍽️</div>
        <div>
          <div class="text-muted small">Meals</div>
          <div class="h4 mb-0">{{ $mealsCount ?? $meals_count ?? '—' }}</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6">
    <div class="card shadow-sm">
      <div class="card-body d-flex align-items-center">
        <div class="me-3 display-6">📂</div>
        <div>
          <div class="text-muted small">Categories</div>
          <div class="h4 mb-0">{{ $categoriesCount ?? $categories_count ?? '—' }}</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title">Recent meals</h5>
        @if(!empty($recentMeals) && $recentMeals->count())
          <div class="table-responsive">
            <table class="table table-sm mb-0">
              <thead class="table-light"><tr><th>Name</th><th class="d-none d-md-table-cell">Category</th><th>Price</th><th></th></tr></thead>
              <tbody>
                @foreach($recentMeals as $meal)
                  <tr>
                    <td>{{ $meal->name }}</td>
                    <td class="d-none d-md-table-cell">{{ $meal->category->name ?? '-' }}</td>
                    <td>${{ number_format($meal->price,2) }}</td>
                    <td class="text-end"><a href="{{ route('meals.edit', $meal) }}" class="btn btn-sm btn-outline-primary">Edit</a></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <p class="text-muted mb-0">No recent meals to show.</p>
        @endif
      </div>
    </div>
  </div>
</div>

@endsection