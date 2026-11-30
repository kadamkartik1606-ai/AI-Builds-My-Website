<?php

namespace App\Services;

use App\Models\BusinessProject;

class VerifiedBusinessProfileService
{
    /**
     * Fields required before website generation.
     */
    private const REQUIRED_FIELDS = [
        'business_name',
        'business_description',
    ];

    /**
     * Additional business information fields.
     */
    private const OPTIONAL_FIELDS = [
        'location',
        'target_audience',
        'products_services',
        'opening_hours',
        'email',
        'phone',
        'website',
        'pricing_information',
    ];

    /**
     * Build a consolidated profile from approved business facts.
     *
     * Original business_facts records are never deleted or modified.
     */
    public function build(BusinessProject $project): array
    {
        $facts = $project->relationLoaded('facts')
            ? $project->facts
            : $project->facts()->get();

        $factKeys = array_values(array_unique(array_merge(
            self::REQUIRED_FIELDS,
            self::OPTIONAL_FIELDS,
            $facts->pluck('fact_key')->all()
        )));

        $fields = [];
        $verifiedProfile = [];
        $conflictFields = [];

        foreach ($factKeys as $key) {

            $records = $facts->where('fact_key', $key);

            // Rejected and superseded records remain in history,
            // but they are not active candidates.
            $activeRecords = $records->filter(function ($fact) {
                return !in_array(
                    $fact->confirmation_status,
                    ['rejected', 'superseded'],
                    true
                );
            });

            // Find the latest approved record.
            $approvedRecord = $activeRecords
                ->where('confirmation_status', 'approved')
                ->sortByDesc('updated_at')
                ->first();

            // Group identical values from different documents.
            $candidateGroups = $activeRecords
                ->groupBy(function ($fact) {
                    return $this->normalizeValue($fact->fact_value);
                })
                ->map(function ($group) {

                    $first = $group->first();

                    return [
                        'value' => $first->fact_value,

                        'sources' => $group
                            ->pluck('source_name')
                            ->filter()
                            ->unique()
                            ->values()
                            ->all(),

                        'source_ids' => $group
                            ->pluck('business_source_id')
                            ->filter()
                            ->unique()
                            ->values()
                            ->all(),

                        'records' => $group->map(function ($fact) {
                            return [
                                'id' => $fact->id,
                                'status' => $fact->confirmation_status,
                                'source_name' => $fact->source_name,
                                'business_source_id' => $fact->business_source_id,
                            ];
                        })->values()->all(),
                    ];
                })
                ->values();

            // Different active values indicate a conflict.
            $hasConflict = $candidateGroups->count() > 1;

            if ($hasConflict) {
                $conflictFields[] = $key;
            }

            if ($hasConflict) {
                $status = 'conflict';
            } elseif ($approvedRecord) {
                $status = 'approved';
            } elseif ($activeRecords->isNotEmpty()) {
                $status = 'pending';
            } else {
                $status = 'missing';
            }

            // Add only owner-approved facts to the profile.
            if ($approvedRecord) {
                $verifiedProfile[$key] = [
                    'value' => $approvedRecord->fact_value,
                    'source_name' => $approvedRecord->source_name,
                    'source_id' => $approvedRecord->business_source_id,
                    'fact_id' => $approvedRecord->id,
                ];
            }

            $fields[$key] = [
                'status' => $status,
                'is_required' => in_array(
                    $key,
                    self::REQUIRED_FIELDS,
                    true
                ),
                'is_approved' => (bool) $approvedRecord,
                'has_conflict' => $hasConflict,
                'approved_record' => $approvedRecord,
                'candidates' => $candidateGroups->all(),
            ];
        }

        // A required field is ready only when it has an
        // approved value and no unresolved conflicting value.
        $readyRequiredCount = 0;

        foreach (self::REQUIRED_FIELDS as $key) {
            if (
                ($fields[$key]['is_approved'] ?? false)
                && !($fields[$key]['has_conflict'] ?? false)
            ) {
                $readyRequiredCount++;
            }
        }

        $requiredCount = count(self::REQUIRED_FIELDS);

        $readiness = $requiredCount > 0
            ? (int) round(
                ($readyRequiredCount / $requiredCount) * 100
            )
            : 100;

        $missingRequiredFields = [];
        $pendingRequiredFields = [];
        $requiredConflicts = [];

        foreach (self::REQUIRED_FIELDS as $key) {

            $field = $fields[$key];

            if ($field['status'] === 'missing') {
                $missingRequiredFields[] = $key;
            }

            if ($field['status'] === 'pending') {
                $pendingRequiredFields[] = $key;
            }

            if ($field['has_conflict']) {
                $requiredConflicts[] = $key;
            }
        }

        $canGenerate = (
            empty($missingRequiredFields)
            && empty($pendingRequiredFields)
            && empty($requiredConflicts)
        );

        return [
            'profile' => $verifiedProfile,
            'fields' => $fields,

            'required_fields' => self::REQUIRED_FIELDS,
            'optional_fields' => self::OPTIONAL_FIELDS,

            'missing_required_fields' => $missingRequiredFields,
            'pending_required_fields' => $pendingRequiredFields,
            'required_conflicts' => $requiredConflicts,

            'conflict_fields' => $conflictFields,

            'verified_fields_count' => count($verifiedProfile),

            'readiness_percent' => $readiness,

            'can_generate' => $canGenerate,
        ];
    }

    /**
     * Normalize values only for comparison.
     * Original values are preserved.
     */
    private function normalizeValue(string $value): string
    {
        $normalized = preg_replace(
            '/\s+/u',
            ' ',
            trim($value)
        );

        return mb_strtolower($normalized ?? trim($value), 'UTF-8');
    }
}
