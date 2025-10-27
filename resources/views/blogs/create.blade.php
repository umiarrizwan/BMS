@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.member')

@section('title', 'Create Blog')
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
</nav>
@section('content')

<div class="container my-4">
    <center><h1>Create New Blog</h1></center>

    <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Title --}}
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Feature Image --}}
        <div class="mb-3">
            <label class="form-label">Feature Image</label>
            <input type="file" name="feature_image" class="form-control" accept="image/*">
            <small class="text-muted">Optional. Recommended size: 1200x600px.</small>
            @error('feature_image') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Tags --}}
        <div class="mb-3">
            <label class="form-label">Tags</label>
            <div id="tags-container" class="d-flex flex-wrap gap-2 mb-2"></div>
            <input type="text" id="tag-input" class="form-control" placeholder="Type a tag and press Enter">
            <input type="hidden" name="tags" id="tags-hidden" value="{{ old('tags') }}">
            @error('tags') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Excerpt --}}
        <div class="mb-3">
            <label class="form-label">Excerpt (optional)</label>
            <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt') }}</textarea>
        </div>

        {{-- Slug --}}
        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" required>
            @error('slug') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Content --}}
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="6" required>{{ old('content') }}</textarea>
            @error('content') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Publish Options --}}
        <div class="mb-3">
            <label class="form-label">Publish Options</label>
            <select name="status" class="form-select" id="status-select" required>
                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Save as Draft</option>
                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Publish Now</option>
                <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>Schedule for Later</option>
            </select>
        </div>

        {{-- Scheduled DateTime (only if scheduled) --}}
        <div class="mb-3" id="schedule-datetime" style="display: none;">
            <label class="form-label">Publish At</label>
            <input type="datetime-local" name="published_at" class="form-control"
                   value="{{ old('published_at') }}">
            <small class="text-muted">Select a future date and time to schedule the post.</small>
            @error('published_at') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button class="btn btn-success">Save Blog</button>
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>




@endsection


{{-- JS for tag input --}}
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
                let span = document.createElement("span");
                span.className = "badge bg-primary d-flex align-items-center";
                span.style.gap = "6px";
                span.innerHTML = `${tag} <button type="button" class="btn-close btn-close-white btn-sm" aria-label="Remove"></button>`;

                span.querySelector("button").addEventListener("click", () => {
                    tags.splice(index, 1);
                    updateHidden();
                    renderTags();
                });

                tagsContainer.appendChild(span);
            });
        }

        function updateHidden() {
            tagsHidden.value = tags.join(",");
        }

        tagInput.addEventListener("keydown", function (e) {
            if (e.key === "Enter" && tagInput.value.trim() !== "") {
                e.preventDefault();
                let newTag = tagInput.value.trim();
                if (!tags.includes(newTag)) {
                    tags.push(newTag);
                    updateHidden();
                    renderTags();
                }
                tagInput.value = "";
            }
        });

        renderTags(); // render existing tags if editing
    });
  document.addEventListener("DOMContentLoaded", function () {
    const statusSelect = document.getElementById('status-select');
    const scheduleBox = document.getElementById('schedule-datetime');

    // initial check
    if (statusSelect.value === 'scheduled') {
        scheduleBox.style.display = 'block';
    }

    // onchange handler
    statusSelect.addEventListener('change', function () {
        scheduleBox.style.display = this.value === 'scheduled' ? 'block' : 'none';
    });
});
</script>
@endsection


