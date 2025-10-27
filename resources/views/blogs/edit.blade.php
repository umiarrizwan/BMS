@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.member')

@section('title', 'Edit Blog')
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand">Moving Blogs</a>

        <div class="d-flex ms-auto align-items-center">
            @auth
                <div class="dropdown">
                    <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if(auth()->user()->profile_image)
                            <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile" class="rounded-circle me-2" width="35" height="35">
                        @endif
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </div>
</nav>
@section('content')
<div class="container my-4">
    <h2>Edit Blog</h2>

    <form action="{{ route('blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $blog->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Feature Image --}}
        <div class="mb-3">
            <label class="form-label">Blog Image</label><br>
            @if($blog->feature_image)
                <img src="{{ asset('storage/' . $blog->feature_image) }}" class="img-thumbnail mb-2" style="max-width:200px;">
            @endif
            <input type="file" name="feature_image" class="form-control">
            @error('feature_image') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Tags --}}
        <div class="mb-3">
            <label class="form-label">Tags</label>
            <div id="tags-container" class="d-flex flex-wrap gap-2 mb-2"></div>
            <input type="text" id="tag-input" class="form-control" placeholder="Type a tag and press Enter">
            <input type="hidden" name="tags" id="tags-hidden" value="{{ old('tags', $blog->tags->pluck('name')->implode(',')) }}">
            @error('tags') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Excerpt --}}
        <div class="mb-3">
            <label class="form-label">Excerpt</label>
            <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt', $blog->excerpt) }}</textarea>
        </div>

        {{-- Slug --}}
        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $blog->slug) }}" required>
            @error('slug') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Content --}}
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="6" required>{{ old('content', $blog->content) }}</textarea>
            @error('content') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Publish At --}}
        <div class="mb-3">
            <label class="form-label">Publish At</label>
            <input type="datetime-local" name="published_at" class="form-control"
                   value="{{ old('published_at', optional($blog->published_at)->format('Y-m-d\TH:i')) }}">
            <small class="text-muted">Leave empty for Draft. Future date = Scheduled.</small>
            @error('published_at') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="scheduled" {{ old('status', $blog->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                <option value="published" {{ old('status', $blog->status) == 'published' ? 'selected' : '' }}>Published</option>
            </select>
        </div>

        <button class="btn btn-success">Save Blog</button>
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const tagInput = document.getElementById("tag-input");
    const tagsContainer = document.getElementById("tags-container");
    const tagsHidden = document.getElementById("tags-hidden");

    let tags = tagsHidden.value ? tagsHidden.value.split(",") : [];

    function renderTags() {
        tagsContainer.innerHTML = "";
        tags.forEach((tag, index) => {
            const badge = document.createElement("span");
            badge.className = "badge bg-primary d-flex align-items-center gap-1";
            badge.textContent = tag;

            const removeBtn = document.createElement("button");
            removeBtn.type = "button";
            removeBtn.className = "btn-close btn-close-white btn-sm ms-2";
            removeBtn.onclick = () => {
                tags.splice(index, 1);
                updateHidden();
                renderTags();
            };

            badge.appendChild(removeBtn);
            tagsContainer.appendChild(badge);
        });
    }

    function updateHidden() {
        tagsHidden.value = tags.join(",");
    }

    tagInput.addEventListener("keydown", function (e) {
        if (e.key === "Enter" && tagInput.value.trim() !== "") {
            e.preventDefault();
            const newTag = tagInput.value.trim();
            if (!tags.includes(newTag)) {
                tags.push(newTag);
                updateHidden();
                renderTags();
            }
            tagInput.value = "";
        }
    });

    renderTags();
});
</script>
<script>
document.querySelector('[name="published_at"]').addEventListener('change', function () {
    const publishInput = this.value;
    const statusSelect = document.querySelector('[name="status"]');

    if (!publishInput) {
        statusSelect.value = 'draft';
        return;
    }

    const publishDate = new Date(publishInput);
    const now = new Date();

    if (publishDate > now) {
        statusSelect.value = 'scheduled';
    } else {
        statusSelect.value = 'published';
    }
});
</script>

@endsection
