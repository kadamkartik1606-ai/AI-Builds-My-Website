
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Build Your Website with AI</title>

    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f4f6fb;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px 15px;
            color: #1f2937;
        }

        .container {
            width: 100%;
            max-width: 650px;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(0,0,0,.07);
        }

        h1 { text-align: center; font-size: 27px; }

        .subtitle {
            text-align: center;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea { min-height: 120px; resize: vertical; }

        button {
            width: 100%;
            padding: 14px;
            background: #4f46e5;
            color: white;
            border: 0;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .error { color: #dc2626; font-size: 13px; }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media(max-width: 500px) {
            .container { padding: 25px 20px; }
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Build Your Website with AI</h1>

    <p class="subtitle">
        Tell us about your business. Our AI will use this information
        to help create your website.
    </p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
            @if(session('project_id'))
                <br>Project ID: {{ session('project_id') }}
            @endif
        </div>
    @endif

    <form action="{{ route('business-projects.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Business Name *</label>
            <input type="text" name="business_name"
                value="{{ old('business_name') }}"
                placeholder="e.g. The Coffee House" required>
            @error('business_name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Business Category *</label>
            <input type="text" name="category"
                value="{{ old('category') }}"
                placeholder="e.g. Cafe, Restaurant" required>
            @error('category')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Business City *</label>
            <input type="text" name="city"
                value="{{ old('city') }}"
                placeholder="e.g. Mumbai" required>
            @error('city')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Business Description *</label>
            <textarea name="description"
                placeholder="Describe your business..."
                required>{{ old('description') }}</textarea>
            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Existing Website URL</label>
            <input type="url" name="website_url" value="{{ old('website_url') }}" placeholder="https://example.com">
            @error('website_url')<p class="error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label>Google Business Profile URL</label>
            <input type="url" name="google_business_url" value="{{ old('google_business_url') }}" placeholder="https://maps.google.com/...">
            @error('google_business_url')<p class="error">{{ $message }}</p>@enderror
        </div>

        <h2 style="margin:26px 0 14px;font-size:18px;">Social Media Links</h2>
        @foreach(['instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube'] as $key => $label)
            <div class="form-group">
                <label for="social_{{ $key }}">{{ $label }} URL</label>
                <input id="social_{{ $key }}" type="url" name="social_links[{{ $key }}]" value="{{ old('social_links.'.$key) }}" placeholder="https://...">
                @error('social_links.'.$key)<p class="error">{{ $message }}</p>@enderror
            </div>
        @endforeach

        <button type="submit">Submit Business Information</button>
    </form>

</div>
</body>
</html>
