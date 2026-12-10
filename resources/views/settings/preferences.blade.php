<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Website Preferences') }}
        </h2>
    </x-slot>
    <x-head.tinymce-config/>

    <style>

        .gallery-card {

            position: relative;

            overflow: hidden;

            border-radius: 8px;

            box-shadow: 0 4px 8px rgba(0, 0 , 0.2);

            transition: transform 0.3s, box-shadow 0.3s;

        }


        .gallery-card:hover {

            transform: scale(1.05); /* Zoom effect */

            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3); /* Shadow effect */

        }


        .gallery-card img {

            width: 100%;

            height: auto;

            display: block;

        }


        .delete-icon {

            position: absolute;

            top: 10px;

            right: 10px;

            color: white;

            background-color: rgba(0, 0, 0, 0.7);

            width: 30px;

            height: 30px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 18px;

            cursor: pointer;

            opacity: 0;

            transition: opacity 0.3s;

            z-index: 10;

        }


        .gallery-card:hover .delete-icon {

            opacity: 1; /* Show delete icon on hover */

        }

    </style>

    <div class="py-12">
        <div class="container">
            <div class="bg-dark dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if (session('success'))
                    <div class="mb-4 alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
       


    <div class="py-12">

        <div class="container">

            <!-- Site Settings Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm mb-4 sm:rounded-lg p-6 pb-12 transition-transform transform duration-300 hover:-translate-y-2 hover:scale-105 hover:shadow-lg">
          
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Site Settings</h3>
            
                <form method="POST" action="{{ route('preferences.update') }}" enctype="multipart/form-data">
                    @csrf
            
                    <div class="mb-3">
                        <label class="form-label">Site Title</label>
                        <input type="text" name="site_title" value="{{ $preferences->site_title ?? config('app.name') }}" class="form-control form-control-lg">
                    </div>
            
                    <div class="row mb-3">
                        <!-- Site Logo -->
                        <div class="col-md-6">
                            <label class="form-label">Site Logo</label>
                            <input type="file" name="site_logo" class="form-control dropify rounded float-start form-control-lg" 
                                   @if($preferences->site_logo ?? false) 
                                   data-default-file="{{ asset($preferences->site_logo) }}" 
                                   @endif>
                        </div>
            
                        <!-- Favicon -->
                        <div class="col-md-6">
                            <label class="form-label">Favicon</label>
                            <input type="file" name="favicon" class="form-control dropify form-control-lg" 
                                   @if($preferences->favicon ?? false) 
                                   data-default-file="{{ asset($preferences->favicon) }}" 
                                   @endif>
                        </div>
                    </div>
            
                    <!-- CEO Picture -->
                    <div class="mb-3">
                        <label class="form-label">CEO Picture</label>
                        <input type="file" name="ceo_picture" class="form-control form-control-lg dropify" 
                               @if($preferences->ceo_picture ?? false) 
                               data-default-file="{{ asset($preferences->ceo_picture) }}" 
                               @endif>
                    </div>
            
                    <button type="submit" class="btn btn-primary">Save Site Settings</button>
                </form>
            </div>


            <!-- Team Members Section -->

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm mb-4 sm:rounded-lg p-6 pb-12 transition-transform transform duration-300 hover:-translate-y-2 hover:scale-105 hover:shadow-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Team Members</h3>

                <div class="mb-6">

                    <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Current Team Members</h4>

                    <div id="team-members-list" class="row">

                        @foreach($teamMembers as $member)

                        <div class="col-md-3 mb-4">

                            <div class="card text-center">

                                <img src="{{ asset($member->picture) }}" alt="{{ $member->name }}">

                                <div class="card-body">

                                    <h5 class="card-title">{{ $member->name }}</h5>

                                    <p class="card-text">{{ $member->title }}</p>

                                    <button type="button" class="btn btn-danger delete-team-member" data-id="{{ $member->id }}">

                                        Remove

                                    </button>

                                </div>

                            </div>

                        </div>

                        @endforeach

                    </div>

                </div>


                <form id="add-team-member-form" method="POST" action="{{ route('preferences.team.store') }}" enctype="multipart/form-data" class="mt-4">

                    @csrf

                    <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Add New Team Member</h4>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label class="form-label">Name</label>

                                <input type="text" name="name" required class="form-control form-control-lg">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">Title</label>

                                <input type="text" name="title" required class="form-control form-control-lg">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">Picture</label>

                                <input type="file" name="picture" required class="form-control form-control-lg">

                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary">

                        Add Team Member

                    </button>

                </form>

            </div>


            <!-- Gallery Section -->

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm mb-4 sm:rounded-lg p-6 pb-12 transition-transform transform duration-300 hover:-translate-y-2 hover:scale-105 hover:shadow-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Gallery</h3>

                <div class="mb-6">

                    <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Current Gallery Images</h4>

                    <div id="gallery-images" class="row">

                        @foreach($galleryImages as $image)

                        <div class="col-md-3 mb-4">

                            <div class="gallery-card position-relative">

                                <img src="{{ asset($image->image_path) }}" alt="Gallery Image" class="img-fluid">

                                <div class="delete-icon" data-id="{{ $image->id }}">×</div>

                            </div>

                        </div>

                        @endforeach

                    </div>

                </div>


                <form id="add-gallery-images-form" method="POST" action="{{ route('preferences.gallery.store') }}" enctype="multipart/form-data" class="mt-4" onsubmit="return validateGalleryForm()">
                    @csrf
                
                    <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Add Gallery Images</h4>
                
                    <div class="mb-4">
                        <label class="form-label">Images</label>
                        <input type="file" name="images[]" multiple class="form-control form-control-lg dropify" id="gallery-images-input">
                    </div>
                
                    <button type="submit" class="btn btn-primary">Upload Images</button>
                </form>
                
                <script>
                    $(document).ready(function() {
                        $('#gallery-images-input').dropify({
                            messages: {
                                default: 'Drag and drop files here or click to upload',
                                replace: 'Drag and drop or click to replace',
                                remove:  'Remove',
                                error:   'Oops, something went wrong.'
                            },
                            // Allow multiple file uploads
                            multiple: true
                        });
                    });
                </script>

            </div>

           
           
           <!-- Services Section -->
         <!-- Services Section -->

         <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm mb-4 sm:rounded-lg p-6 pb-12 transition-transform transform duration-300 hover:-translate-y-2 hover:scale-105 hover:shadow-lg">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Services</h3>
            <form method="POST" action="{{ route('pages.update', ['title' => 'Services']) }}">
                @csrf
                @method('PUT')
                <textarea id="services-editor" name="content" > {{ $servicesPage->content }} </textarea>
                <button type="submit" class="btn btn-primary mt-2">Save Services</button>

            </form>

        </div>


        <!-- Company Section -->

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm mb-4 sm:rounded-lg p-6 pb-12 transition-transform transform duration-300 hover:-translate-y-2 hover:scale-105 hover:shadow-lg">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Company</h3>
            <form method="POST" action="{{ route('pages.update', ['title' => 'Company']) }}">
                @csrf
                @method('PUT')
                <textarea id="company-editor" name="content">{{ $companyPage->content }}</textarea>
                <button type="submit" class="btn btn-primary mt-2">Save Company</button>
            </form>
        </div>
            
         

        </div>

    </div>

    @push('scripts')

    <script>

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize TinyMCE for Services and Company editors
            tinymce.init({
                selector: 'textarea#services-editor, textarea#company-editor',
                plugins: 'code table lists',
                toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist | code | table',
                setup: function(editor) {
                    editor.on('change', function() {
                        editor.save(); // Update the hidden textarea with the content
                    });
                }
            });
        });
        </script>

    <script>
        function validateGalleryForm() {
            const fileInput = document.getElementById('gallery-images-input');
            if (fileInput.files.length === 0) {
                alert('Please select at least one image to upload');
                return false;
            }
            return true;
        }

        // Team member deletion
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Initializing team member delete handlers...');
            const deleteButtons = document.querySelectorAll('.delete-team-member');
            console.log(`Found ${deleteButtons.length} delete buttons`);
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    console.log('Delete button clicked for member ID:', this.dataset.id);
                    console.log('Event target:', e.target);
                    
                    if (confirm('Are you sure you want to remove this team member?')) {
                        const memberId = this.dataset.id;
                        console.log('Attempting to delete member ID:', memberId);
                        
                        fetch(`/preferences/team/${memberId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => {
                            console.log('Response status:', response.status);
                            return response.json();
                        })
                        .then(data => {
                            console.log('Response data:', data);
                            if (data.success) {
                                const memberCard = this.closest('.col-md-3');
                                if (memberCard) {
                                    memberCard.remove();
                                    console.log('Successfully removed team member');
                                }
                            } else {
                                console.error('Failed to remove team member:', data);
                                alert('Failed to remove the team member.');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while removing the team member.');
                        });
                    }
                });
            });
        });

        // Gallery image deletion
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Initializing gallery image delete handlers...');
            const deleteButtons = document.querySelectorAll('.delete-icon');
            console.log(`Found ${deleteButtons.length} gallery delete buttons`);
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    console.log('Gallery delete button clicked for image ID:', this.dataset.id);
                    console.log('Event target:', e.target);
                    
                    if (confirm('Are you sure you want to remove this image?')) {
                        const imageId = this.dataset.id;
                        console.log('Attempting to delete image ID:', imageId);
                        
                        fetch(`/preferences/gallery/${imageId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => {
                            console.log('Response status:', response.status);
                            return response.json();
                        })
                        .then(data => {
                            console.log('Response data:', data);
                            if (data.success) {
                                const imageContainer = document.querySelector(`.gallery-item[data-id="${imageId}"]`).closest('.col-md-3');
                                if (imageContainer) {
                                    imageContainer.remove();
                                    console.log('Successfully removed gallery image');
                                }
                            } else {
                                console.error('Failed to remove gallery image:', data);
                                alert('Failed to remove the image.');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while removing the image.');
                        });
                    }
                });
            });
        });
    </script>
    @endpush


</x-app-layout>