@extends('layouts.admin')
@section('content')

    <div class="main-content-inner">
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Category infomation Update</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.index') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li>
                        <i class="icon-chevron-right"></i>
                    </li>
                    <li>
                        <a href="{{ route('admin.categories') }}">
                            <div class="text-tiny">Categories</div>
                        </a>
                    </li>
                    <li>
                        <i class="icon-chevron-right"></i>
                    </li>
                    <li>
                        <div class="text-tiny">New Category</div>
                    </li>
                </ul>
            </div>
            <!-- new-category -->
            <div class="wg-box">
                <form class="form-new-product form-style-1" action="{{route('admin.category.update')}}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{$category->id}}">
                    <fieldset class="name">
                        <div class="body-title">category Name <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" placeholder="category name" name="name" tabindex="0"
                            value="{{ $category->name }}" aria-required="true" required="">
                        @error('name')
                            <span style="color: red">
                                {{ $message }}
                            </span>
                        @enderror
                    </fieldset>

                    <fieldset class="name">
                        <div class="body-title">category Slug <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" placeholder="category Slug" name="slug" tabindex="0"
                            value="{{ $category->slug }}" aria-required="true" required="">
                        @error('slug')
                            <span style="color: red">
                                {{ $message }}
                            </span>
                        @enderror
                    </fieldset>

                    <fieldset>
                        <div class="body-title">Upload images <span class="tf-color-1">*</span></div>

                        <div class="upload-image flex-grow">

                            <!-- Preview Box -->
                            @if ($category->image)
                                <div class="item" id="imgpreview">
                                    <img src="{{ asset('uploads/categories/'.$category->image) }}" id="previewImage" class="effect8"
                                        style="height:auto; border-radius:10px;" alt="Preview">
                                </div>
                            @endif

                            <!-- Upload Input -->
                            <div id="upload-file" class="item up-load">
                                <label class="uploadfile" for="myFile">
                                    <span class="icon">
                                        <i class="icon-upload-cloud"></i>
                                    </span>
                                    <span class="body-text">
                                        Drop your images here or select
                                        <span class="tf-color">click to browse</span>
                                    </span>

                                    <input type="file" id="myFile" name="image" accept="image/*">

                                    @error('image')
                                        <span style="color: red; margin: auto; margin-left: 10%">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </label>
                            </div>
                        </div>
                    </fieldset>

                    <div class="bot">
                        <div></div>
                        <button class="tf-button w208" type="submit">Save</button>
                    </div>
                </form>

                <!-- Image Preview Script -->
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        const inputFile = document.getElementById('myFile');
        const imgPreviewBox = document.getElementById('imgpreview');
        const imgPreview = document.getElementById('previewImage');

        inputFile.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();

                reader.addEventListener("load", function() {
                    imgPreview.src = this.result;
                    imgPreview.style.width = "250px";
                    imgPreviewBox.style.display = "flex";

                });

                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush
