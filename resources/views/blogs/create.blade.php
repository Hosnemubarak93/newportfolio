@extends('layouts.app')

@section('content')

<div class="container py-4">

```
<div class="row justify-content-center">

    <div class="col-lg-8 col-md-10">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Create Blog</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" placeholder="Enter category" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter blog title" required>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label class="form-label">Short Description</label>
                        <textarea name="short_description" class="form-control" rows="3" placeholder="Short description..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Long Description</label>
                        <textarea name="long_description" class="form-control" rows="5" placeholder="Full blog description..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Blog Image</label>
                        <input type="file" name="blog_image" class="form-control">
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox" name="is_active" class="form-check-input" value="1" checked>
                        <label class="form-check-label">Active</label>
                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('blogs.index') }}" class="btn btn-secondary">
                            Back
                        </a>

                        <button class="btn btn-success px-4">
                            Save Blog
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
```

</div>

@endsection
