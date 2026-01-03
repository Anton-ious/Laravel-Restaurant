@extends('layouts.admin-layout')
@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h2 class="mb-0">Meals</h2>
  <div class="d-flex">
    <form method="GET" action="{{ route('meals.index') }}" class="me-2">
    </form>
    <a href="{{route('meals.create')}}" class="btn btn-primary">Add Meal</a>
  </div>
</div>

@if (session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-sm mb-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th class="d-none d-md-table-cell">Description</th>
            <th>Price</th>
            <th>Category</th>
            <th>Image</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($meals as $meal)
          <tr>
            <td>{{ $meal->id }}</td>
            <td class="fw-semibold">{{ $meal->name }}</td>
            <td class="text-muted small d-none d-md-table-cell">{{ Illuminate\Support\Str::limit($meal->description, 80) }}</td>
            <td>${{ number_format($meal->price, 2) }}</td>
            <td>
              @if($meal->category)
                <span class="badge bg-secondary">{{ $meal->category->name }}</span>
              @else
                <span class="text-muted">-</span>
              @endif
            </td>
            <td><img src="{{ asset('images/' . $meal->image) }}" alt="{{ $meal->name }}" class="img-thumbnail" style="height:60px; width:auto;"></td>
            <td class="text-end">
              <a href="{{ route('meals.edit', $meal) }}" class="btn btn-sm btn-outline-warning me-1">Edit</a>
              <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-action="{{ route('meals.destroy', $meal) }}" data-name="{{ $meal->name }}">Delete</button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @if(method_exists($meals, 'links'))
  <div class="card-footer d-flex justify-content-between align-items-center">
    <div class="text-muted small">Showing {{ $meals->count() }} of {{ $meals->total() }} meals</div>
    <div>{{ $meals->withQueryString()->links() }}</div>
  </div>
  @endif
</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
 <div class="modal-dialog">
  <div class="modal-content">
   <div class="modal-header">
     <h5 class="modal-title">Delete meal</h5>
     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
   </div>
   <div class="modal-body">
     <p>Are you sure you want to delete <strong id="mealName">this meal</strong>? This action cannot be undone.</p>
   </div>
   <div class="modal-footer">
     <form id="deleteMealForm" method="POST" action="">
       @csrf
       @method('DELETE')
       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
       <button type="submit" class="btn btn-danger">Delete</button>
     </form>
   </div>
  </div>
 </div>
</div>

@push('scripts')
<script>
  var confirmDeleteModal = document.getElementById('confirmDeleteModal')
  confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget
    var action = button.getAttribute('data-action')
    var name = button.getAttribute('data-name')
    var form = document.getElementById('deleteMealForm')
    var mealNameEl = document.getElementById('mealName')
    form.action = action
    mealNameEl.textContent = name
  })
</script>
@endpush

@endsection