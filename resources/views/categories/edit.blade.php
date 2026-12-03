@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2); font-family:var(--f-body);
    }
    .zap-ui a { text-decoration:none; }

    /* ---------- Buttons ---------- */
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .zap-ui .zap-btn.is-white { background:#fff; color:var(--royal); box-shadow:0 10px 20px -14px rgba(18,41,74,.6); }
    .zap-ui .zap-btn.is-white:hover { background:var(--royal); color:#fff; }
    .zap-ui .zap-btn.is-ghost { background:transparent; color:var(--muted); border:1px solid var(--line); }
    .zap-ui .zap-btn.is-ghost:hover { background:var(--mist); color:var(--navy); }

    /* ---------- Alerts ---------- */
    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-header h5 { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .card-body { padding:24px; }
    .zap-ui .card-footer { padding:16px 24px; background:var(--mist); border-top:1px solid var(--line); }

    /* ---------- Forms ---------- */
    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .form-control, .zap-ui .form-select {
        padding:10px 14px; border:1px solid var(--line); border-radius:12px;
        background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus {
        outline:none; border-color:var(--blue); background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }
    .zap-ui .form-text { font-size:12px; color:var(--muted); margin-top:5px; }

    /* ---------- Page header ---------- */
    .zap-ui .zap-page-head {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:12px; margin-bottom:1.3rem;
    }
    .zap-ui .zap-page-head h2 {
        margin:0 0 4px; font-family:var(--f-head); font-weight:700;
        font-size:1.5rem; color:var(--navy); letter-spacing:-.02em;
    }
    .zap-ui .zap-page-head p { margin:0; font-size:13.5px; color:var(--muted); }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn { transition:none; }
        .zap-ui .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui py-3">

    {{-- Simple page header --}}
    <div class="zap-page-head">
        <div>
            <h2>Edit Category</h2>
            <p>Update category information.</p>
        </div>
        <a href="{{ route('categories.index') }}" class="zap-btn is-white">
            <i class="fas fa-arrow-left"></i> Back to Categories
        </a>
    </div>

    {{-- Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="card">
        <div class="card-header">
            <h5>
                <span class="zap-title-ico"><i class="fas fa-edit"></i></span>
                Update {{ $category->category_name }}
            </h5>
        </div>

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Category Name *</label>
                        <input type="text"
                               name="category_name"
                               class="form-control"
                               value="{{ old('category_name', $category->category_name) }}"
                               maxlength="150"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Category Code *</label>
                        <input type="text"
                               name="category_code"
                               class="form-control"
                               value="{{ old('category_code', $category->category_code) }}"
                               maxlength="50"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Parent Category</label>
                        <select name="parent_id" class="form-select">
                            <option value="">Main Category (No Parent)</option>
                            @foreach ($parentCategories as $parent)
                                <option value="{{ $parent->id }}"
                                    {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->category_name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Leave blank for a main category.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status *</label>
                        <select name="is_active" class="form-select" required>
                            <option value="1"
                                {{ old('is_active', $category->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0"
                                {{ old('is_active', $category->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  maxlength="1000">{{ old('description', $category->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('categories.index') }}" class="zap-btn is-ghost">
                    Cancel
                </a>
                <button type="submit" class="zap-btn is-primary">
                    <i class="fas fa-save"></i> Update Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection