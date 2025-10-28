{{-- resources/views/books/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Book Details - Library TPS')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white rounded-top-4 d-flex align-items-center">
                <i class="fas fa-book-open me-2"></i>
                <h4 class="mb-0">Book Details</h4>
            </div>

            <div class="card-body p-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="fw-bold"><i class="fas fa-barcode me-2"></i>ISBN</h6>
                        <p class="mb-0">{{ $book->isbn }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold"><i class="fas fa-book me-2"></i>Title</h6>
                        <p class="mb-0">{{ $book->title }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="fw-bold"><i class="fas fa-user me-2"></i>Author</h6>
                        <p class="mb-0">{{ $book->author }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold"><i class="fas fa-building me-2"></i>Publisher</h6>
                        <p class="mb-0">{{ $book->publisher ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <h6 class="fw-bold"><i class="fas fa-calendar-alt me-2"></i>Publication Year</h6>
                        <p class="mb-0">{{ $book->publication_year ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold"><i class="fas fa-tag me-2"></i>Category</h6>
                        <p class="mb-0">{{ $book->category }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold"><i class="fas fa-copy me-2"></i>Copies</h6>
                        <p class="mb-0">
                            <span class="badge bg-{{ $book->copies_available > 0 ? 'success' : 'danger' }} rounded-pill">
                                {{ $book->copies_available }}/{{ $book->total_copies }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <a href="{{ route('books.edit', $book) }}" class="btn btn-warning text-dark rounded-pill px-4">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
