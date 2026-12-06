@extends('admin.layout.admin-layout')
@section('body')
    {{-- {{ dd($trip) }} --}}
    <x-admin.page-header title="Why Choose Us" />

    {{-- @if(isset($why_choose_us_contents) && count($why_choose_us_contents) > 0) --}}
        <form action="{{ route('why_choose_us_section.update', $why_choose_us_contents[0]->id) }}" method="post" enctype="multipart/form-data" class="form-sample">
            @csrf
            <x-admin.card title="Why Choose Us Content">
                
                <x-admin.image-view :imageurl="$why_choose_us_contents[0]->image ?? asset('admin/images/static_images/choose_us_image.jpg')" title="Existing Image" />
                <x-admin.input type="file" name="image" label="Choose Image" placeholder="Select Image"/>

                <x-admin.input name="header" label="Header Title" placeholder="Enter Header Title" :oldvalue="$why_choose_us_contents[0]->heading" />
                <x-admin.input-textarea :ckeditor="true" name="description" label="Header Description"
                    :oldvalue="$why_choose_us_contents[0]->description ?? null" />

                
            </x-admin.card>

            <x-admin.card title="Why Choose Us Sub Contents">
                <div id="iteration">
                    @if (isset($why_choose_us_contents[0]->content) && count($why_choose_us_contents[0]->content) > 0)
                        @foreach ($why_choose_us_contents[0]->content as $iteration => $whychoose_content)
                            <div class="itinerary-entry">

                                <div class="col-lg-12 stretch-card">
                                    <div class="card p-2">
                                        <div class="p-2">
                                            <div class="row">
                                                <h4 class="card-title mb-2">Sub Content {{ $loop->iteration }}</h4>
                                                <div>
                                                    <x-admin.input name="sub_titles[]" label="Sub Title" placeholder="Write title here"
                                                        :oldvalue="$whychoose_content['sub_title']" />
                                                </div>

                                                <div>
                                                    <x-admin.input-textarea :ckeditor="true" name="sub_descriptions[]"
                                                        label="Sub Description" :oldvalue="$whychoose_content['sub_description']" />
                                                </div>
                                            </div>

                                            <button type="button" class="btn btn-danger"
                                                onclick="this.parentElement.parentElement.remove()">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="p-2">
                            <button type="button" class=" btn btn-success mb-1" onclick="addItineraryEntry()">Add more
                                content</button>
                            <br>
                        </div>
                    </div>
                </div>
            </x-admin.card>

            

            @can('edit_why_choose_us')
                <button type="submit" class="btn btn-primary">Submit</button>
            @endcan


        </form>
    {{-- @else
        <p style="margin-top: 1rem; color: var(--color-text-secondary)">No content found.</p>
    @endif --}}
@endsection


@push('js')
    <script>

        // Add new Itinerary Entry
        function addItineraryEntry() {
            const itineraryEntries = document.getElementById('iteration');
            const itineraryEntry = document.createElement('div');
            itineraryEntry.classList.add('itinerary-entry');
            itineraryEntry.innerHTML = `
                <div class="itinerary-entry">
                    <div class="col-lg-12 stretch-card">
                        <div class="card p-2">
                            <div class="p-2">
                                <div class="row">
                                    <div>
                                        <x-admin.input name="sub_titles[]" label="Sub Title" placeholder="Write title here" />
                                    </div>
                                    
                                    <div>
                                        <x-admin.input-textarea name="sub_descriptions[]" label="Sub Description" />
                                    </div>
                                </div>
                                <button type="button" class="btn btn-danger"
                                    onclick="this.parentElement.parentElement.remove()">Remove</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            itineraryEntries.appendChild(itineraryEntry);

            // Reinitialize CKEditor for the new textarea
            initCkEditor();
        }


        // Initialize CKEditor on page load
        document.addEventListener('DOMContentLoaded', () => {
            initializeCKEditor();
        });

        window.addItineraryEntry = addItineraryEntry; // Make the function accessible globally
    </script>
@endpush
