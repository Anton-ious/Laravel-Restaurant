@extends('layouts.admin-layout')
@section('content')
    <form action="{{ route('meals.update', $meal) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h2>Edit Meal</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">Select a category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (old('category_id', $meal->category_id) == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror

            <label for="name" class="form-label mt-3">Name</label>
            <input
                type="text"
                class="form-control @error('name') is-invalid @enderror"
                name="name"
                id="name"
                value="{{ old('name', $meal->name) }}" />
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror

            <label for="description" class="form-label mt-3">Description</label>
            <input
                type="text"
                class="form-control @error('description') is-invalid @enderror"
                name="description"
                id="description"
                value="{{ old('description', $meal->description) }}" />
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror

            <label for="price" class="form-label mt-3">Price</label>
            <input
                type="text"
                class="form-control @error('price') is-invalid @enderror"
                name="price"
                id="price"
                value="{{ old('price', $meal->price) }}" />
            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror

            <label for="image" class="form-label mt-3">Image</label>
            <input
                type="file"
                class="form-control @error('image') is-invalid @enderror"
                name="image"
                id="image" />
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if($meal->image)
                <div class="mt-2">
                    <img src="{{ asset('images/' . $meal->image) }}" alt="{{ $meal->name }}" width="150">
                </div>
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Update Meal</button>
    </form>
@endsection