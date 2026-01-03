@extends('layouts.admin-layout')
@section('title', 'Edit Category')
@section('content')
<h2>Edit Category</h2>

<form method="POST" action="{{route('categories.update', $category)}}">
  @csrf
  @method('PUT') <!-- Important for Update -->

  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" 
           value="{{ old('name', $category->name) }}" 
           class="form-control @error('name') is-invalid @enderror">
    @error('name')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>

  <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection