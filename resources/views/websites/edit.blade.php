
@php
    $services = old('services', $content['services'] ?? []);

    if (!is_array($services) || empty($services)) {
        $services = [
            ['title' => '', 'description' => '']
        ];
    }

    $services = array_values($services);
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Website | {{ $businessProject->business_name }}</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background: #f4f6fb;
            color: #1f2937;
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 1000px;
            margin: auto;
        }

        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 22px;
            border: 1px solid #edf0f5;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .04);
        }

        h1 {
            margin: 0 0 12px;
            color: #172554;
            font-size: 28px;
        }

        h2 {
            margin: 0 0 20px;
            color: #1e293b;
            font-size: 20px;
        }

        h3 {
            color: #334155;
        }

        .subtitle {
            color: #64748b;
            line-height: 1.6;
            margin: 8px 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            font-size: 14px;
        }

        input,
        textarea {
            display: block;
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #1f2937;
            background: #ffffff;
        }

        textarea {
            min-height: 105px;
            resize: vertical;
            line-height: 1.6;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, .12);
        }

        .service-row {
            padding: 20px;
            margin-bottom: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .service-row h3 {
            margin: 0 0 18px;
            font-size: 16px;
        }

        .button {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s ease;
        }

        .button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .primary {
            background: #4f46e5;
            color: #ffffff;
        }

        .primary:hover {
            background: #4338ca;
        }

        .secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .secondary:hover {
            background: #cbd5e1;
        }

        .danger {
            background: #fee2e2;
            color: #991b1b;
            margin-top: 12px;
        }

        .danger:hover {
            background: #fecaca;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .error {
            color: #b91c1c;
            font-size: 13px;
            margin-top: 6px;
        }

        .error-box {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #991b1b;
            border-radius: 8px;
        }

        .error-box ul {
            margin-bottom: 0;
            padding-left: 20px;
        }

        .hint {
            color: #64748b;
            font-size: 12px;
            margin-top: 6px;
        }

        .required {
            color: #dc2626;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px 10px;
            }

            .card {
                padding: 20px 16px;
            }

            h1 {
                font-size: 23px;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions .button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Editor Header -->

    <div class="card">

        <h1>Edit Your Website</h1>

        <p class="subtitle">
            Business:
            <strong>{{ $businessProject->business_name }}</strong>
        </p>

        <p class="subtitle">
            Editing Version: {{ $generatedWebsite->version }}
        </p>

        <p class="subtitle">
            Your changes will be saved as a new draft version.
            Previous website versions will remain unchanged.
        </p>

    </div>


    <!-- Website Edit Form -->

    <form
        action="{{ route('websites.update', [
            'businessProject' => $businessProject->id,
            'generatedWebsite' => $generatedWebsite->id
        ]) }}"
        method="POST"
    >

        @csrf
        @method('PUT')


        <!-- Validation Errors -->

        @if($errors->any())

            <div class="error-box">

                <strong>Please correct the following errors:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif


        <!-- Business Information -->

        <section class="card">

            <h2>Business Information</h2>

            <div class="form-group">

                <label for="site_title">
                    Website / Business Name <span class="required">*</span>
                </label>

                <input
                    id="site_title"
                    type="text"
                    name="site_title"
                    maxlength="150"
                    value="{{ old('site_title', $content['site_title'] ?? '') }}"
                    required
                >

            </div>


            <div class="form-group">

                <label for="business_description">
                    Business Description
                </label>

                <textarea
                    id="business_description"
                    name="business_description"
                    maxlength="2000"
                >{{ old('business_description', $content['business_description'] ?? '') }}</textarea>

            </div>


            <div class="form-group">

                <label for="location">
                    Business Location
                </label>

                <input
                    id="location"
                    type="text"
                    name="location"
                    maxlength="255"
                    value="{{ old('location', $content['location'] ?? '') }}"
                >

            </div>

        </section>


        <!-- Hero Section -->

        <section class="card">

            <h2>Hero Section</h2>

            <div class="form-group">

                <label for="tagline">Tagline</label>

                <input
                    id="tagline"
                    type="text"
                    name="tagline"
                    maxlength="180"
                    value="{{ old('tagline', $content['tagline'] ?? '') }}"
                >

            </div>


            <div class="form-group">

                <label for="hero_title">
                    Main Heading <span class="required">*</span>
                </label>

                <input
                    id="hero_title"
                    type="text"
                    name="hero_title"
                    maxlength="180"
                    value="{{ old('hero_title', $content['hero_title'] ?? '') }}"
                    required
                >

            </div>


            <div class="form-group">

                <label for="hero_description">
                    Hero Description <span class="required">*</span>
                </label>

                <textarea
                    id="hero_description"
                    name="hero_description"
                    maxlength="1000"
                    required
                >{{ old('hero_description', $content['hero_description'] ?? '') }}</textarea>

            </div>


            <div class="form-group">

                <label for="cta_label">
                    Button Text <span class="required">*</span>
                </label>

                <input
                    id="cta_label"
                    type="text"
                    name="cta_label"
                    maxlength="60"
                    value="{{ old('cta_label', $content['cta_label'] ?? '') }}"
                    required
                >

            </div>

        </section>


        <!-- About Section -->

        <section class="card">

            <h2>About Section</h2>

            <div class="form-group">

                <label for="about_heading">
                    Section Heading <span class="required">*</span>
                </label>

                <input
                    id="about_heading"
                    type="text"
                    name="about_heading"
                    maxlength="150"
                    value="{{ old('about_heading', $content['about_heading'] ?? '') }}"
                    required
                >

            </div>


            <div class="form-group">

                <label for="about_text">About Business</label>

                <textarea
                    id="about_text"
                    name="about_text"
                    maxlength="5000"
                >{{ old('about_text', $content['about_text'] ?? '') }}</textarea>

            </div>

        </section>


        <!-- Services Section -->

        <section class="card">

            <h2>Services / Products</h2>

            <p class="subtitle">
                Edit existing services, add new services or remove
                unnecessary entries.
            </p>


            <div class="form-group">

                <label for="services_heading">
                    Services Heading <span class="required">*</span>
                </label>

                <input
                    id="services_heading"
                    type="text"
                    name="services_heading"
                    maxlength="150"
                    value="{{ old('services_heading', $content['services_heading'] ?? 'Our Services') }}"
                    required
                >

            </div>


            <!-- Services Container -->

            <div
                id="services-container"
                data-next-index="{{ count($services) }}"
            >

                @foreach($services as $index => $service)

                    <div class="service-row">

                        <h3>Service {{ $index + 1 }}</h3>

                        <div class="form-group">

                            <label>Service Name <span class="required">*</span></label>

                            <input
                                type="text"
                                name="services[{{ $index }}][title]"
                                value="{{ $service['title'] ?? '' }}"
                                maxlength="100"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Service Description
                                <span class="required">*</span>
                            </label>

                            <textarea
                                name="services[{{ $index }}][description]"
                                maxlength="500"
                                required
                            >{{ $service['description'] ?? '' }}</textarea>

                        </div>


                        <button
                            type="button"
                            class="button danger remove-service"
                        >
                            Remove Service
                        </button>

                    </div>

                @endforeach

            </div>


            <button
                type="button"
                id="add-service"
                class="button secondary"
            >
                + Add Service
            </button>

            <p class="hint">
                Minimum 1 and maximum 12 services are allowed.
            </p>

        </section>


        <!-- Contact Section -->

        <section class="card">

            <h2>Contact Information</h2>

            <div class="form-group">

                <label for="contact_heading">
                    Contact Heading <span class="required">*</span>
                </label>

                <input
                    id="contact_heading"
                    type="text"
                    name="contact_heading"
                    maxlength="150"
                    value="{{ old('contact_heading', $content['contact_heading'] ?? '') }}"
                    required
                >

            </div>


            <div class="form-group">

                <label for="contact_message">Contact Message</label>

                <textarea
                    id="contact_message"
                    name="contact_message"
                    maxlength="1000"
                >{{ old('contact_message', $content['contact_message'] ?? '') }}</textarea>

            </div>


            <div class="form-group">

                <label for="contact_phone">Phone</label>

                <input
                    id="contact_phone"
                    type="text"
                    name="contact_phone"
                    maxlength="40"
                    value="{{ old('contact_phone', $content['contact_phone'] ?? '') }}"
                >

            </div>


            <div class="form-group">

                <label for="contact_email">Email</label>

                <input
                    id="contact_email"
                    type="email"
                    name="contact_email"
                    maxlength="255"
                    value="{{ old('contact_email', $content['contact_email'] ?? '') }}"
                >

            </div>


            <div class="form-group">

                <label for="opening_hours">Opening Hours</label>

                <textarea
                    id="opening_hours"
                    name="opening_hours"
                    maxlength="500"
                >{{ old('opening_hours', $content['opening_hours'] ?? '') }}</textarea>

            </div>

        </section>


        <!-- Additional Information -->

        <section class="card">

            <h2>Additional Information</h2>

            <div class="form-group">

                <label for="pricing_information">
                    Pricing Information
                </label>

                <textarea
                    id="pricing_information"
                    name="pricing_information"
                    maxlength="1500"
                >{{ old('pricing_information', $content['pricing_information'] ?? '') }}</textarea>

            </div>


            <div class="form-group">

                <label for="footer_text">Footer Text</label>

                <input
                    id="footer_text"
                    type="text"
                    name="footer_text"
                    maxlength="500"
                    value="{{ old('footer_text', $content['footer_text'] ?? '') }}"
                >

            </div>

        </section>


        <!-- Save Controls -->

        <section class="card">

            <h2>Save Website</h2>

            <p class="subtitle">
                Saving your changes creates a new draft version.
                Your previous website version will be preserved.
            </p>

            <div class="form-actions">

                <button
                    type="submit"
                    class="button primary"
                    id="save-button"
                >
                    Save Changes as New Version
                </button>


                <a
                    href="{{ route('websites.preview', [
                        'businessProject' => $businessProject->id,
                        'generatedWebsite' => $generatedWebsite->id
                    ]) }}"
                    class="button secondary"
                >
                    Cancel
                </a>

            </div>

        </section>

    </form>

