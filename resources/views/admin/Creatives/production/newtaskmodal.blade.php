<div class="modal fade" id="photoModal" tabindex="-1"
     role="dialog" aria-labelledby="photoModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow">

        <div class="modal-header">
            <div>
                <h5 class="modal-title font-weight-bold mb-1">
                    Create New Production Request
                </h5>

                <small class="text-muted">
                    Submit a request to the UCO team
                </small>
            </div>

            <button type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <form action="{{route ('production.store')}}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="modal-body px-4 py-4">

                <div class="row">

                    <!-- Requester Information -->
                    <div class="col-12 mb-4">
                        <h6 class="text-uppercase font-weight-bold mb-1">
                            Requester Information
                        </h6>
                    </div>

                   <!-- Full Name -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="first_name" class="font-weight-semibold">
                                First name <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                class="form-control"
                                id="first_name"
                                name="f_name"
                                placeholder="e.g. Juan"
                                autocomplete="given-name"
                                required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="middle_name" class="font-weight-semibold">
                                Middle name <small class="text-muted font-weight-normal">(optional)</small>
                            </label>
                            <input type="text"
                                class="form-control"
                                id="middle_name"
                                name="middle"
                                placeholder="e.g. Santos"
                                autocomplete="additional-name">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="last_name" class="font-weight-semibold">
                                Last name <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                class="form-control"
                                id="last_name"
                                name="l_name"
                                placeholder="e.g. Dela Cruz"
                                autocomplete="family-name"
                                required>
                        </div>
                    </div>

                    <!-- Department -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="department" class="font-weight-semibold">
                                Department
                                <span class="text-danger">*</span>
                            </label>

                            <select id="department"
                                    name="department"
                                    class="form-control"
                                    required>
                                @foreach($departments as $dep)
                                <option value="{{ $dep->code }}">{{ $dep->code }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                     <!-- Email -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email" class="font-weight-semibold">
                                Email Address
                                <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <small id="emailHelp" class="text-danger form-text  d-block mb-1 ">
                                Note: Please use your official UZ email address; other emails will not be accepted.
                            </small>

                            <input type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                placeholder="name@uz.edu.ph"
                                required
                                pattern=".*@uz\.edu\.ph$"
                                aria-describedby="emailHelp">
                        </div>
                    </div>

                     <!-- Date Needed -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date_needed" class="font-weight-semibold">
                            Date Needed
                            <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                            class="form-control"
                            id="date_needed"
                            name="date_needed"
                            required>
                    </div>
                </div>

            <!-- Divider -->
            <div class="col-12">
                <hr class="my-4">
            </div>

                <!-- Request Details -->
                <div class="col-12 mb-4">
                    <h6 class="text-uppercase font-weight-bold mb-1">
                        Request Details
                    </h6>

                    <p class="text-muted small mb-0">
                        Tell us what service or assistance you need.
                    </p>
                </div>

                 <!-- Section -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="priority" class="font-weight-semibold">
                            Section
                            <span class="text-danger">*</span>
                        </label>

                        <select id="priority"
                                name="section"
                                class="form-control"
                                required>

                            <option value="" selected disabled>
                                Select
                            </option>

                            <option value="Institutional">Institutional</option>
                            <option value="Academic">Academic</option>
                            <option value="Administrative">Administrative</option>
                            <option value="Affilate">Affilate</option>
                            <option value="External">External</option>

                        </select>
                    </div>
                </div>

                <!-- Category -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="priority" class="font-weight-semibold">
                            Category
                            <span class="text-danger">*</span>
                        </label>

                        <select name="category" id="categorySelect" class="form-control" onchange="toggleOtherField(this)">

                            <option value="" selected disabled>
                                Select
                            </option>
                            <option value="Certificate">Certificate</option>
                            <option value="Plaque">Plaque</option>
                            <option value="Invitation">Invitation</option>
                            <option value="Newspaper">Newspaper</option>
                            <option value="others">Others</option>

                        </select>

                        <!-- Hidden "Other" Input Field -->
                        <div class="form-group mt-2" id="otherFieldWrapper" style="display: none;">
                            <label for="other_category">Please specify other category:</label>
                            <input type="text" name="other_category" id="other_category" class="form-control" placeholder="Type category here...">
                        </div>
                            <script>
                                    function toggleOtherField(selectElement) {
                                        var otherWrapper = document.getElementById('otherFieldWrapper');
                                        var otherInput = document.getElementById('other_category');
                                        
                                        // Check if the selected value is 'others'
                                        if (selectElement.value === 'others') {
                                            otherWrapper.style.display = 'block'; // Show the field
                                            otherInput.required = true;           // Make it required
                                        } else {
                                            otherWrapper.style.display = 'none';  // Hide the field
                                            otherInput.required = false;          // Remove required so form can submit
                                            otherInput.value = '';                // Clear text if hidden
                                        }
                                    }       
                            </script>
                    </div>
                </div>

                 <!-- Size -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="size" class="font-weight-semibold">
                                Size
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control"
                                id="size"
                                name="size"
                                placeholder="Enter the size e.g A4, 8.5x11, etc."
                                required>
                        </div>
                    </div>

                 <!-- Quantity -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="quantity" class="font-weight-semibold">
                                Quantity (optional)
                            </label>

                            <input type="number"
                                class="form-control"
                                id="quantity"
                                name="quantity"
                                placeholder="Enter the quantity"
                                min="1">
                        </div>
                    </div>  

                     <!-- Section -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="type_material" class="font-weight-semibold">
                            Type of Material
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                                class="form-control"
                                id="type_material"
                                name="type_material"
                                placeholder="Enter the Type of Material"
                                >
                    </div>
                </div>

                <!-- event -->
                    <div class="col-12">
                        <div class="form-group">
                            <label for="full_name" class="font-weight-semibold">
                                Purpose of Request
                                <span class="text-danger">*</span>
                            </label>

                            <textarea type="text"
                                class="form-control"
                                id="full_name"
                                name="purpose"
                                placeholder="event of the Request"
                                required></textarea>
                        </div>
                    </div>

                     <!-- event -->
                    <div class="col-12">
                        <div class="form-group">
                            <label for="full_name" class="font-weight-semibold">
                               Content Information
                                <span class="text-danger">*</span>
                            </label>

                            <textarea type="text"
                                class="form-control"
                                id="full_name"
                                name="content_info"
                                placeholder="event of the Request"
                                required></textarea>
                        </div>
                    </div>

                     <div class="col-12">
                        <div class="form-group">
                            <label for="content_attachment" class="font-weight-semibold">
                                Content Information Attachment 
                                <span class="text-danger">*</span>
                            </label>
                            <span class="d-block  small mb-2 text-danger">For attachment, Google Drive link is only allowed for easy access of the materials (optional)</span>
                            <input type="url"
                                class="form-control"
                                id="content_attachment"
                                name="content_attachment"
                                placeholder="https://drive.google.com/..."
                                pattern="https:\/\/.*drive\.google\.com\/.*"
                                title="Please enter a valid Google Drive link"
                                required>
                        </div>
                    </div>
               
 
                <!-- Request Details -->
                <div class="col-12 mb-4">
                    <h6 class="text-uppercase font-weight-bold mb-1">
                        Reminder
                    </h6>

                    <p class=" font-weight-bold mb-0">
                        NOTE: AVP needs at least 7 DAYS Production Time.
                    </p>
                    <span>Sit-in is encouraged before the Final Cut.</span>
                </div>
              
                        <!-- Approved -->
                <div class="col-12">
                    <div class="form-group">
                        <label for="description" class="font-weight-semibold">
                            Approved by:
                            <span class="text-danger">*</span>
                        </label>

                       <input type="text"
                                class="form-control"
                                id="full_name"
                                name="approve"
                                placeholder="Department Head"
                                required>
                    </div>
                </div>
              

</div>

            </div>

            <div class="modal-footer bg-light">
                <button type="button"
                        class="btn btn-light border"
                        data-dismiss="modal">
                    Cancel
                </button>

                <button type="submit"
                        class="btn btn-accent px-4">
                    Submit Request
                </button>
            </div>

        </form>

    </div>
</div>
</div>
