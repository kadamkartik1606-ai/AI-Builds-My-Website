
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="{{ $content['hero_description'] ?? $content['business_description'] }}"
    >

    <title>
        {{ $content['site_title'] ?? $businessProject->business_name }}
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #172033;
            background: #ffffff;
            line-height: 1.7;
        }

        a {
            text-decoration: none;
        }

        .site-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 20px 7%;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: #1e293b;
            overflow-wrap: anywhere;
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            color: #475569;
            font-size: 14px;
            font-weight: 600;
        }

        .hero {
            padding: 100px 7%;
            text-align: center;
            background: linear-gradient(
                135deg,
                #eef2ff,
                #f8fafc
            );
        }

        .hero-content {
            max-width: 850px;
            margin: 0 auto;
        }

        .eyebrow {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 30px;
            background: #e0e7ff;
            color: #4338ca;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: clamp(34px, 5vw, 58px);
            line-height: 1.15;
            margin: 0 0 22px;
            color: #172554;
        }

        .hero p {
            max-width: 680px;
            margin: 0 auto 30px;
            color: #475569;
            font-size: 17px;
        }

        .primary-button {
            display: inline-block;
            padding: 14px 25px;
            background: #4f46e5;
            color: white;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
        }

        .section {
            padding: 75px 7%;
        }

        .section-heading {
            text-align: center;
            max-width: 750px;
            margin: 0 auto 40px;
        }

        .section-heading h2 {
            color: #172554;
            font-size: 32px;
            margin: 0 0 12px;
        }

        .section-heading p {
            color: #64748b;
        }

        .about-content {
            max-width: 850px;
            margin: 0 auto;
            text-align: center;
            color: #475569;
            font-size: 17px;
            white-space: pre-wrap;
        }

        .services-section {
            background: #f8fafc;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .service-card {
            background: white;
            padding: 25px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 5px 18px rgba(0,0,0,.035);
        }

        .service-card h3 {
            color: #1e293b;
            margin-top: 0;
            font-size: 19px;
        }

        .service-card p {
            color: #64748b;
            margin-bottom: 0;
        }

        .contact-section {
            background: #eef2ff;
        }

        .contact-content {
            max-width: 750px;
            margin: auto;
            text-align: center;
        }

        .contact-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .contact-item {
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            overflow-wrap: anywhere;
        }

        .contact-item strong {
            display: block;
            margin-bottom: 7px;
            color: #334155;
        }

        .contact-item a,
        .contact-item span {
            color: #4f46e5;
        }

        .site-footer {
            text-align: center;
            padding: 28px 7%;
            background: #172554;
            color: #e2e8f0;
            font-size: 14px;
        }

        .site-footer p {
            margin: 5px 0;
        }

        .preview-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 7%;
            background: #111827;
            color: white;
            font-size: 13px;
        }

        .preview-toolbar a,
        .preview-toolbar button {
            color: white;
            padding: 9px 14px;
            border: 1px solid #64748b;
            border-radius: 7px;
            background: transparent;
            font: inherit;
            cursor: pointer;
            text-decoration: none;
        }

        .preview-toolbar .publish-button {
            background: #4f46e5;
            border-color: #4f46e5;
            font-weight: 700;
        }

        .preview-toolbar form { margin: 0; }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .gallery-grid img {
            display: block;
            width: 100%;
            height: 240px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .social-links,
        .business-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 22px;
        }

        .social-links a,
        .business-links a {
            display: inline-block;
            color: #4338ca;
            background: #ffffff;
            padding: 10px 14px;
            border-radius: 8px;
            font-weight: 700;
        }

        @media(max-width: 768px) {

            .services-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero {
                padding: 75px 6%;
            }

            .section {
                padding: 55px 6%;
            }
        }

        @media(max-width: 550px) {

            .site-header {
                flex-direction: column;
                padding: 18px;
            }

            .nav-links {
                gap: 15px;
            }

            .services-grid,
            .contact-details {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 35px;
            }

            .hero p {
                font-size: 15px;
            }

            .section-heading h2 {
                font-size: 26px;
            }

            .preview-toolbar {
                padding: 12px 16px;
            }
        }

    </style>

</head>


<body>

@if(session('success'))
    <div style="
        padding:12px 7%;
        background:#dcfce7;
        color:#166534;
    ">
        {{ session('success') }}
        @if(session('public_url'))
            <div style="margin-top:8px;"><a href="{{ session('public_url') }}" target="_blank" rel="noopener noreferrer">Open published website →</a></div>
        @endif
    </div>
@endif

@if(session('warning'))
    <div style="
        padding:12px 7%;
        background:#fee2e2;
        color:#991b1b;
    ">
        {{ session('warning') }}
    </div>