</div>


<!-- AI SECTION REGENERATION -->

@if(session('success'))
    <div class="card" style="background:#dcfce7;color:#166534;">
        {{ session('success') }}
    </div>
@endif

@if(session('warning'))
    <div class="card" style="background:#fef2f2;color:#991b1b;">
        {{ session('warning') }}
    </div>
@endif

<section class="card">

    <h2>✨ AI Section Regeneration</h2>

    <p class="subtitle">
        Select one website section and let AI improve its content.
        Other website sections will remain unchanged.
    </p>

    <form
        action="{{ route('websites.sections.regenerate', [
            'businessProject' => $businessProject->id,
            'generatedWebsite' => $generatedWebsite->id
        ]) }}"
        method="POST"
    >

        @csrf

        <div class="form-group">

            <label for="regenerate-section">
                Select Website Section
            </label>

            <select
                id="regenerate-section"
                name="section"
                required
                style="
                    width:100%;
                    padding:12px;
                    border:1px solid #cbd5e1;
                    border-radius:8px;
                    font-size:14px;
                    background:white;
                "
            >

                <option value="hero">Hero Section</option>

                <option value="about">About Section</option>

                <option value="services">Services / Products</option>

                <option value="contact">Contact Section</option>

                <option value="footer">Footer Section</option>

            </select>

        </div>


        <div class="form-group">

            <label for="regeneration-instructions">
                Additional Instructions (Optional)
            </label>

            <textarea
                id="regeneration-instructions"
                name="instructions"
                maxlength="500"
                placeholder="Example: Make this section more professional and engaging. Preserve all existing business facts."
            >{{ old('instructions') }}</textarea>

            <p class="hint">
                Maximum 500 characters. AI must not invent business facts.
            </p>

        </div>


        <button
            type="submit"
            class="button primary"
        >
            ✨ Regenerate Selected Section with AI
        </button>

    </form>

