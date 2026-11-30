
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Upload Business Sources | AI Website Builder</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f4f6fb;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
            color: #1f2937;
        }

        .container {
            width: 100%;
            max-width: 650px;
            padding: 38px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.07);
        }

        .heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .heading h1 {
            font-size: 27px;
            margin-bottom: 12px;
        }

        .heading p {
            color: #6b7280;
            line-height: 1.6;
            font-size: 14px;
        }

        .project-info {
            background: #eef2ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 14px;
            line-height: 1.7;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        input[type="file"] {
            width: 100%;
            padding: 15px;
            border: 1px dashed #9ca3af;
            border-radius: 8px;
            background: #f9fafb;
            cursor: pointer;
        }

        .help {
            margin-top: 10px;
            color: #6b7280;
            font-size: 12px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #4338ca;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error ul {
            padding-left: 20px;
        }

        @media(max-width: 500px) {
            .container {
                padding: 25px 20px;
            }

            .heading h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="heading">
        <h1>Upload Business Information</h1>

        <p>
            Upload documents containing information about your business.
            Our AI will process these sources in the next stage.
        </p>
    </div>

    <div class="project-info">
        <strong>Business:</strong>
        {{ $businessProject->business_name }}

        <br>

        <strong>Project ID:</strong>
        {{ $businessProject->id }}
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
    <div class="error">
        <strong>Processing Warning:</strong>
        {{ session('warning') }}
    </div>
    @endif

    <form
        action="{{ route('business-sources.store', $businessProject) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <div class="form-group" style="margin-bottom:22px;">
            <label for="source_url">Import a public website URL</label>
            <input id="source_url" type="url" name="source_url" value="{{ old('source_url') }}" placeholder="https://your-business-website.com" style="width:100%;padding:13px;border:1px solid #cbd5e1;border-radius:8px;">
            <p class="help">Public HTML pages only. Pages that require login, block automated access, or depend on JavaScript may not extract.</p>
            @error('source_url')<p class="error">{{ $message }}</p>@enderror
        </div>

        <div class="help" style="margin-bottom:18px;font-weight:700;">OR upload a document or business photo</div>

        <label for="source_file">
            Select Business Document
        </label>

        <input
            type="file"
            id="source_file"
            name="source_file"
            accept=".pdf,.docx,.txt,.jpg,.jpeg,.png,.webp"
        >

        <p class="help">
            PDF, DOCX or TXT for text extraction; JPG, PNG or WEBP for the website gallery. Maximum file size: 10 MB.
        </p>
        @error('source_file')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">
            Import Source
        </button>

    </form>

</div>

</body>
</html>
