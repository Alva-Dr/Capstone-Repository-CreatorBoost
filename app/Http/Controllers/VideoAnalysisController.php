<?php

namespace App\Http\Controllers;

use App\Models\VideoAnalysis;
use App\Services\VideoAnalysis\VideoAnalysisException;
use App\Services\VideoAnalysis\VideoAnalysisService;
use Illuminate\Http\Request;
use Throwable;

class VideoAnalysisController extends Controller
{
    public function __construct(private VideoAnalysisService $service)
    {
    }

    /**
     * Read an uploaded video and return metadata suggestions for the upload,
     * tag, description, and keyword workflows.
     */
    public function store(Request $request)
    {
        $maxMegabytes = max(1, (int) config('services.video_ai.max_upload_mb', 200));

        $validated = $request->validate([
            'video' => ['required', 'file', 'mimetypes:video/*', 'max:'.($maxMegabytes * 1024)],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['nullable', 'string', 'max:100'],
            'transcript' => ['nullable', 'string', 'max:200000'],
            'language' => ['nullable', 'string', 'max:12'],
        ]);

        $file = $validated['video'];
        $disk = (string) config('services.video_ai.disk', 'local');
        $path = $file->store("video-analyses/{$request->user()->id}", $disk);

        $context = [
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'] ?? null,
            'transcript' => $validated['transcript'] ?? null,
            'language' => $validated['language'] ?? null,
        ];

        $analysis = VideoAnalysis::create([
            'user_id' => $request->user()->id,
            'original_name' => $file->getClientOriginalName(),
            'disk' => $disk,
            'disk_path' => $path,
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'status' => 'processing',
            'driver' => $this->service->driver()->name(),
            'metadata' => ['source_context' => array_filter($context, fn ($value) => $value !== null && $value !== '')],
        ]);

        try {
            $result = $this->service->analyze($analysis, $context);

            $analysis->update([
                'status' => 'completed',
                'transcript' => $result['transcript'],
                'summary' => $result['summary'],
                'description_suggestion' => $result['description_suggestion'],
                'keywords' => $result['keywords'],
                'tags' => $result['tags'],
                'title_suggestions' => $result['title_suggestions'],
                'topics' => $result['topics'],
                'scene_labels' => $result['scene_labels'],
                'confidence' => $result['confidence'],
                'metadata' => array_merge($analysis->metadata ?? [], $result['metadata'] ?? [], [
                    'language' => $result['language'],
                ]),
                'analyzed_at' => now(),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            $analysis->update([
                'status' => 'failed',
                'metadata' => array_merge($analysis->metadata ?? [], [
                    'error' => $exception instanceof VideoAnalysisException
                        ? $exception->getMessage()
                        : 'Unexpected analysis error.',
                ]),
            ]);

            $message = $exception instanceof VideoAnalysisException
                ? $exception->getMessage()
                : 'The video could not be analyzed. Please try again.';

            return response()->json([
                'success' => false,
                'message' => $message,
                'analysis' => $analysis->fresh()->toPayload(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'analysis' => $analysis->fresh()->toPayload(),
        ]);
    }

    /**
     * Fetch a previously completed analysis.
     */
    public function show(Request $request, VideoAnalysis $analysis)
    {
        abort_unless(
            $analysis->user_id === $request->user()->id || $request->user()->is_super_admin,
            403
        );

        return response()->json([
            'success' => true,
            'analysis' => $analysis->toPayload(),
        ]);
    }
}