</section>



<!-- Services JavaScript -->

<script>
    const servicesContainer =
        document.getElementById('services-container');

    const addServiceButton =
        document.getElementById('add-service');

    const saveButton =
        document.getElementById('save-button');


    // Get the next available service index from HTML data attribute.
    let serviceIndex = Number(
        servicesContainer.dataset.nextIndex || 0
    );


    /**
     * Update visible service numbers.
     */
    function updateServiceNumbers() {

        const rows =
            servicesContainer.querySelectorAll('.service-row');

        rows.forEach((row, index) => {

            const heading = row.querySelector('h3');

            heading.textContent = `Service ${index + 1}`;

        });

    }


    /**
     * Add a new service.
     */
    addServiceButton.addEventListener('click', function () {

        const existingRows =
            servicesContainer.querySelectorAll('.service-row').length;

        if (existingRows >= 12) {

            alert('Maximum 12 services are allowed.');

            return;
        }


        const index = serviceIndex++;


        const row = document.createElement('div');
        row.className = 'service-row';


        const heading = document.createElement('h3');
        heading.textContent = 'New Service';


        // Service title field

        const titleGroup = document.createElement('div');
        titleGroup.className = 'form-group';

        const titleLabel = document.createElement('label');
        titleLabel.textContent = 'Service Name *';

        const titleInput = document.createElement('input');
        titleInput.type = 'text';
        titleInput.name = `services[${index}][title]`;
        titleInput.maxLength = 100;
        titleInput.required = true;

        titleGroup.append(titleLabel, titleInput);


        // Service description field

        const descriptionGroup = document.createElement('div');
        descriptionGroup.className = 'form-group';

        const descriptionLabel = document.createElement('label');
        descriptionLabel.textContent = 'Service Description *';

        const descriptionInput = document.createElement('textarea');

        descriptionInput.name =
            `services[${index}][description]`;

        descriptionInput.maxLength = 500;
        descriptionInput.required = true;

        descriptionGroup.append(
            descriptionLabel,
            descriptionInput
        );


        // Remove button

        const removeButton = document.createElement('button');

        removeButton.type = 'button';
        removeButton.className = 'button danger remove-service';
        removeButton.textContent = 'Remove Service';


        row.append(
            heading,
            titleGroup,
            descriptionGroup,
            removeButton
        );


        servicesContainer.appendChild(row);

        updateServiceNumbers();

    });


    /**
     * Remove a service.
     */
    servicesContainer.addEventListener('click', function (event) {

        const removeButton =
            event.target.closest('.remove-service');

        if (!removeButton) {
            return;
        }


        const rows =
            servicesContainer.querySelectorAll('.service-row');

        if (rows.length <= 1) {

            alert('At least one service is required.');

            return;
        }


        removeButton.closest('.service-row').remove();

        updateServiceNumbers();

    });


    /**
     * Prevent accidental double submission.
     */
    document.querySelector('form').addEventListener(
        'submit',
        function () {

            saveButton.disabled = true;

            saveButton.textContent = 'Saving Website...';

        }
    );

</script>

</body>
</html>
