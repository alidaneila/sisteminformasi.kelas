@extends('layouts.app')
@section('title', 'Edit Task')

@section('content')
<div class="py-3" style="max-width: 640px;">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h5 class="mb-0 fw-bold">Edit Task</h5>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="card-body p-4">
            <form action="{{ route('tasks.update', $task) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Task <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $task->title) }}"
                           class="form-control @error('title') is-invalid @enderror">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="3"
                              class="form-control @error('description') is-invalid @enderror"
                              >{{ old('description', $task->description) }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline"
                               value="{{ old('deadline', $task->deadline->format('Y-m-d')) }}"
                               class="form-control @error('deadline') is-invalid @enderror">
                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prioritas</label>
                        <select name="priority" class="form-select">
                            @foreach(['low' => '🟢 Rendah', 'medium' => '🟡 Sedang', 'high' => '🔴 Tinggi'] as $val => $label)
                                <option value="{{ $val }}" {{ old('priority', $task->priority) === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