@endif
    <!-- Builder controls are hidden on the public website. -->
    @if(!($isPublic ?? false))
        <div class="preview-toolbar">
            <a href="{{ route('websites.edit', ['businessProject' => $businessProject->id, 'generatedWebsite' => $generatedWebsite->id]) }}">✏ Edit Website</a>
            <a href="{{ route('business-projects.show', $businessProject) }}">← Back to Dashboard</a>
            @if($generatedWebsite->status === 'published' && $generatedWebsite->public_slug)
                <a href="{{ route('websites.public', ['slug' => $generatedWebsite->public_slug]) }}" target="_blank" rel="noopener noreferrer">↗ Open Public Website</a>
            @else
                <form action="{{ route('websites.publish', ['businessProject' => $businessProject->id, 'generatedWebsite' => $generatedWebsite->id]) }}" method="POST">
                    @csrf
                    <button class="publish-button" type="submit">Publish Website</button>
                </form>
            @endif
        </div>
    @endif


    <!-- Website Header -->

    <header class="site-header">

        <div class="brand">
            {{ $content['site_title'] }}
        </div>

        <nav class="nav-links">

            <a href="#about">About</a>

            @if(!empty($content['services']))
                <a href="#services">Services</a>
            @endif

            <a href="#contact">Contact</a>

        </nav>

    </header>


    <!-- Hero Section -->

    <section class="hero" id="home">

        <div class="hero-content">

            @if(!empty($content['tagline']))

                <div class="eyebrow">
                    {{ $content['tagline'] }}
                </div>

            @endif


            <h1>
                {{ $content['hero_title'] }}
            </h1>


            <p>
                {{ $content['hero_description'] }}
            </p>


            <a href="#contact" class="primary-button">
                {{ $content['cta_label'] }}
            </a>

        </div>

    </section>


    <!-- About Section -->

    @if(!empty($content['about_text']))

        <section class="section" id="about">

            <div class="section-heading">

                <h2>
                    {{ $content['about_heading'] }}
                </h2>

            </div>

            <div class="about-content">
                {{ $content['about_text'] }}
            </div>

        </section>

    @endif


    <!-- Services Section -->

    @if(!empty($content['services']))

        <section class="section services-section" id="services">

            <div class="section-heading">

                <h2>
                    {{ $content['services_heading'] }}
                </h2>

            </div>


            <div class="services-grid">

                @foreach($content['services'] as $service)

                    <div class="service-card">

                        <h3>
                            {{ $service['title'] }}
                        </h3>

                        <p>
                            {{ $service['description'] }}
                        </p>

                    </div>

                @endforeach

            </div>

        </section>

    @endif


    <!-- Uploaded Business Photos -->
    @if(isset($businessImages) && $businessImages->isNotEmpty())
        <section class="section">
            <div class="section-heading"><h2>Our Business</h2><p>A look at our place and work.</p></div>
            <div class="gallery-grid">
                @foreach($businessImages as $businessImage)
                    <img
                        src="{{ route('business-sources.image', ['businessProject' => $businessProject->id, 'businessSource' => $businessImage->id]) }}"
                        alt="{{ $businessImage->original_filename ?: $businessProject->business_name }}"
                        loading="lazy"
                    >
                @endforeach
            </div>
        </section>
    @endif


    <!-- Pricing Section -->

    @if(!empty($content['pricing_information']))

        <section class="section">

            <div class="section-heading">

                <h2>Pricing Information</h2>

                <p>
                    {{ $content['pricing_information'] }}
                </p>

            </div>

        </section>

    @endif


    <!-- Contact Section -->
    <section class="section contact-section" id="contact">
        <div class="contact-content">
            <div class="section-heading">
                <h2>{{ $content['contact_heading'] }}</h2>
                <p>{{ $content['contact_message'] }}</p>
            </div>

            <div class="contact-details">
                @if(!empty($content['contact_phone']))
                    <div class="contact-item">
                        <strong>Phone</strong>
                        <a href="tel:{{ $content['contact_phone'] }}">{{ $content['contact_phone'] }}</a>
                    </div>
                @endif

                @if(!empty($content['contact_email']))
                    <div class="contact-item">
                        <strong>Email</strong>
                        <a href="mailto:{{ $content['contact_email'] }}">{{ $content['contact_email'] }}</a>
                    </div>
                @endif

                @if(!empty($content['location']))
                    <div class="contact-item">
                        <strong>Location</strong>
                        <span>{{ $content['location'] }}</span>
                    </div>
                @endif

                @if(!empty($content['opening_hours']))
                    <div class="contact-item">
                        <strong>Opening Hours</strong>
                        <span>{{ $content['opening_hours'] }}</span>
                    </div>
                @endif
            </div>

            @php($socialLinks = $businessProject->social_links ?? [])
            @if(is_array($socialLinks) && count($socialLinks))
                <div class="social-links">
                    @foreach($socialLinks as $platform => $socialUrl)
                        @if(is_string($socialUrl) && $socialUrl !== '')
                            <a href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer">{{ ucfirst($platform) }}</a>
                        @endif
                    @endforeach
                </div>
            @endif

            <div class="business-links">
                @if($businessProject->google_business_url)
                    <a href="{{ $businessProject->google_business_url }}" target="_blank" rel="noopener noreferrer">View Google Business Profile</a>
                @endif
                @if($businessProject->website_url)
                    <a href="{{ $businessProject->website_url }}" target="_blank" rel="noopener noreferrer">Visit Existing Website</a>
                @endif
            </div>
        </div>
    </section>


    <!-- Website Footer -->

    <footer class="site-footer">

        <p>
            {{ $content['footer_text'] }}
        </p>

        <p>
            © {{ date('Y') }} {{ $content['site_title'] }}.
            All rights reserved.
        </p>

    </footer>


</body>
</html>
