<?php

namespace App\Http\Controllers;

use App\Models\BusinessProject;
use App\Models\BusinessFact;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BusinessFactController extends Controller
{
    /**
     * Approve or reject a business fact.
     */
    public function updateStatus(
        Request $request,
        BusinessProject $businessProject,
        BusinessFact $businessFact
    ) {

        $validated = $request->validate([
            'confirmation_status' => [
                'required',
                'string',
                Rule::in(['approved', 'rejected']),
            ],
        ]);

        // Verify that the fact belongs to this project.
        $fact = $businessProject->facts()
            ->whereKey($businessFact->id)
            ->firstOrFail();

        $status = $validated['confirmation_status'];

        if ($status === 'approved') {

            // Supersede any previously approved value
            // for the same fact key within this project.
            $businessProject->facts()
                ->where('fact_key', $fact->fact_key)
                ->where('confirmation_status', 'approved')
                ->where('id', '!=', $fact->id)
                ->update([
                    'confirmation_status' => 'superseded',
                ]);
        }

        // Update selected fact.
        $fact->update([
            'confirmation_status' => $status,
        ]);

        $message = $status === 'approved'
            ? 'Business fact approved successfully!'
            : 'Business fact rejected successfully!';

        return redirect()
            ->route('business-projects.show', $businessProject)
            ->with('success', $message);
    }
}
