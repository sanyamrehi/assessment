<?php

namespace App\Http\Controllers;

use App\Models\FormSubmission;
use App\Http\Requests\StoreFormSubmissionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FormSubmissionController extends Controller
{
    /**
     * Display a listing of the form submissions.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Log that we're fetching submissions
        \Log::info('Fetching form submissions');

        // Get all submissions, ordered by latest first
        $submissions = FormSubmission::latest()->get();

        // Log the number of submissions found
        \Log::info('Found submissions:', ['count' => $submissions->count()]);

        // Return the view with the submissions data
        return view('submissions.index', [
            'submissions' => $submissions
        ]);
    }

    /**
     * Show the form for creating a new submission.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('submissions.create');
    }

    /**
     * Store a newly created submission in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Log the incoming request
        \Log::info('Form submission received', $request->all());

        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|min:10',
        ]);

        try {
            DB::beginTransaction();

            // Create the submission
            $submission = FormSubmission::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'message' => $validated['message'],
                'status' => 'new',
            ]);

            DB::commit();

            \Log::info('Submission created successfully', ['id' => $submission->id]);

            // For API requests
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'message' => 'Form submitted successfully!',
                    'data' => $submission
                ], 201);
            }

            // For web requests
            return redirect()->route('submissions.index')
                ->with('success', 'Form submitted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing form submission: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to submit form',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->withInput()
                ->with('error', 'Error submitting form. Please try again.');
        }
    }

    /**
     * Display the specified submission.
     *
     * @param  \App\Models\FormSubmission  $submission
     * @return \Illuminate\View\View
     */
    public function show(FormSubmission $submission)
    {
        return view('submissions.show', compact('submission'));
    }

    /**
     * Show the form for editing the specified submission.
     *
     * @param  \App\Models\FormSubmission  $submission
     * @return \Illuminate\View\View
     */
    public function edit(FormSubmission $submission)
    {
        return view('submissions.edit', compact('submission'));
    }

    /**
     * Update the specified submission in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FormSubmission  $submission
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, FormSubmission $submission)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|min:10',
            'source' => 'required|in:new,in_progress,resolved',
        ]);

        try {
            DB::beginTransaction();

            $submission->update($validated);

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Submission updated successfully!',
                    'data' => $submission->fresh()
                ]);
            }

            return redirect()->route('submissions.index')
                ->with('success', 'Submission updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating submission: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update submission',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()->withInput()
                ->with('error', 'Error updating submission. Please try again.');
        }
    }

    /**
     * Remove the specified submission from storage.
     *
     * @param  \App\Models\FormSubmission  $submission
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function destroy(FormSubmission $submission)
    {
        try {
            DB::beginTransaction();

            $submission->delete();

            DB::commit();

            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Submission deleted successfully!'
                ]);
            }

            return redirect()->route('submissions.index')
                ->with('success', 'Submission deleted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting submission: ' . $e->getMessage());

            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete submission',
                    'error' => $e->getMessage()
                ], 500);
            }

            return back()
                ->with('error', 'Error deleting submission. Please try again.');
        }
    }

    /**
     * Display the dashboard with submission statistics.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $totalSubmissions = FormSubmission::count();
        $recentSubmissions = FormSubmission::latest()->take(5)->get();
        $sources = FormSubmission::select('source', DB::raw('count(*) as total'))
            ->groupBy('source')
            ->get();

        return view('dashboard', compact('totalSubmissions', 'recentSubmissions', 'sources'));
    }

    /**
     * API: List all form submissions
     */
    public function apiIndex()
    {
        $submissions = FormSubmission::latest()->paginate(10);
        return response()->json($submissions);
    }

    /**
     * API: Get a specific form submission
     */
    public function apiShow(FormSubmission $submission)
    {
        return response()->json($submission);
    }

    /**
     * API: Delete a form submission
     */
    public function apiDestroy(FormSubmission $submission)
    {
        return $this->destroy($submission);
    }
}
