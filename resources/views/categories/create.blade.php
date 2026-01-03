@extends('layouts.admin-layout')
@section('content')
<h2>Add category</h2>
<form method="POST" action="{{route('categories.store') }}">
  @csrf <!-- Cross-Site Request Forgery Protection -->
  
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror">
    
    <!-- Display Validation Error -->
    @error('name') 
      <div class="text-danger">{{ $message }}</div> 
    @enderror
  </div>
  
  <button class="btn btn-success" type="submit">Save</button>
</form>
@endsection