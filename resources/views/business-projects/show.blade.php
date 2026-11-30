
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $businessProject->business_name }} | Business Dashboard</title>

    <style>
        /* ==========================================
           1. GLOBAL STYLES
        ========================================== */

        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px 18px;
            background: #f4f6fb;
            color: #1f2937;
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 1150px;
            margin: 0 auto;
        }

        h1, h2, h3, h4, p {
            margin-top: 0;
        }


        /* ==========================================
           2. COMMON CARDS
        ========================================== */

        .card {
            background: #ffffff;
            padding: 28px;
            border-radius: 14px;
            margin-bottom: 22px;
            border: 1px solid #edf0f5;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
        }

        .card h2 {
            font-size: 23px;
            color: #1e293b;
            margin-bottom: 12px;
        }

        .card h3 {
            font-size: 19px;
            color: #1e293b;
            margin: 28px 0 16px;
        }

        .subtitle {
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
            margin-bottom: 12px;
        }


        /* ==========================================
           3. PROJECT HEADER
        ========================================== */

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
        }

        .project-heading h1 {
            font-size: 29px;
            margin-bottom: 8px;
            color: #111827;
        }

        .project-description {
            color: #475569;
            margin: 14px 0;
            line-height: 1.7;
        }

        .project-meta {
            color: #64748b;
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .button {
            display: inline-block;
            padding: 11px 17px;
            background: #4f46e5;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .button:hover {
            background: #4338ca;
        }

        .button-secondary {
            background: #374151;
        }

        .button-secondary:hover {
            background: #1f2937;
        }


        /* ==========================================
           4. PROJECT STATISTICS
        ========================================== */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-top: 25px;
        }

        .stats .stat {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 19px;
            border-radius: 10px;
        }

        .stats .stat h2 {
            font-size: 29px;
            margin: 0 0 5px;
            color: #1e293b;
        }

        .stats .stat p {
            margin: 0;
            font-size: 13px;
            color: #64748b;
        }


        /* ==========================================
           5. ALERT MESSAGES
        ========================================== */

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-warning {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
        }

        .alert-danger {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }


        /* ==========================================
           6. DOCUMENT SOURCES
        ========================================== */

        .source {
            padding: 18px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .source:last-child {
            border-bottom: none;
        }

        .source strong {
            color: #334155;
            overflow-wrap: anywhere;
        }

        .source-details {
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 7px;
        }

        .processing-status {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 9px;
            border-radius: 20px;
            margin-top: 7px;
        }

        .processing-processed {
            background: #dcfce7;
            color: #166534;
        }

        .processing-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .processing-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .processing-unknown {
            background: #e5e7eb;
            color: #374151;
        }


        /* ==========================================
           7. STATUS BADGES
        ========================================== */

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 5px;
        }

        .badge-approved {
            background: #dcfce7;
            color: #166534;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-rejected,
        .badge-conflict {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-superseded {
            background: #e5e7eb;
            color: #374151;
        }


        /* ==========================================
           8. VERIFIED BUSINESS PROFILE
        ========================================== */

        .profile-intro {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .readiness-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            margin: 22px 0;
        }

        .readiness-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .readiness-number {
            font-size: 38px;
            color: #1e293b;
            margin: 0 0 5px;
            line-height: 1.2;
        }

        .readiness-label {
            color: #64748b;
            font-size: 14px;
            margin: 0;
        }

        .readiness-complete {
            color: #15803d;
            background: #dcfce7;
            padding: 9px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }


        /* ==========================================
           9. READINESS PROGRESS BAR
        ========================================== */

        .readiness-progress {
            display: block;
            width: 100%;
            height: 15px;
            margin: 22px 0 0;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            appearance: none;
            -webkit-appearance: none;
            accent-color: #16a34a;
        }

        .readiness-progress::-webkit-progress-bar {
            background: #e5e7eb;
            border-radius: 20px;
        }

        .readiness-progress::-webkit-progress-value {
            background: linear-gradient(
                90deg,
                #16a34a,
                #22c55e
            );
            border-radius: 20px;
        }

        .readiness-progress::-moz-progress-bar {
            background: linear-gradient(
                90deg,
                #16a34a,
                #22c55e
            );
            border-radius: 20px;
        }

        .progress-scale {
            display: flex;
            justify-content: space-between;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 7px;
        }

        .readiness-message {
            margin-top: 20px;
            padding: 15px 17px;
            border-radius: 9px;
            font-size: 14px;
        }

        .readiness-message strong {
            display: block;
            margin-bottom: 4px;
        }

        .readiness-message p {
            margin: 0;
        }

        .readiness-ready {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .readiness-not-ready {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
        }


        /* ==========================================
           10. APPROVED INFORMATION
        ========================================== */

        .profile-field {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 13px;
        }

        .profile-field:last-child {
            margin-bottom: 0;
        }

        .profile-field-title {
            color: #334155;
            font-size: 16px;
            font-weight: 700;
            text-transform: capitalize;
            margin-bottom: 12px;
        }

        .profile-field-value {
            color: #475569;
            font-size: 16px;
            line-height: 1.7;
            margin: 0 0 15px;
            overflow-wrap: anywhere;
        }

        .fact-source {
            color: #64748b;
            font-size: 13px;
            margin: 10px 0;
        }


        /* ==========================================
           11. REQUIRED INFORMATION CHECKLIST
        ========================================== */

        .checklist-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 15px 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            margin-bottom: 10px;
        }

        .checklist-item:last-child {
            margin-bottom: 0;
        }

        .checklist-name {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            text-transform: capitalize;
        }


        /* ==========================================
           12. CONFLICT INFORMATION
        ========================================== */

        .conflict-card {
            background: #fffafa;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 15px;
        }

        .conflict-title {
            font-size: 16px;
            font-weight: 700;
            color: #991b1b;
            text-transform: capitalize;
            margin-bottom: 12px;
        }

        .candidate-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            margin-top: 12px;
        }

        .candidate-value {
            color: #334155;
            line-height: 1.7;
            margin: 8px 0;
            overflow-wrap: anywhere;
        }


        /* ==========================================
           13. AI FACT GROUPING
        ========================================== */

        .fact-group {
            padding: 20px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .fact-group:last-child {
            border-bottom: none;
        }

        .fact-group-title {
            text-transform: capitalize;
            font-size: 18px;
            color: #334155;
            margin-bottom: 14px;
        }

        .fact-entry {
            padding: 17px;
            margin: 12px 0;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
        }

        .fact-entry:first-of-type {
            margin-top: 0;
        }

        .fact-entry p {
            margin: 8px 0;
        }

        .fact-value {
            color: #475569;
            font-size: 15px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            margin-bottom: 10px;
        }

        .reviewed-note {
            color: #64748b;
            font-size: 13px;
            margin-top: 12px;
        }


        /* ==========================================
           14. APPROVE / REJECT BUTTONS
        ========================================== */

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 13px;
        }

        .actions form {
            margin: 0;
        }

        .actions button {
            border: none;
            border-radius: 7px;
            padding: 10px 15px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s ease;
        }

        .actions button:hover {
            opacity: 0.85;
        }

        .approve {
            background: #16a34a;
            color: #ffffff;
        }

        .reject {
            background: #dc2626;
            color: #ffffff;
        }


        /* ==========================================
           15. EMPTY STATES
        ========================================== */

        .empty {
            color: #64748b;
            padding: 20px 0;
            line-height: 1.7;
        }


        /* ==========================================
           16. ACCESSIBILITY
        ========================================== */

        button:focus-visible,
        a:focus-visible {
            outline: 3px solid #a5b4fc;
            outline-offset: 3px;
        }


        /* ==========================================
           17. TABLET RESPONSIVENESS
        ========================================== */

        @media (max-width: 768px) {

            body {
                padding: 20px 14px;
            }

            .card {
                padding: 22px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .project-heading h1 {
                font-size: 25px;
            }

            .readiness-number {
                font-size: 34px;
            }
        }


        /* ==========================================
           18. MOBILE RESPONSIVENESS
        ========================================== */

        @media (max-width: 550px) {

            body {
                padding: 14px 10px;
            }

            .card {
                padding: 18px;
                border-radius: 10px;
            }

            .card h2 {
                font-size: 21px;
            }

            .card h3 {
                font-size: 17px;
            }

            .header {
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .button {
                flex: 1;
                text-align: center;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .fact-entry,
            .profile-field,
            .conflict-card {
                padding: 14px;
            }

            .readiness-panel {
                padding: 17px;
            }

            .readiness-number {
                font-size: 30px;
            }

            .readiness-complete {
                font-size: 12px;
            }

            .checklist-item {
                align-items: flex-start;
            }

            .actions button {
                padding: 9px 12px;
            }
        }
        .generate-button {
    display: inline-block;
    padding: 13px 20px;
    border: none;
    border-radius: 8px;
    background: #4f46e5;
    color: #ffffff;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
}

.generate-button:hover {
    background: #4338ca;
}

.generate-button:disabled {
    background: #9ca3af;
    cursor: not-allowed;
}

.website-version {
    background: #f8fafc;
    padding: 16px;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    margin-top: 18px;
}
    </style>
</head>


<body>

<main class="container">


    <!-- ==========================================
         1. PROJECT HEADER
    ========================================== -->

    <section class="card">

        <div class="header">

            <div class="project-heading">

                <h1>{{ $businessProject->business_name }}</h1>

                <p class="subtitle">
                    {{ $businessProject->category }}
                    | {{ $businessProject->city }}
                </p>

                <p class="project-description">
                    {{ $businessProject->description }}
                </p>

                <p class="project-meta">
                    Project ID: {{ $businessProject->id }}
                </p>

            </div>


            <div class="header-actions">

                <a
                    href="{{ route('business-projects.index') }}"
                    class="button button-secondary"
                >
                    All Projects
                </a>

                <a
                    href="{{ route('business-sources.create', $businessProject) }}"
                    class="button"
                >
                    + Upload Documents
                </a>

            </div>

        </div>


        <!-- Project Statistics -->

        <div class="stats">

            <div class="stat">

                <h2>
                    {{ $businessProject->sources->count() }}
                </h2>

                <p>Uploaded Sources</p>

            </div>


            <div class="stat">

                <h2>
                    {{ $businessProject->facts->count() }}
                </h2>

                <p>Total Extracted Facts</p>

            </div>


            <div class="stat">

                <h2>
                    {{ $businessProject->facts->where('confirmation_status', 'pending')->count() }}
                </h2>

                <p>Facts Pending Review</p>

            </div>

        </div>

    </section>


    <!-- ==========================================
         2. FLASH MESSAGES
    ========================================== -->

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    @if(session('warning'))

        <div class="alert alert-warning">
            {{ session('warning') }}
        </div>

    @endif


    @if($errors->any())

        <div class="alert alert-danger">

            <strong>Please check the following errors:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    <!-- ==========================================
         3. UPLOADED BUSINESS DOCUMENTS
    ========================================== -->

    <section class="card">

        <h2>Uploaded Business Documents</h2>

        <p class="subtitle">
            View all documents uploaded for this business project.
        </p>


        @forelse($businessProject->sources as $source)

            <div class="source">

                <strong>
                    {{ $source->original_filename ?? 'Business Source' }}
                </strong>

                @php
                    $sourceStatus = in_array(
                        $source->processing_status,
                        ['processed', 'pending', 'failed'],
                        true
                    ) ? $source->processing_status : 'unknown';
                @endphp

                <div class="source-details">

                    Type: {{ $source->source_type }}

                    <br>

                    Processing Status:

                    <span class="processing-status processing-{{ $sourceStatus }}">
                        {{ ucfirst($source->processing_status) }}
                    </span>

                </div>


                @if($source->processing_error)

                    <div class="alert alert-danger">
                        {{ $source->processing_error }}
                    </div>

                @endif

            </div>

        @empty

            <p class="empty">
                No business documents uploaded yet.
                Upload a document to begin AI processing.
            </p>

        @endforelse

    </section>


    <!-- ==========================================
         4. VERIFIED BUSINESS PROFILE
    ========================================== -->

    <section class="card">

        <h2>Verified Business Profile</h2>

        <p class="profile-intro">
            Only owner-approved business information will be used
            for website generation.
        </p>


        @php
            $readiness = max(
                0,
                min(100, (int) $businessProfile['readiness_percent'])
            );
        @endphp


        <!-- Website Readiness -->

        <div class="readiness-panel">

            <div class="readiness-summary">

                <div>

                    <h2 class="readiness-number">
                        {{ $readiness }}%
                    </h2>

                    <p class="readiness-label">
                        Website Generation Readiness
                    </p>

                </div>


                <span class="readiness-complete">
                    {{ $readiness }}% Complete
                </span>

            </div>


            <progress
                class="readiness-progress"
                value="{{ $readiness }}"
                max="100"
                aria-label="Website generation readiness"
            >
                {{ $readiness }}%
            </progress>


            <div class="progress-scale">
                <span>0%</span>
                <span>100%</span>
            </div>


            @if($businessProfile['can_generate'])

                <div class="readiness-message readiness-ready">

                    <strong>
                        Your business profile is ready!
                    </strong>

                    <p>
                        Required business information has been approved.
                    </p>

                </div>

            @else

                <div class="readiness-message readiness-not-ready">

                    <strong>
                        Website generation is not ready yet.
                    </strong>

                    <p>
                        Please review and approve the required business information.
                    </p>

                </div>

            @endif

        </div>


        <!-- Approved Information -->

        <h3>Approved Information</h3>

        <p class="subtitle">
            These verified details will be available to the website generator.
        </p>


        @forelse($businessProfile['profile'] as $key => $fact)

            <div class="profile-field">

                <div class="profile-field-title">
                    {{ ucwords(str_replace('_', ' ', $key)) }}
                </div>

                <p class="profile-field-value">
                    {{ $fact['value'] }}
                </p>

                <p class="fact-source">
                    Source:
                    {{ $fact['source_name'] ?? 'Manual Entry' }}
                </p>

                <span class="badge badge-approved">
                    ✓ Verified
                </span>

            </div>

        @empty

            <p class="empty">
                No approved information available yet.
                Review extracted facts to build your verified profile.
            </p>

        @endforelse


        <!-- Required Information Checklist -->

        <h3>Required Information Checklist</h3>

        <p class="subtitle">
            Required fields must be approved before website generation.
        </p>


        @foreach($businessProfile['required_fields'] as $key)

            @php
                $field = $businessProfile['fields'][$key];
            @endphp

            <div class="checklist-item">

                <span class="checklist-name">
                    {{ ucwords(str_replace('_', ' ', $key)) }}
                </span>


                @if($field['has_conflict'])

                    <span class="badge badge-conflict">
                        Conflict Found
                    </span>

                @elseif($field['status'] === 'approved')

                    <span class="badge badge-approved">
                        ✓ Approved
                    </span>

                @elseif($field['status'] === 'pending')

                    <span class="badge badge-pending">
                        Pending Review
                    </span>

                @else

                    <span class="badge badge-rejected">
                        Missing Information
                    </span>

                @endif

            </div>

        @endforeach


        <!-- Conflicting Information -->

        @if(count($businessProfile['conflict_fields']) > 0)

            <h3>Conflicting Information</h3>

            <p class="subtitle">
                Different values were identified across your business sources.
                Review the candidates and approve the correct information.
            </p>


            @foreach($businessProfile['conflict_fields'] as $key)

                @php
                    $field = $businessProfile['fields'][$key];
                @endphp


                <div class="conflict-card">

                    <div class="conflict-title">
                        {{ ucwords(str_replace('_', ' ', $key)) }}
                    </div>


                    @foreach($field['candidates'] as $candidate)

                        <div class="candidate-card">

                            <strong>Candidate Value</strong>

                            <p class="candidate-value">
                                {{ $candidate['value'] }}
                            </p>


                            <p class="fact-source">
                                Source IDs:

                                {{ !empty($candidate['source_ids'])
                                    ? implode(', ', $candidate['source_ids'])
                                    : 'N/A' }}
                            </p>


                            <p class="fact-source">
                                Sources:

                                {{ !empty($candidate['sources'])
                                    ? implode(', ', $candidate['sources'])
                                    : 'N/A' }}
                            </p>


                            @foreach($candidate['records'] as $record)

                                <span class="badge badge-{{ $record['status'] }}">
                                    {{ ucfirst($record['status']) }}
                                    — Fact ID {{ $record['id'] }}
                                </span>

                            @endforeach

                        </div>

                    @endforeach

                </div>

            @endforeach

        @else

            <p class="subtitle">
                No conflicting active values detected.
            </p>

        @endif


        <p class="subtitle" style="margin-top: 20px;">

            <strong>
                Verified Fields:
                {{ $businessProfile['verified_fields_count'] }}
            </strong>

        </p>

    </section>


    <!-- ==========================================
         5. AI EXTRACTED BUSINESS FACTS
    ========================================== -->

    <section class="card">

        <h2>AI Extracted Business Facts</h2>

        <p class="subtitle">
            Review the information extracted by Gemini AI.
            Approve correct information and reject incorrect information.
        </p>


        @php
            $groupedFacts = $businessProject->facts->groupBy('fact_key');
        @endphp


        @forelse($groupedFacts as $factKey => $facts)

            <div class="fact-group">

                <h3 class="fact-group-title">
                    {{ ucwords(str_replace('_', ' ', $factKey)) }}
                </h3>


                @foreach($facts as $fact)

                    <div class="fact-entry">

                        <div class="fact-value">
                            {{ $fact->fact_value }}
                        </div>


                        <span class="badge badge-{{ $fact->confirmation_status }}">
                            {{ ucfirst($fact->confirmation_status) }}
                        </span>


                        <p class="fact-source">

                            Source:
                            {{ $fact->source_name ?? 'Manual Entry' }}

                            | Source ID:
                            {{ $fact->business_source_id ?? 'N/A' }}

                        </p>


                        @if($fact->confirmation_status === 'pending')

                            <div class="actions">

                                <!-- Approve Form -->

                                <form
                                    action="{{ route('business-facts.status', [
                                        'businessProject' => $businessProject->id,
                                        'businessFact' => $fact->id
                                    ]) }}"
                                    method="POST"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="confirmation_status"
                                        value="approved"
                                    >

                                    <button type="submit" class="approve">
                                        ✓ Approve
                                    </button>

                                </form>


                                <!-- Reject Form -->

                                <form
                                    action="{{ route('business-facts.status', [
                                        'businessProject' => $businessProject->id,
                                        'businessFact' => $fact->id
                                    ]) }}"
                                    method="POST"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="confirmation_status"
                                        value="rejected"
                                    >

                                    <button type="submit" class="reject">
                                        ✕ Reject
                                    </button>

                                </form>

                            </div>


                        @elseif($fact->confirmation_status === 'approved')

                            <p class="reviewed-note">
                                ✓ This business information has been approved.
                            </p>


                        @elseif($fact->confirmation_status === 'rejected')

                            <p class="reviewed-note">
                                ✕ This business information has been rejected.
                            </p>


                        @elseif($fact->confirmation_status === 'superseded')

                            <p class="reviewed-note">
                                This information was replaced by another approved value.
                            </p>

                        @endif

                    </div>

                @endforeach

            </div>


        @empty

            <p class="empty">
                No business facts extracted yet.
                Upload a business document to get started.
            </p>

        @endforelse

    </section>

<!-- ==========================================
     WEBSITE GENERATION
========================================== -->

<section class="card">

    <h2>AI Website Generation</h2>

    <p class="subtitle">
        Generate a professional business website using your
        verified business information.
    </p>


    @if($businessProfile['can_generate'])

        <form
            action="{{ route('websites.generate', $businessProject) }}"
            method="POST"
        >

            @csrf

            <button
                type="submit"
                class="generate-button"
            >
                ✨ Generate Website with AI
            </button>

        </form>

    @else

        <button
            type="button"
            class="generate-button"
            disabled
        >
            Complete Required Information First
        </button>

        <p class="subtitle">
            Approve all required business facts before generating a website.
        </p>

    @endif


    @if($latestWebsite)

        <div class="website-version">

            <strong>
                Latest Generated Website
            </strong>

            <p class="subtitle">
                Version: {{ $latestWebsite->version }}

                | Status: {{ ucfirst($latestWebsite->status) }}
            </p>

            <a
                href="{{ route('websites.preview', [
                    'businessProject' => $businessProject->id,
                    'generatedWebsite' => $latestWebsite->id
                ]) }}"
                class="button"
            >
                View Website Preview →
            </a>

        </div>

    @endif

</section>


</main>

</body>
</html>
