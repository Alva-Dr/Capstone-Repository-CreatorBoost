# Video Analysis API Integration

The upload tab can read a video and turn it into keyword, tag, title, and description drafts. This is the customer-facing half of the pipeline; the real video-understanding API can be connected later without changing the upload UI or database.

## How it works

1. A creator chooses a video in **Upload Video** and clicks **Analyze video**.
2. `POST /video-analysis` stores the file privately under `storage/app/private/video-analyses/{user_id}` and creates a `video_analyses` row.
3. The configured driver reads the upload:
   - `mock` (default) — local heuristic analyzer. It mines the title, description, category, filename, and any pasted transcript. It works with no external service.
   - `http` — sends the video and context to your API.
4. The response is normalized and shown in the upload tab. The creator can apply it to the form, send it to the SEO scorer, or save the keywords to their library.

## Environment

```env
VIDEO_AI_DRIVER=mock          # mock | http
VIDEO_AI_ENDPOINT=            # e.g. https://your-api.test/analyze
VIDEO_AI_API_KEY=
VIDEO_AI_TIMEOUT=120
VIDEO_AI_DISK=local
VIDEO_AI_MAX_UPLOAD_MB=200
```

When `VIDEO_AI_DRIVER=http`, the app sends a `multipart/form-data` request:

| Field | Value |
| --- | --- |
| `video` | The uploaded video file |
| `title` | Title entered in the upload form, if any |
| `description` | Description entered in the upload form, if any |
| `category` | Category entered in the upload form, if any |
| `transcript` | Transcript pasted by the creator, if any |
| `language` | `en`, `fil`, `ceb`, or `auto` |
| `original_name` | Original upload filename |
| `mime_type` | Upload MIME type |
| `response_format` | Always `json` |

The API key is sent as `Authorization: Bearer <VIDEO_AI_API_KEY>` when configured.

## Expected response

Return JSON. The driver accepts a top-level `data`, `result`, or `analysis` envelope. A flat response also works.

```json
{
  "transcript": "Full speech-to-text output...",
  "summary": "One or two sentence overview.",
  "description": "A suggested description ready for the upload form.",
  "titles": [
    "Suggested title one",
    "Suggested title two"
  ],
  "keywords": [
    "davao street food",
    "budget travel",
    "filipino food tour"
  ],
  "tags": [
    "davao street food",
    "travel philippines",
    "food vlog"
  ],
  "topics": ["street food", "davao city", "budget travel"],
  "scenes": [
    { "label": "Opening hook", "excerpt": "The host introduces the food stalls." },
    { "label": "Main segment", "excerpt": "Tasting the grilled seafood." }
  ],
  "language": "en",
  "confidence": 0.87
}
```

Accepted aliases:

- `keywords` / `keyphrases` / `key_phrases`
- `tags` / `hashtags`
- `titles` / `title_suggestions` / `suggested_titles`
- `description` / `description_suggestion` / `suggested_description`
- `transcript` / `speech`
- `summary` / `overview`
- `topics` / `subjects`
- `scenes` / `scene_labels`
- `confidence` on either `0-1` or `0-100` scale

## Example cURL test

```bash
curl -X POST https://your-api.test/analyze \
  -H "Authorization: Bearer $VIDEO_AI_API_KEY" \
  -F "video=@clip.mp4" \
  -F "title=Davao Street Food Tour" \
  -F "category=Food & Cooking" \
  -F "response_format=json"
```

## Notes

- Analysis is synchronous today. For long videos, move the driver call to a queued job and poll `GET /video-analysis/{analysis}`.
- Uploaded files are private and owner-scoped. `GET /video-analysis/{analysis}` also allows super admins.
- The mock driver marks its metadata with `source=transcript` or `source=upload_metadata` so the UI can be honest about where suggestions came from.
- The existing OpenAI/YouTube key cards in the admin console are presentation-only; this integration is configured through environment variables so credentials are never exposed to the browser.
