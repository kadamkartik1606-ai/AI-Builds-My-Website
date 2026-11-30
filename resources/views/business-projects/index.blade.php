
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Business Projects | AI Website Builder</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 35px 20px;
            background: #f4f6fb;
            color: #1f2937;
        }

        .container {
            max-width: 1050px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6b7280;
        }

        .button {
            padding: 12px 18px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .project-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
        }

        .project-card h2 {
            margin-top: 0;
        }

        .meta {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.8;
        }

        .stats {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 20px 0;
        }

        .stat {
            background: #eef2ff;
            padding: 10px 14px;
            border-radius: 7px;
            font-size: 13px;
        }

        .open-link {
            display: inline-block;
            margin-top: 8px;
            color: #4f46e5;
            text-decoration: none;
            font-weight: bold;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .empty {
            background: white;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
        }

        @media(max-width: 600px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Business Projects</h1>
            <p class="subtitle">
                Manage your businesses and AI-generated information.
            </p>
        </div>

        <a href="{{ route('business-projects.create') }}" class="button">
            + Create Project
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @forelse($projects as $project)

        <div class="project-card">

            <h2>{{ $project->business_name }}</h2>

            <div class="meta">
                <strong>Location:</strong> {{ $project->city }}
                <br>

                <strong>Category:</strong> {{ $project->category }}
                <br>

                <strong>Project ID:</strong> {{ $project->id }}
            </div>

            <p>{{ $project->description }}</p>

            <div class="stats">

                <div class="stat">
                    Documents: {{ $project->sources_count }}
                </div>

                <div class="stat">
                    Extracted Facts: {{ $project->facts_count }}
                </div>

            </div>

            <a
                href="{{ route('business-projects.show', $project) }}"
                class="open-link"
            >
                Open Project Dashboard →
            </a>

        </div>

    @empty

        <div class="empty">

            <h2>No Business Projects Yet</h2>

            <p>Create your first business project to get started.</p>

            <a
                href="{{ route('business-projects.create') }}"
                class="button"
            >
                Create Your First Project
            </a>

        </div>

    @endforelse

</div>

</body>
</html>
